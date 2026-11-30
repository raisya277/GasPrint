<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($data, $request->boolean('ingat'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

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
