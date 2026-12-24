<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-[10px] font-black text-orange-500 uppercase tracking-[0.2em] mb-1">Módulo de Diagnóstico</p>
                <h2 class="font-extrabold text-3xl text-gray-800 leading-tight">Solicitudes de Laboratorio</h2>
            </div>
            <a href="{{ route('laboratorio.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-orange-500 text-white rounded-2xl font-black shadow-lg shadow-orange-500/20 hover:shadow-xl hover:-translate-y-0.5 transition-all text-sm uppercase tracking-widest">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                Nueva Solicitud
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-xl shadow-gray-500/5 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">
                            <th class="px-8 py-6">Fecha Solicitud</th>
                            <th class="px-8 py-6">Paciente Atendido</th>
                            <th class="px-8 py-6">Médico Solicitante</th>
                            <th class="px-8 py-6">Estado Actual</th>
                            <th class="px-8 py-6 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($solicitudes as $solicitud)
                            <tr class="hover:bg-orange-50/50 transition-colors group">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-orange-50 border border-orange-100 rounded-xl flex items-center justify-center text-orange-600 font-bold shadow-sm">
                                            {{ \Carbon\Carbon::parse($solicitud->fecha_solicitud)->format('d') }}
                                        </div>
                                        <div class="text-sm">
                                            <p class="font-black text-gray-800">{{ \Carbon\Carbon::parse($solicitud->fecha_solicitud)->translatedFormat('F') }}</p>
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tight">{{ \Carbon\Carbon::parse($solicitud->fecha_solicitud)->format('Y') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="text-sm font-black text-gray-900 leading-tight">{{ $solicitud->paciente->nombre_completo ?? $solicitud->paciente->nombre }}</p>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">DNI: {{ $solicitud->paciente->documento_numero ?? 'N/D' }}</p>
                                </td>
                                <td class="px-8 py-6 text-sm font-semibold text-gray-600">
                                    Dr. {{ $solicitud->medico->nombre_completo ?? $solicitud->medico->nombre }}
                                </td>
                                <td class="px-8 py-6">
                                    <span class="px-3 py-1 text-[9px] font-black uppercase tracking-widest rounded-lg border
                                        {{ $solicitud->estado == 'COMPLETADO' 
                                            ? 'bg-emerald-50 text-emerald-600 border-emerald-100' 
                                            : 'bg-amber-50 text-amber-600 border-amber-100 animate-pulse' }}">
                                        {{ $solicitud->estado }}
                                    </span>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <a href="{{ route('laboratorio.show', $solicitud->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-100 text-primary-dark rounded-xl text-xs font-black uppercase tracking-widest hover:bg-primary-dark hover:text-white transition-all shadow-sm">
                                        Detalles
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-8 py-20 text-center">
                                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                                    </div>
                                    <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">No hay solicitudes registradas</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($solicitudes->hasPages())
                <div class="px-8 py-6 bg-gray-50/50 border-t border-gray-50">
                    {{ $solicitudes->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
