<?php
// GasPrint | Bagian Adnan


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 120);
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('harga');            // rupiah
            $table->unsignedInteger('stok')->default(0);
            $table->string('foto')->nullable();          // path di disk 'local', ditampilkan lewat route atk.foto
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
