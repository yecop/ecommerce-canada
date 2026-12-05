<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Product;
use App\Models\ProductType;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;

class ProductManager extends Component
{
    use WithFileUploads;

    // Relaciones
    public $product_type_id = '';

    // Traducciones
    public $name_en = ''; public $name_es = ''; public $name_fr = '';
    public $desc_en = ''; public $desc_es = ''; public $desc_fr = '';

    // Datos financieros e inventario (Input en decimales)
    #[Validate('required|numeric|min:0.01')]
    public $price_input = ''; 

    #[Validate('required|integer|min:0')]
    public $stock_quantity = 0;

    #[Validate('required|integer|min:1')]
    public $low_stock_threshold = 5;

    // Imagen
    #[Validate('nullable|image|max:2048')] // Máximo 2MB
    public $image;

    public function save()
    {
        $this->validate([
            'product_type_id' => 'required|exists:product_types,id',
            'name_en' => 'required|string|max:255',
            'name_es' => 'required|string|max:255',
            'name_fr' => 'required|string|max:255',
        ]);

        // 1. Manejo de la Imagen Local
        $imagePath = null;
        if ($this->image) {
            // Se guarda en storage/app/public/products
            $imagePath = $this->image->store('products', 'public');
        }

        // 2. Transformación de Moneda (CAD a Centavos)
        // Usamos round() antes de intval() para evitar errores de precisión de punto flotante en PHP
        $priceInCents = (int) round($this->price_input * 100);

        // 3. Persistencia en Base de Datos
        Product::create([
            'product_type_id' => $this->product_type_id,
            'name' => [
                'en' => $this->name_en, 'es' => $this->name_es, 'fr' => $this->name_fr,
            ],
            'description' => [
                'en' => $this->desc_en, 'es' => $this->desc_es, 'fr' => $this->desc_fr,
            ],
            'price' => $priceInCents,
            'stock_quantity' => $this->stock_quantity,
            'low_stock_threshold' => $this->low_stock_threshold,
            'image_path' => $imagePath,
            'is_active' => true,
        ]);

        $this->reset(); // Limpia el formulario
        session()->flash('message', 'Producto registrado correctamente.');
    }

    public function render()
    {
        return view('livewire.admin.product-manager', [
            'products' => Product::with('type')->latest()->get(),
            'types' => ProductType::all(),
        ])->layout('components.admin-layout');
    }
}