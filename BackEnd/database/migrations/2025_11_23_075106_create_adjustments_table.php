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
        // 🚨 GANTI 'adjustments' DENGAN NAMA TABEL HEADER YANG BENAR (misal: inventory_adjustments)
        Schema::create('inventory_adjustments', function (Blueprint $table) { 
            $table->id();

            // Kolom Utama Laporan
            $table->string('noRef')->unique(); // Nomor Referensi Unik
            $table->date('transaction_date');
            $table->enum('status', ['DRAFT', 'APPROVED', 'REJECTED'])->default('DRAFT');
            
            // Kolom Header Tambahan
            $table->string('header_description')->nullable(); // Deskripsi di box hijau
            $table->string('department_name')->nullable();
            $table->string('project_name')->nullable();
            $table->string('warehouse_name');
            $table->string('created_by_user')->nullable(); // Email atau ID user pembuat

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_adjustments');
    }
};