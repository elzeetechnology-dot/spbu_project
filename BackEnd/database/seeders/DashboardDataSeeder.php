<?php

namespace Database\Seeders;

use App\Models\Tank;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DashboardDataSeeder extends Seeder
{
    public function run(): void
    {
        // --- 1. DATA TANGKI (Untuk Monitor Level) ---
        // Pastikan nama kolom sesuai dengan skema migrasi Anda
       Tank::create(['name' => 'Tangki 1', 'fuel_type' => 'Pertamax', 'capacity_liters' => 30000, 'actual_stock' => 15000]);
Tank::create(['name' => 'Tangki 2', 'fuel_type' => 'Pertalite', 'capacity_liters' => 25000, 'actual_stock' => 23000]);
Tank::create(['name' => 'Tangki 3', 'fuel_type' => 'Solar', 'capacity_liters' => 40000, 'actual_stock' => 38000]);
        // --- 2. DATA TRANSAKSI (Untuk Grafik 7 Hari Terakhir) ---
        $today = Carbon::today();
        $days = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab']; // Days for reference

        for ($i = 6; $i >= 0; $i--) {
            $date = $today->subDays($i)->toDateString();
            $base_value = (10 + rand(0, 8)); // Base value in millions

            // Simulasikan 4 transaksi per hari (untuk agregasi)
            for ($t = 0; $t < 4; $t++) {
                $sales = $base_value * 1000000 + rand(100000, 500000);
                $profit = $sales * 0.15 + rand(-50000, 50000); // 15% margin
                
                Transaction::create([
                    'tanggal' => $date,
                    'shift' => rand(1, 3),
                    'jenis' => 'BBM', // Hanya perlu BBM untuk chart
                    'product' => ($t % 2 == 0) ? 'Pertalite' : 'Pertamax',
                    'totalLiterUnitJual' => rand(100, 500),
                    'hargaPerLiterUnit' => 10000,
                    'totalPenjualan' => $sales,
                    'keuntungan' => $profit,
                    'stokAkhir' => 0, 
                    'modalKas' => 0, 
                    'hargaBeliBarang' => 0,
                ]);
            }
            // Penting: Reset hari agar loop berikutnya dimulai dari tanggal yang benar
            $today = Carbon::today(); 
        }
    }
}