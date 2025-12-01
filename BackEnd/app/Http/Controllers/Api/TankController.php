<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tank; // Pastikan Model Tank diimpor
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator; // Diperlukan untuk validasi

class TankController extends Controller
{
    /**
     * Mengambil daftar tangki untuk mengisi dropdown.
     * Maps to: GET /api/tanks
     */
    public function index()
    {
        // Mengambil 'name' sebagai nama fisik tangki dan 'fuel_type'
        $tanks = Tank::select('id', 'name AS nama_tangki', 'fuel_type')->get();

        return response()->json([
            'status' => 'success',
            'data' => $tanks
        ]);
    }
    
    /**
     * Memperbarui stok aktual tangki BBM.
     * Maps to: PUT /api/tanks/{tank}/stock
     */
    public function updateStock(Request $request, Tank $tank)
    {
        // 1. Validasi Input
        $validator = Validator::make($request->all(), [
            // Memastikan data actual_stock yang diterima adalah numerik
            'actual_stock' => 'required|numeric|min:0', 
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Validasi Gagal', 'errors' => $validator->errors()], 422);
        }

        // 2. Perbarui Data
        // Catatan: {tank} otomatis dibinding ke model Tank berdasarkan ID dari URL
        $tank->actual_stock = $request->actual_stock;
        $tank->save();

        // 3. Respon Sukses
        return response()->json([
            'message' => 'Stok tangki berhasil diperbarui',
            'tank' => $tank
        ], 200);
    }
}