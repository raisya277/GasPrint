<?php
// GasPrint | Bagian Naila


namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Lacak pesanan dengan kode, tanpa login. Pemilik: Naila. */
class LacakController extends Controller
{
    public function index(Request $request): View
    {
        $kode = strtoupper(trim((string) $request->query('kode', '')));
        $recent = $request->user()?->isCustomer()
            ? Order::where('user_id',$request->user()->id)->latest('id')->limit(3)->pluck('kode')
            : collect();
        if ($kode === '' && $recent->isNotEmpty()) {
            $kode = $recent->first();
        }
        $order = null;

        if ($kode !== '') {
            // Hanya data yang aman ditampilkan publik (tanpa nama/email pelanggan).
            $order = Order::with('items:id,order_id,tipe,deskripsi')->where('kode', $kode)->first();
        }

        return view('public.lacak', compact('kode','order','recent'));
    }
}
