<?php
// GasPrint | Bagian Naila


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete(); // tabel milik sendiri: boleh constrained
            $table->string('jenis', 50);           // Print: A4/F4/A3. Jilid: Lakban/Spiral/Hardcover
            $table->string('warna', 10)->nullable(); // Print: bw | color. Jilid: null
            $table->unsignedInteger('harga');       // rupiah, tanpa desimal
            $table->string('satuan', 20);           // halaman | buku
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_prices');
    }
};
