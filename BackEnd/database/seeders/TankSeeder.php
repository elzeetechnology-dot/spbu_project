<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tank; 
use Illuminate\Support\Facades\DB; 

class TankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. PEMBERSIHAN DATA LAMA (Wajib untuk mencegah duplikasi di dashboard)
        DB::table('tanks')->truncate(); 

        // 2. DATA TANGKI BARU (Total 5 Tangki)
        $tanksData = [
            [
                'name' => 'Tangki 1',
                'fuel_type' => 'Pertamax',
                'capacity_liters' => 50000,
                'system_stock' => 25000, 
                'actual_stock' => 25000,
            ],
            [
                'name' => 'Tangki 2',
                'fuel_type' => 'Pertalite',
                'capacity_liters' => 50000,
                'system_stock' => 18000, 
                'actual_stock' => 18000,
            ],
            [
                'name' => 'Tangki 3',
                'fuel_type' => 'Solar',
                'capacity_liters' => 50000,
                'system_stock' => 32000, 
                'actual_stock' => 32000,
            ],
            [
                'name' => 'Tangki 4', 
                'fuel_type' => 'Dexlite',
                'capacity_liters' => 50000,
                'system_stock' => 5000, 
                'actual_stock' => 5000,
            ],
            [
                'name' => 'Tangki 5', 
                'fuel_type' => 'Pertamax Turbo',
                'capacity_liters' => 50000,
                'system_stock' => 5000, 
                'actual_stock' => 5000,
            ],
        ];

        // 3. Memasukkan data ke database
        foreach ($tanksData as $tank) {
            Tank::create($tank);
        }
        
        $this->command->info('Tank Data Seeded Successfully (5 unique tanks).');
    }
}