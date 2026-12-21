<?php
// GasPrint | Bagian Adnan


namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;

/** Mengurangi stok ATK saat pesanan lunas. Pemilik: Adnan. */
class StokService
{
    public function kurangi(Order $order): void
    {
        // order_items milik Naila: hanya DIBACA.
        $itemAtk = DB::table('order_items')
            ->where('order_id', $order->id)
            ->where('tipe', 'atk')
            ->whereNotNull('product_id')
            ->get(['product_id', 'jumlah']);

        foreach ($itemAtk as $item) {
            $jumlah = (int) $item->jumlah;
            $updated = DB::table('products')->where('id', $item->product_id)
                ->where('stok','>=',$jumlah)->decrement('stok', $jumlah, ['updated_at'=>now()]);
            if (!$updated) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'stok'=>'Stok ATK tidak mencukupi. Periksa stok sebelum menerima pembayaran.',
                ]);
            }
        }
    }
}
