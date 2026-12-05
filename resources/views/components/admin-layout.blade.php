<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - {{ config('app.name', 'eCommerce') }}</title>
    
    <!-- Fuentes y Tailwind CSS / Vite -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100 flex min-h-screen">
    
    <!-- Sidebar de Navegación Profesional -->
    <aside class="w-64 bg-gray-900 text-gray-300 flex flex-col shadow-xl z-10">
        <div class="p-6 text-2xl font-extrabold text-white border-b border-gray-800 flex items-center gap-3">
            <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            Admin Panel
        </div>
        
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') ?? '#' }}" class="flex items-center px-4 py-3 rounded-md transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white font-bold' : 'hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>

            <!-- Gestión de Pedidos -->
            <a href="{{ route('orders') }}" class="flex items-center px-4 py-3 rounded-md transition {{ request()->routeIs('orders') ? 'bg-blue-600 text-white font-bold' : 'hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                Gestión de Pedidos
            </a>

            <div class="pt-4 pb-2">
                <p class="px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Catálogo</p>
            </div>

            <!-- Categorías / Tipos de Producto -->
            <!-- Nota: Asegúrate de que el nombre de la ruta coincida con el que pusiste en web.php -->
            <a href="{{ route('admin.product-types') ?? '#' }}" class="flex items-center px-4 py-3 rounded-md transition {{ request()->routeIs('admin.product-types') ? 'bg-blue-600 text-white font-bold' : 'hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                Categorías
            </a>

            <!-- Gestión de Productos -->
            <a href="{{ route('admin.products') ?? '#' }}" class="flex items-center px-4 py-3 rounded-md transition {{ request()->routeIs('admin.products') ? 'bg-blue-600 text-white font-bold' : 'hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Productos
            </a>

            <!-- Importación Masiva -->
            <a href="{{ route('import-products') }}" class="flex items-center px-4 py-3 rounded-md transition {{ request()->routeIs('import-products') ? 'bg-blue-600 text-white font-bold' : 'hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                Carga Masiva
            </a>

            <div class="pt-4 pb-2">
                <p class="px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Marketing & Datos</p>
            </div>

            <!-- Gestión de Cupones -->
            <a href="{{ route('admin.coupons') ?? '#' }}" class="flex items-center px-4 py-3 rounded-md transition {{ request()->routeIs('admin.coupons') ? 'bg-blue-600 text-white font-bold' : 'hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                Cupones
            </a>

            <!-- Reportes -->
            <a href="{{ route('reports') }}" class="flex items-center px-4 py-3 rounded-md transition {{ request()->routeIs('reports') ? 'bg-blue-600 text-white font-bold' : 'hover:bg-gray-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Reportes (PDF/Excel)
            </a>
        </nav>
        
        <!-- Perfil de Administrador al fondo -->
        <div class="p-4 border-t border-gray-800 flex items-center">
            <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold mr-3">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div class="overflow-hidden">
                <p class="text-sm text-white font-medium truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</p>
            </div>
        </div>
    </aside>

    <!-- Contenido Principal -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        
        <!-- Header Top -->
        <header class="bg-white shadow-sm border-b border-gray-200 py-4 px-6 flex justify-between items-center z-0">
            <h2 class="text-xl font-bold text-gray-800">
                {{ $header ?? 'Panel de Administración' }}
            </h2>
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" target="_blank" class="text-sm font-medium text-gray-500 hover:text-blue-600 transition flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    Ver Tienda
                </a>
                <span class="w-px h-4 bg-gray-300"></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800 hover:underline flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </header>
        
        <!-- Área Dinámica de Livewire -->
        <div class="flex-1 overflow-y-auto p-6 md:p-8 bg-gray-100">
            {{ $slot }}
        </div>
    </main>
</body>
</html>