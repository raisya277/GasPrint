<?php
// GasPrint | Bagian Naila


namespace App\Services;

use App\Models\ServicePrice;

/**
 * Satu-satunya tempat rumus harga. Pemilik: Naila.
 * Rumus yang sama juga ditulis di JavaScript form pesanan untuk tampilan langsung,
 * tapi angka yang disimpan SELALU dihitung ulang di sini.
 */
class HargaService
{
    /** Print: harga per halaman × jumlah halaman × salinan. Dua sisi tidak mengubah harga per halaman. */
    public function print(ServicePrice $harga, int $halaman, int $salinan): int
    {
        return $harga->harga * max(1, $halaman) * max(1, $salinan);
    }

    /** Jilid: harga per buku × jumlah buku. */
    public function jilid(ServicePrice $harga, int $jumlah): int
    {
        return $harga->harga * max(1, $jumlah);
    }

    /** ATK: harga produk × jumlah. */
    public function atk(int $hargaProduk, int $jumlah): int
    {
        return $hargaProduk * max(1, $jumlah);
    }

    public static function rupiah(int $nominal): string
    {
        return 'Rp '.number_format($nominal, 0, ',', '.');
    }
}
