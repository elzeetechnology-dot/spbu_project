<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction; // Import model Transaction
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // Import Carbon

class DashboardController extends Controller
{
    /**
     * Mengambil trend penjualan dan keuntungan 7 hari terakhir.
     * Maps to: GET /api/dashboard/sales-trend
     */
    public function salesTrend(Request $request)
    {
        // 1. Tentukan rentang 7 hari terakhir
        $endDate = Carbon::today();
        $startDate = Carbon::today()->subDays(6); // 7 hari total

        // 2. Ambil data agregat dari tabel transactions
        // Catatan: Menggunakan sintaks DB::raw yang kompatibel dengan SQLite untuk date functions.
        $trendData = Transaction::select(
                // Mengambil tanggal dalam format YYYY-MM-DD
                'tanggal', 
                // Ekstrak nama hari (sesuai dengan mapping days di frontend)
                DB::raw("strftime('%w', tanggal) as day_of_week"), // SQLite day of week (0=Sun, 6=Sat)
                DB::raw('SUM(totalPenjualan) as total_sales'),
                DB::raw('SUM(keuntungan) as total_profit')
            )
            ->whereBetween('tanggal', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        // 3. Transformasi data untuk memastikan 7 hari berurutan
        $result = [];
        $dayMap = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab']; // Mapping hari sesuai frontend
        $currentDate = $startDate;

        while ($currentDate <= $endDate) {
            $dateString = $currentDate->format('Y-m-d');
            $existingData = $trendData->firstWhere('tanggal', $dateString);

            // Menambahkan data ke array hasil
            $result[] = [
                'day' => $dayMap[$currentDate->dayOfWeek],
                'total_sales' => $existingData ? (float) $existingData->total_sales : 0,
                'total_profit' => $existingData ? (float) $existingData->total_profit : 0,
                // Properti yang dikirim ke Pinia Store harus sesuai dengan yang diproses di sana.
            ];

            $currentDate->addDay();
        }
        
        // Pinia Store mengharapkan struktur [ {day: "...", total_sales: ...}, ... ]
        return response()->json(['data' => $result]);
    }
}