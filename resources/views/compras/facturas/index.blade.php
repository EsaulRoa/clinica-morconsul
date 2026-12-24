<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Compras / Facturas') }}
            </h2>
            <a href="{{ route('compras.create') }}" class="inline-flex items-center px-4 py-2 bg-primary border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-dark active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition ease-in-out duration-150">
                + Nueva Compra
            </a>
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
                                    <th class="px-6 py-4 font-semibold">N° Comprobante</th>
                                    <th class="px-6 py-4 font-semibold">Proveedor</th>
                                    <th class="px-6 py-4 font-semibold">Sucursal</th>
                                    <th class="px-6 py-4 font-semibold">Fecha</th>
                                    <th class="px-6 py-4 font-semibold">Total</th>
                                    <th class="px-6 py-4 font-semibold text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($compras as $compra)
                                    <tr class="hover:bg-primary-light transition-colors duration-150">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                            {{ $compra->serie }}-{{ $compra->numero }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $compra->proveedor->nombre_completo }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $compra->sucursal->nombre }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $compra->fecha_emision }}
                                        </td>
                                        <td class="px-6 py-4 text-sm font-bold text-gray-800">
                                            S/ {{ number_format($compra->total, 2) }}
                                        </td>
                                        <td class="px-6 py-4 text-right flex justify-end space-x-2">
                                            @can('compras.pdf')
                                            <a href="{{ route('compras.pdf', $compra) }}" target="_blank" class="text-gray-600 hover:text-gray-900 text-sm font-semibold transition-colors" title="Imprimir PDF">
                                                <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                                </svg>
                                            </a>
                                            @endcan

                                            @can('compras.edit')
                                            <a href="{{ route('compras.edit', $compra) }}" class="text-primary hover:text-blue-900 text-sm font-semibold transition-colors">Editar</a>
                                            @endcan

                                            @can('compras.destroy')
                                            <form action="{{ route('compras.destroy', $compra) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta compra?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-semibold transition-colors">Eliminar</button>
                                            </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-10 text-center text-gray-500 italic">
                                            No se encontraron compras.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $compras->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
