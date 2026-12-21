<?php
// GasPrint | Bagian Adnan


namespace App\Http\Controllers\Kasir;

use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\KedaluwarsaService;
use App\Services\StokService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Halaman kasir: verifikasi QRIS, terima tunai, serahkan pesanan, struk. Pemilik: Adnan. */
class KasirController extends Controller
{
    public function index(Request $request, KedaluwarsaService $kedaluwarsa): View
    {
        $kedaluwarsa->jalankan();
        $groups = [
            'masuk' => ['Pesanan masuk', 'inbox', ['menunggu_pembayaran','ditolak']],
            'qris' => ['Verifikasi QRIS', 'qr-code', ['menunggu_verifikasi']],
            'tunai' => ['Bayar tunai', 'cash-stack', ['menunggu_kedatangan']],
            'ambil' => ['Siap diambil', 'bag-check', ['siap_diambil']],
            'proses' => ['Antrean cetak', 'printer', ['lunas','diproses']],
            'riwayat' => ['Riwayat', 'clock-history', ['selesai','dibatalkan']],
            'aktif' => ['Pesanan aktif', 'list-ul', StatusPesanan::nilai(StatusPesanan::aktif())],
            'semua' => ['Semua pesanan', 'collection', StatusPesanan::nilai(StatusPesanan::cases())],
        ];
        $tab = $request->string('tab')->toString();
        if (!isset($groups[$tab])) {
            $tab = 'aktif';
        }
        $counts = Order::selectRaw('status, count(*) as jumlah')->groupBy('status')->toBase()->pluck('jumlah','status');
        $totals = collect($groups)->map(fn ($group) => $counts->only($group[2])->sum());
        $q = (string) $request->string('q')->trim()->limit(100, '');
        $orders = Order::with(['user','items'])->whereIn('status', $groups[$tab][2])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(fn ($sub) => $sub->where('kode','like',"%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name','like',"%{$q}%")));
            })
            ->latest('updated_at')->latest('id')->paginate(12)->withQueryString();

        return view('kasir.index', compact('orders','groups','tab','totals','q'));
    }

    public function cari(Request $request): RedirectResponse
    {
        $kode = strtoupper(trim((string) $request->query('kode')));
        $order = Order::where('kode', $kode)->first();

        return $order
            ? redirect()->route('kasir.show', $order->kode)
            : back()->with('gagal', 'Pesanan '.$kode.' tidak ditemukan.');
    }

    public function bukti(Payment $payment): BinaryFileResponse
    {
        abort_unless($payment->bukti_path && Storage::disk('local')->exists($payment->bukti_path), 404);

        return response()->file(Storage::disk('local')->path($payment->bukti_path));
    }

    public function verifikasi(Request $request, Payment $payment, StokService $stok): RedirectResponse
    {
        $data = $request->validate([
            'aksi' => ['required', 'in:terima,tolak'],
            'catatan' => ['nullable', 'string', 'max:255', 'required_if:aksi,tolak'],
        ], ['catatan.required_if' => 'Tulis alasan penolakan.']);


        DB::transaction(function () use ($data, $payment, $request, $stok) {
            $order = Order::lockForUpdate()->findOrFail($payment->order_id);
            $payment = Payment::lockForUpdate()->findOrFail($payment->id);
            if ($order->status !== StatusPesanan::MenungguVerifikasi || $order->metode_bayar !== 'qris'
                || $payment->status !== Payment::MENUNGGU || $payment->metode !== 'qris') {
                throw ValidationException::withMessages(['aksi'=>'Status pesanan berubah. Muat ulang sebelum memeriksa pembayaran.']);
            }
            $diterima = $data['aksi'] === 'terima';

            if ($diterima && ($payment->jumlah !== $order->total || !$payment->bukti_path || !Storage::disk('local')->exists($payment->bukti_path))) {
                throw ValidationException::withMessages(['aksi'=>'Periksa nominal dan ketersediaan bukti sebelum menerima pembayaran.']);
            }

            $payment->update([
                'status' => $diterima ? Payment::DITERIMA : Payment::DITOLAK,
                'catatan' => $data['catatan'] ?? null,
                'diverifikasi_oleh' => $request->user()->id,
                'diverifikasi_at' => now(),
            ]);


            $order->update(['status' => $diterima ? StatusPesanan::Lunas : StatusPesanan::Ditolak]);

            if ($diterima) {
                $stok->kurangi($order);
            }
        });

        return back()->with('sukses', $data['aksi'] === 'terima' ? 'Pembayaran diterima. Pesanan masuk antrean percetakan.' : 'Bukti bayar ditolak. Pelanggan diminta upload ulang.');
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'user']);
        $payments = Payment::with('verifikator')->where('order_id', $order->id)->latest('id')->get();
        $dibayar = (int) $payments->where('status', Payment::DITERIMA)->sum(fn ($p) => $p->metode === 'refund' ? -$p->jumlah : $p->jumlah);

        return view('kasir.show', [
            'order' => $order,
            'payments' => $payments,
            'pending' => $payments->firstWhere('status', Payment::MENUNGGU),
            'dibayar' => $dibayar,
            'selisih' => $order->totalBerlaku() - $dibayar,
        ]);
    }

    /** Pelanggan bayar di tempat datang dan membayar tunai. */
    public function tunai(Request $request, Order $order, StokService $stok): RedirectResponse
    {
        if ($order->status !== StatusPesanan::MenungguKedatangan) {
            return back()->with('gagal', 'Pesanan ini tidak menunggu pembayaran tunai.');
        }

        DB::transaction(function () use ($request, $order, $stok) {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            if ($order->status !== StatusPesanan::MenungguKedatangan || $order->metode_bayar !== 'tunai') {
                throw ValidationException::withMessages(['tunai'=>'Pembayaran ini tidak lagi menunggu tunai.']);
            }
            $total = $order->totalBerlaku();
            $data = $request->validate(['uang'=>['required','integer','min:'.$total,'max:9999999999']], [
                'uang.min'=>'Uang tunai kurang dari tagihan.', 'uang.required'=>'Masukkan uang yang diterima.',
            ]);
            Payment::create([
                'order_id' => $order->id,
                'metode' => 'tunai',
                'jumlah' => $total,
                'catatan' => 'Tunai Rp '.number_format($data['uang'],0,',','.').' · Kembali Rp '.number_format($data['uang']-$total,0,',','.'),
                'status' => Payment::DITERIMA,
                'diverifikasi_oleh' => $request->user()->id,
                'diverifikasi_at' => now(),
            ]);
            $order->update(['status' => StatusPesanan::Lunas]);
            $stok->kurangi($order);
        });

        return back()->with('sukses', 'Pembayaran tunai diterima. Pesanan masuk antrean (prioritas: pelanggan menunggu).');
    }

    /** Menyerahkan pesanan yang sudah siap. Selisih harga dokumen fisik dicatat sebagai pembayaran tunai. */
    public function serahkan(Request $request, Order $order): RedirectResponse
    {
        if ($order->status !== StatusPesanan::SiapDiambil) {
            return back()->with('gagal', 'Pesanan belum siap diambil.');
        }

        DB::transaction(function () use ($request, $order) {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            if ($order->status !== StatusPesanan::SiapDiambil) {
                throw ValidationException::withMessages(['order'=>'Pesanan tidak lagi menunggu pengambilan.']);
            }
            $dibayar = (int) Payment::where('order_id', $order->id)->where('status', Payment::DITERIMA)->sum('jumlah');
            $selisih = $order->totalBerlaku() - $dibayar;

            if ($selisih !== 0) {
                Payment::create([
                    'order_id' => $order->id,
                    'metode' => $selisih > 0 ? 'tunai' : 'refund',
                    'jumlah' => abs($selisih),
                    'status' => Payment::DITERIMA,
                    'catatan' => $selisih > 0 ? 'Pelunasan selisih harga saat pengambilan' : 'Pengembalian selisih harga saat pengambilan',
                    'diverifikasi_oleh' => $request->user()->id,
                    'diverifikasi_at' => now(),
                ]);
            }

            $order->update(['status' => StatusPesanan::Selesai]);
        });

        return redirect()->route('kasir.struk', $order->kode);
    }

    public function struk(Order $order): View
    {
        $order->load(['items', 'user']);

        abort_unless(in_array($order->status, [StatusPesanan::Lunas, StatusPesanan::Diproses, StatusPesanan::SiapDiambil, StatusPesanan::Selesai], true), 403);
        return view('kasir.struk', [
            'order' => $order,
            'payments' => Payment::with('verifikator')->where('order_id', $order->id)->where('status', Payment::DITERIMA)->oldest('id')->get(),
        ]);
    }
}
