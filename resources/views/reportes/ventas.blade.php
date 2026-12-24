<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reporte de Ventas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form action="{{ route('reportes.ventas') }}" method="GET" class="flex items-end gap-4">
                        <div>
                            <x-input-label for="fecha_inicio" value="Fecha Inicio" />
                            <x-text-input type="date" name="fecha_inicio" value="{{ $fecha_inicio }}" class="block mt-1" />
                        </div>
                        <div>
                            <x-input-label for="fecha_fin" value="Fecha Fin" />
                            <x-text-input type="date" name="fecha_fin" value="{{ $fecha_fin }}" class="block mt-1" />
                        </div>
                        <x-primary-button class="bg-primary">Filtrar</x-primary-button>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold">Resumen de Ventas</h3>
                        <p class="text-xl font-bold text-primary">Total: S/ {{ number_format($total_ventas, 2) }}</p>
                    </div>

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Fecha</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Documento</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Cliente</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Forma Pago</th>
                                <th class="px-4 py-2 text-right text-xs font-bold text-gray-500 uppercase">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($ventas as $venta)
                                <tr>
                                    <td class="px-4 py-2 text-sm text-gray-500">{{ $venta->fecha_emision }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $venta->serie }}-{{ $venta->numero }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $venta->cliente->nombre }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-500 text-xs">{{ $venta->forma_pago }}</td>
                                    <td class="px-4 py-2 text-sm text-right font-bold">S/ {{ number_format($venta->total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
