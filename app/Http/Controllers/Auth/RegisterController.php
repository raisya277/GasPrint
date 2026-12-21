<?php
// GasPrint | Bagian Raisya


namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['email' => strtolower($request->string('email')->trim())]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9][0-9 -]{6,18}[0-9]$/'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Isi nama lengkap kamu.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Isi alamat email kamu.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk.',
            'phone.regex' => 'Masukkan nomor telepon yang valid.',
            'password.required' => 'Isi kata sandi kamu.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi belum sama.',
        ]);

        // Register publik hanya untuk customer. Akun staf dibuat admin.
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'role' => 'customer',
        ]);

        // Mengirim email verifikasi otomatis (karena User implements MustVerifyEmail).
        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('verification.notice');
    }
}
