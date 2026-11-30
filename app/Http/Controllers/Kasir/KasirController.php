<?php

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
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Halaman kasir: verifikasi QRIS, terima tunai, serahkan pesanan, struk. Pemilik: Anggota 3. */
class KasirController extends Controller
{
    public function index(KedaluwarsaService $kedaluwarsa): View
    {
        $kedaluwarsa->jalankan();

        return view('kasir.index', [
            'menungguVerifikasi' => Payment::with('order.user')->whereHas('order')->where('status', Payment::MENUNGGU)->oldest()->get(),
            'menungguKedatangan' => Order::with('user')->where('status', StatusPesanan::MenungguKedatangan->value)->oldest()->get(),
            'siapDiambil' => Order::with('user')->where('status', StatusPesanan::SiapDiambil->value)->oldest('updated_at')->get(),
        ]);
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

        if ($payment->status !== Payment::MENUNGGU) {
            return back()->with('gagal', 'Pembayaran ini sudah diproses.');
        }

        DB::transaction(function () use ($data, $payment, $request, $stok) {
            $diterima = $data['aksi'] === 'terima';

            $payment->update([
                'status' => $diterima ? Payment::DITERIMA : Payment::DITOLAK,
                'catatan' => $data['catatan'] ?? null,
                'diverifikasi_oleh' => $request->user()->id,
                'diverifikasi_at' => now(),
            ]);

            $order = $payment->order;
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
        $payments = Payment::where('order_id', $order->id)->latest()->get();
        $dibayar = (int) $payments->where('status', Payment::DITERIMA)->sum('jumlah');

        return view('kasir.show', [
            'order' => $order,
            'payments' => $payments,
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
            Payment::create([
                'order_id' => $order->id,
                'metode' => 'tunai',
                'jumlah' => $order->total,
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
            $dibayar = (int) Payment::where('order_id', $order->id)->where('status', Payment::DITERIMA)->sum('jumlah');
            $selisih = $order->totalBerlaku() - $dibayar;

            if ($selisih > 0) {
                Payment::create([
                    'order_id' => $order->id,
                    'metode' => 'tunai',
                    'jumlah' => $selisih,
                    'status' => Payment::DITERIMA,
                    'catatan' => 'Pelunasan selisih harga saat pengambilan',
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

        return view('kasir.struk', [
            'order' => $order,
            'payments' => Payment::where('order_id', $order->id)->where('status', Payment::DITERIMA)->oldest()->get(),
        ]);
    }
}
