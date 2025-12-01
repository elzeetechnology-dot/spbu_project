<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TankDelivery;
use App\Models\Tank;
use Illuminate\Support\Facades\Log; // BARIS INI DITAMBAHKAN UNTUK MEMPERBAIKI ERROR

class TankDeliveryController extends Controller
{
    // Simpan transaksi Tank Delivery
    public function store(Request $request)
    {
        // 1. Validasi semua data yang diperlukan
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'waktu' => 'required',
            'jenis_bbm' => 'required|string',
            'tipe_transaksi' => 'required|string',
            'volume' => 'required|numeric|min:0.01',
            'tank_id' => 'required|exists:tanks,id', // Memastikan tank_id ada
            'catatan' => 'nullable|string',
            // Pastikan 'verified' tidak termasuk dalam request karena ini internal
        ]);
        
        // 2. Gabungkan data yang divalidasi dengan status default (verified = false)
        $deliveryData = array_merge($validated, [
            'verified' => false,
        ]);

        // 3. Buat entri TankDelivery dengan data LENGKAP
        $delivery = TankDelivery::create($deliveryData);

        // 4. Update actual_stock tangki (Logika Anda yang benar)
        $tank = Tank::find($delivery->tank_id);
        
        if ($tank) {
            if ($delivery->tipe_transaksi === 'masuk') {
                $tank->actual_stock += $delivery->volume;
            } else {
                // Tambahkan pengecekan agar stok tidak menjadi negatif (opsional namun disarankan)
                $tank->actual_stock -= $delivery->volume;
            }
            $tank->save();
        } else {
             // Opsional: Log error jika tank tidak ditemukan (meskipun harusnya tidak terjadi karena exists:tanks,id)
             Log::error("Tank ID {$delivery->tank_id} not found during stock update.");
        }
        

        // 5. Kembalikan response sukses
        return response()->json($delivery, 201);
    }

    // Ambil semua delivery
    public function index()
    {
        $deliveries = TankDelivery::with('tank')->orderByDesc('tanggal')->get();
        return response()->json($deliveries);
    }

    // Ambil monitoring tangki
    public function monitors()
    {
        $tanks = Tank::all();
        $data = $tanks->map(function($tank) {
            $difference = $tank->actual_stock - $tank->system_stock;
            $percentage = $tank->capacity_liters > 0 ? ($tank->actual_stock / $tank->capacity_liters) * 100 : 0;
            return [
                'id' => $tank->id,
                'fuel_type' => $tank->fuel_type,
                'capacity_liters' => $tank->capacity_liters,
                'system_stock' => $tank->system_stock,
                'actual_stock' => $tank->actual_stock,
                'difference' => $difference,
                'percentage' => $percentage
            ];
        });
        return response()->json($data);
    }

    public function verify($id)
    {
        $delivery = TankDelivery::findOrFail($id);

        $delivery->verified = true;
        $delivery->save();

        return response()->json([
            'message' => 'Delivery verified successfully',
            'data' => $delivery
        ]);
    }

    public function unverify($id)
    {
        $delivery = TankDelivery::findOrFail($id);

        $delivery->verified = false;
        $delivery->save();

        return response()->json([
            'message' => 'Delivery unverified',
            'data' => $delivery
        ]);
    }
}