<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-[10px] font-black text-emerald-500 uppercase tracking-[0.2em] mb-1">Módulo de Farmacia</p>
                <h2 class="font-extrabold text-3xl text-gray-800 leading-tight">Recetas Médicas</h2>
            </div>
            <a href="{{ route('recetas.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-600 text-white rounded-2xl font-black shadow-lg shadow-emerald-600/20 hover:shadow-xl hover:-translate-y-0.5 transition-all text-sm uppercase tracking-widest">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                Nueva Receta
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-xl shadow-gray-500/5 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">
                            <th class="px-8 py-6">Referencia</th>
                            <th class="px-8 py-6">Paciente Atendido</th>
                            <th class="px-8 py-6">Médico Prescriptor</th>
                            <th class="px-8 py-6">Fecha Emisión</th>
                            <th class="px-8 py-6 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($recetas as $receta)
                            <tr class="hover:bg-emerald-50/30 transition-colors group">
                                <td class="px-8 py-6">
                                    <div class="inline-flex items-center px-3 py-1 bg-gray-100 text-gray-500 rounded-lg text-[10px] font-black tracking-widest uppercase">
                                        #REC-{{ str_pad($receta->id, 6, '0', STR_PAD_LEFT) }}
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="text-sm font-black text-gray-900 leading-tight">{{ $receta->paciente->nombre_completo }}</p>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">H.C. #{{ $receta->paciente->historiaClinica->numero_historia ?? 'S/N' }}</p>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 bg-emerald-100 rounded-full flex items-center justify-center text-[10px] font-black text-emerald-600">
                                            {{ substr($receta->medico->nombres, 0, 1) }}
                                        </div>
                                        <span class="text-sm font-semibold text-gray-600">Dr. {{ $receta->medico->nombre_completo }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="text-sm font-bold text-gray-700">{{ $receta->created_at->format('d/m/Y') }}</p>
                                    <p class="text-[10px] text-gray-400 font-medium tracking-tight">{{ $receta->created_at->format('H:i A') }}</p>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex justify-end items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('recetas.pdf', $receta) }}" target="_blank" class="p-2 hover:bg-emerald-100 text-emerald-600 rounded-lg transition-colors" title="Descargar PDF">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        </a>
                                        <a href="{{ route('recetas.edit', $receta) }}" class="p-2 hover:bg-amber-100 text-amber-600 rounded-lg transition-colors" title="Editar">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form action="{{ route('recetas.destroy', $receta) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta receta?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 hover:bg-red-100 text-red-600 rounded-lg transition-colors" title="Eliminar">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-8 py-20 text-center">
                                    <div class="w-20 h-20 bg-gray-00 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-200">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">No hay recetas emitidas</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($recetas->hasPages())
                <div class="px-8 py-6 bg-gray-50/50 border-t border-gray-50">
                    {{ $recetas->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
