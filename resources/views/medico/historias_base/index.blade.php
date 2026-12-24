<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Historias Clínicas') }}
            </h2>
            <a href="{{ route('historias-base.create') }}" class="inline-flex items-center px-4 py-2 bg-primary border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-dark active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition ease-in-out duration-150">
                + Nueva Historia Clínica
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                                    <th class="px-6 py-4 font-semibold">N° Historia</th>
                                    <th class="px-6 py-4 font-semibold">Paciente</th>
                                    <th class="px-6 py-4 font-semibold">Documento</th>
                                    <th class="px-6 py-4 font-semibold">Alergias</th>
                                    <th class="px-6 py-4 font-semibold">Fecha Creación</th>
                                    <th class="px-6 py-4 font-semibold text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($historias as $historia)
                                    <tr class="hover:bg-primary-light transition-colors duration-150">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                            {{ $historia->numero_historia }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600 font-semibold">
                                            {{ $historia->paciente->nombre_completo }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $historia->paciente->documento_numero }}
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            @if($historia->alergias)
                                                <span class="text-red-600 font-bold">{{ Str::limit($historia->alergias, 30) }}</span>
                                            @else
                                                <span class="text-gray-400 italic">Sin alergias</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $historia->created_at->format('d/m/Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-right flex justify-end space-x-2">
                                            <a href="{{ route('historias-base.show', $historia) }}" class="text-primary hover:text-indigo-900 text-sm font-semibold transition-colors">Ver</a>
                                            <a href="{{ route('historias-base.edit', $historia) }}" class="text-primary hover:text-blue-900 text-sm font-semibold transition-colors">Editar</a>
                                            <form action="{{ route('historias-base.destroy', $historia) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta historia clínica?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-semibold transition-colors">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-10 text-center text-gray-500 italic">
                                            No se encontraron historias clínicas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $historias->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
