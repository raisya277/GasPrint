<?php
// GasPrint | Bagian Naila


namespace App\Http\Controllers;

use App\Models\ServicePrice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

/** Halaman publik tanpa login. Pemilik: Naila. */
class PublicController extends Controller
{
    public function home(): View
    {
        $print = ServicePrice::untuk('print')->get();
        $jilid = ServicePrice::untuk('jilid')->get();

        return view('public.home', [
            'mulaiAtk'=>DB::table('products')->where('is_active',true)->where('stok','>',0)->min('harga'),
            'layanan'=>DB::table('services')->get()->keyBy('slug'),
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

    public function tarif(string $layanan, int $tarif): View
    {
        $harga = ServicePrice::untuk($layanan)->whereKey($tarif)->first();

        return view('public.tarif', compact('layanan', 'harga'));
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
