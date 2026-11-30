<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/** CRUD Produk & stok ATK. Pemilik: Anggota 3. Memakai layout admin milik Deta. */
class ProdukController extends Controller
{
    public function index(Request $request): View
    {
        $produk = Product::query()
            ->when($request->filled('q'), fn ($q) => $q->where('nama', 'like', '%'.$request->q.'%'))
            ->when($request->query('stok') === 'menipis', fn ($q) => $q->where('stok', '<=', 5))
            ->orderBy('nama')->paginate(15)->withQueryString();

        return view('admin.produk.index', ['produk' => $produk]);
    }

    public function create(): View
    {
        return view('admin.produk.form', ['product' => new Product(['is_active' => true, 'stok' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('produk', 'local');
        }

        Product::create($data);

        return redirect()->route('admin.produk.index')->with('sukses', 'Produk ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.produk.form', ['product' => $product]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            if ($product->foto) {
                Storage::disk('local')->delete($product->foto);
            }
            $data['foto'] = $request->file('foto')->store('produk', 'local');
        }

        $product->update($data);

        return redirect()->route('admin.produk.index')->with('sukses', 'Produk diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        // Riwayat pesanan tetap aman karena order_items menyimpan nama produk sendiri.
        if ($product->foto) {
            Storage::disk('local')->delete($product->foto);
        }
        $product->delete();

        return back()->with('sukses', 'Produk dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'harga' => ['required', 'integer', 'min:0', 'max:100000000'],
            'stok' => ['required', 'integer', 'min:0', 'max:100000'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);
        unset($data['foto']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
