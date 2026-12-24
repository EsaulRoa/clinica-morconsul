<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Órdenes de Compra') }}
            </h2>
            @can('ordenes-compra.create')
            <a href="{{ route('ordenes-compra.create') }}" class="inline-flex items-center px-4 py-2 bg-primary border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-dark active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition ease-in-out duration-150">
                + Nueva Orden
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                                    <th class="px-6 py-4 font-semibold">N° Orden</th>
                                    <th class="px-6 py-4 font-semibold">Proveedor</th>
                                    <th class="px-6 py-4 font-semibold">Sucursal</th>
                                    <th class="px-6 py-4 font-semibold">Fecha</th>
                                    <th class="px-6 py-4 font-semibold">Total</th>
                                    <th class="px-6 py-4 font-semibold">Estado</th>
                                    <th class="px-6 py-4 font-semibold text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($ordenes as $orden)
                                    <tr class="hover:bg-primary-light transition-colors duration-150">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                            {{ $orden->numero_orden }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $orden->proveedor->nombre_completo }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $orden->sucursal->nombre }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ \Carbon\Carbon::parse($orden->fecha_emision)->format('d/m/Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm font-bold text-gray-800">
                                            S/ {{ number_format($orden->total, 2) }}
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            @php
                                                $estadoClasses = [
                                                    'PENDIENTE' => 'bg-yellow-100 text-yellow-700',
                                                    'APROBADA' => 'bg-green-100 text-green-700',
                                                    'ANULADA' => 'bg-red-100 text-red-700',
                                                ];
                                            @endphp
                                            <span class="px-2 py-1 rounded-full text-xs font-bold {{ $estadoClasses[$orden->estado] ?? 'bg-gray-100 text-gray-700' }}">
                                                {{ $orden->estado }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end space-x-2">
                                                <a href="{{ route('ordenes-compra.edit', $orden) }}" class="text-primary hover:text-blue-900 text-sm font-semibold transition-colors">Editar</a>
                                                <form action="{{ route('ordenes-compra.destroy', $orden) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta órden?');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-semibold transition-colors">Eliminar</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-10 text-center text-gray-500 italic">
                                            No se encontraron órdenes de compra.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $ordenes->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
