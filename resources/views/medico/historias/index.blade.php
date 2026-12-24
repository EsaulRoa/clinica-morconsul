<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-[10px] font-black text-primary uppercase tracking-[0.2em] mb-1">Gestión Médica</p>
                <h2 class="font-extrabold text-3xl text-gray-800 leading-tight">Evoluciones Clínicas</h2>
            </div>
            @can('historias-clinicas.create')
            <a href="{{ route('historias.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-white rounded-2xl font-bold shadow-lg shadow-primary/20 hover:shadow-xl hover:-translate-y-0.5 transition-all text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nueva Consulta
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Filtros y Estadísticas Rápidas -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-4 group hover:border-primary/30 transition-all">
                <div class="w-12 h-12 bg-primary/5 rounded-2xl flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Atenciones</p>
                    <p class="text-xl font-black text-gray-800">{{ $historias->total() }}</p>
                </div>
            </div>
            <!-- Se pueden añadir más KPI aquí -->
        </div>

        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-xl shadow-gray-500/5 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">
                            <th class="px-8 py-6">Fecha Consulta</th>
                            <th class="px-8 py-6">Paciente / Registro</th>
                            <th class="px-8 py-6">Médico Responsable</th>
                            <th class="px-8 py-6">Motivo Relevante</th>
                            <th class="px-8 py-6 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($historias as $historia)
                            <tr class="hover:bg-primary/[0.02] transition-colors group">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-white border border-gray-100 rounded-xl flex items-center justify-center text-primary font-bold shadow-sm group-hover:scale-105 transition-transform">
                                            {{ $historia->fecha_consulta->format('d') }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-black text-gray-800">{{ $historia->fecha_consulta->translatedFormat('F') }}</p>
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tight">{{ $historia->fecha_consulta->format('Y') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="text-sm font-black text-gray-900 leading-tight">{{ $historia->historiaClinica->paciente->nombre_completo ?? 'Paciente no reg.' }}</p>
                                    <p class="text-[10px] font-bold text-primary uppercase tracking-widest mt-1">H.C. #{{ $historia->historiaClinica->numero_historia ?? 'S/N' }}</p>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center text-[10px] font-bold text-gray-500">
                                            {{ substr($historia->medico->nombres ?? 'M', 0, 1) }}
                                        </div>
                                        <span class="text-sm font-semibold text-gray-600">Dr. {{ $historia->medico->nombre_completo ?? 'No asignado' }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="text-xs text-gray-500 italic max-w-xs truncate group-hover:text-gray-700 transition-colors">
                                        {{ $historia->motivo_consulta }}
                                    </p>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex justify-end items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('pacientes.expediente', $historia->historiaClinica->paciente_id) }}" class="p-2 hover:bg-primary/10 text-primary rounded-lg transition-colors" title="Ver Expediente Completo">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                        @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('medico'))
                                        <a href="{{ route('historias.edit', $historia) }}" class="p-2 hover:bg-amber-100 text-amber-600 rounded-lg transition-colors" title="Editar Evolución">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form action="{{ route('historias.destroy', $historia) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta evolución?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 hover:bg-red-100 text-red-600 rounded-lg transition-colors" title="Eliminar">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-8 py-20 text-center">
                                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">No se encontraron evoluciones clínicas</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($historias->hasPages())
            <div class="px-8 py-6 bg-gray-50/50 border-t border-gray-50">
                {{ $historias->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
