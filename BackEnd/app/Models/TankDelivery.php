<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TankDelivery extends Model
{
    protected $fillable = [
        'tanggal',
        'waktu',
        'jenis_bbm',
        'tipe_transaksi',
        'volume',
        'tank_id',
        'catatan'
        
    ];

    public function tank()
    {
        return $this->belongsTo(Tank::class, 'tank_id');
    }
}

