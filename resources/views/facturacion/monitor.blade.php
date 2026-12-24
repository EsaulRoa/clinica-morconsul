<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ventas Pendientes de Envío a SUNAT') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 border-b border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Documento</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($ventas_pendientes as $venta)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $venta->fecha_emision }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap font-bold">{{ $venta->serie }}-{{ $venta->numero }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $venta->cliente->nombre }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">S/ {{ number_format($venta->total, 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <form action="{{ route('facturacion.emitir', $venta->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-primary hover:bg-primary-dark text-white font-bold py-1 px-3 rounded transition duration-150">
                                                Enviar a SUNAT
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $ventas_pendientes->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
