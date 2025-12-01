<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tank extends Model
{
    protected $fillable = [
        'name',
        'fuel_type',
        'capacity_liters',
        'system_stock',
        'actual_stock'
    ];


       public function deliveries(): HasMany
    {
        // Hubungkan Tank dengan banyak TankDelivery melalui 'tank_id'
        return $this->hasMany(TankDelivery::class, 'tank_id');
    }
}

