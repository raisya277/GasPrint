<?php
// GasPrint | Bagian Adnan


namespace App\Http\Controllers\Percetakan;

use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PercetakanController extends Controller
{
    private const TAB = [
        'baru' => StatusPesanan::Lunas,
        'diproses' => StatusPesanan::Diproses,
        'siap' => StatusPesanan::SiapDiambil,
        'riwayat' => StatusPesanan::Selesai,
    ];

    public function index(Request $request): View
    {
        $tab = (string) $request->string('tab');
        if (!isset(self::TAB[$tab])) $tab = 'baru';
        $metode = $request->query('metode');
        $layanan = $request->query('layanan');
        $q = (string) $request->string('q')->trim()->limit(100, '');
        $orders = Order::with(['items','files','user:id,name'])
            ->where('status', self::TAB[$tab]->value)
            ->when(in_array($metode,['tunai','qris'],true), fn ($b) => $b->where('metode_bayar',$metode))
            ->when(in_array($layanan,['print','jilid','atk'],true), fn ($b) => $b->whereHas('items',fn ($i) => $i->where('tipe',$layanan)))
            ->when($q !== '', fn ($b) => $b->where(fn ($s) => $s->where('kode','like',"%{$q}%")
                ->orWhereHas('user', fn ($u) => $u->where('name','like',"%{$q}%"))))
            ->when($tab === 'baru', fn ($b) => $b->orderByRaw("CASE WHEN metode_bayar = 'tunai' THEN 0 ELSE 1 END"))
            ->orderBy('updated_at', $tab === 'riwayat' ? 'desc' : 'asc')
            ->orderBy('id')->paginate(15)->withQueryString();
        $counts = Order::selectRaw('status, count(*) as jumlah')->groupBy('status')->toBase()->pluck('jumlah','status');
        $hitung = collect(self::TAB)->map(fn ($s) => $counts->get($s->value,0));

        return view('percetakan.index', compact('orders', 'tab', 'metode', 'layanan', 'hitung','q'));
    }

    public function show(Order $order): View
    {
        $tab = array_search($order->status, self::TAB, true);
        abort_if($tab === false, 404);
        $order->load(['items','files','user']);
        return view('percetakan.show', compact('order','tab'));
    }

    public function unduh(OrderFile $file): StreamedResponse
    {
        abort_unless(in_array($file->order?->status, [StatusPesanan::Lunas, StatusPesanan::Diproses, StatusPesanan::SiapDiambil], true), 403);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($file->path), 404, 'File tidak ditemukan.');
        return $disk->download($file->path, basename($file->nama_asli));
    }

    public function status(Request $request, Order $order): RedirectResponse
    {
        $request->validate(['status'=>['required','in:diproses,siap_diambil']]);
        $tujuan = StatusPesanan::from($request->status);
        return DB::transaction(function () use ($order,$tujuan) {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            $awal = $tujuan === StatusPesanan::Diproses ? StatusPesanan::Lunas : StatusPesanan::Diproses;
            if ($order->status !== $awal) {
                return back()->with('gagal','Status sudah berubah. Periksa kembali pesanan ini.');
            }
            if ($tujuan === StatusPesanan::SiapDiambil && $order->perlu_cek_harga) {
                return back()->with('gagal','Periksa dan simpan harga akhir dokumen fisik terlebih dahulu.');
            }
            $order->update(['status'=>$tujuan]);
            return back()->with('sukses', $tujuan === StatusPesanan::Diproses
                ? "Pesanan {$order->kode} sedang dikerjakan."
                : "Pesanan {$order->kode} siap diambil. Notifikasi sudah masuk ke akun pelanggan.");
        });
    }

    public function harga(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'total_akhir'=>['required','integer','min:0','max:100000000'],
            'alasan'=>['nullable','string','max:200'],
        ]);
        return DB::transaction(function () use ($order,$data) {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            if (!in_array($order->status,[StatusPesanan::Lunas, StatusPesanan::Diproses],true)) {
                return back()->with('gagal','Harga hanya bisa diubah selama pengerjaan.');
            }
            $note = 'Harga akhir oleh staf: Rp '.number_format($data['total_akhir'],0,',','.');
            if (!empty($data['alasan'])) $note .= ' ('.$data['alasan'].')';
            $order->update(['total_akhir'=>$data['total_akhir'],'perlu_cek_harga'=>false,
                'catatan'=>trim($order->catatan."\n".$note)]);
            return back()->with('sukses','Harga akhir disimpan. Selisih pembayaran diselesaikan di kasir.');
        });
    }
}
