<?php

namespace App\Http\Controllers\Percetakan;

use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderFile;
use App\Models\Payment;
use App\Services\KedaluwarsaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Antrean & pengerjaan pesanan oleh staf percetakan. Pemilik: Anggota 3. */
class PercetakanController extends Controller
{
    private const TAB = [
        'baru' => StatusPesanan::Lunas,
        'diproses' => StatusPesanan::Diproses,
        'siap' => StatusPesanan::SiapDiambil,
    ];

    public function index(Request $request, KedaluwarsaService $kedaluwarsa): View
    {
        $kedaluwarsa->jalankan();

        $tab = array_key_exists($request->query('tab'), self::TAB) ? $request->query('tab') : 'baru';
        $metode = in_array($request->query('metode'), ['qris', 'tunai'], true) ? $request->query('metode') : null;
        $layanan = in_array($request->query('layanan'), ['print', 'jilid', 'atk'], true) ? $request->query('layanan') : null;

        $orders = Order::with('items')
            ->where('status', self::TAB[$tab]->value)
            ->when($metode, fn ($q) => $q->where('metode_bayar', $metode))
            ->when($layanan, fn ($q) => $q->whereHas('items', fn ($i) => $i->where('tipe', $layanan)))
            // Bayar di tempat didahulukan karena pelanggannya sedang menunggu di toko.
            ->orderByRaw("CASE WHEN metode_bayar = 'tunai' THEN 0 ELSE 1 END")
            ->oldest('updated_at')
            ->get();

        $hitung = collect(self::TAB)->map(fn ($s) => Order::where('status', $s->value)->count());

        return view('percetakan.index', compact('orders', 'tab', 'metode', 'layanan', 'hitung'));
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'files', 'user']);

        return view('percetakan.show', [
            'order' => $order,
            'payments' => Payment::where('order_id', $order->id)->latest()->get(),
        ]);
    }

    /** File disimpan Anggota 2 di storage/app/private/pesanan/{kode}. Di sini hanya dibaca. */
    public function unduh(OrderFile $file): StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($file->path), 404, 'File tidak ditemukan.');

        return Storage::disk('local')->download($file->path, $file->nama_asli);
    }

    public function status(Request $request, Order $order): RedirectResponse
    {
        $request->validate(['status' => ['required', 'in:diproses,siap_diambil']]);
        $tujuan = StatusPesanan::from($request->status);

        $boleh = ($order->status === StatusPesanan::Lunas && $tujuan === StatusPesanan::Diproses)
            || ($order->status === StatusPesanan::Diproses && $tujuan === StatusPesanan::SiapDiambil);

        if (! $boleh) {
            return back()->with('gagal', 'Perubahan status tidak valid dari "'.$order->status->label().'".');
        }

        $order->update(['status' => $tujuan]);

        return back()->with('sukses', 'Status '.$order->kode.' menjadi '.$tujuan->label().'.');
    }

    /** Mengisi harga akhir secara manual (dokumen fisik / jumlah halaman berbeda). */
    public function harga(Request $request, Order $order): RedirectResponse
    {
        if (in_array($order->status, [StatusPesanan::Selesai, StatusPesanan::Dibatalkan], true)) {
            return back()->with('gagal', 'Pesanan ini sudah ditutup.');
        }

        $data = $request->validate([
            'total_akhir' => ['required', 'integer', 'min:0', 'max:100000000'],
            'alasan' => ['nullable', 'string', 'max:200'],
        ]);

        $order->update([
            'total_akhir' => $data['total_akhir'],
            'perlu_cek_harga' => false,
            'catatan' => trim(($order->catatan ? $order->catatan."\n" : '').'Harga akhir oleh staf: Rp '.number_format($data['total_akhir'], 0, ',', '.').(! empty($data['alasan']) ? ' ('.$data['alasan'].')' : '')),
        ]);

        return back()->with('sukses', 'Harga akhir disimpan. Selisihnya diselesaikan di kasir saat pengambilan.');
    }
}
