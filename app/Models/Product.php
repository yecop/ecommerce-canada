<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Product extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'product_type_id', 
        'name', 
        'description', 
        'price',
        'stock_quantity', 
        'low_stock_threshold', 
        'image_path', 
        'is_active'
    ];

    public $translatable = ['name', 'description'];

    // Relación: Un producto pertenece a un tipo de producto
    public function type()
    {
        return $this->belongsTo(ProductType::class, 'product_type_id');
    }

    // Relación: Un producto puede tener muchos cupones específicos
    public function coupons()
    {
        return $this->belongsToMany(Coupon::class);
    }
}