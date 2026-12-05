<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InventoryExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Traemos los productos con su categoría (eager loading) para optimizar consultas
        return Product::with('type')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Categoría (EN)',
            'Nombre del Producto (EN)',
            'Nombre del Producto (ES)',
            'Precio (CAD)',
            'Stock Actual',
            'Umbral Mínimo',
            'Estado'
        ];
    }

    public function map($product): array
    {
        return [
            $product->id,
            $product->type ? $product->type->getTranslation('name', 'en') : 'N/A',
            $product->getTranslation('name', 'en'),
            $product->getTranslation('name', 'es'),
            // Convertimos los centavos a decimales para el reporte
            number_format($product->price / 100, 2),
            $product->stock_quantity,
            $product->low_stock_threshold,
            $product->is_active ? 'Activo' : 'Inactivo',
        ];
    }
}