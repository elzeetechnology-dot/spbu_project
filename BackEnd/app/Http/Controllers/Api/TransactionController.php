<?php

namespace App\Http\Controllers\Api; 

use App\Http\Controllers\Controller; 
use App\Models\Transaction; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    // [POST] /api/transactions
    // 🎯 METODE STORE (Dipastikan ada dan berfungsi)
    public function store(Request $request) 
    {
        $validator = Validator::make($request->all(), [
            'tanggal' => 'required|date_format:Y/m/d', // Sesuaikan dengan format Quasar
            'shift' => 'required|integer|in:1,2,3',
            'jenis' => 'required|in:BBM,Barang',
            // ... (validasi field lainnya)
            'totalLiterUnitJual' => 'required|numeric|min:0',
            'keuntungan' => 'required|numeric',
            // ...
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Validasi Gagal', 'errors' => $validator->errors()], 422);
        }
        
        // 🎯 PERHATIAN: Simpan tanggal dalam format YYYY-MM-DD di DB untuk konsistensi SQLite
        $data = $request->all();
        $data['tanggal'] = Carbon::createFromFormat('Y/m/d', $request->tanggal)->format('Y-m-d');

        $transaction = Transaction::create($data);

        return response()->json(['message' => 'Transaksi berhasil disimpan.', 'data' => $transaction], 201);
    }

    // [GET] /api/transactions/report
   public function report(Request $request)
    {
        // 1. Ambil dan Proses Filter
        $shifts = explode(',', $request->query('shift'));
        $jenis = $request->query('jenisLaporan');
        $tanggalMulai = $request->query('tanggalMulai');
        $tanggalAkhir = $request->query('tanggalAkhir');

        $query = Transaction::query();
        
        // Filter Tanggal
        if ($tanggalMulai && $tanggalAkhir) {
            try {
                $startDate = Carbon::createFromFormat('Y/m/d', $tanggalMulai)->format('Y-m-d');
                $endDate = Carbon::createFromFormat('Y/m/d', $tanggalAkhir)->format('Y-m-d');
                
                // Gunakan whereDate untuk perbandingan yang andal di SQLite
                $query->whereDate('tanggal', '>=', $startDate)
                      ->whereDate('tanggal', '<=', $endDate); 

            } catch (\Exception $e) {
                Log::error("CARBON DATE ERROR in report: " . $e->getMessage());
            }
        }
        
        // Filter Shift
        if (!empty($shifts)) {
             $shifts = array_map('intval', array_filter($shifts)); 
             if (!empty($shifts)) {
                 $query->whereIn('shift', $shifts);
             }
        }
        
        // 🎯 KOREKSI UTAMA: Filter Jenis Transaksi
        // Hanya tambahkan kondisi WHERE jika user memilih 'BBM' atau 'Barang'.
        // Jika user memilih 'Semua', kita lewati filter ini agar semua data diambil.
        if ($jenis && $jenis !== 'Semua') {
            $query->where('jenis', $jenis);
        }
        
        // 3. Ambil Hasil
        $transactions = $query->orderBy('tanggal', 'desc')->get();

        return response()->json(['data' => $transactions]);
    }
}