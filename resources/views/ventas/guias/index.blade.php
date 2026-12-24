<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Guías de Remisión') }}
            </h2>
            <a href="{{ route('guias.create') }}" class="bg-primary hover:bg-primary-dark text-white font-bold py-2 px-4 rounded transition duration-150 ease-in-out">
                Nueva Guía
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Fecha</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Documento</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Cliente</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Ref. Venta</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Estado</th>
                                <th class="px-4 py-2 text-right text-xs font-bold text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($guias as $guia)
                                <tr>
                                    <td class="px-4 py-2 text-sm text-gray-500">{{ $guia->fecha_emision }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $guia->serie }}-{{ $guia->numero }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $guia->cliente->nombre }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-500">{{ $guia->venta ? $guia->venta->serie . '-' . $guia->venta->numero : 'Manual' }}</td>
                                    <td class="px-4 py-2 text-sm">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            {{ $guia->estado }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 text-right text-sm">
                                        <a href="{{ route('guias.show', $guia->id) }}" class="text-primary hover:underline">Ver</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $guias->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
