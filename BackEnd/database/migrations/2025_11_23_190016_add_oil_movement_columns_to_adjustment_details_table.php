<?php

// database/migrations/..._add_oil_movement_columns_to_adjustment_details_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('adjustment_details', function (Blueprint $table) {
            // --- KOLOM OIL MOVEMENT BARU ---
            // Stok Awal pada awal periode rekonsiliasi
            $table->decimal('stok_awal', 10, 4)->default(0)->after('unit');
            
            // Penerimaan (Delivery Order) pada periode rekonsiliasi
            $table->decimal('penerimaan', 10, 4)->default(0)->after('stok_awal');
            
            // Penjualan/Pengeluaran (Disbursement) pada periode rekonsiliasi
            $table->decimal('penjualan', 10, 4)->default(0)->after('penerimaan');
            
            // Stok Akhir Fisik (Hasil pengukuran, yang dibandingkan dengan Stok Tercatat)
            $table->decimal('stok_fisik', 10, 4)->default(0)->after('penjualan');
        });
    }

    public function down(): void
    {
        Schema::table('adjustment_details', function (Blueprint $table) {
            $table->dropColumn(['stok_awal', 'penerimaan', 'penjualan', 'stok_fisik']);
        });
    }
};