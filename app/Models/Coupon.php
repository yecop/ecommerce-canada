<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 
        'type', 
        'value', 
        'min_purchase_amount',
        'max_uses', 
        'used_count', 
        'valid_from', 
        'valid_until'
    ];

    // Casteamos las fechas para que Laravel las maneje como objetos Carbon
    protected $casts = [
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
    ];

    // Relación: Un cupón puede estar restringido a varios productos
    public function products()
    {
        return $this->belongsToMany(Product::class);
    }
}