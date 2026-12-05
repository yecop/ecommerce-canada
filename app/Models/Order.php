<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'subtotal',
        'discount_amount',
        'total_amount',
        'coupon_id',
        'status',
    ];

    // Un pedido tiene muchos ítems (detalle)
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Un pedido puede pertenecer a un usuario registrado
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un pedido puede tener un cupón aplicado
    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }
}