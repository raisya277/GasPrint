<?php
// GasPrint | Bagian Raisya


use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerifikasiEmailController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

/*
| Route milik Raisya: auth, verifikasi email, profil, admin (dashboard, user, laporan).
*/

// Tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

// Semua user yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [LoginController::class, 'arahkan'])->name('dashboard');

    // Verifikasi email (nama route wajib persis seperti ini agar middleware 'verified' bekerja)
    Route::get('/email/verifikasi', [VerifikasiEmailController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verifikasi/{id}/{hash}', [VerifikasiEmailController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verifikasi/kirim', [VerifikasiEmailController::class, 'send'])
        ->middleware('throttle:6,1')->name('verification.send');

    // Profil semua role
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'password'])->name('profil.password');
});

// Admin
Route::middleware(['auth', 'role:admin', \App\Http\Middleware\AdminResponse::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', UserController::class)->except('show');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
});
