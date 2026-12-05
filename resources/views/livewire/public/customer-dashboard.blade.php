<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Mi Historial de Compras</h1>
    <p class="text-gray-600 mb-8">Consulta el estado de tus pedidos recientes y descarga tus recibos.</p>

    <!-- Vista Detallada de un Pedido Seleccionado -->
    @if($selectedOrder)
        <div class="bg-white p-6 rounded-lg shadow-md border-t-4 border-blue-600 mb-8 relative">
            <button wire:click="closeDetails" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b pb-4 mb-6">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Pedido #{{ $selectedOrder->id }}</h2>
                    <p class="text-sm text-gray-500">Realizado el {{ $selectedOrder->created_at->format('d/m/Y H:i A') }}</p>
                </div>
                
                <a href="{{ route('customer.receipt.pdf', $selectedOrder->id) }}" target="_blank" class="mt-4 md:mt-0 inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    Descargar Recibo PDF
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-gray-50 p-4 rounded-md">
                    <h3 class="font-semibold text-gray-700 mb-2">Dirección de Envío</h3>
                    <p class="text-sm text-gray-600">{{ $selectedOrder->shipping_address }}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-md">
                    <h3 class="font-semibold text-gray-700 mb-2">Resumen Financiero</h3>
                    <div class="text-sm flex justify-between py-1">
                        <span>Subtotal:</span>
                        <span class="font-medium">${{ number_format($selectedOrder->subtotal / 100, 2) }} CAD</span>
                    </div>
                    @if($selectedOrder->discount_amount > 0)
                        <div class="text-sm flex justify-between py-1 text-green-600">
                            <span>Descuento:</span>
                            <span class="font-medium">-${{ number_format($selectedOrder->discount_amount / 100, 2) }} CAD</span>
                        </div>
                    @endif
                    <div class="text-base font-bold flex justify-between border-t pt-2 mt-2">
                        <span>Total Pagado:</span>
                        <span>${{ number_format($selectedOrder->total_amount / 100, 2) }} CAD</span>
                    </div>
                </div>
            </div>

            <!-- Tabla de Productos -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">Producto</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-gray-600 uppercase">Cantidad</th>
                            <th class="px-4 py-3 text-right text-xs font-bold text-gray-600 uppercase">Precio</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($selectedOrder->items as $item)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-900 font-medium">
                                    {{ $item->product ? $item->product->getTranslation('name', app()->getLocale()) : 'Producto Descontinuado' }}
                                </td>
                                <td class="px-4 py-3 text-sm text-center text-gray-600">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-sm text-right font-medium text-gray-900">${{ number_format($item->unit_price / 100, 2) }} CAD</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Tabla de Listado de Pedidos -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"># Pedido</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">#{{ $order->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $order->created_at->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                ">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">${{ number_format($order->total_amount / 100, 2) }} CAD</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button wire:click="viewOrderDetails({{ $order->id }})" class="text-blue-600 hover:text-blue-900">Ver Detalles</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                Aún no has realizado ninguna compra en nuestra tienda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-200">
            {{ $orders->links() }}
        </div>
    </div>
</div>