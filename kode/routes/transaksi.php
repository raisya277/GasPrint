<?php
// GasPrint | Bagian Adnan


use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Kasir\KasirController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\Percetakan\PercetakanController;
use Illuminate\Support\Facades\Route;

/*
| Route milik Adnan: katalog ATK, pembayaran, kasir, percetakan, admin produk.
*/

// Publik
Route::get('/atk', [KatalogController::class, 'index'])->name('atk.katalog');
Route::get('/atk/foto/{product}', [KatalogController::class, 'foto'])->name('atk.foto');

// Pembayaran oleh pelanggan
Route::middleware(['auth', 'role:customer'])->controller(PembayaranController::class)->group(function () {
    Route::get('/bayar/{order:kode}', 'show')->name('pembayaran.show');
    Route::post('/bayar/{order:kode}/metode', 'metode')->name('pembayaran.metode');
    Route::post('/bayar/{order:kode}/bukti', 'bukti')->name('pembayaran.bukti');
});

// Kasir (admin juga boleh)
Route::middleware(['auth', 'role:kasir,admin'])->prefix('kasir')->name('kasir.')->controller(KasirController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/cari', 'cari')->name('cari');
    Route::get('/bukti/{payment}', 'bukti')->name('bukti');
    Route::post('/verifikasi/{payment}', 'verifikasi')->name('verifikasi');
    Route::get('/pesanan/{order:kode}', 'show')->name('show');
    Route::post('/pesanan/{order:kode}/tunai', 'tunai')->name('tunai');
    Route::post('/pesanan/{order:kode}/serahkan', 'serahkan')->name('serahkan');
    Route::get('/pesanan/{order:kode}/struk', 'struk')->name('struk');
});

// Percetakan (admin juga boleh)
Route::middleware(['auth', 'role:percetakan,admin'])->prefix('percetakan')->name('percetakan.')->controller(PercetakanController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/pesanan/{order:kode}', 'show')->name('show');
    Route::get('/file/{file}', 'unduh')->name('unduh');
    Route::post('/pesanan/{order:kode}/status', 'status')->name('status');
    Route::post('/pesanan/{order:kode}/harga', 'harga')->name('harga');
});

// Admin: CRUD produk ATK (memakai layout admin milik Raisya)
Route::middleware(['auth', 'role:admin', \App\Http\Middleware\AdminResponse::class])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('produk', ProdukController::class)->except('show')->parameters(['produk' => 'product']);
});

// Bagian Adnan. Tautan simulasi lintas perangkat, tanpa akses ke akun pelanggan.
Route::match(['get', 'post'], '/simulasi-qr/{order:kode}', \App\Http\Controllers\SimulasiQrController::class)
    ->middleware(['signed', 'throttle:60,1'])->name('simulasi.qr');
