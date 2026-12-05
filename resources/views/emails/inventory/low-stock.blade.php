# Alerta de Inventario Bajo

Hola Administrador,

El sistema ha detectado que los siguientes productos han alcanzado o caído por debajo de su umbral de stock mínimo. Te recomendamos reabastecerlos pronto para no perder ventas.


| Producto (EN) | Stock Actual | Umbral Mínimo |
|:--------------|:------------:|:-------------:|
@foreach($products as $product)
| {{ $product->getTranslation('name', 'en') }} | {{ $product->stock_quantity }} | {{ $product->low_stock_threshold }} |
@endforeach



Gestionar Inventario


Gracias,
{{ config('app.name') }}