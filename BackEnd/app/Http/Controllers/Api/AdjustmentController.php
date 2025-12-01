<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Adjustment;
use App\Models\TankDelivery; 
use App\Models\Transaction;  
use Illuminate\Support\Facades\Log;

class AdjustmentController extends Controller
{
    // 💡 FUNGSI HELPER Stok Awal Dihapus untuk menggunakan nilai statis dari DB

    public function getDetail(string $noRef)
    {
        $adjustmentHeader = Adjustment::with('details')
            ->where('noRef', $noRef)
            ->first();

        if (!$adjustmentHeader) {
            return response()->json(['message' => 'Laporan tidak ditemukan untuk referensi ini.'], 404);
        }

        $reportDate = $adjustmentHeader->transaction_date;

        // 2. Format Data Header
        $headerData = [
            'tanggal' => $reportDate->format('Y/m/d'), 
            'noRef' => $adjustmentHeader->noRef,
            'departemen' => $adjustmentHeader->department_name ?? 'N/A', 
            'proyek' => $adjustmentHeader->project_name ?? 'N/A', 
            'dataGudang' => $adjustmentHeader->warehouse_name,
            'deskripsi' => $adjustmentHeader->header_description,
            'status' => $adjustmentHeader->status, 
            'dibuatOleh' => $adjustmentHeader->created_by_user,
            'dibuatTanggal' => $adjustmentHeader->created_at ? $adjustmentHeader->created_at->format('Y/m/d') : 'N/A', 
        ];

        // 3. Mapping Detail (MENGAMBIL DATA DINAMIS)
        $mappedDetails = $adjustmentHeader->details->map(function ($detail) use ($reportDate) {
            $productName = $detail->product_name;

            // 💡 1. STOK AWAL: Diambil langsung dari kolom DB yang diinput manual/seeder.
            $stokAwalInput = $detail->stok_awal ?? 0; 

            // 2. HITUNG PENERIMAAN (Receipts) - Dinamis
            $penerimaan = TankDelivery::where('jenis_bbm', $productName)
                ->where('tipe_transaksi', 'masuk')
                ->whereDate('tanggal', $reportDate)
                ->sum('volume');

            // 3. HITUNG PENJUALAN (Sales) - Dinamis
            $penjualan = Transaction::where('product', $productName)
                ->whereDate('tanggal', $reportDate)
                ->sum('totalLiterUnitJual'); 
            
            // Stok Fisik dan Adjustment diambil dari kolom DB
            $stokFisikReal = $detail->stok_fisik ?? 0;
            
            return [
                'kode' => $detail->product_code, 
                'nama' => $detail->product_name,
                'jumlah' => $detail->quantity, 
                'satuan' => $detail->unit,
                'harga' => $detail->price,
                'subTotal' => $detail->sub_total,
                'deskripsi' => $detail->detail_description,

                // MAPPING DATA FINAL
                'stokAwal' => $stokAwalInput, // Menggunakan nilai input manual
                'penerimaan' => $penerimaan, 
                'penjualan' => $penjualan, 
                'stokFisik' => $stokFisikReal, 
            ];
        })->toArray();

        return response()->json([
            'message' => 'Laporan Rekonsiliasi Stok berhasil dimuat.',
            'data' => ['header' => $headerData, 'details' => $mappedDetails]
        ], 200);
    }
}