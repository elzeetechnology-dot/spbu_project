<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Adjustment;
use App\Models\AdjustmentDetail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Tank;

class AdjustmentSeeder extends Seeder
{
    /**
     * Helper function untuk menentukan Deskripsi Penyesuaian secara dinamis.
     */
    private function getDescription(float $quantity): string // Baris 27
    {
        return match (true) {
            $quantity < 0 => 'Kekurangan Stok',
            $quantity > 0 => 'Kelebihan Stok',
            default => 'Nihil',
        };
    }

    /**
     * Menghitung stok fisik, selisih, dan nilai adj berdasarkan data operasional.
     */
    private function calculateAdjustmentData(array $data): array
    {
        // Data input
        $stokTercatat = $data['stok_awal'] + $data['penerimaan'] - $data['penjualan'];
        $harga = $data['price'];
        
        // 💡 1. STOK FISIK DIAMBIL DARI NILAI AKTUAL DARI TANKS (Simulasi Input Owner)
        // Nilai ini harus disediakan di $data['actual_tank_stock']
        $stokFisik = $data['actual_tank_stock']; 

        // 2. Hitung Selisih (Varian) - Ini adalah Selisih Real yang dicatat
        $quantity = round($stokFisik - $stokTercatat, 2); 

        // 3. Hitung Nilai Adj. / Sub Total
        $subTotal = round($quantity * $harga, 2);

        // Update data array
        $data['stok_tercatat'] = $stokTercatat;
        $data['stok_fisik'] = $stokFisik;
        $data['quantity'] = $quantity;
        $data['sub_total'] = $subTotal;
        $data['detail_description'] = $this->getDescription($quantity);
        
        return $data;
    }


    public function run(): void
    {
        // 1. PEMBERSIHAN DATA LAMA
        DB::table('inventory_adjustments')->truncate();
        DB::table('adjustment_details')->truncate();

        // TANGGAL DINAMIS
        $date1 = Carbon::create(2025, 11, 23); 
        $date2 = Carbon::create(2025, 11, 24); 

        // 💡 LANGKAH KRITIS 1: Ambil Stok Aktual Live saat ini (Dashboard)
        $liveTankStocks = Tank::pluck('actual_stock', 'fuel_type')->toArray(); 

        // Data Operasional Dasar (Basis Input)
        $initialData = [
            'P001' => ['name' => 'Pertalite', 'unit' => 'Liter', 'price' => 10000.00, 'stok_awal' => 20000.00, 'penerimaan' => 5000.00, 'penjualan' => 4900.00],
            'P002' => ['name' => 'Solar', 'unit' => 'Liter', 'price' => 6560.00, 'stok_awal' => 5000.00, 'penerimaan' => 10000.00, 'penjualan' => 9900.00],
            'P003' => ['name' => 'Pertamax', 'unit' => 'Liter', 'price' => 12500.00, 'stok_awal' => 8000.00, 'penerimaan' => 7000.00, 'penjualan' => 7000.00],
            'D001' => ['name' => 'Dexlite', 'unit' => 'Liter', 'price' => 13500.00, 'stok_awal' => 4000.00, 'penerimaan' => 0.00, 'penjualan' => 380.00],
            'PT01' => ['name' => 'Pertamax Turbo', 'unit' => 'Liter', 'price' => 14000.00, 'stok_awal' => 5000.00, 'penerimaan' => 0.00, 'penjualan' => 500.00],
        ];

        // MOCK DATA Penerimaan & Penjualan Hari Kedua
        $day2Sales = ['P001' => 6000.00, 'P002' => 8000.00, 'P003' => 5000.00, 'D001' => 500.00, 'PT01' => 1000.00];
        $day2Receipts = ['P001' => 10000.00, 'P002' => 0.00, 'P003' => 5000.00, 'D001' => 0.00, 'PT01' => 0.00];

        // =================================================================
        // 2. LAPORAN HARI PERTAMA (23/11/2025)
        // =================================================================
        // ... (Header adjustmentHeader1) ...
        
      $adjustmentHeader1 = Adjustment::create([
            'noRef' => 'ADJ-' . $date1->format('YMD') . '-D1', 
            'transaction_date' => $date1->toDateString(), 
            'status' => 'APPROVED',
            'warehouse_name' => 'Head Quarter', 'created_by_user' => 'admin@localhost',
            'department_name' => 'Finance', 'project_name' => 'Operasional SPBU',
            'header_description' => 'LAPORAN REKONSILIASI DAY 1',
            'created_at' => $date1->subDay(),
        ]);
        
        $day1Details = [];
        foreach ($initialData as $code => $data) {
            $productName = $data['name'];
            $data['product_code'] = $code;
            $data['product_name'] = $productName;
            
            // 💡 SUNTIKKAN STOK FISIK DARI LIVE TANGKI (Simulasi)
            $data['stok_fisik'] = $liveTankStocks[$productName] ?? 0;
            $data['actual_tank_stock'] = $liveTankStocks[$productName] ?? 0;
            
            $finalData = $this->calculateAdjustmentData($data);
            
            unset($finalData['name']); 
            unset($finalData['stok_tercatat']); 
            unset($finalData['actual_tank_stock']);
            
            // 💡 PENGGUNAAN HEADER 1
            $adjustmentHeader1->details()->create($finalData); 
            $day1Details[$code] = $finalData;
        }


        // =================================================================
        // 3. LAPORAN HARI KEDUA (24/11/2025) 
        // =================================================================
        
        // 💡 DEFINISI HEADER 2
        $adjustmentHeader2 = Adjustment::create([
            'noRef' => 'ADJ-' . $date2->format('YMD') . '-D2', 
            'transaction_date' => $date2->toDateString(), 
            'status' => 'APPROVED',
            'warehouse_name' => 'Head Quarter', 'created_by_user' => 'admin@localhost',
            'department_name' => 'Finance', 'project_name' => 'Operasional SPBU',
            'header_description' => 'LAPORAN REKONSILIASI DAY 2 (REAL FLOW)',
            'created_at' => $date2->subDay(),
        ]);

        foreach ($initialData as $code => $data) {
            $productName = $data['name'];
            $data['product_code'] = $code;
            $data['product_name'] = $productName;
            
            // Stok Awal Real: Ambil Stok Fisik dari Laporan Hari 1
            $data['stok_awal'] = $day1Details[$code]['stok_fisik']; 
            
            // 💡 SUNTIKKAN STOK FISIK DARI LIVE TANGKI (Simulasi)
            $data['stok_fisik'] = $liveTankStocks[$productName] ?? 0;
            $data['actual_tank_stock'] = $liveTankStocks[$productName] ?? 0;
            
            // Perbarui Penerimaan dan Penjualan untuk Hari Kedua
            $data['penerimaan'] = $day2Receipts[$code];
            $data['penjualan'] = $day2Sales[$code];

            $finalData = $this->calculateAdjustmentData($data);
            
            unset($finalData['name']);
            unset($finalData['stok_tercatat']);
            unset($finalData['actual_tank_stock']);
            
            // 💡 PENGGUNAAN HEADER 2
            $adjustmentHeader2->details()->create($finalData);
        }

        $this->command->info('Adjustment Data (Oil Movement) Sequential Flow Seeded Successfully!');
    }
}