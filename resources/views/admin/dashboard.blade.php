<x-admin-layout>
    <x-slot name="header">
        Panel Principal
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
            Bienvenido al panel de administración, {{ auth()->user()->name }}.
        </div>
    </div>
</x-admin-layout>