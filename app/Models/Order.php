<?php
// GasPrint | Bagian Naila


namespace App\Models;

use App\Enums\StatusPesanan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Pesanan. Pemilik: Naila.
 * Adnan boleh MEMAKAI model ini (membaca & mengubah status lewat ->update()),
 * tapi tidak mengedit file ini. Relasi ke Payment ditulis di model Payment milik Adnan.
 */
class Order extends Model
{
    protected $fillable = [
        'kode', 'user_id', 'status', 'metode_bayar', 'total', 'total_akhir',
        'dokumen_fisik', 'perlu_cek_harga', 'catatan',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusPesanan::class,
            'user_id' => 'integer',
            'total' => 'integer',
            'total_akhir' => 'integer',
            'dokumen_fisik' => 'boolean',
            'perlu_cek_harga' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(OrderFile::class);
    }

    /** Pesanan yang belum selesai/dibatalkan. */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->whereIn('status', StatusPesanan::nilai(StatusPesanan::aktif()));
    }

    public static function buatKode(int $id): string
    {
        return 'GP-'.str_pad((string) $id, 4, '0', STR_PAD_LEFT);
    }

    public function bisaDibatalkan(): bool
    {
        return in_array($this->status, StatusPesanan::bisaDibatalkan(), true);
    }

    /** Total yang berlaku: total akhir dari staf bila ada, kalau tidak total awal. */
    public function totalBerlaku(): int
    {
        return $this->total_akhir ?? $this->total;
    }
}
