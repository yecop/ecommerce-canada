<div class="bg-gray-50">
    <!-- Hero Section -->
    <div class="bg-blue-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="md:w-2/3">
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-4">
                    La mejor calidad de Canadá, directo a tu puerta.
                </h1>
                <p class="text-lg md:text-xl text-blue-100 mb-8">
                    Explora nuestro catálogo premium. Envíos rápidos, pagos seguros y soporte garantizado en cada compra.
                </p>
                <div class="flex gap-4">
                    <a href="#catalogo" class="bg-white text-blue-700 font-bold py-3 px-8 rounded-md shadow hover:bg-gray-100 transition">
                        Ver Productos
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="bg-blue-600 border border-blue-400 text-white font-bold py-3 px-8 rounded-md shadow hover:bg-blue-800 transition">
                            Crear Cuenta
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </div>

    <!-- Indicadores de Confianza (Trust Badges & Stats) -->
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <p class="text-3xl font-extrabold text-blue-600">10k+</p>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide mt-1">Envíos Exitosos</p>
                </div>
                <div>
                    <p class="text-3xl font-extrabold text-blue-600">100%</p>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide mt-1">Pago Seguro</p>
                </div>
                <div>
                    <p class="text-3xl font-extrabold text-blue-600">24/7</p>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide mt-1">Soporte Técnico</p>
                </div>
                <div>
                    <p class="text-3xl font-extrabold text-blue-600">5 <svg class="inline w-6 h-6 text-yellow-400 mb-2" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg></p>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wide mt-1">Calificación</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección del Catálogo -->
    <div id="catalogo" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        
        @if (session()->has('message'))
            <div class="mb-6 p-4 bg-green-900 text-green-100 rounded-lg shadow-sm">
                {{ session('message') }}
            </div>
        @endif

        <div class="flex flex-col md:flex-row gap-8">
            <!-- Sidebar de Filtros -->
            <aside class="w-full md:w-64 flex-shrink-0">
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Categorías</h2>
                    <ul class="space-y-3">
                        <li>
                            <button wire:click="$set('selectedCategory', null)" class="w-full text-left {{ is_null($selectedCategory) ? 'font-bold text-blue-600' : 'text-gray-600 hover:text-blue-600' }}">
                                Todos los Productos
                            </button>
                        </li>
                        @foreach($categories as $category)
                            <li>
                                <button wire:click="$set('selectedCategory', {{ $category->id }})" class="w-full text-left {{ $selectedCategory === $category->id ? 'font-bold text-blue-600' : 'text-gray-600 hover:text-blue-600' }}">
                                    {{ $category->getTranslation('name', app()->getLocale()) }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>

            <!-- Cuadrícula de Productos -->
            <main class="flex-1 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($products as $product)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden flex flex-col hover:shadow-md transition">
                        @if($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->getTranslation('name', app()->getLocale()) }}" class="w-full h-56 object-cover">
                        @else
                            <div class="w-full h-56 bg-gray-100 flex items-center justify-center text-gray-400">Sin Imagen</div>
                        @endif
                        
                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="text-lg font-semibold text-gray-900">
                                {{ $product->getTranslation('name', app()->getLocale()) }}
                            </h3>
                            <p class="text-2xl font-bold text-gray-900 mt-2">
                                ${{ number_format($product->price / 100, 2) }} CAD
                            </p>
                            
                            <div class="mt-auto pt-6">
                                <button wire:click="addToCart({{ $product->id }})" class="w-full bg-gray-900 text-white py-2.5 px-4 rounded hover:bg-blue-700 transition flex justify-center items-center font-medium">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    Agregar al Carrito
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-16 bg-white rounded-lg border border-gray-200">
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                        <p class="text-gray-500 font-medium">No hay productos disponibles en esta categoría.</p>
                    </div>
                @endforelse
            </main>
        </div>
    </div>
</div>