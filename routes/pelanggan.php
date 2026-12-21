<?php
// GasPrint | Bagian Naila


use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\PesananController;
use App\Http\Controllers\LacakController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
| Route milik Naila: halaman publik, lacak, customer, pesanan, admin layanan.
*/

// Publik
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/layanan', [PublicController::class, 'layanan'])->name('layanan');
Route::get('/layanan/{layanan}/{tarif}', [PublicController::class, 'tarif'])
    ->whereIn('layanan', ['print', 'jilid'])->whereNumber('tarif')->name('tarif');
Route::get('/cara-pesan', [PublicController::class, 'caraPesan'])->name('cara-pesan');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('kontak');
Route::get('/lacak', [LacakController::class, 'index'])->name('lacak');

// Customer (sudah login)
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/riwayat', [CustomerDashboardController::class, 'riwayat'])->name('riwayat');
    Route::post('/notifikasi/baca', [CustomerDashboardController::class, 'bacaNotifikasi'])->name('notifikasi.baca');
    Route::get('/pesanan/{order:kode}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::get('/pesanan/{order:kode}/dokumen/{file}', [PesananController::class, 'download'])->name('pesanan.download');
    Route::post('/pesanan/{order:kode}/batal', [PesananController::class, 'batal'])->name('pesanan.batal');
});

// Membuat pesanan: wajib email terverifikasi
Route::middleware(['auth', 'role:customer', 'verified'])->group(function () {
    Route::get('/pesan', [PesananController::class, 'create'])->name('pesanan.create');
    Route::post('/pesan', [PesananController::class, 'store'])->name('pesanan.store');
});

// Admin: CRUD layanan & harga (memakai layout admin milik Raisya)
Route::middleware(['auth', 'role:admin', \App\Http\Middleware\AdminResponse::class])->prefix('admin')->name('admin.')->group(function () {
    Route::put('kategori/{service}', [LayananController::class,'kategori'])->name('kategori.update');
    Route::resource('layanan', LayananController::class)->except('show')->parameters(['layanan' => 'harga']);
});
