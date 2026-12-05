<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class ProductType extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = ['name', 'slug'];
    
    // Aquí le decimos al paquete qué campos son dinámicos/multi-idioma
    public $translatable = ['name'];

    // Relación: Un tipo de producto tiene muchos productos
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}