<?php
// GasPrint | Bagian Adnan


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->index();                 // tabel orders milik Naila: TANPA constrained()
            $table->string('metode', 10);                           // qris | tunai
            $table->unsignedInteger('jumlah');
            $table->string('bukti_path')->nullable();               // khusus QRIS
            $table->string('status', 15)->default('menunggu');      // menunggu | diterima | ditolak
            $table->string('catatan')->nullable();                  // alasan ditolak, dll.
            $table->unsignedBigInteger('diverifikasi_oleh')->nullable(); // id user kasir
            $table->timestamp('diverifikasi_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
