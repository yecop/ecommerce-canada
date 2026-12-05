<div>
    <x-slot name="header">Motor de Cupones</x-slot>

    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded shadow">
            {{ session('message') }}
        </div>
    @endif

    <div class="bg-white p-6 rounded shadow mb-8">
        <h3 class="text-lg font-medium mb-4">Configurar Nueva Regla</h3>
        
        <form wire:submit="save" class="space-y-6">
            
            <!-- Configuración Base -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pb-4 border-b">
                <div>
                    <label class="block text-sm font-medium">Código Promocional</label>
                    <input type="text" wire:model="code" placeholder="Ej: VERANO2026" class="mt-1 block w-full uppercase rounded border-gray-300">
                    @error('code') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium">Tipo de Descuento</label>
                    <select wire:model="type" class="mt-1 block w-full rounded border-gray-300">
                        <option value="percent">Porcentaje (%)</option>
                        <option value="fixed">Monto Fijo (CAD $)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Valor</label>
                    <input type="number" step="0.01" wire:model="value_input" class="mt-1 block w-full rounded border-gray-300">
                    @error('value_input') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Reglas y Límites -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 pb-4 border-b">
                <div>
                    <label class="block text-sm font-medium">Compra Mínima (CAD $)</label>
                    <input type="number" step="0.01" wire:model="min_purchase_input" placeholder="Opcional" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium">Límite de Usos Totales</label>
                    <input type="number" wire:model="max_uses" placeholder="Infinito si está vacío" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium">Válido Desde</label>
                    <input type="datetime-local" wire:model="valid_from" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium">Válido Hasta</label>
                    <input type="datetime-local" wire:model="valid_until" class="mt-1 block w-full rounded border-gray-300">
                </div>
            </div>

            <!-- Restricción por Productos -->
            <div class="pt-2">
                <label class="block text-sm font-medium text-gray-700">Restringir a Productos Específicos (Dejar vacío para aplicar a todo el carrito)</label>
                <select wire:model="selected_products" multiple class="mt-1 block w-full rounded border-gray-300 h-32">
                    @foreach($catalog as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->getTranslation('name', 'en') }} - ${{ number_format($product->price / 100, 2) }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">Mantén presionado Ctrl (Windows) o Cmd (Mac) para seleccionar varios.</p>
            </div>

            <button type="submit" class="bg-gray-900 text-white py-2 px-6 rounded hover:bg-gray-800">
                Crear Regla de Cupón
            </button>
        </form>
    </div>

    <!-- Lista de Cupones -->
    <div class="bg-white p-6 rounded shadow overflow-x-auto">
        <h3 class="text-lg font-medium mb-4">Cupones Activos</h3>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Código</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Beneficio</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usos</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Expiración</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($coupons as $coupon)
                    <tr>
                        <td class="px-6 py-4 font-bold text-gray-900">{{ $coupon->code }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $coupon->type === 'percent' ? $coupon->value . '%' : '$' . number_format($coupon->value / 100, 2) . ' CAD' }}
                            @if($coupon->products->count() > 0)
                                <span class="block text-xs text-blue-600">Restringido a {{ $coupon->products->count() }} producto(s)</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm">
                            {{ $coupon->used_count }} / {{ $coupon->max_uses ?? '∞' }}
                        </td>
                        <td class="px-6 py-4 text-sm {{ $coupon->valid_until && $coupon->valid_until->isPast() ? 'text-red-500' : 'text-green-600' }}">
                            {{ $coupon->valid_until ? $coupon->valid_until->format('Y-m-d H:i') : 'Sin expiración' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>