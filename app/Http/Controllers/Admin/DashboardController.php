<?php
// GasPrint | Bagian Raisya

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Service,ServicePrice,Product,User};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|\Illuminate\Http\JsonResponse
    {
        $sales = DB::table('payments as p')
            ->join('orders as o','o.id','=','p.order_id')
            ->leftJoin('users as u','o.user_id','=','u.id')
            ->where('p.status','diterima')->whereNotNull('p.diverifikasi_at')
            ->orderByDesc('p.diverifikasi_at')
            ->get(['o.kode','u.name','p.metode','p.jumlah','p.diverifikasi_at'])
            ->map(fn($p)=>[
                'kode'=>$p->kode, 'name'=>$p->name ?? 'Pelanggan',
                'metode'=>$p->metode, 'jumlah'=>(int)$p->jumlah * ($p->metode==='refund'?-1:1),
                'time'=>Carbon::parse($p->diverifikasi_at)->timezone('Asia/Jakarta')->format('Y-m-d H:i')
            ]);
        $data = [
            'me'=>auth()->id(), 'today'=>now('Asia/Jakarta')->toDateString(),
            'users'=>User::orderBy('name')->get(['id','name','email','phone','role']),
            'kategori'=>Service::all(), 'layanan'=>ServicePrice::orderBy('jenis')->get(),
            'produk'=>Product::orderBy('nama')->get(), 'sales'=>$sales,
        ];
        if (request()->expectsJson()) {
            return response()->json($data)->header('Cache-Control','no-store');
        }
        return view('admin.dashboard',compact('data'));
    }
}
