<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

/**
 * Dashboard admin (milik Deta).
 * Hanya MEMBACA tabel orders (Anggota 2) dan payments (Anggota 3).
 * Memakai Schema::hasTable supaya halaman tetap jalan walau tabel mereka belum di-merge.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $adaOrders = Schema::hasTable('orders');
        $adaPayments = Schema::hasTable('payments');

        $omzetHariIni = $adaPayments
            ? (int) DB::table('payments')->where('status', 'diterima')->whereDate('diverifikasi_at', today())->sum('jumlah')
            : 0;

        $omzetBulanIni = $adaPayments
            ? (int) DB::table('payments')->where('status', 'diterima')
                ->whereBetween('diverifikasi_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('jumlah')
            : 0;

        $pesananHariIni = $adaOrders ? DB::table('orders')->whereDate('created_at', today())->count() : 0;

        $menungguVerifikasi = $adaPayments ? DB::table('payments')->where('status', 'menunggu')->count() : 0;

        $perStatus = $adaOrders
            ? DB::table('orders')->select('status', DB::raw('COUNT(*) as jumlah'))->groupBy('status')->pluck('jumlah', 'status')
            : collect();

        $terbaru = $adaOrders
            ? DB::table('orders')
                ->leftJoin('users', 'users.id', '=', 'orders.user_id')
                ->select('orders.kode', 'orders.status', 'orders.total', 'orders.metode_bayar', 'orders.created_at', 'users.name as pelanggan')
                ->orderByDesc('orders.id')->limit(8)->get()
            : collect();

        return view('admin.dashboard', [
            'omzetHariIni' => $omzetHariIni,
            'omzetBulanIni' => $omzetBulanIni,
            'pesananHariIni' => $pesananHariIni,
            'menungguVerifikasi' => $menungguVerifikasi,
            'perStatus' => $perStatus,
            'terbaru' => $terbaru,
            'jumlahCustomer' => User::where('role', 'customer')->count(),
            'statusList' => StatusPesanan::cases(),
        ]);
    }
}
