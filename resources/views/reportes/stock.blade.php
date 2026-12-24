<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reporte de Stock de Productos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Sucursal</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Artículo</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Categoría</th>
                                <th class="px-4 py-2 text-right text-xs font-bold text-gray-500 uppercase">Stock Actual</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($stocks as $stock)
                                <tr>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $stock->almacen->sucursal->nombre ?? 'N/A' }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $stock->articulo->nombre }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-500">{{ $stock->articulo->categoria->nombre ?? 'N/A' }}</td>
                                    <td class="px-4 py-2 text-sm text-right font-bold {{ $stock->stock_actual <= $stock->stock_minimo ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $stock->stock_actual }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
