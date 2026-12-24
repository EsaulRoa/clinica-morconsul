<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <p class="text-xs font-semibold text-primary uppercase tracking-widest mb-0.5">Mi Portal</p>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Mis Recetas Médicas</h2>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if($recetas->count() > 0)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-xs text-gray-400 uppercase tracking-wider">
                            <th class="text-left px-6 py-4 font-semibold">Fecha</th>
                            <th class="text-left px-6 py-4 font-semibold">Médico</th>
                            <th class="text-left px-6 py-4 font-semibold">Indicaciones</th>
                            <th class="text-left px-6 py-4 font-semibold">Estado</th>
                            <th class="text-right px-6 py-4 font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($recetas as $receta)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-semibold text-gray-800">{{ $receta->fecha_emision->format('d/m/Y') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-medium text-gray-800">{{ $receta->medico->nombre_completo ?? '—' }}</span>
                                    <span class="text-xs text-gray-400">{{ $receta->especialidad->nombre ?? '' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-gray-600 max-w-xs truncate">{{ $receta->indicaciones_generales ?? 'Ver detalle en PDF' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $badgeClasses = $receta->estado === 'ACTIVA'
                                        ? 'bg-emerald-100 text-emerald-800'
                                        : 'bg-gray-100 text-gray-600';
                                @endphp
                                <span class="{{ $badgeClasses }} text-xs font-bold px-2.5 py-1 rounded-full">
                                    {{ $receta->estado }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('paciente.recetas.pdf', $receta->id) }}" target="_blank"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-50 text-emerald-600 rounded-lg text-xs font-semibold hover:bg-emerald-600 hover:text-white transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    Descargar PDF
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $recetas->links() }}
            </div>
        </div>
        @else
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <p class="text-gray-500 font-semibold mb-2">No tienes recetas médicas</p>
            <p class="text-gray-400 text-sm">Las recetas que te prescriban aparecerán aquí</p>
        </div>
        @endif
    </div>
</x-app-layout>