<?php
// GasPrint | Bagian Raisya


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

/** Laporan penjualan (milik Raisya). Hanya membaca data pembayaran yang sudah diterima. */
class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $dari = $request->filled('dari') ? Carbon::parse($request->dari)->startOfDay() : now()->startOfMonth();
        $sampai = $request->filled('sampai') ? Carbon::parse($request->sampai)->endOfDay() : now()->endOfDay();

        $baris = collect();
        $perHari = collect();

        if (Schema::hasTable('payments') && Schema::hasTable('orders')) {
            $baris = DB::table('payments')
                ->join('orders', 'orders.id', '=', 'payments.order_id')
                ->leftJoin('users', 'users.id', '=', 'orders.user_id')
                ->where('payments.status', 'diterima')
                ->whereBetween('payments.diverifikasi_at', [$dari, $sampai])
                ->orderBy('payments.diverifikasi_at')
                ->select('payments.diverifikasi_at', 'payments.metode', DB::raw("CASE WHEN payments.metode='refund' THEN -payments.jumlah ELSE payments.jumlah END AS jumlah"), 'orders.kode', 'users.name as pelanggan')
                ->get();

            $perHari = $baris->groupBy(fn ($b) => Carbon::parse($b->diverifikasi_at)->toDateString())
                ->map(fn ($g) => $g->sum('jumlah'));
        }

        return view('admin.laporan.index', [
            'baris' => $baris,
            'perHari' => $perHari,
            'dari' => $dari,
            'sampai' => $sampai,
            'total' => $baris->sum('jumlah'),
            'totalQris' => $baris->where('metode', 'qris')->sum('jumlah'),
            'totalTunai' => $baris->whereIn('metode', ['tunai','refund'])->sum('jumlah'),
        ]);
    }
}
