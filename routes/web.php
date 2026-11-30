<?php

/*
| File ini hanya menggabungkan 3 file route. Jangan menambah route di sini.
| - routes/fondasi.php   : milik Deta (auth, profil, admin user, dashboard, laporan)
| - routes/pelanggan.php : milik Anggota 2 (publik, customer, pesanan, admin layanan)
| - routes/transaksi.php : milik Anggota 3 (katalog ATK, pembayaran, kasir, percetakan, admin produk)
*/

require __DIR__.'/fondasi.php';
require __DIR__.'/pelanggan.php';
require __DIR__.'/transaksi.php';
