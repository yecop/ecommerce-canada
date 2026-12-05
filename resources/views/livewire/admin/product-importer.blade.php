<div>
    <x-slot name="header">Carga Masiva de Inventario</x-slot>

    @if (session()->has('message'))
        <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <!-- Zona de Carga de Archivos -->
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Subir Archivo de Excel/CSV</h3>
            
            <form wire:submit="import" class="space-y-6">
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:bg-gray-50 transition">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                    
                    <div class="mt-4 flex text-sm text-gray-600 justify-center">
                        <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                            <span>Seleccionar archivo</span>
                            <input id="file-upload" type="file" wire:model="file" class="sr-only" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
                        </label>
                        <p class="pl-1">o arrastrar y soltar</p>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">XLSX, XLS, o CSV hasta 10MB</p>
                    
                    <div wire:loading wire:target="file" class="mt-4 text-sm text-blue-500 font-medium">
                        Cargando documento al servidor...
                    </div>
                </div>

                @if($file)
                    <div class="bg-blue-50 p-3 rounded text-sm text-blue-700 font-medium flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Archivo listo: {{ $file->getClientOriginalName() }}
                    </div>
                @endif

                @error('file') <span class="text-red-500 text-sm block mt-2">{{ $message }}</span> @enderror

                <button type="submit" class="w-full bg-gray-900 text-white py-3 px-4 rounded-md font-medium hover:bg-gray-800 transition shadow-sm disabled:opacity-50" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="import">Ejecutar Importación</span>
                    <span wire:loading wire:target="import">Procesando y Validando Base de Datos...</span>
                </button>
            </form>
        </div>

        <!-- Instrucciones y Plantilla -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Instrucciones de Formato</h3>
            <p class="text-sm text-gray-600 mb-4">
                El archivo debe contener una fila de encabezados exacta. El sistema mapeará las traducciones y los precios automáticamente. Si la categoría (category_en) no existe, el sistema la creará.
            </p>

            <div class="bg-white rounded border border-gray-200 overflow-hidden mb-4">
                <table class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-3 py-2 text-left font-mono font-bold text-gray-700">name_en</th>
                            <th class="px-3 py-2 text-left font-mono font-bold text-gray-700">category_en</th>
                            <th class="px-3 py-2 text-left font-mono font-bold text-gray-700">price_cad</th>
                            <th class="px-3 py-2 text-left font-mono font-bold text-gray-700">stock</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr>
                            <td class="px-3 py-2 text-gray-600">Winter Jacket</td>
                            <td class="px-3 py-2 text-gray-600">Apparel</td>
                            <td class="px-3 py-2 text-gray-600 font-bold">120.50</td>
                            <td class="px-3 py-2 text-gray-600">50</td>
                        </tr>
                        <tr>
                            <td class="px-3 py-2 text-gray-600">Maple Syrup</td>
                            <td class="px-3 py-2 text-gray-600">Food</td>
                            <td class="px-3 py-2 text-gray-600 font-bold">15.00</td>
                            <td class="px-3 py-2 text-gray-600">200</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <ul class="text-sm text-gray-600 space-y-2 list-disc pl-5">
                <li>**Columnas requeridas:** <code class="bg-gray-200 px-1 rounded">name_en</code>, <code class="bg-gray-200 px-1 rounded">price_cad</code>, <code class="bg-gray-200 px-1 rounded">stock</code>.</li>
                <li>**Columnas opcionales (Traducciones):** <code class="bg-gray-200 px-1 rounded">name_es</code>, <code class="bg-gray-200 px-1 rounded">name_fr</code>, <code class="bg-gray-200 px-1 rounded">category_es</code>, <code class="bg-gray-200 px-1 rounded">category_fr</code>.</li>
                <li>**Inventario:** Puedes definir la alerta mínima usando la columna <code class="bg-gray-200 px-1 rounded">low_stock_alert</code>.</li>
            </ul>
        </div>
    </div>
</div>