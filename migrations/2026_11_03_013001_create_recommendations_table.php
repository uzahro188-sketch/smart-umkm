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
        Schema::create('recommendations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('product_id')->constrained()->onDelete('cascade'); // Produk sasaran[cite: 1]
    $table->foreignId('prediction_id')->nullable()->constrained()->onDelete('set null'); // Acuan prediksi[cite: 1]
    $table->text('isi_rekomendasi'); // Hasil respon AI (LLM)[cite: 1]
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recommendations');
    }
};
