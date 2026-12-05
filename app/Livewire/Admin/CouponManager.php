<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Coupon;
use App\Models\Product;
use Livewire\Attributes\Validate;

class CouponManager extends Component
{
    #[Validate('required|string|unique:coupons,code')]
    public $code = '';

    #[Validate('required|in:fixed,percent')]
    public $type = 'percent';

    #[Validate('required|numeric|min:1')]
    public $value_input = '';

    public $min_purchase_input = '';
    public $max_uses = '';
    public $valid_from = '';
    public $valid_until = '';

    // Array para almacenar los IDs de los productos específicos (si aplica)
    public $selected_products = [];

    public function save()
    {
        $this->validate();

        // Validación adicional: si es porcentaje, no debe pasar de 100
        if ($this->type === 'percent' && $this->value_input > 100) {
            $this->addError('value_input', 'El porcentaje no puede ser mayor a 100.');
            return;
        }

        // 1. Transformación de Valores Financieros
        $value = $this->type === 'fixed' 
            ? (int) round($this->value_input * 100) 
            : (int) $this->value_input;
            
        $minPurchase = $this->min_purchase_input 
            ? (int) round($this->min_purchase_input * 100) 
            : null;

        // 2. Persistencia del Cupón
        $coupon = Coupon::create([
            'code' => strtoupper($this->code), // Estandarizamos a mayúsculas
            'type' => $this->type,
            'value' => $value,
            'min_purchase_amount' => $minPurchase,
            'max_uses' => $this->max_uses ?: null,
            'valid_from' => $this->valid_from ?: null,
            'valid_until' => $this->valid_until ?: null,
        ]);

        // 3. Sincronización de Productos Restringidos (Tabla Pivote)
        if (!empty($this->selected_products)) {
            $coupon->products()->sync($this->selected_products);
        }

        $this->reset([
            'code', 'type', 'value_input', 'min_purchase_input', 
            'max_uses', 'valid_from', 'valid_until', 'selected_products'
        ]);
        
        session()->flash('message', 'Cupón creado y reglas aplicadas con éxito.');
    }

    public function render()
    {
        return view('livewire.admin.coupon-manager', [
            'coupons' => Coupon::with('products')->latest()->get(),
            'catalog' => Product::where('is_active', true)->get(),
        ])->layout('components.admin-layout');
    }
}