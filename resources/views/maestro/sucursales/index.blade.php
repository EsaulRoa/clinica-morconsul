<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gestión de Sucursales') }}
            </h2>
            <a href="{{ route('sucursales.create') }}" class="inline-flex items-center px-4 py-2 bg-primary border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-dark active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition ease-in-out duration-150">
                + Nueva Sucursal
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 shadow-sm">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                                    <th class="px-6 py-4 font-semibold">Código</th>
                                    <th class="px-6 py-4 font-semibold">Nombre</th>
                                    <th class="px-6 py-4 font-semibold">Dirección</th>
                                    <th class="px-6 py-4 font-semibold">Principal</th>
                                    <th class="px-6 py-4 font-semibold text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 italic">
                                @forelse($sucursales as $sucursal)
                                    <tr class="hover:bg-primary-light transition-colors duration-150 not-italic">
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $sucursal->codigo }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-800 font-medium">
                                            {{ $sucursal->nombre }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $sucursal->direccion }}
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            @if($sucursal->principal)
                                                <span class="px-2 py-1 bg-blue-100 text-primary-dark text-xs font-bold rounded-full">SÍ</span>
                                            @else
                                                <span class="px-2 py-1 bg-gray-100 text-gray-500 text-xs font-bold rounded-full">NO</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right space-x-2">
                                            <a href="{{ route('sucursales.edit', ['sucursale' => $sucursal->id]) }}" class="text-primary hover:text-blue-900 text-sm font-semibold transition-colors">Editar</a>
                                            @if(!$sucursal->principal)
                                                <form action="{{ route('sucursales.destroy', ['sucursale' => $sucursal->id]) }}" method="POST" class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-semibold transition-colors" onclick="return confirm('¿Está seguro de eliminar esta sucursal?')">Eliminar</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-10 text-center text-gray-500 italic">
                                            No se encontraron registros de sucursales.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
