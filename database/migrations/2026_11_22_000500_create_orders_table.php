<?php
// GasPrint | Bagian Naila


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->nullable()->unique();      // GP-0001, diisi setelah insert
            $table->foreignId('user_id')->index();                  // tabel users milik Raisya: TANPA constrained()
            $table->string('status', 30)->default('menunggu_pembayaran')->index(); // lihat App\Enums\StatusPesanan
            $table->string('metode_bayar', 10)->nullable();         // qris | tunai, dipilih di halaman pembayaran (Adnan)
            $table->unsignedInteger('total')->default(0);           // tagihan (estimasi bila dokumen fisik)
            $table->unsignedInteger('total_akhir')->nullable();     // diisi staf percetakan bila harga berubah
            $table->boolean('dokumen_fisik')->default(false);
            $table->boolean('perlu_cek_harga')->default(false);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
