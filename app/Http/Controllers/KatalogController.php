<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Katalog ATK publik + menampilkan foto produk. Bagian Adnan (Anggota 3). */
class KatalogController extends Controller
{
    public function index(Request $request): View
    {
        [$kolom, $arah] = match ($request->query('urut')) {
            'murah' => ['harga', 'asc'],
            'mahal' => ['harga', 'desc'],
            'nama' => ['nama', 'asc'],
            default => ['stok', 'desc'],
        };

        $produk = Product::where('is_active', true)
            ->when($request->filled('q'), fn ($q) => $q->where('nama', 'like', '%'.$request->q.'%'))
            ->orderBy($kolom, $arah)->orderBy('id')
            ->paginate(12)->withQueryString();

        return view('atk.katalog', ['produk' => $produk]);
    }

    /**
     * Foto disimpan di storage/app/private (disk 'local') dan dikirim lewat route ini,
     * karena InfinityFree tidak mendukung storage:link (symlink).
     */
    public function foto(Product $product): BinaryFileResponse
    {
        abort_unless($product->foto && Storage::disk('local')->exists($product->foto), 404);

        return response()->file(Storage::disk('local')->path($product->foto), [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
