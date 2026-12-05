<x-app-layout>
    @php
        // Consultas al vuelo para las estadísticas del usuario
        $user = auth()->user();
        $totalOrders = \App\Models\Order::where('user_id', $user->id)->count();
        $totalSpentCents = \App\Models\Order::where('user_id', $user->id)->where('status', '!=', 'cancelled')->sum('total_amount');
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Saludo y Resumen -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 md:p-8 flex flex-col md:flex-row justify-between items-center bg-gradient-to-r from-blue-700 to-blue-900 text-white">
                    <div>
                        <h2 class="text-3xl font-extrabold mb-1">¡Hola, {{ explode(' ', $user->name)[0] }}!</h2>
                        <p class="text-blue-100">Bienvenido a tu centro de control personal.</p>
                    </div>
                    <div class="mt-4 md:mt-0 flex gap-4 text-center">
                        <div class="bg-white/10 px-6 py-3 rounded-lg backdrop-blur-sm">
                            <p class="text-3xl font-bold">{{ $totalOrders }}</p>
                            <p class="text-xs uppercase tracking-wider text-blue-200">Pedidos Totales</p>
                        </div>
                        <div class="bg-white/10 px-6 py-3 rounded-lg backdrop-blur-sm">
                            <p class="text-3xl font-bold">${{ number_format($totalSpentCents / 100, 2) }}</p>
                            <p class="text-xs uppercase tracking-wider text-blue-200">Inversión (CAD)</p>
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="text-xl font-bold text-gray-900 mb-6">Accesos Rápidos</h3>

            <!-- Tarjetas de Navegación a los Módulos -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                
                <!-- Acceso al Historial -->
                <a href="{{ route('customer.orders') }}" class="block bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:shadow-md hover:border-blue-300 transition group">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <h4 class="text-lg font-bold text-gray-900">Mis Compras</h4>
                    <p class="text-gray-500 text-sm mt-1">Revisa el estado de tus pedidos, rastrea envíos y descarga recibos PDF.</p>
                </a>

                <!-- Acceso al Perfil -->
                <a href="{{ route('profile') }}" class="block bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:shadow-md hover:border-blue-300 transition group">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <h4 class="text-lg font-bold text-gray-900">Mi Perfil</h4>
                    <p class="text-gray-500 text-sm mt-1">Actualiza tu contraseña, direcciones de envío y preferencias de cuenta.</p>
                </a>

                <!-- Acceso al Catálogo -->
                <a href="{{ route('home') }}" class="block bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:shadow-md hover:border-blue-300 transition group">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h4 class="text-lg font-bold text-gray-900">Seguir Comprando</h4>
                    <p class="text-gray-500 text-sm mt-1">Explora las nuevas colecciones y productos añadidos a nuestro catálogo.</p>
                </a>

            </div>
        </div>
    </div>
</x-app-layout>