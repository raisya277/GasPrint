<?php

namespace App\Http\Controllers;

use App\Models\ServicePrice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

/** Halaman publik tanpa login. Pemilik: Anggota 2. */
class PublicController extends Controller
{
    public function home(): View
    {
        $print = ServicePrice::untuk('print')->get();
        $jilid = ServicePrice::untuk('jilid')->get();

        return view('public.home', [
            'mulaiPrint' => $print->min('harga'),
            'mulaiJilid' => $jilid->min('harga'),
            'jumlahProduk' => Schema::hasTable('products')
                ? DB::table('products')->where('is_active', true)->count()
                : 0,
        ]);
    }

    public function layanan(): View
    {
        return view('public.layanan', [
            'hargaPrint' => ServicePrice::untuk('print')->get(),
            'hargaJilid' => ServicePrice::untuk('jilid')->get(),
        ]);
    }

    public function caraPesan(): View
    {
        return view('public.cara-pesan');
    }

    public function kontak(): View
    {
        return view('public.kontak');
    }
}
