<?php
// GasPrint | Bagian Raisya


namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Data contoh (milik Raisya). Jalankan: php artisan migrate:fresh --seed
 * Semua akun contoh memakai password: password123
 * Bagian layanan & produk hanya jalan kalau tabel Naila & 3 sudah ada.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->akun();
        $this->hargaLayanan();
        $this->produkAtk();
    }

    private function akun(): void
    {
        $akun = [
            ['Admin GasPrint', 'admin@gasprint.test', 'admin'],
            ['Kasir GasPrint', 'kasir@gasprint.test', 'kasir'],
            ['Staf Percetakan', 'percetakan@gasprint.test', 'percetakan'],
            ['Mahasiswa Contoh', 'customer@gasprint.test', 'customer'],
        ];

        foreach ($akun as [$nama, $email, $role]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->fill(['name' => $nama, 'role' => $role, 'password' => 'password123']);
            $user->email_verified_at = now();
            $user->save();
        }
    }

    private function hargaLayanan(): void
    {
        if (! Schema::hasTable('services') || ! Schema::hasTable('service_prices')) {
            return;
        }

        $print = DB::table('services')->where('slug', 'print')->value('id');
        $jilid = DB::table('services')->where('slug', 'jilid')->value('id');

        if (! $print || ! $jilid || DB::table('service_prices')->exists()) {
            return;
        }

        $harga = [
            [$print, 'A4', 'bw', 500, 'halaman'],
            [$print, 'A4', 'color', 1500, 'halaman'],
            [$print, 'F4', 'bw', 600, 'halaman'],
            [$print, 'F4', 'color', 1700, 'halaman'],
            [$print, 'A3', 'bw', 2000, 'halaman'],
            [$print, 'A3', 'color', 5000, 'halaman'],
            [$jilid, 'Lakban', null, 4000, 'buku'],
            [$jilid, 'Spiral', null, 8000, 'buku'],
            [$jilid, 'Hardcover', null, 35000, 'buku'],
        ];

        foreach ($harga as [$serviceId, $jenis, $warna, $nominal, $satuan]) {
            DB::table('service_prices')->insert([
                'service_id' => $serviceId,
                'jenis' => $jenis,
                'warna' => $warna,
                'harga' => $nominal,
                'satuan' => $satuan,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    private function produkAtk(): void
    {
        if (! Schema::hasTable('products') || DB::table('products')->exists()) {
            return;
        }

        $produk = [
            ['Pulpen Gel Hitam 0.5', 'Pulpen gel tinta hitam, nyaman untuk ujian.', 4000, 80],
            ['Pensil 2B', 'Pensil 2B untuk lembar jawaban komputer.', 3500, 60],
            ['Penghapus', 'Penghapus putih, bersih tanpa bekas.', 2000, 50],
            ['Map Plastik Kancing', 'Map plastik ukuran F4 untuk berkas sidang.', 3000, 40],
            ['Stopmap Folio', 'Stopmap kertas folio berbagai warna.', 2500, 70],
            ['Kertas HVS A4 (1 rim)', 'HVS A4 70 gsm isi 500 lembar.', 52000, 15],
            ['Stabilo', 'Highlighter warna kuning.', 7000, 30],
            ['Sticky Notes', 'Kertas tempel 3x3 inci, 100 lembar.', 8000, 25],
        ];

        foreach ($produk as [$nama, $deskripsi, $harga, $stok]) {
            DB::table('products')->insert([
                'nama' => $nama,
                'deskripsi' => $deskripsi,
                'harga' => $harga,
                'stok' => $stok,
                'foto' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
