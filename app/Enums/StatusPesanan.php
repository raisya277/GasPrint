<?php
// GasPrint | Bagian Raisya


namespace App\Enums;

/**
 * SATU-SATUNYA tempat nama status pesanan.
 * Jangan menulis status sebagai teks biasa ('lunas'); selalu pakai StatusPesanan::Lunas.
 * Di query database pakai ->value, contoh: where('status', StatusPesanan::Lunas->value)
 *
 * Alur QRIS          : menunggu_pembayaran -> menunggu_verifikasi -> lunas -> diproses -> siap_diambil -> selesai
 *                      (bukti tidak valid -> ditolak -> upload ulang -> menunggu_verifikasi)
 * Alur bayar di tempat: menunggu_kedatangan -> lunas (bayar di kasir) -> diproses -> siap_diambil -> selesai
 * Pembatalan          : hanya sebelum lunas -> dibatalkan
 */
enum StatusPesanan: string
{
    case MenungguPembayaran = 'menunggu_pembayaran';
    case MenungguVerifikasi = 'menunggu_verifikasi';
    case Ditolak = 'ditolak';
    case MenungguKedatangan = 'menunggu_kedatangan';
    case Lunas = 'lunas';
    case Diproses = 'diproses';
    case SiapDiambil = 'siap_diambil';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';

    /** Teks yang tampil ke pengguna. */
    public function label(): string
    {
        return match ($this) {
            self::MenungguPembayaran => 'Menunggu Pembayaran',
            self::MenungguVerifikasi => 'Menunggu Verifikasi',
            self::Ditolak => 'Bukti Bayar Ditolak',
            self::MenungguKedatangan => 'Menunggu Kedatangan',
            self::Lunas => 'Lunas',
            self::Diproses => 'Diproses',
            self::SiapDiambil => 'Siap Diambil',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    /** Warna badge Bootstrap. */
    public function warna(): string
    {
        return match ($this) {
            self::MenungguPembayaran => 'warning',
            self::MenungguVerifikasi => 'info',
            self::Ditolak, self::Dibatalkan => 'danger',
            self::MenungguKedatangan => 'secondary',
            self::Lunas, self::Diproses => 'primary',
            self::SiapDiambil => 'success',
            self::Selesai => 'dark',
        };
    }

    /** Status yang dihitung sebagai pesanan aktif (untuk batas 3 pesanan aktif). */
    public static function aktif(): array
    {
        return array_values(array_filter(
            self::cases(),
            fn (self $s) => ! in_array($s, [self::Selesai, self::Dibatalkan], true)
        ));
    }

    /** Status yang masih boleh dibatalkan (sebelum lunas). */
    public static function bisaDibatalkan(): array
    {
        return [
            self::MenungguPembayaran,
            self::MenungguVerifikasi,
            self::Ditolak,
            self::MenungguKedatangan,
        ];
    }

    /** Ubah daftar enum menjadi daftar teks untuk whereIn(). */
    public static function nilai(array $daftar): array
    {
        return array_map(fn (self $s) => $s->value, $daftar);
    }
}
