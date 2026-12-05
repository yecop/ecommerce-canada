<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 py-16 text-center">
        <div class="mb-8 flex justify-center">
            <svg class="h-24 w-24 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight mb-4">¡Pago Completado!</h1>
        <p class="text-lg text-gray-500 mb-8">Gracias por tu compra, Omar. Tu pedido ha sido procesado exitosamente y estamos preparando el envío. Recibirás un correo con los detalles.</p>
        <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition">
            Volver a la tienda
        </a>
    </div>
</x-app-layout>