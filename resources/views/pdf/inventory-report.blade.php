<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Inventario</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            color: #1e3a8a;
        }
        .date {
            text-align: right;
            font-size: 10px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f3f4f6;
            font-weight: bold;
            color: #111;
        }
        .low-stock {
            color: #dc2626;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Reporte General de Inventario</h1>
        <p>eCommerce Canadá - Sistema de Gestión</p>
    </div>
    
    <div class="date">
        Generado el: {{ now()->format('d/m/Y H:i:s') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto (EN)</th>
                <th>Categoría</th>
                <th>Precio (CAD)</th>
                <th>Stock</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->getTranslation('name', 'en') }}</td>
                    <td>{{ $product->type ? $product->type->getTranslation('name', 'en') : 'N/A' }}</td>
                    <td>${{ number_format($product->price / 100, 2) }}</td>
                    <td class="{{ $product->stock_quantity <= $product->low_stock_threshold ? 'low-stock' : '' }}">
                        {{ $product->stock_quantity }}
                    </td>
                    <td>{{ $product->is_active ? 'Activo' : 'Inactivo' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>