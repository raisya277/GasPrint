<?php
// GasPrint | Bagian Adnan


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['nama', 'deskripsi', 'harga', 'stok', 'foto', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'harga' => 'integer', 'stok' => 'integer'];
    }
}
