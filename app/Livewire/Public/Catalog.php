<?php

namespace App\Livewire\Public;

use Livewire\Component;
use App\Models\Product;
use App\Models\ProductType;
use App\Services\CartService;

class Catalog extends Component
{
    // Aquí declaramos la variable que la vista está buscando.
    // Inicia en null para mostrar "Todos los Productos" por defecto.
    public $selectedCategory = null;

    /**
     * Agrega un producto al carrito utilizando nuestro CartService
     */
    public function addToCart(int $productId, CartService $cartService)
    {
        $cartService->add($productId);
        
        // Disparamos un evento para que el icono del carrito en el navbar (layouts.app) se actualice
        $this->dispatch('cart-updated'); 
        
        // Mensaje flash de éxito
        session()->flash('message', 'Producto agregado al carrito exitosamente.');
    }

    /**
     * Renderiza la vista pasando los productos (filtrados) y las categorías disponibles
     */
    public function render()
    {
        // 1. Consulta base: Solo productos activos y con stock
        $query = Product::where('is_active', true)->where('stock_quantity', '>', 0);

        // 2. Si el usuario hizo clic en una categoría (mutando $selectedCategory), aplicamos el filtro
        if ($this->selectedCategory) {
            $query->where('product_type_id', $this->selectedCategory);
        }

        // 3. Enviamos los datos a la vista
        return view('livewire.public.catalog', [
            'products' => $query->latest()->get(),
            'categories' => ProductType::all(),
        ])->layout('layouts.app'); // Usamos nuestro layout público profesional
    }
}