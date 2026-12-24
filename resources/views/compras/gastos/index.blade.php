<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gastos / Caja') }}
            </h2>
            <a href="{{ route('gastos.create') }}" class="inline-flex items-center px-4 py-2 bg-primary border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-dark active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition ease-in-out duration-150">
                + Nuevo Gasto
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
                                    <th class="px-6 py-4 font-semibold">N° Documento</th>
                                    <th class="px-6 py-4 font-semibold">Categoría</th>
                                    <th class="px-6 py-4 font-semibold">Fecha</th>
                                    <th class="px-6 py-4 font-semibold">Monto</th>
                                    <th class="px-6 py-4 font-semibold">Descripción</th>
                                    <th class="px-6 py-4 font-semibold text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($gastos as $gasto)
                                    <tr class="hover:bg-primary-light transition-colors duration-150">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                            {{ $gasto->numero_documento }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $gasto->categoriaGasto->nombre }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $gasto->fecha }}
                                        </td>
                                        <td class="px-6 py-4 text-sm font-bold text-red-600">
                                            S/ {{ number_format($gasto->monto, 2) }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ Str::limit($gasto->descripcion, 50) }}
                                        </td>
                                        <td class="px-6 py-4 text-right flex justify-end space-x-2">
                                            @can('gastos.edit')
                                            <a href="{{ route('gastos.edit', $gasto) }}" class="text-primary hover:text-blue-900 text-sm font-semibold transition-colors">Editar</a>
                                            @endcan

                                            @can('gastos.destroy')
                                            <form action="{{ route('gastos.destroy', $gasto) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este gasto?');" class="inline">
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
                                            No se encontraron gastos.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $gastos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
