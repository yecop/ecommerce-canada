<div>
    <x-slot name="header">Gestión de Productos</x-slot>

    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded shadow">
            {{ session('message') }}
        </div>
    @endif

    <div class="bg-white p-6 rounded shadow mb-8">
        <h3 class="text-lg font-medium mb-4 text-gray-800">Registrar Nuevo Producto</h3>
        
        <form wire:submit="save" class="space-y-6">
            
            <!-- Categoría, Precio e Inventario -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 pb-4 border-b">
                <div>
                    <label class="block text-sm font-medium">Categoría</label>
                    <select wire:model="product_type_id" class="mt-1 block w-full rounded border-gray-300">
                        <option value="">Seleccione...</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}">{{ $type->getTranslation('name', 'en') }}</option>
                        @endforeach
                    </select>
                    @error('product_type_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium">Precio (CAD $)</label>
                    <input type="number" step="0.01" wire:model="price_input" placeholder="Ej: 25.50" class="mt-1 block w-full rounded border-gray-300">
                    @error('price_input') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium">Stock Inicial</label>
                    <input type="number" wire:model="stock_quantity" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium">Alerta de Stock Bajo</label>
                    <input type="number" wire:model="low_stock_threshold" class="mt-1 block w-full rounded border-gray-300">
                </div>
            </div>

            <!-- Nombres (Multilingüe) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium">Nombre (EN)</label>
                    <input type="text" wire:model="name_en" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium">Nombre (ES)</label>
                    <input type="text" wire:model="name_es" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium">Nombre (FR)</label>
                    <input type="text" wire:model="name_fr" class="mt-1 block w-full rounded border-gray-300">
                </div>
            </div>

            <!-- Carga de Imagen con Previsualización -->
            <div class="pt-4 border-t">
                <label class="block text-sm font-medium">Fotografía del Producto</label>
                <input type="file" wire:model="image" accept="image/*" class="mt-1 block w-full">
                
                <div wire:loading wire:target="image" class="text-sm text-blue-500 mt-2">Cargando imagen...</div>
                
                @if ($image)
                    <div class="mt-2">
                        <span class="text-sm text-gray-500 block mb-1">Previsualización:</span>
                        <img src="{{ $image->temporaryUrl() }}" class="h-32 object-cover rounded shadow">
                    </div>
                @endif
                @error('image') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="bg-gray-900 text-white py-2 px-6 rounded hover:bg-gray-800 transition">
                Guardar Producto
            </button>
        </form>
    </div>

    <!-- Lista de Productos (Resumen) -->
    <div class="bg-white p-6 rounded shadow overflow-x-auto">
        <h3 class="text-lg font-medium mb-4">Catálogo Actual</h3>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Producto (EN)</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Categoría</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Precio (CAD)</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($products as $product)
                    <tr>
                        <td class="px-6 py-4 flex items-center space-x-3">
                            @if($product->image_path)
                                <img src="{{ asset('storage/' . $product->image_path) }}" class="h-10 w-10 object-cover rounded">
                            @endif
                            <span class="font-medium text-gray-900">{{ $product->getTranslation('name', 'en') }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm">{{ $product->type->getTranslation('name', 'en') }}</td>
                        <!-- Decodificamos los centavos para la vista: 1599 / 100 = 15.99 -->
                        <td class="px-6 py-4 text-sm font-semibold text-green-700">${{ number_format($product->price / 100, 2) }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $product->stock_quantity <= $product->low_stock_threshold ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                {{ $product->stock_quantity }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>