<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adjustment extends Model
{
    use HasFactory;
    
    // 1. NAMA TABEL: Ganti 'inventory_adjustments' jika nama tabel Anda berbeda
    protected $table = 'inventory_adjustments'; 
    
    // 2. FILLABLE: Kolom yang boleh diisi melalui ::create() atau ::update()
    protected $fillable = [
        'noRef',
        'transaction_date',
        'status',
        'warehouse_name',         
        'header_description',
        'created_by_user',       
        'department_name',        
        'project_name',
    ];

    // 3. CASTS: Mengubah tipe kolom saat dibaca
    protected $casts = [
        'transaction_date' => 'date',
    ];

    // 4. RELASI
    public function details()
    {
        return $this->hasMany(AdjustmentDetail::class, 'adjustment_id');
    }
}