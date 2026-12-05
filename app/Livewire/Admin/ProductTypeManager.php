<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\ProductType;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;

class ProductTypeManager extends Component
{
    // Validamos que los tres idiomas sean obligatorios
    #[Validate('required|min:2')]
    public $name_en = '';

    #[Validate('required|min:2')]
    public $name_es = '';

    #[Validate('required|min:2')]
    public $name_fr = '';

    public function save()
    {
        $this->validate();

        // Generamos el slug usando el nombre en inglés como base
        $slug = Str::slug($this->name_en);

        ProductType::create([
            'name' => [
                'en' => $this->name_en,
                'es' => $this->name_es,
                'fr' => $this->name_fr,
            ],
            'slug' => $slug,
        ]);

        $this->reset(['name_en', 'name_es', 'name_fr']);
        
        // Aquí podríamos disparar un evento para mostrar un mensaje de éxito
        session()->flash('message', 'Categoría creada con éxito.');
    }

    public function render()
    {
        return view('livewire.admin.product-type-manager', [
            'types' => ProductType::latest()->get()
        ])->layout('components.admin-layout'); 
    }
}