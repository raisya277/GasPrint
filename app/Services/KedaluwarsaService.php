<?php
// GasPrint | Bagian Adnan


namespace App\Services;

use App\Enums\StatusPesanan;
use App\Models\Order;

/**
 * Membatalkan pesanan yang melewati batas waktu. Pemilik: Adnan.
 * Hosting InfinityFree tidak bisa menjalankan scheduler/artisan,
 * jadi fungsi ini dipanggil setiap halaman kasir, percetakan, dan pembayaran dibuka.
 */
class KedaluwarsaService
{
    /** Batas waktu upload bukti QRIS (jam). Ubah sesuai kesepakatan kelompok. */
    public const BATAS_JAM_QRIS = 24;

    /** Batas pesanan bayar di tempat yang tidak didatangi (hari). */
    public const BATAS_HARI_TUNAI = 3;

    public function jalankan(): int
    {
        $jumlah = 0;

        // Belum bayar / bukti ditolak dan tidak upload ulang dalam 24 jam.
        $belumBayar = Order::whereIn('status', [StatusPesanan::MenungguPembayaran->value, StatusPesanan::Ditolak->value])
            ->where('updated_at', '<', now()->subHours(self::BATAS_JAM_QRIS))
            ->get();

        // Bayar di tempat tapi tidak datang dalam 3 hari.
        $tidakDatang = Order::where('status', StatusPesanan::MenungguKedatangan->value)
            ->where('updated_at', '<', now()->subDays(self::BATAS_HARI_TUNAI))
            ->get();

        foreach ($belumBayar->merge($tidakDatang) as $order) {
            // Per model (bukan update massal) supaya notifikasi otomatis dari observer Raisya terkirim.
            $order->update([
                'status' => StatusPesanan::Dibatalkan,
                'catatan' => trim(($order->catatan ? $order->catatan."\n" : '').'Dibatalkan otomatis: melewati batas waktu.'),
            ]);
            $jumlah++;
        }

        return $jumlah;
    }
}
