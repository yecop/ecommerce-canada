<div>
    <x-slot name="header">Gestión de Pedidos</x-slot>

    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- Vista de Detalles del Pedido Seleccionado -->
    @if($selectedOrder)
        <div class="bg-white p-6 rounded-lg shadow-md border-t-4 border-blue-600 mb-8 relative">
            <button wire:click="closeDetails" class="absolute top-4 right-4 text-gray-500 hover:text-gray-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            
            <h2 class="text-xl font-bold text-gray-900 mb-6">Detalle del Pedido #{{ $selectedOrder->id }}</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-6">
                <!-- Información del Cliente -->
                <div class="bg-gray-50 p-4 rounded border">
                    <h3 class="font-semibold text-gray-700 border-b pb-2 mb-3">Información del Cliente</h3>
                    <p class="text-sm"><span class="font-medium text-gray-900">Nombre:</span> {{ $selectedOrder->customer_name }}</p>
                    <p class="text-sm mt-1"><span class="font-medium text-gray-900">Correo:</span> {{ $selectedOrder->customer_email }}</p>
                    <p class="text-sm mt-1"><span class="font-medium text-gray-900">Teléfono:</span> {{ $selectedOrder->customer_phone ?: 'No registrado' }}</p>
                    <p class="text-sm mt-1"><span class="font-medium text-gray-900">Dirección de Envío:</span> {{ $selectedOrder->shipping_address }}</p>
                    <p class="text-sm mt-1"><span class="font-medium text-gray-900">Fecha:</span> {{ $selectedOrder->created_at->format('d/m/Y H:i A') }}</p>
                </div>

                <!-- Resumen Financiero -->
                <div class="bg-gray-50 p-4 rounded border">
                    <h3 class="font-semibold text-gray-700 border-b pb-2 mb-3">Resumen Financiero</h3>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal:</span>
                        <span class="font-medium text-gray-900">${{ number_format($selectedOrder->subtotal / 100, 2) }} CAD</span>
                    </div>
                    @if($selectedOrder->discount_amount > 0)
                        <div class="flex justify-between text-sm mt-1 text-green-600">
                            <span>Descuento ({{ $selectedOrder->coupon ? $selectedOrder->coupon->code : 'Cupón' }}):</span>
                            <span>-${{ number_format($selectedOrder->discount_amount / 100, 2) }} CAD</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-base font-bold mt-3 pt-2 border-t">
                        <span class="text-gray-900">Total:</span>
                        <span class="text-gray-900">${{ number_format($selectedOrder->total_amount / 100, 2) }} CAD</span>
                    </div>
                </div>
            </div>

            <!-- Lista de Productos (Items) -->
            <h3 class="font-semibold text-gray-700 border-b pb-2 mb-3">Artículos del Pedido</h3>
            <div class="overflow-x-auto border rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">Producto</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-gray-600 uppercase">Cant.</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-600 uppercase">Precio Unit.</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-600 uppercase">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($selectedOrder->items as $item)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-900 font-medium">
                                    {{ $item->product ? $item->product->getTranslation('name', 'en') : 'Producto Eliminado' }}
                                </td>
                                <td class="px-4 py-3 text-sm text-center text-gray-600">
                                    {{ $item->quantity }}
                                </td>
                                <td class="px-4 py-3 text-sm text-right text-gray-600">
                                    ${{ number_format($item->unit_price / 100, 2) }}
                                </td>
                                <td class="px-4 py-3 text-sm text-right font-medium text-gray-900">
                                    ${{ number_format(($item->quantity * $item->unit_price) / 100, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Tabla Principal de Pedidos -->
    <div class="bg-white rounded shadow-sm border border-gray-200 overflow-hidden">
        
        <!-- Barra de Búsqueda -->
        <div class="p-4 bg-gray-50 border-b border-gray-200">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar por cliente, correo o #ID..." class="w-full md:w-1/3 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Cliente</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Total (CAD)</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Estado Operativo</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">#{{ $order->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $order->customer_name }}</div>
                                <div class="text-xs text-gray-500">{{ $order->customer_email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $order->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-700">
                                ${{ number_format($order->total_amount / 100, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <!-- Selector para cambiar el estado rápidamente -->
                                <select wire:change="updateStatus({{ $order->id }}, $event.target.value)" class="rounded border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500
                                    {{ $order->status === 'pending' ? 'bg-yellow-50 text-yellow-800' : '' }}
                                    {{ $order->status === 'processing' ? 'bg-blue-50 text-blue-800' : '' }}
                                    {{ $order->status === 'completed' ? 'bg-green-50 text-green-800' : '' }}
                                    {{ $order->status === 'cancelled' ? 'bg-red-50 text-red-800' : '' }}
                                ">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Procesando</option>
                                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completado</option>
                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                                </select>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <button wire:click="viewDetails({{ $order->id }})" class="text-blue-600 hover:text-blue-900 font-medium">Ver Detalles</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                No se encontraron pedidos en la base de datos.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Paginación -->
        <div class="p-4 border-t border-gray-200">
            {{ $orders->links() }}
        </div>
    </div>
</div>