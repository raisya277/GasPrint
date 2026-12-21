<?php
// GasPrint | Bagian Naila


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50);
            $table->string('slug', 30)->unique(); // print | jilid
            $table->string('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Dua layanan utama langsung dibuat, supaya form pesanan & CRUD harga bisa dipakai tanpa seeder.
        DB::table('services')->insert([
            ['nama' => 'Print', 'slug' => 'print', 'deskripsi' => 'Cetak dokumen dari file yang diupload atau fotokopi dokumen fisik.', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Jilid', 'slug' => 'jilid', 'deskripsi' => 'Jilid lakban, spiral, atau hardcover.', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
