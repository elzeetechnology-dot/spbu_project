<?php
// database/migrations/YYYY_MM_DD_create_transactions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->tinyInteger('shift');
            $table->enum('jenis', ['BBM', 'Barang']);
            $table->string('product');
            
            // Kuantitas & Harga
            $table->decimal('totalLiterUnitJual', 10, 2);
            $table->decimal('hargaPerLiterUnit', 10, 2);
            $table->decimal('totalPenjualan', 12, 2);
            $table->decimal('keuntungan', 12, 2);

            // Data Tambahan
            $table->decimal('stokAkhir', 10, 2)->default(0);
            $table->decimal('modalKas', 12, 2)->nullable();
            $table->decimal('hargaBeliBarang', 10, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};