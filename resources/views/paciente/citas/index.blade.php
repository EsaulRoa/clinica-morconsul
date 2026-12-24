<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <p class="text-xs font-semibold text-primary uppercase tracking-widest mb-0.5">Mi Portal</p>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Mis Citas Médicas</h2>
            </div>
            <a href="{{ route('reserva.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white rounded-xl font-semibold shadow-md hover:shadow-lg transition-all text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Reservar Nueva Cita
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if($citas->count() > 0)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-xs text-gray-400 uppercase tracking-wider">
                            <th class="text-left px-6 py-4 font-semibold">Fecha</th>
                            <th class="text-left px-6 py-4 font-semibold">Hora</th>
                            <th class="text-left px-6 py-4 font-semibold">Médico</th>
                            <th class="text-left px-6 py-4 font-semibold">Especialidad</th>
                            <th class="text-left px-6 py-4 font-semibold">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($citas as $cita)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-semibold text-gray-800">{{ $cita->fecha_cita->format('d/m/Y') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-gray-600">{{ $cita->hora_inicio }} - {{ $cita->hora_fin }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-medium text-gray-800">{{ $cita->medico->nombre_completo ?? 'Sin asignar' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-gray-600">{{ $cita->especialidad->nombre ?? '—' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $badgeClasses = match($cita->estado) {
                                        'PENDIENTE' => 'bg-amber-100 text-amber-800',
                                        'CONFIRMADA' => 'bg-emerald-100 text-emerald-800',
                                        'ATENDIDA' => 'bg-blue-100 text-blue-800',
                                        'CANCELADA' => 'bg-red-100 text-red-800',
                                        default => 'bg-gray-100 text-gray-700',
                                    };
                                @endphp
                                <span class="{{ $badgeClasses }} text-xs font-bold px-2.5 py-1 rounded-full">
                                    {{ $cita->estado }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $citas->links() }}
            </div>
        </div>
        @else
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <p class="text-gray-500 font-semibold mb-2">No tienes citas registradas</p>
            <p class="text-gray-400 text-sm mb-4">Reserva tu primera cita médica</p>
            <a href="{{ route('reserva.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white rounded-xl font-semibold hover:bg-primary/90 transition-all text-sm">
                Reservar Cita
            </a>
        </div>
        @endif
    </div>
</x-app-layout>