<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'eCommerce Canadá') }}</title>

    <!-- Fuentes y Tailwind CSS / Vite -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">
    
    <!-- Navegación Pública -->
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                
                <!-- Logo y Enlaces Principales -->
                <div class="flex items-center gap-8">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600 tracking-tighter">
                        Tienda<span class="text-gray-900">CA</span>
                    </a>
                    <div class="hidden md:flex space-x-4">
                        <a href="{{ route('home') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Catálogo</a>
                    </div>
                </div>

                <!-- Menú Derecho: Idioma, Carrito y Cuentas -->
                <div class="flex items-center space-x-6">
                    
                    <!-- 1. Nuestro Selector de Idiomas -->
                    <livewire:public.language-switcher />

                    <!-- 2. Enlace al Carrito -->
                    <a href="{{ route('cart') }}" class="text-gray-600 hover:text-blue-600 relative transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </a>

                    <!-- 3. Lógica de Autenticación -->
                    @auth
                        <!-- Si el usuario es Admin, va al panel de control. Si es cliente, irá a su perfil -->
                        <a href="{{ auth()->user()->hasRole('Admin') ? route('admin.dashboard') : route('dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600 transition">
                            Mi Cuenta
                        </a>
                    @else
                        <!-- Si es invitado, mostramos botones de ingreso -->
                        <div class="hidden sm:flex items-center space-x-4 text-sm font-medium">
                            <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 transition">Ingresar</a>
                            <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition shadow-sm">Crear Cuenta</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido Dinámico de Livewire (Catálogo, Carrito, etc.) -->
    <main>
        {{ $slot }}
    </main>
    
    <!-- Footer Básico -->
    <footer class="bg-white border-t border-gray-200 mt-12 py-8">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} eCommerce Canadá. Todos los derechos reservados.
        </div>
    </footer>
</body>
</html>