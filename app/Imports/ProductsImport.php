<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\ProductType;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;

class ProductsImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                // 1. Validar que la fila no esté vacía (revisando una columna clave como el nombre en inglés)
                if (!isset($row['name_en']) || empty($row['name_en'])) {
                    continue;
                }

                // 2. Gestión del Tipo de Producto (Categoría)
                $typeNameEn = $row['category_en'] ?? 'General';
                $typeSlug = Str::slug($typeNameEn);

                // Buscamos la categoría por slug, si no existe, la creamos al vuelo
                $productType = ProductType::firstOrCreate(
                    ['slug' => $typeSlug],
                    [
                        'name' => [
                            'en' => $typeNameEn,
                            'es' => $row['category_es'] ?? $typeNameEn,
                            'fr' => $row['category_fr'] ?? $typeNameEn,
                        ]
                    ]
                );

                // 3. Conversión de Precio (CAD a Centavos)
                $priceInput = floatval($row['price_cad'] ?? 0);
                $priceInCents = (int) round($priceInput * 100);

                // 4. Inserción del Producto
                Product::create([
                    'product_type_id' => $productType->id,
                    'name' => [
                        'en' => $row['name_en'],
                        'es' => $row['name_es'] ?? $row['name_en'],
                        'fr' => $row['name_fr'] ?? $row['name_en'],
                    ],
                    'description' => [
                        'en' => $row['description_en'] ?? '',
                        'es' => $row['description_es'] ?? '',
                        'fr' => $row['description_fr'] ?? '',
                    ],
                    'price' => $priceInCents,
                    'stock_quantity' => intval($row['stock'] ?? 0),
                    'low_stock_threshold' => intval($row['low_stock_alert'] ?? 5),
                    'is_active' => true,
                ]);
            }
        });
    }
}