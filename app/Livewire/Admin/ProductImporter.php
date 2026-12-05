<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductsImport;
use Illuminate\Support\Facades\Log;

class ProductImporter extends Component
{
    use WithFileUploads;

    public $file;

    public function import()
    {
        // Validamos que sea un archivo de Excel o CSV
        $this->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240', // Máximo 10MB
        ]);

        try {
            // Ejecutamos la importación
            Excel::import(new ProductsImport, $this->file);

            $this->reset('file');
            session()->flash('message', '¡Carga masiva completada con éxito! El inventario ha sido actualizado.');
            
        } catch (\Exception $e) {
            Log::error('Error en carga masiva de productos: ' . $e->getMessage());
            session()->flash('error', 'Hubo un problema al procesar el archivo. Revisa que las cabeceras coincidan con el formato requerido. Detalle: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.admin.product-importer')->layout('components.admin-layout');
    }
}