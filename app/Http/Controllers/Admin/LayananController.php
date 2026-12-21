<?php
// GasPrint | Bagian Naila


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServicePrice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** CRUD Layanan & harga (print, jilid). Pemilik: Naila. Memakai layout admin milik Raisya. */
class LayananController extends Controller
{
    public function index(): View
    {
        return view('admin.layanan.index', [
            'services' => Service::with(['prices' => fn ($q) => $q->orderBy('jenis')->orderBy('warna')])->orderBy('id')->get(),
        ]);
    }

    public function kategori(Request $request, Service $service): RedirectResponse
    {
        $data = $request->validate([
            'nama'=>['required','string','max:50'],
            'deskripsi'=>['nullable','string','max:255'],
            'is_active'=>['required','boolean'],
        ]);
        $service->update($data);
        return back()->with('sukses', 'Layanan diperbarui.');
    }

    public function create(): View
    {
        return view('admin.layanan.form', [
            'harga' => new ServicePrice(['is_active' => true, 'satuan' => 'halaman']),
            'services' => Service::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        ServicePrice::create($this->validasi($request));

        return redirect()->route('admin.layanan.index')->with('sukses', 'Harga layanan ditambahkan.');
    }

    public function edit(ServicePrice $harga): View
    {
        return view('admin.layanan.form', [
            'harga' => $harga,
            'services' => Service::orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, ServicePrice $harga): RedirectResponse
    {
        $harga->update($this->validasi($request));

        return redirect()->route('admin.layanan.index')->with('sukses', 'Harga layanan diperbarui.');
    }

    public function destroy(ServicePrice $harga): RedirectResponse
    {
        // Harga yang sudah pernah dipesan cukup dinonaktifkan supaya riwayat tetap utuh.
        if (DB::table('order_items')->where('service_price_id', $harga->id)->exists()) {
            $harga->update(['is_active' => false]);

            return back()->with('sukses', 'Harga ini sudah pernah dipesan, jadi dinonaktifkan (tidak dihapus).');
        }

        $harga->delete();

        return back()->with('sukses', 'Harga layanan dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'jenis' => ['required', 'string', 'max:50'],
            'warna' => ['nullable', Rule::in(array_keys(ServicePrice::WARNA))],
            'harga' => ['required', 'integer', 'min:0', 'max:10000000'],
            'satuan' => ['required', Rule::in(['halaman', 'buku'])],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
