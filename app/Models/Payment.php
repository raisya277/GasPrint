<?php
// GasPrint | Bagian Adnan


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pembayaran. Pemilik: Adnan.
 * Relasi ke Order ditulis DI SINI (bukan di model Order milik Naila).
 */
class Payment extends Model
{
    public const MENUNGGU = 'menunggu';
    public const DITERIMA = 'diterima';
    public const DITOLAK = 'ditolak';

    protected $fillable = [
        'order_id', 'metode', 'jumlah', 'bukti_path', 'status', 'catatan', 'diverifikasi_oleh', 'diverifikasi_at',
    ];

    protected function casts(): array
    {
        return ['jumlah' => 'integer', 'diverifikasi_at' => 'datetime'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function warnaStatus(): string
    {
        return match ($this->status) {
            self::DITERIMA => 'success',
            self::DITOLAK => 'danger',
            default => 'warning',
        };
    }
}
