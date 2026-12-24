<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-[10px] font-black text-purple-500 uppercase tracking-[0.2em] mb-1">Diagnóstico por Imagen</p>
                <h2 class="font-extrabold text-3xl text-gray-800 leading-tight">Ecografías e Imágenes</h2>
            </div>
            <a href="{{ route('ecografias.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-purple-600 text-white rounded-2xl font-black shadow-lg shadow-purple-600/20 hover:shadow-xl hover:-translate-y-0.5 transition-all text-sm uppercase tracking-widest">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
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
                            <th class="px-8 py-6">Fecha</th>
                            <th class="px-8 py-6">Paciente</th>
                            <th class="px-8 py-6">Médico Solicitante</th>
                            <th class="px-8 py-6">Estado</th>
                            <th class="px-8 py-6 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($solicitudes as $solicitud)
                            <tr class="hover:bg-purple-50/50 transition-colors group">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-purple-50 border border-purple-100 rounded-xl flex items-center justify-center text-purple-600 font-bold shadow-sm">
                                            {{ \Carbon\Carbon::parse($solicitud->fecha_solicitud)->format('d') }}
                                        </div>
                                        <div class="text-sm">
                                            <p class="font-black text-gray-800">{{ \Carbon\Carbon::parse($solicitud->fecha_solicitud)->translatedFormat('F') }}</p>
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tight">{{ \Carbon\Carbon::parse($solicitud->fecha_solicitud)->format('Y') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-sm font-black text-gray-900">
                                    {{ $solicitud->paciente->nombre_completo ?? $solicitud->paciente->nombre }}
                                </td>
                                <td class="px-8 py-6 text-sm font-semibold text-gray-600">
                                    Dr. {{ $solicitud->medico->nombre_completo ?? $solicitud->medico->nombre }}
                                </td>
                                <td class="px-8 py-6">
                                    <span class="px-3 py-1 text-[9px] font-black uppercase tracking-widest rounded-lg border
                                        {{ $solicitud->estado == 'REALIZADA' 
                                            ? 'bg-emerald-50 text-emerald-600 border-emerald-100' 
                                            : 'bg-amber-50 text-amber-600 border-amber-100 animate-pulse' }}">
                                        {{ $solicitud->estado }}
                                    </span>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <a href="{{ route('ecografias.show', $solicitud->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-100 text-purple-700 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-purple-600 hover:text-white transition-all shadow-sm">
                                        Expediente
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-8 py-20 text-center">
                                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-200">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h14a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">No hay imágenes registradas</p>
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
