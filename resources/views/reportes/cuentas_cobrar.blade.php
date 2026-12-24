<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reporte de Cuentas por Cobrar Pendientes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-red-600">Total por Cobrar: S/ {{ number_format($total_pendiente, 2) }}</h3>
                    </div>

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Cliente</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Venta Ref.</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">F. Vencimiento</th>
                                <th class="px-4 py-2 text-right text-xs font-bold text-gray-500 uppercase">Saldo Pendiente</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($cuentas as $cuenta)
                                <tr>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $cuenta->cliente->nombre }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-500">{{ $cuenta->venta->serie }}-{{ $cuenta->venta->numero }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-500">{{ $cuenta->fecha_vencimiento }}</td>
                                    <td class="px-4 py-2 text-sm text-right font-bold text-red-600">S/ {{ number_format($cuenta->saldo_actual, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
