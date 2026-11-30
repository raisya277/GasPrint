<?php

namespace App\Http\Controllers\Customer;

use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Dashboard, riwayat, dan notifikasi customer. Pemilik: Anggota 2. */
class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('customer.dashboard', [
            'aktif' => Order::where('user_id', $user->id)->aktif()->withCount('items')->latest()->get(),
            // Notifikasi dikirim otomatis oleh sistem buatan Deta (OrderObserver). Di sini hanya ditampilkan.
            'notifikasi' => $user->unreadNotifications()->latest()->take(8)->get(),
            'jumlahSelesai' => Order::where('user_id', $user->id)->where('status', StatusPesanan::Selesai->value)->count(),
            'maksAktif' => PesananController::MAKS_AKTIF,
        ]);
    }

    public function riwayat(Request $request): View
    {
        return view('customer.riwayat', [
            'orders' => Order::where('user_id', $request->user()->id)->withCount('items')->latest()->paginate(10),
        ]);
    }

    public function bacaNotifikasi(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back();
    }
}
