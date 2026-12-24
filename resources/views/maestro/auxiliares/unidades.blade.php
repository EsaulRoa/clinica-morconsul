<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Maestro: Unidades de Medida') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('maestro.unidades.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    @csrf
                    <div>
                        <x-input-label for="nombre" :value="__('Nombre (ej. Unidad)')" />
                        <x-text-input id="nombre" name="nombre" type="text" class="block mt-1 w-full" required />
                    </div>
                    <div>
                        <x-input-label for="simbolo" :value="__('Símbolo (ej. UND)')" />
                        <x-text-input id="simbolo" name="simbolo" type="text" class="block mt-1 w-full" required />
                    </div>
                    <x-primary-button class="justify-center">
                        {{ __('Agregar') }}
                    </x-primary-button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 border-b border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Símbolo</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($unidades as $unidad)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium">{{ $unidad->nombre }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $unidad->simbolo }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                        <button class="text-red-600 hover:text-red-900">Eliminar</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $unidades->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
