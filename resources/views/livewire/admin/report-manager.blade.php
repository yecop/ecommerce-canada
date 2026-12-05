<div>
    <x-slot name="header">Centro de Reportes y Exportaciones</x-slot>

    <!-- Tarjetas de Resumen -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded shadow border-l-4 border-blue-500">
            <h4 class="text-sm text-gray-500 uppercase font-semibold">Total de Productos</h4>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalProducts }}</p>
        </div>
        
        <div class="bg-white p-6 rounded shadow border-l-4 border-red-500">
            <h4 class="text-sm text-gray-500 uppercase font-semibold">Productos con Stock Bajo</h4>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $lowStockCount }}</p>
            <p class="text-xs text-red-500 mt-1">Requieren atención inmediata</p>
        </div>

        <div class="bg-white p-6 rounded shadow border-l-4 border-green-500">
            <h4 class="text-sm text-gray-500 uppercase font-semibold">Valor Base del Catálogo</h4>
            <p class="text-3xl font-bold text-gray-900 mt-2">${{ number_format($totalValueCents / 100, 2) }} CAD</p>
        </div>
    </div>

    <!-- Acciones de Exportación -->
    <div class="bg-white rounded shadow overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Reportes de Inventario</h3>
            <p class="text-sm text-gray-500 mt-1">Exporta el estado actual de todos los productos y su stock.</p>
        </div>
        
        <div class="p-6 bg-gray-50 flex gap-4">
            <button wire:click="downloadExcel" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Descargar Excel
            </button>

            <button wire:click="downloadPDF" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                Descargar PDF
            </button>
        </div>
    </div>
</div>