<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <p class="text-xs font-semibold text-primary uppercase tracking-widest mb-0.5">Panel Médico</p>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight flex items-center gap-2">
                    <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Bienvenido, Dr. {{ auth()->user()->name }}
                </h2>
            </div>
            <div class="flex items-center gap-2 text-sm text-gray-500 bg-white px-4 py-2 rounded-full border border-gray-100 shadow-sm">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                <span>{{ now()->isoFormat('dddd, D [de] MMMM · HH:mm') }}</span>
            </div>
        </div>
    </x-slot>


    <div class="space-y-6">

        {{-- ─── Acciones Rápidas ─── --}}
        <div class="flex flex-wrap gap-3">

            <a href="{{ route('citas.calendar') }}"
               class="flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-xl font-semibold hover:-translate-y-0.5 transition-all text-sm shadow-sm">
                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Ver Calendario
            </a>
            <a href="{{ route('historias-base.index') }}"
               class="flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-xl font-semibold hover:-translate-y-0.5 transition-all text-sm shadow-sm">
                <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Historias Clínicas
            </a>
            <a href="{{ route('recetas.create') }}"
               class="flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-xl font-semibold hover:-translate-y-0.5 transition-all text-sm shadow-sm">
                <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                Nueva Receta
            </a>
            <x-qr-scanner />
        </div>

        {{-- ─── Tarjetas de Estadísticas ─── --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            {{-- Citas hoy --}}
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:-translate-y-1 hover:shadow-lg transition-all duration-200">
                <div class="flex items-start justify-between mb-3">
                    <div class="p-2.5 bg-blue-50 rounded-xl">
                        <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="text-xs font-bold bg-blue-50 text-blue-600 px-2 py-1 rounded-full">Hoy</span>
                </div>
                <p class="text-4xl font-black text-gray-800">{{ $citasHoy }}</p>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mt-1">Citas Programadas</p>
            </div>

            {{-- Pendientes --}}
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:-translate-y-1 hover:shadow-lg transition-all duration-200">
                <div class="flex items-start justify-between mb-3">
                    <div class="p-2.5 bg-amber-50 rounded-xl">
                        <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    @if($citasPendientes > 0)
                    <span class="text-xs font-bold bg-amber-50 text-amber-600 px-2 py-1 rounded-full animate-pulse">⚠ Pendientes</span>
                    @endif
                </div>
                <p class="text-4xl font-black text-amber-600">{{ $citasPendientes }}</p>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mt-1">En Espera</p>
            </div>

            {{-- Atendidos hoy --}}
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:-translate-y-1 hover:shadow-lg transition-all duration-200">
                <div class="flex items-start justify-between mb-3">
                    <div class="p-2.5 bg-emerald-50 rounded-xl">
                        <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    @php $pct = $citasHoy > 0 ? round(($atendidosHoy / $citasHoy) * 100) : 0; @endphp
                    <span class="text-xs font-bold bg-emerald-50 text-emerald-600 px-2 py-1 rounded-full">{{ $pct }}%</span>
                </div>
                <p class="text-4xl font-black text-emerald-600">{{ $atendidosHoy }}</p>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mt-1">Pacientes Atendidos</p>
                <div class="w-full bg-gray-100 h-1.5 rounded-full mt-3 overflow-hidden">
                    <div class="bg-emerald-400 h-full rounded-full transition-all duration-700"
                         x-data="{ pct: {{ $pct }} }" x-bind:style="'width:' + pct + '%'"></div>
                </div>
            </div>

            {{-- Próxima cita --}}
            <div class="bg-gradient-to-br from-primary to-sky-700 rounded-2xl p-5 text-white shadow-md hover:-translate-y-1 hover:shadow-xl transition-all duration-200">
                <div class="flex items-start justify-between mb-3">
                    <div class="p-2.5 bg-white/20 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                </div>
                @if($proximaCita)
                    <p class="text-2xl font-black">{{ $proximaCita->hora_inicio }}</p>
                    <p class="text-sm font-semibold text-white/80 mt-1 truncate">
                        {{ $proximaCita->paciente?->nombre_completo ?? 'Paciente' }}
                    </p>
                    <p class="text-xs text-white/60 mt-1">{{ $proximaCita->especialidad?->nombre ?? '' }}</p>
                @else
                    <p class="text-2xl font-black">—</p>
                    <p class="text-sm font-semibold text-white/80 mt-1">No hay más citas hoy</p>
                @endif
                <p class="text-xs text-white/50 uppercase tracking-wider mt-2">Próxima Cita</p>
            </div>
        </div>

        {{-- ─── Agenda del Día (tabla) ─── --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-1 h-5 bg-primary rounded-full"></div>
                    <h3 class="font-bold text-gray-800">Agenda de Hoy</h3>
                    <span class="ml-2 text-xs bg-primary/10 text-primary font-bold px-2 py-0.5 rounded-full">
                        {{ $citasHoy }} citas
                    </span>
                </div>
                <a href="{{ route('citas.index') }}" class="text-xs font-bold text-primary hover:underline flex items-center gap-1">
                    Ver todo <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            @if($citasDelDia->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-xs text-gray-400 uppercase tracking-wider">
                            <th class="text-left px-6 py-3 font-semibold">Hora</th>
                            <th class="text-left px-6 py-3 font-semibold">Paciente</th>
                            <th class="text-left px-6 py-3 font-semibold hidden md:table-cell">Tipo</th>
                            <th class="text-left px-6 py-3 font-semibold">Estado</th>
                            <th class="text-right px-6 py-3 font-semibold">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($citasDelDia as $cita)
                        <tr class="hover:bg-sky-50 transition-colors">
                            <td class="px-6 py-3.5">
                                <span class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($cita->hora_inicio)->format('H:i') }}</span>
                                <span class="text-gray-400 text-xs ml-1">- {{ \Carbon\Carbon::parse($cita->hora_fin)->format('H:i') }}</span>
                            </td>
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-primary/10 rounded-full flex items-center justify-center text-primary font-bold text-xs flex-shrink-0">
                                        {{ strtoupper(substr($cita->paciente?->nombres ?? 'P', 0, 1)) }}{{ strtoupper(substr($cita->paciente?->apellidos ?? 'A', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800 text-sm">{{ $cita->paciente?->nombre_completo ?? 'Sin datos' }}</p>
                                        <p class="text-xs text-gray-400">{{ $cita->tipo_cita }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3.5 hidden md:table-cell">
                                <span class="text-xs text-gray-500">{{ $cita->especialidad->nombre ?? '—' }}</span>
                            </td>
                            <td class="px-6 py-3.5">
                                @php
                                    $badgeClasses = match($cita->estado) {
                                        'PENDIENTE'      => 'bg-amber-100 text-amber-800',
                                        'PENDIENTE_PAGO' => 'bg-orange-100 text-orange-800 border border-orange-200',
                                        'CONFIRMADA'     => 'bg-emerald-100 text-emerald-800',
                                        'ATENDIDA'       => 'bg-blue-100 text-blue-800',
                                        'CANCELADA'      => 'bg-red-100 text-red-800',
                                        'NO_ASISTIO'     => 'bg-gray-100 text-gray-700',
                                        default          => 'bg-gray-100 text-gray-700',
                                    };
                                @endphp
                                <span class="{{ $badgeClasses }} text-[10px] font-black px-2.5 py-1 rounded-full uppercase tracking-tighter">
                                    {{ str_replace('_', ' ', $cita->estado) }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="flex justify-end items-center gap-2">
                                    <a href="{{ route('pacientes.expediente', $cita->paciente_id) }}" 
                                       title="Abrir Historia Clínica"
                                       class="p-1.5 bg-teal-50 text-teal-600 rounded-lg hover:bg-teal-600 hover:text-white transition-all shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('citas.show', $cita) }}"
                                       class="inline-flex items-center gap-1 text-xs font-bold text-primary hover:underline bg-primary/5 px-3 py-1.5 rounded-lg">
                                        Detalles
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="flex flex-col items-center justify-center py-14 text-center">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-gray-500">Sin citas programadas para hoy</p>
                <p class="mt-3 text-xs text-gray-400 italic">Consulte con recepción para agendar citas</p>
            </div>
            @endif
        </div>

        {{-- ─── Panel Inferior: Últimas Recetas + Laboratorio ─── --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            {{-- Últimas Recetas --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-1 h-5 bg-purple-500 rounded-full"></div>
                        <h3 class="font-bold text-gray-800">Mis Últimas Recetas</h3>
                    </div>
                    <a href="{{ route('recetas.index') }}" class="text-xs font-bold text-primary hover:underline">Ver todas</a>
                </div>
                <ul class="divide-y divide-gray-50">
                    @forelse($ultimasRecetas as $receta)
                    <li class="px-6 py-3.5 flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-purple-50 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">{{ $receta->paciente?->nombre_completo ?? 'Paciente' }}</p>
                                <p class="text-xs text-gray-400">{{ $receta->fecha_emision->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <span class="text-xs font-semibold {{ $receta->estado === 'ACTIVA' ? 'text-emerald-600 bg-emerald-50' : 'text-gray-400 bg-gray-100' }} px-2 py-1 rounded-full">
                            {{ $receta->estado }}
                        </span>
                    </li>
                    @empty
                    <li class="px-6 py-8 text-center text-sm text-gray-400">No hay recetas recientes</li>
                    @endforelse
                </ul>
            </div>

            {{-- Solicitudes de Laboratorio Pendientes --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-1 h-5 bg-teal-500 rounded-full"></div>
                        <h3 class="font-bold text-gray-800">Laboratorios Pendientes</h3>
                    </div>
                    <a href="{{ route('laboratorio.index') }}" class="text-xs font-bold text-primary hover:underline">Ver todos</a>
                </div>
                <ul class="divide-y divide-gray-50">
                    @forelse($labsPendientes as $lab)
                    <li class="px-6 py-3.5 flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-teal-50 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">{{ $lab->paciente?->nombre_completo ?? 'Paciente' }}</p>
                                <p class="text-xs text-gray-400">{{ $lab->fecha_solicitud ? \Carbon\Carbon::parse($lab->fecha_solicitud)->format('d/m/Y') : '—' }}</p>
                            </div>
                        </div>
                        <span class="text-xs font-semibold text-amber-600 bg-amber-50 px-2 py-1 rounded-full">
                            {{ $lab->estado }}
                        </span>
                    </li>
                    @empty
                    <li class="px-6 py-8 text-center text-sm text-gray-400">Sin solicitudes pendientes</li>
                    @endforelse
                </ul>
            </div>
        </div>

    </div>
</x-app-layout>
