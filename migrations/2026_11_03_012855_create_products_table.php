<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Pemilik produk
    $table->foreignId('category_id')->constrained()->onDelete('cascade'); // Kategori produk
    $table->string('nama'); // Nama produk
    $table->decimal('harga', 12, 2); // Harga jual
    $table->integer('stok'); // Jumlah stok
    $table->string('satuan'); // Contoh: pcs, kg, botol
    $table->integer('masa_simpan_hari')->nullable(); // Ketahanan produk (hari)
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
