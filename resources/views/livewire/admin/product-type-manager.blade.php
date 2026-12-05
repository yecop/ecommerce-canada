<div>
    <x-slot name="header">Gestión de Tipos de Producto</x-slot>

    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
            {{ session('message') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Formulario de Creación -->
        <div class="bg-white p-6 rounded shadow">
            <h3 class="text-lg font-medium mb-4">Nueva Categoría</h3>
            
            <form wire:submit="save" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium">Nombre (Inglés)</label>
                    <input type="text" wire:model="name_en" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    @error('name_en') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium">Nombre (Español)</label>
                    <input type="text" wire:model="name_es" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    @error('name_es') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium">Nombre (Francés)</label>
                    <input type="text" wire:model="name_fr" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    @error('name_fr') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700">
                    Guardar Categoría
                </button>
            </form>
        </div>

        <!-- Tabla de Listado -->
        <div class="md:col-span-2 bg-white p-6 rounded shadow overflow-x-auto">
            <h3 class="text-lg font-medium mb-4">Categorías Existentes</h3>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Inglés</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Español</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Francés</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($types as $type)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $type->getTranslation('name', 'en') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $type->getTranslation('name', 'es') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $type->getTranslation('name', 'fr') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $type->slug }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>