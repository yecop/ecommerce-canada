<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 py-16 text-center">
        <div class="mb-8 flex justify-center">
            <svg class="h-24 w-24 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight mb-4">Pago Cancelado</h1>
        <p class="text-lg text-gray-500 mb-8">El proceso de pago fue interrumpido. Tu carrito y tu pedido siguen a salvo si deseas intentarlo nuevamente.</p>
        <a href="{{ route('cart') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-gray-900 hover:bg-gray-800 transition">
            Volver a mi carrito
        </a>
    </div>
</x-app-layout>