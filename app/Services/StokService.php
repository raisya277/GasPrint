<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;

/** Mengurangi stok ATK saat pesanan lunas. Pemilik: Anggota 3. */
class StokService
{
    public function kurangi(Order $order): void
    {
        // order_items milik Anggota 2: hanya DIBACA.
        $itemAtk = DB::table('order_items')
            ->where('order_id', $order->id)
            ->where('tipe', 'atk')
            ->whereNotNull('product_id')
            ->get(['product_id', 'jumlah']);

        foreach ($itemAtk as $item) {
            $jumlah = (int) $item->jumlah;
            // Stok tidak boleh minus.
            DB::table('products')->where('id', $item->product_id)->update([
                'stok' => DB::raw('CASE WHEN stok >= '.$jumlah.' THEN stok - '.$jumlah.' ELSE 0 END'),
                'updated_at' => now(),
            ]);
        }
    }
}
