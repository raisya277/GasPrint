<?php
// GasPrint | Bagian Naila


namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServicePrice extends Model
{
    protected $fillable = ['service_id', 'jenis', 'warna', 'harga', 'satuan', 'is_active'];

    public const WARNA = ['bw' => 'Hitam-putih', 'color' => 'Berwarna'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'harga' => 'integer'];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /** Harga aktif untuk layanan tertentu: ServicePrice::untuk('print')->get() */
    public function scopeUntuk(Builder $query, string $slug): Builder
    {
        return $query->where('is_active', true)
            ->whereHas('service', fn ($q) => $q->where('slug', $slug)->where('is_active', true))
            ->orderBy('jenis')->orderBy('warna');
    }

    /** Contoh: "A4 · Hitam-putih" atau "Spiral". */
    public function label(): string
    {
        return $this->warna ? $this->jenis.' · '.(self::WARNA[$this->warna] ?? $this->warna) : $this->jenis;
    }

    public function isHardcover(): bool
    {
        return str_contains(strtolower($this->jenis), 'hardcover');
    }
}
