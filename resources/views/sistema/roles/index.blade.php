<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gestión de Roles y Temas') }}
            </h2>
            @can('roles.create')
            <a href="{{ route('roles.create') }}" class="inline-flex items-center px-4 py-2 bg-primary border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-dark transition">
                + Nuevo Rol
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
                                    <th class="px-6 py-4 font-semibold">Nombre</th>
                                    <th class="px-6 py-4 font-semibold">Tema Visual</th>
                                    <th class="px-6 py-4 font-semibold">Descripción</th>
                                    <th class="px-6 py-4 font-semibold text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($roles as $role)
                                    @php
                                        $palette = config('palettes.' . $role->color_palette, config('palettes.clinica-azul'));
                                    @endphp
                                    <tr class="hover:bg-primary-light transition-colors duration-150">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                            <div class="flex items-center gap-2">
                                                <div class="w-1.5 h-6 rounded-full" style="background-color: {{ $palette['primary'] }}"></div>
                                                <div>
                                                    <span class="block font-bold">{{ $role->nombre }}</span>
                                                    <span class="text-xs text-gray-400 font-mono">{{ $role->slug }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            <div class="flex items-center gap-2">
                                                <div class="w-4 h-4 rounded-full border border-gray-200" style="background-color: {{ $palette['primary'] }}"></div>
                                                <span class="text-xs font-medium">{{ $palette['name'] }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ Str::limit($role->descripcion, 50) }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end space-x-3">
                                                @can('roles.edit')
                                                <a href="{{ route('roles.edit', $role) }}" class="inline-flex items-center gap-1 text-primary hover:text-primary-dark text-sm font-bold transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                    Editar
                                                </a>
                                                @endcan
                                                @can('roles.delete')
                                                @if($role->slug !== 'admin')
                                                <form action="{{ route('roles.destroy', $role) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este rol?');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center gap-1 text-red-600 hover:text-red-900 text-sm font-bold transition-colors">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        Eliminar
                                                    </button>
                                                </form>
                                                @endif
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-10 text-center text-gray-500 italic">
                                            No se encontraron roles.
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
