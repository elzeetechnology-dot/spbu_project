<?php
// app/Models/Transaction.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'tanggal', 'shift', 'jenis', 'product',
        'totalLiterUnitJual', 'hargaPerLiterUnit', 'totalPenjualan',
        'keuntungan', 'stokAkhir', 'modalKas', 'hargaBeliBarang'
    ];
}