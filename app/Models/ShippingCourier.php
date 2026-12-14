<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingCourier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'base_fee',
        'per_km',
        'is_active',
    ];

    protected $casts = [
        'base_fee' => 'decimal:2',
        'per_km' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Tarif ongkir dinamis: biaya dasar + tarif per km × jarak.
     */
    public function costFor(float $distance): float
    {
        return round((float) $this->base_fee + (float) $this->per_km * $distance, 2);
    }
}
