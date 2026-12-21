<?php
// GasPrint | Bagian Raisya


namespace App\Observers;

use App\Enums\StatusPesanan;
use App\Models\User;
use App\Notifications\StatusPesananBerubah;
use Illuminate\Database\Eloquent\Model;

/**
 * Mengirim notifikasi web setiap kolom status pada model Order berubah.
 * Naila & 3 tidak perlu menambah kode: cukup ubah status lewat Eloquent,
 * misalnya $order->update(['status' => StatusPesanan::Lunas]).
 * Catatan: update massal (Order::where(...)->update(...)) TIDAK memicu observer.
 */
class OrderObserver
{
    public function updated(Model $order): void
    {
        if (! $order->wasChanged('status')) {
            return;
        }

        $status = $order->status instanceof StatusPesanan
            ? $order->status
            : StatusPesanan::tryFrom((string) $order->status);

        $user = User::find($order->user_id);

        if ($status && $user && $order->kode) {
            $user->notify(new StatusPesananBerubah($order->kode, $status));
        }
    }
}
