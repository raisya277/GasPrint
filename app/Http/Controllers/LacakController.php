<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Lacak pesanan dengan kode, tanpa login. Pemilik: Anggota 2. */
class LacakController extends Controller
{
    public function index(Request $request): View
    {
        $kode = strtoupper(trim((string) $request->query('kode', '')));
        $order = null;

        if ($kode !== '') {
            // Hanya data yang aman ditampilkan publik (tanpa nama/email pelanggan).
            $order = Order::with('items:id,order_id,tipe,deskripsi')->where('kode', $kode)->first();
        }

        return view('public.lacak', ['kode' => $kode, 'order' => $order]);
    }
}
