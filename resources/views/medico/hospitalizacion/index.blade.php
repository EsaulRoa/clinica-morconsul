<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-[10px] font-black text-red-600 uppercase tracking-[0.2em] mb-1">Cuidados Críticos</p>
                <h2 class="font-extrabold text-3xl text-gray-800 leading-tight">Gestión de Hospitalización</h2>
            </div>
            <a href="{{ route('hospitalizacion.create') }}" class="inline-flex items-center gap-3 px-8 py-3.5 bg-red-600 text-white rounded-2xl font-black shadow-lg shadow-red-600/20 hover:shadow-xl hover:-translate-y-0.5 transition-all text-xs uppercase tracking-widest">
                <svg class="w-4 h-4 shadow-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                Nuevo Ingreso
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-xl shadow-gray-500/5 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">
                            <th class="px-8 py-6">Fecha Ingreso</th>
                            <th class="px-8 py-6">Paciente</th>
                            <th class="px-8 py-6">Médico a Cargo</th>
                            <th class="px-8 py-6">Estado</th>
                            <th class="px-8 py-6 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($hospitalizaciones as $h)
                            <tr class="hover:bg-red-50/30 transition-colors group">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-red-50 border border-red-100 rounded-xl flex items-center justify-center text-red-600 font-bold shadow-sm">
                                            {{ \Carbon\Carbon::parse($h->fecha_ingreso)->format('d') }}
                                        </div>
                                        <div class="text-sm">
                                            <p class="font-black text-gray-800">{{ \Carbon\Carbon::parse($h->fecha_ingreso)->translatedFormat('F') }}</p>
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tight">{{ \Carbon\Carbon::parse($h->fecha_ingreso)->format('Y') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="text-sm font-black text-gray-900 leading-tight">
                                        {{ $h->paciente->nombre_completo ?? $h->paciente->nombre }}
                                    </p>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">DNI: {{ $h->paciente->documento_numero ?? 'N/D' }}</p>
                                </td>
                                <td class="px-8 py-6 text-sm font-semibold text-gray-600">
                                    Dr. {{ $h->medico->nombre_completo ?? $h->medico->nombre }}
                                </td>
                                <td class="px-8 py-6">
                                    <span class="px-3 py-1 text-[9px] font-black uppercase tracking-widest rounded-lg border
                                        {{ $h->estado == 'ALTA' 
                                            ? 'bg-emerald-50 text-emerald-600 border-emerald-100' 
                                            : 'bg-red-50 text-red-600 border-red-100 animate-pulse' }}">
                                        {{ $h->estado }}
                                    </span>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <a href="{{ route('hospitalizacion.show', $h->id) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-100 text-red-700 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all shadow-sm">
                                        Monitorizar
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-8 py-20 text-center">
                                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-200">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">No hay pacientes hospitalizados</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($hospitalizaciones->hasPages())
                <div class="px-8 py-6 bg-gray-50/50 border-t border-gray-50">
                    {{ $hospitalizaciones->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
