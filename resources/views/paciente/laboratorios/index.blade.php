<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <p class="text-xs font-semibold text-primary uppercase tracking-widest mb-0.5">Mi Portal</p>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Mis Órdenes de Laboratorio</h2>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if($laboratorios->count() > 0)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-xs text-gray-400 uppercase tracking-wider">
                            <th class="text-left px-6 py-4 font-semibold">Fecha</th>
                            <th class="text-left px-6 py-4 font-semibold">Médico Solicitante</th>
                            <th class="text-left px-6 py-4 font-semibold">Exámenes</th>
                            <th class="text-left px-6 py-4 font-semibold">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($laboratorios as $lab)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-semibold text-gray-800">{{ $lab->fecha_solicitud ? \Carbon\Carbon::parse($lab->fecha_solicitud)->format('d/m/Y') : '—' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-medium text-gray-800">{{ $lab->medico->nombre_completo ?? '—' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($lab->detalles->count() > 0)
                                <div class="flex flex-wrap gap-1">
                                    @foreach($lab->detalles->take(3) as $detalle)
                                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">{{ $detalle->examen->nombre ?? 'Examen' }}</span>
                                    @endforeach
                                    @if($lab->detalles->count() > 3)
                                    <span class="text-xs bg-primary/10 text-primary px-2 py-0.5 rounded-full">+{{ $lab->detalles->count() - 3 }} más</span>
                                    @endif
                                </div>
                                @else
                                <span class="text-gray-400">Sin exámenes</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $badgeClasses = match($lab->estado) {
                                        'PENDIENTE' => 'bg-amber-100 text-amber-800',
                                        'EN_PROCESO' => 'bg-blue-100 text-blue-800',
                                        'COMPLETADO' => 'bg-emerald-100 text-emerald-800',
                                        default => 'bg-gray-100 text-gray-600',
                                    };
                                @endphp
                                <span class="{{ $badgeClasses }} text-xs font-bold px-2.5 py-1 rounded-full">
                                    {{ $lab->estado }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $laboratorios->links() }}
            </div>
        </div>
        @else
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                </svg>
            </div>
            <p class="text-gray-500 font-semibold mb-2">No tienes órdenes de laboratorio</p>
            <p class="text-gray-400 text-sm">Las órdenes que te soliciten aparecerán aquí</p>
        </div>
        @endif
    </div>
</x-app-layout>