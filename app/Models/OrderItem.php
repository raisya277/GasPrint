<?php
// GasPrint | Bagian Naila


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'tipe', 'service_price_id', 'product_id', 'deskripsi',
        'jumlah_halaman', 'jumlah', 'dua_sisi', 'warna_cover', 'harga_satuan', 'subtotal',
    ];

    protected function casts(): array
    {
        return ['dua_sisi' => 'boolean'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function servicePrice(): BelongsTo
    {
        return $this->belongsTo(ServicePrice::class);
    }

    public function ikon(): string
    {
        return match ($this->tipe) {
            'print' => 'bi-printer',
            'jilid' => 'bi-journal-bookmark',
            default => 'bi-pencil',
        };
    }
}
