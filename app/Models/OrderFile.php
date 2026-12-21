<?php
// GasPrint | Bagian Naila


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderFile extends Model
{
    protected $fillable = ['order_id', 'nama_asli', 'path', 'ukuran', 'mime'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function ukuranTerbaca(): string
    {
        $kb = $this->ukuran / 1024;

        return $kb > 1024 ? number_format($kb / 1024, 1, ',', '.').' MB' : number_format($kb, 0, ',', '.').' KB';
    }
}
