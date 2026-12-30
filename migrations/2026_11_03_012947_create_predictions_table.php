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
        Schema::create('predictions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('product_id')->constrained()->onDelete('cascade'); // Produk yang diprediksi[cite: 1]
    $table->date('periode_mulai'); // Awal horizon prediksi[cite: 1]
    $table->date('periode_akhir'); // Akhir horizon prediksi[cite: 1]
    $table->integer('jumlah_prediksi'); // Hasil estimasi penjualan[cite: 1]
    $table->string('metode'); // Algoritma yang dipakai[cite: 1]
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('predictions');
    }
};
