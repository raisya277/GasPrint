<?php
// GasPrint | Bagian Raisya


namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ServicePrice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(Request $request): View
    {
        $ringkasan = null;
        if ($request->boolean('pesan')) {
            $pilihan = [];
            $layanan = $request->query('layanan');
            if (in_array($layanan, ['print', 'jilid'], true)) {
                $tarif = ServicePrice::untuk($layanan)->find($request->integer('tarif'));
                if ($tarif) {
                    $pilihan = ['layanan' => $layanan, 'tarif' => $tarif->id];
                    $ringkasan = ucfirst($layanan).' · '.$tarif->label();
                    if ($layanan === 'print') {
                        $pilihan['jumlah_halaman'] = max(1, min(2000, $request->integer('jumlah_halaman', 1)));
                        $pilihan['print_salinan'] = max(1, min(100, $request->integer('print_salinan', 1)));
                        $ringkasan .= ' · '.$pilihan['jumlah_halaman'].' halaman × '.$pilihan['print_salinan'].' salinan';
                    } else {
                        $pilihan['jilid_jumlah'] = max(1, min(50, $request->integer('jilid_jumlah', 1)));
                        $ringkasan .= ' · '.$pilihan['jilid_jumlah'].' buku';
                    }
                }
            }
            $request->session()->put('url.intended', route('pesanan.create', $pilihan, false));
        }

        return view('auth.login', compact('ringkasan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $data['email'] = strtolower($data['email']);
        if (! Auth::attempt($data, $request->boolean('ingat'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi salah. Coba lagi.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if (! $request->user()->isCustomer()) {
            $request->session()->forget('url.intended');
            return redirect()->route('dashboard');
        }

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $customer = $request->boolean('customer');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($customer) {
            $request->session()->put('url.intended',route('pesanan.create', $request->only(['layanan','tarif','jumlah_halaman','print_salinan','jilid_jumlah'])));
            return redirect()->route('login');
        }

        return redirect('/');
    }

    /**
     * Route /dashboard: mengarahkan user ke halaman utama sesuai role.
     * Memakai Route::has supaya tidak error kalau route anggota lain belum di-merge.
     */
    public function arahkan(Request $request): RedirectResponse
    {
        $tujuan = match ($request->user()->role) {
            'admin' => 'admin.dashboard',
            'kasir' => 'kasir.index',
            'percetakan' => 'percetakan.index',
            default => 'customer.dashboard',
        };

        return Route::has($tujuan) ? redirect()->route($tujuan) : redirect('/');
    }
}
