<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Tu Carrito de Compras</h1>

    @if(empty($cartItems))
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <svg class="mx-auto h-24 w-24 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            <h2 class="text-2xl font-medium text-gray-900 mb-4">Tu carrito está vacío</h2>
            <p class="text-gray-500 mb-8">Parece que aún no has agregado ningún producto a tu carrito.</p>
            <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                Seguir Comprando
            </a>
        </div>
    @else
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Lista de Productos -->
            <div class="lg:w-2/3 bg-white rounded-lg shadow overflow-hidden">
                <ul role="list" class="divide-y divide-gray-200">
                    @foreach($cartItems as $item)
                        <li class="p-6 flex flex-col sm:flex-row sm:items-center">
                            <div class="flex-shrink-0 mb-4 sm:mb-0">
                                @if($item['product']->image_path)
                                    <img src="{{ asset('storage/' . $item['product']->image_path) }}" alt="{{ $item['product']->getTranslation('name', app()->getLocale()) }}" class="w-24 h-24 rounded-md object-cover">
                                @else
                                    <div class="w-24 h-24 rounded-md bg-gray-200 flex items-center justify-center text-gray-400 text-xs">Sin imagen</div>
                                @endif
                            </div>

                            <div class="sm:ml-6 flex-1">
                                <div class="flex justify-between">
                                    <h3 class="text-lg font-medium text-gray-900">
                                        {{ $item['product']->getTranslation('name', app()->getLocale()) }}
                                    </h3>
                                    <p class="text-lg font-bold text-gray-900">
                                        ${{ number_format($item['line_total'] / 100, 2) }}
                                    </p>
                                </div>
                                <p class="mt-1 text-sm text-gray-500">
                                    Precio unitario: ${{ number_format($item['product']->price / 100, 2) }}
                                </p>

                                <div class="mt-4 flex items-center justify-between">
                                    <div class="flex items-center border border-gray-300 rounded-md">
                                        <button wire:click="updateQuantity({{ $item['product']->id }}, {{ $item['quantity'] - 1 }})" class="px-3 py-1 text-gray-600 hover:bg-gray-100">-</button>
                                        <span class="px-4 py-1 border-x border-gray-300 font-medium">{{ $item['quantity'] }}</span>
                                        <button wire:click="updateQuantity({{ $item['product']->id }}, {{ $item['quantity'] + 1 }})" class="px-3 py-1 text-gray-600 hover:bg-gray-100">+</button>
                                    </div>
                                    
                                    <button wire:click="removeItem({{ $item['product']->id }})" class="text-sm font-medium text-red-600 hover:text-red-500">
                                        Eliminar
                                    </button>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Resumen Financiero y Cupones -->
            <div class="lg:w-1/3">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-medium text-gray-900 mb-6">Resumen del Pedido</h2>
                    
                    @if(!$appliedCoupon)
                        <form wire:submit="applyCoupon" class="mb-6 pb-6 border-b border-gray-200">
                            <label for="couponCode" class="block text-sm font-medium text-gray-700 mb-2">¿Tienes un cupón de descuento?</label>
                            <div class="flex gap-2">
                                <input type="text" id="couponCode" wire:model="couponCode" class="block w-full rounded-md border-gray-300 uppercase shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" placeholder="EJ: VERANO2026">
                                <button type="submit" class="bg-gray-900 text-white px-4 py-2 rounded-md hover:bg-gray-800 text-sm font-medium">Aplicar</button>
                            </div>
                            @error('couponCode') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            @if (session()->has('coupon_message'))
                                <span class="text-green-600 text-xs mt-1 block">{{ session('coupon_message') }}</span>
                            @endif
                        </form>
                    @else
                        <div class="mb-6 pb-6 border-b border-gray-200">
                            <div class="flex items-center justify-between bg-green-50 p-3 rounded-md border border-green-200">
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="text-sm font-medium text-green-800">Cupón: {{ $appliedCoupon['code'] }}</span>
                                </div>
                                <button wire:click="removeCoupon" class="text-xs font-medium text-red-600 hover:text-red-800">Quitar</button>
                            </div>
                        </div>
                    @endif

                    <dl class="space-y-4 text-sm text-gray-600">
                        <div class="flex justify-between">
                            <dt>Subtotal</dt>
                            <dd class="font-medium text-gray-900">${{ number_format($subtotal / 100, 2) }}</dd>
                        </div>

                        @if($discount > 0)
                            <div class="flex justify-between text-green-600">
                                <dt>Descuento aplicado</dt>
                                <dd class="font-medium">-${{ number_format($discount / 100, 2) }}</dd>
                            </div>
                        @endif

                        <div class="flex justify-between border-t border-gray-200 pt-4 text-lg font-bold text-gray-900">
                            <dt>Total (CAD)</dt>
                            <dd>${{ number_format($total / 100, 2) }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6">
                        <a href="{{ route('checkout') }}" class="w-full flex justify-center bg-blue-600 border border-transparent rounded-md shadow-sm py-3 px-4 text-base font-medium text-white hover:bg-blue-700 transition">
                            Proceder al Pago Seguro
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>