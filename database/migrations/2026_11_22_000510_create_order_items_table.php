<?php
// GasPrint | Bagian Naila


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('tipe', 10);                              // print | jilid | atk
            $table->foreignId('service_price_id')->nullable()->constrained('service_prices')->nullOnDelete();
            $table->foreignId('product_id')->nullable()->index();    // tabel products milik Adnan: TANPA constrained()
            $table->string('deskripsi');                             // salinan teks item, tetap ada walau harga/produk diubah
            $table->unsignedInteger('jumlah_halaman')->nullable();
            $table->unsignedInteger('jumlah')->default(1);           // salinan (print), buku (jilid), pcs (ATK)
            $table->boolean('dua_sisi')->default(false);
            $table->string('warna_cover', 30)->nullable();
            $table->unsignedInteger('harga_satuan');
            $table->unsignedInteger('subtotal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
