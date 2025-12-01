<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Import untuk relasi

class AdjustmentDetail extends Model
{ 
    use HasFactory;
    
    // Pastikan nama tabel benar, terutama jika menggunakan snake_case non-standar
    protected $table = 'adjustment_details'; 
    
    protected $fillable = [
        'adjustment_id',
        'product_code',
        'product_name',
        'unit',
        // --- KOLOM OIL MOVEMENT ---
        'stok_awal', 
        'penerimaan',
        'penjualan',
        'stok_fisik',
        // --- KOLOM ADJUSTMENT UTAMA ---
        'quantity', // Ini adalah selisih/varian
        'price',
        'sub_total',
        'detail_description',
    ];

    /**
     * Relasi: Setiap detail milik satu laporan Adjustment.
     */
    public function adjustment(): BelongsTo
    {
        // 💡 Relasi ini diperlukan untuk query whereHas di Controller.
        return $this->belongsTo(Adjustment::class, 'adjustment_id');
    }
}