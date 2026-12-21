<?php
// GasPrint | Bagian Adnan


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/** CRUD Produk & stok ATK. Pemilik: Adnan. Memakai layout admin milik Raisya. */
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

        $oldPhoto = \Illuminate\Support\Facades\DB::transaction(function () use ($request,$product,$data) {
            $locked = Product::lockForUpdate()->findOrFail($product->id);
            if ($request->has('stok_awal') && $request->integer('stok_awal') !== $locked->stok) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'stok'=>'Stok sudah berubah. Muat ulang halaman sebelum mengedit kembali.'
                ]);
            }
            $old = null;
            if ($request->hasFile('foto')) {
                $old = $locked->foto;
                $data['foto'] = $request->file('foto')->store('produk', 'local');
            }
            $locked->update($data);
            return $old;
        });
        if ($oldPhoto) Storage::disk('local')->delete($oldPhoto);

        return redirect()->route('admin.produk.index')->with('sukses', 'Produk diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if (\App\Models\OrderItem::where('product_id',$product->id)->exists()) {
            $product->update(['is_active'=>false]);
            return back()->with('sukses','Produk dalam riwayat pesanan dinonaktifkan.');
        }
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
