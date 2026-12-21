<?php
// GasPrint | Bagian Adnan


namespace App\Http\Controllers;

use App\Enums\StatusPesanan;
use App\Models\Order;
use App\Models\Payment;
use App\Services\KedaluwarsaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Halaman pembayaran pelanggan. Pemilik: Adnan.
 * Pelanggan sampai di sini setelah konfirmasi pesanan (redirect dari Naila).
 */
class PembayaranController extends Controller
{
    public function show(Request $request, Order $order, KedaluwarsaService $kedaluwarsa): View
    {
        $this->pastikanPemilik($request, $order);

        $kedaluwarsa->jalankan();
        $order->refresh()->load('items');

        return view('pembayaran.show', [
            'order' => $order,
            'wajibQris' => $this->wajibQris($order),
            'payments' => Payment::where('order_id', $order->id)->latest()->get(),
            'adaQris' => file_exists(public_path('images/qris.png')),
            'batasJam' => KedaluwarsaService::BATAS_JAM_QRIS,
            'batasHari' => KedaluwarsaService::BATAS_HARI_TUNAI,
        ]);
    }

    /** Memilih / mengganti metode bayar. */
    public function metode(Request $request, Order $order): RedirectResponse
    {
        $this->pastikanPemilik($request, $order);

        if (! in_array($order->status, [StatusPesanan::MenungguPembayaran, StatusPesanan::MenungguKedatangan], true)) {
            return back()->with('gagal', 'Metode bayar tidak bisa diubah pada status ini.');
        }

        $data = $request->validate(['metode' => ['required', 'in:qris,tunai']]);

        if ($data['metode'] === 'tunai' && $this->wajibQris($order)) {
            return back()->with('gagal', 'Pesanan berisi jilid hardcover wajib dibayar dengan QRIS.');
        }

        DB::transaction(function () use ($order, $data) {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            if (!in_array($order->status, [StatusPesanan::MenungguPembayaran, StatusPesanan::MenungguKedatangan], true)) {
                throw \Illuminate\Validation\ValidationException::withMessages(['metode'=>'Status pembayaran sudah berubah.']);
            }
            $order->update([
            'metode_bayar' => $data['metode'],
            'status' => $data['metode'] === 'tunai' ? StatusPesanan::MenungguKedatangan : StatusPesanan::MenungguPembayaran,
            ]);
        });

        return back()->with('sukses', $data['metode'] === 'tunai'
            ? 'Pesanan akan dikerjakan saat kamu datang dan membayar di kasir.'
            : (file_exists(public_path('images/qris.png')) ? 'Silakan scan QRIS lalu upload bukti pembayaran.' : 'Simulasi QRIS. Gunakan gambar contoh saja.'));
    }

    /** Upload bukti pembayaran QRIS. */
    public function bukti(Request $request, Order $order): RedirectResponse
    {
        $this->pastikanPemilik($request, $order);

        if ($order->metode_bayar !== 'qris' || ! in_array($order->status, [StatusPesanan::MenungguPembayaran, StatusPesanan::Ditolak], true)) {
            return back()->with('gagal', 'Bukti bayar tidak bisa diupload pada status ini.');
        }

        $request->validate([
            'bukti' => ['required', 'image', 'max:5120'],
        ], [
            'bukti.image' => 'Bukti bayar harus berupa gambar (screenshot).',
            'bukti.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);

        DB::transaction(function () use ($request, $order) {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            if ($order->metode_bayar !== 'qris' || !in_array($order->status, [StatusPesanan::MenungguPembayaran, StatusPesanan::Ditolak], true)) {
                throw \Illuminate\Validation\ValidationException::withMessages(['bukti'=>'Status pembayaran sudah berubah.']);
            }
            Payment::create([
                'order_id' => $order->id,
                'metode' => 'qris',
                'jumlah' => $order->total,
                'bukti_path' => $request->file('bukti')->store('bukti/'.$order->kode, 'local'),
                'status' => Payment::MENUNGGU,
            ]);
            $order->update(['status' => StatusPesanan::MenungguVerifikasi]);
        });

        return back()->with('sukses', 'Bukti bayar terkirim. Kasir akan mengeceknya.');
    }

    private function pastikanPemilik(Request $request, Order $order): void
    {
        abort_unless($order->user_id === $request->user()->id, 403);
    }

    /** Pesanan berisi jilid hardcover wajib QRIS. Membaca tabel milik Naila tanpa mengubahnya. */
    private function wajibQris(Order $order): bool
    {
        return DB::table('order_items')
            ->join('service_prices', 'service_prices.id', '=', 'order_items.service_price_id')
            ->where('order_items.order_id', $order->id)
            ->where('order_items.tipe', 'jilid')
            ->whereRaw('LOWER(service_prices.jenis) LIKE ?', ['%hardcover%'])
            ->exists();
    }
}
