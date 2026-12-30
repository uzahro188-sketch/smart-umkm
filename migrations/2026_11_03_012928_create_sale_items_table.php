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
        Schema::create('sale_items', function (Blueprint $table) {
    $table->id();
    $table->foreignId('sale_id')->constrained()->onDelete('cascade'); // ID transaksi
    $table->foreignId('product_id')->constrained()->onDelete('cascade'); // ID produk[cite: 1]
    $table->integer('jumlah'); // Qty barang[cite: 1]
    $table->decimal('harga_satuan', 12, 2); // Harga per unit saat dibeli[cite: 1]
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};
