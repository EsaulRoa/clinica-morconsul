<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gestión de ' . $titulo) }}
            </h2>
            @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('personal.create', $tipo) }}" class="inline-flex items-center px-4 py-2 bg-primary border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-dark transition">
                + Nuevo {{ ucfirst(strtolower($titulo)) }}
            </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                                    <th class="px-6 py-4 font-semibold text-center">Foto</th>
                                    <th class="px-6 py-4 font-semibold">Documento</th>
                                    <th class="px-6 py-4 font-semibold">Nombres</th>
                                    <th class="px-6 py-4 font-semibold">Apellidos</th>
                                    @if(strtoupper($tipo) == 'PROVEEDOR')
                                        <th class="px-6 py-4 font-semibold">Razón Social</th>
                                    @endif
                                    <th class="px-6 py-4 font-semibold">Teléfono</th>
                                    <th class="px-6 py-4 font-semibold">Email</th>
                                    <th class="px-6 py-4 font-semibold">Estado</th>
                                    <th class="px-6 py-4 font-semibold text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($personal as $persona)
                                    <tr class="hover:bg-primary-light transition-colors duration-150">
                                        <td class="px-6 py-4 text-center">
                                            @if($persona->foto)
                                                <img src="{{ asset('storage/' . $persona->foto) }}" alt="Foto" class="w-10 h-10 rounded-full object-cover border border-gray-200 mx-auto shadow-sm">
                                            @else
                                                <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center border border-gray-200 mx-auto">
                                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-900">
                                            <div class="font-medium">{{ $persona->documento_tipo }}</div>
                                            <div class="text-gray-600">{{ $persona->documento_numero }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                            {{ $persona->nombres }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-900">
                                            {{ $persona->apellidos }}
                                        </td>
                                        @if(strtoupper($tipo) == 'PROVEEDOR')
                                            <td class="px-6 py-4 text-sm text-gray-600">
                                                {{ $persona->razon_social }}
                                            </td>
                                        @endif
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $persona->telefono }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $persona->email }}
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <span class="px-2 py-1 rounded-full text-xs font-bold {{ $persona->activo ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                {{ $persona->activo ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end space-x-2">
                                                @if(auth()->user()->hasRole('admin'))
                                                <a href="{{ route('personal.edit', [$tipo, $persona]) }}" class="text-primary hover:text-blue-900 text-sm font-semibold transition-colors">Editar</a>
                                                <form action="{{ route('personal.destroy', [$tipo, $persona]) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este registro?');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-semibold transition-colors">Eliminar</button>
                                                </form>
                                                @else
                                                <span class="text-gray-400 text-xs italic">Solo lectura</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ strtoupper($tipo) == 'PROVEEDOR' ? '9' : '8' }}" class="px-6 py-10 text-center text-gray-500 italic">
                                            No se encontraron registros.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $personal->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
