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
        // 🚨 GANTI 'adjustment_details' DENGAN NAMA TABEL DETAIL YANG BENAR
        Schema::create('adjustment_details', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel Header
            $table->foreignId('adjustment_id') // Foreign key ke tabel Adjustment
                  // 🚨 GANTI 'adjustments' DENGAN NAMA TABEL HEADER YANG BENAR
                  ->constrained('inventory_adjustments') 
                  ->onDelete('cascade');

            // Detail Produk
            $table->string('product_code');
            $table->string('product_name');
            $table->string('unit'); // Satuan: Liter, Pcs, dll.
            $table->string('detail_description')->nullable();

            // Detail Kuantitas & Nilai
            $table->decimal('quantity', 10, 4); // Dapat menyimpan nilai negatif (selisih)
            $table->decimal('price', 15, 2);   // Harga Satuan (HPP)
            $table->decimal('sub_total', 15, 2); // Jumlah * Harga (Dapat negatif)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adjustment_details');
    }
};