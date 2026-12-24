<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gestión de Citas Médicas') }}
            </h2>
            <div class="flex flex-wrap justify-center gap-2">
                <a href="{{ route('citas.index', ['fecha' => now()->toDateString()]) }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-emerald-500 rounded-md font-bold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 active:bg-emerald-800 transition shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Ver Agenda de Hoy
                </a>
                <a href="{{ route('reportes.citas-medicas') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Imprimir Agenda
                </a>
                <a href="{{ route('citas.calendar') }}" class="inline-flex items-center px-4 py-2 bg-primary border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-dark transition">
                    Ver Calendario
                </a>

            </div>
        </div>
    </x-slot>

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--default .select2-selection--single {
            border-color: #d1d5db;
            height: 42px;
            padding-top: 6px;
            border-radius: 0.375rem;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px;
        }
    </style>

    <div class="py-12">
        <style>
            .cita-actual {
                position: relative;
                background-color: #f0fdf4 !important; /* emerald-50 */
                border-left: 4px solid #10b981; /* emerald-500 */
            }
        </style>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100">
                    <div class="text-xs text-gray-500 uppercase font-bold tracking-wider">Hoy</div>
                    <div class="text-2xl font-black text-primary">{{ $stats['hoy'] }}</div>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100">
                    <div class="text-xs text-gray-500 uppercase font-bold tracking-wider">Por Atender</div>
                    <div class="text-2xl font-black text-yellow-500">{{ $stats['pendientes'] }}</div>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100">
                    <div class="text-xs text-gray-500 uppercase font-bold tracking-wider">Atendidos Hoy</div>
                    <div class="text-2xl font-black text-primary">{{ $stats['atendidos_hoy'] }}</div>
                </div>
                <div class="bg-primary p-4 rounded-lg shadow-md text-white flex items-center justify-between">
                    <div>
                        <div class="text-xs opacity-80 uppercase font-bold tracking-wider">Siguiente</div>
                        @php
                            $proxima = $citas->whereIn('estado', ['PENDIENTE', 'CONFIRMADA'])->sortBy('hora_inicio')->first();
                        @endphp
                        <div class="text-lg font-bold truncate w-24">
                            {{ $proxima?->paciente?->nombres ?? '---' }}
                        </div>
                    </div>
                    @if($proxima)
                        <div class="text-xl font-black bg-white/20 px-2 py-1 rounded">{{ $proxima->hora_inicio }}</div>
                    @endif
                </div>
            </div>
            <!-- Filtros -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 mb-6">
                <div class="p-6">
                    <form action="{{ route('citas.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                        <div>
                            <x-input-label for="paciente_id" :value="__('Paciente')" />
                            <select id="paciente_id_select" name="paciente_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm text-sm">
                                @if($selectedPaciente)
                                    <option value="{{ $selectedPaciente->id }}" selected>
                                        {{ $selectedPaciente->nombre_completo }} (DNI: {{ $selectedPaciente->documento_numero }})
                                    </option>
                                @endif
                            </select>
                        </div>
                        @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('recepcion'))
                        <div>
                            <x-input-label for="medico_id" :value="__('Médico')" />
                            <select id="medico_id_select" name="medico_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm text-sm">
                                @if($selectedMedico)
                                    <option value="{{ $selectedMedico->id }}" selected>{{ $selectedMedico->nombre_completo }}</option>
                                @endif
                            </select>
                        </div>
                        @endif
                        <div>
                            <x-input-label for="fecha" :value="__('Fecha')" />
                            <x-text-input id="fecha" name="fecha" type="date" class="block mt-1 w-full text-sm" :value="request('fecha')" />
                        </div>
                        <div>
                            <x-input-label for="estado" :value="__('Estado')" />
                            <select id="estado" name="estado" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm text-sm">
                                <option value="">Todos</option>
                                <option value="PENDIENTE" {{ request('estado') == 'PENDIENTE' ? 'selected' : '' }}>PENDIENTE</option>
                                <option value="CONFIRMADA" {{ request('estado') == 'CONFIRMADA' ? 'selected' : '' }}>CONFIRMADA</option>
                                <option value="PRESENTE" {{ request('estado') == 'PRESENTE' ? 'selected' : '' }}>PRESENTE</option>
                                <option value="ATENDIDA" {{ request('estado') == 'ATENDIDA' ? 'selected' : '' }}>ATENDIDA</option>
                                <option value="CANCELADA" {{ request('estado') == 'CANCELADA' ? 'selected' : '' }}>CANCELADA</option>
                                <option value="NO_ASISTIO" {{ request('estado') == 'NO_ASISTIO' ? 'selected' : '' }}>NO ASISTIÓ</option>
                            </select>
                        </div>
                        <div class="flex space-x-2">
                            <button type="submit" class="bg-primary text-white px-4 py-2 rounded-md hover:bg-primary-dark transition flex-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </button>
                            <a href="{{ route('citas.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 transition flex-1 text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                            </a>
                            <x-qr-scanner class="!bg-slate-800 !py-2 !px-4 !shadow-none hover:!bg-black flex-1" />
                        </div>
                    </form>
                </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                                    <th class="px-6 py-4 font-semibold text-center w-32">Fecha/Hora</th>
                                    <th class="px-6 py-4 font-semibold">Paciente</th>
                                    <th class="px-6 py-4 font-semibold">Médico / Especialidad</th>
                                    <th class="px-6 py-4 font-semibold">Estado</th>
                                    <th class="px-6 py-4 font-semibold text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($citas as $cita)
                                    @php
                                        $esHoy = $cita->fecha_cita->isToday();
                                        $horaActual = now()->format('H:i');
                                        $estaEnCurso = $esHoy && ($horaActual >= $cita->hora_inicio && $horaActual <= $cita->hora_fin) && $cita->estado != 'ATENDIDA';
                                    @endphp
                                    <tr class="hover:bg-primary-light/50 transition-colors duration-150 {{ $estaEnCurso ? 'cita-actual shadow-inner' : '' }}">
                                        <td class="px-6 py-4 text-sm text-center">
                                            <span class="font-bold text-gray-900 block">{{ $cita->fecha_cita->format('d/m/Y') }}</span>
                                            <span class="text-xs {{ $estaEnCurso ? 'text-primary-dark bg-emerald-100 animate-pulse' : 'text-primary bg-primary-light' }} font-bold px-2 py-0.5 rounded">{{ $cita->hora_inicio }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm">
                                                <div class="font-bold text-gray-900 flex items-center gap-2">
                                                    {{ $cita->paciente?->nombre_completo ?? 'Paciente no encontrado' }}
                                                    @if($cita->origen == 'WEB')
                                                        <span class="bg-cyan-100 text-cyan-700 text-[10px] font-black px-1.5 py-0.5 rounded border border-cyan-200 uppercase tracking-tighter">WEB</span>
                                                    @endif
                                                </div>
                                                <div class="text-xs text-gray-500">{{ $cita->tipo_cita }}</div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-800">{{ $cita->medico?->nombre_completo ?? 'Médico no asignado' }}</div>
                                            <div class="text-xs text-primary font-semibold uppercase">{{ $cita->especialidad?->nombre ?? 'Sin especialidad' }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold 
                                                @if($cita->estado == 'PENDIENTE') bg-yellow-100 text-yellow-700
                                                @elseif($cita->estado == 'CONFIRMADA') bg-blue-100 text-primary-dark
                                                @elseif($cita->estado == 'PRESENTE') bg-indigo-100 text-indigo-700
                                                @elseif($cita->estado == 'ATENDIDA') bg-green-100 text-green-700
                                                @elseif($cita->estado == 'CANCELADA') bg-red-100 text-red-700
                                                @elseif($cita->estado == 'NO_ASISTIO') bg-purple-100 text-purple-700
                                                @else bg-gray-100 text-gray-700 @endif">
                                                {{ $cita->estado == 'NO_ASISTIO' ? 'NO ASISTIÓ' : $cita->estado }}
                                                @if($cita->payment_id || $cita->origen == 'WEB')
                                                    <svg class="w-3 h-3 ml-1 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                                @endif
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end items-center space-x-2">
                                                <!-- Quick Status Actions - Solo Admin/Recepción -->
                                                @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('recepcion'))
                                                    @if($cita->estado == 'PENDIENTE')
                                                        <form action="{{ route('citas.update-status', $cita) }}" method="POST">
                                                            @csrf @method('PATCH')
                                                            <input type="hidden" name="estado" value="CONFIRMADA">
                                                            <button title="Confirmar" class="p-1.5 bg-primary-light text-primary rounded-md hover:bg-primary hover:text-white transition">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    
                                                    @if(in_array($cita->estado, ['PENDIENTE', 'CONFIRMADA', 'PRESENTE']))
                                                        <form action="{{ route('citas.update-status', $cita) }}" method="POST">
                                                            @csrf @method('PATCH')
                                                            <input type="hidden" name="estado" value="ATENDIDA">
                                                            <button title="Marcar como Atendido" class="p-1.5 bg-green-50 text-green-600 rounded-md hover:bg-green-600 hover:text-white transition">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                                </svg>
                                                            </button>
                                                        </form>

                                                        <form action="{{ route('citas.update-status', $cita) }}" method="POST">
                                                            @csrf @method('PATCH')
                                                            <input type="hidden" name="estado" value="NO_ASISTIO">
                                                            <button title="Marcar como No Asistió" class="p-1.5 bg-purple-50 text-purple-600 rounded-md hover:bg-purple-600 hover:text-white transition" onclick="return confirm('¿Marcar que el paciente no asistió?')">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                </svg>
                                                            </button>
                                                        </form>

                                                        <form action="{{ route('citas.update-status', $cita) }}" method="POST">
                                                            @csrf @method('PATCH')
                                                            <input type="hidden" name="estado" value="CANCELADA">
                                                            <button title="Cancelar Cita" class="p-1.5 bg-red-50 text-red-600 rounded-md hover:bg-red-600 hover:text-white transition" onclick="return confirm('¿Confirmar cancelación?')">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    @endif

                                                    <div class="h-4 w-px bg-gray-200 mx-1"></div>
                                                @endif

                                                @if($cita->paciente?->telefono)
                                                    @php
                                                        $telefono = preg_replace('/[^0-9]/', '', $cita->paciente->telefono);
                                                        if (strlen($telefono) == 9) $telefono = '51' . $telefono;
                                                        $mensaje = "Hola " . ($cita->paciente?->nombres ?? 'Paciente') . ", le recordamos su cita para el " . $cita->fecha_cita->format('d/m/Y') . " a las " . $cita->hora_inicio . " en Clínica Morconsul. Por favor confirme su asistencia.";
                                                        $urlWhatsapp = "https://wa.me/" . $telefono . "?text=" . urlencode($mensaje);
                                                    @endphp
                                                    <a href="{{ $urlWhatsapp }}" target="_blank" class="p-1.5 text-emerald-500 hover:text-primary-dark transition" title="Enviar WhatsApp">
                                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.407 3.481 2.241 2.242 3.48 5.226 3.481 8.408-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.319 1.592 5.548 0 10.058-4.51 10.061-10.061.002-2.69-1.047-5.221-2.951-7.127s-4.439-2.956-7.127-2.958c-5.549 0-10.06 4.51-10.062 10.06-.001 2.105.58 3.613 1.577 5.345l-1.052 3.842 3.937-1.033zm11.367-7.643c-.301-.15-.1.417-.669-.765-.055-.11-.115-.225-.177-.34-.142-.259-.204-.37-.3-.505-.118-.158-.236-.26-.413-.352-.178-.092-.511-.19-.844-.047-.333.143-.55.451-.629.56-.078.11-.195.346-.195.346s-.195.313-.432.548c-.237.234-.51.488-.748.723-.236.234-.413.43-.589.626-.177.197-.334.354-.53.511-.197.156-.374.274-.57.391-.196.118-.452.235-.708.333-.255.097-.47.195-.745.215-.274.019-.51-.019-.745-.117-.235-.097-.47-.196-.706-.312-.234-.118-.411-.255-.607-.392-.196-.137-.333-.274-.49-.411-.156-.137-.314-.274-.471-.43-.156-.157-.314-.313-.47-.47-.157-.157-.274-.313-.392-.47-.118-.157-.235-.313-.333-.47-.098-.157-.196-.313-.274-.47-.079-.157-.137-.333-.176-.51-.04-.176-.059-.353-.059-.53 0-.176.02-.353.059-.529.039-.176.098-.333.176-.51.079-.176.177-.333.275-.49.097-.156.215-.313.333-.47s.235-.313.372-.45c.137-.137.275-.274.431-.412.157-.137.314-.274.471-.392.157-.117.313-.235.47-.333.157-.098.314-.176.471-.235.157-.059.314-.098.471-.117s.313-.02.47 0c.157.02.314.059.471.118.157.059.314.137.47.235.157.098.314.216.471.353.157.137.314.294.47.471.157.176.294.353.432.53.137.176.274.352.392.529.117.176.215.353.313.529.098.177.176.353.235.53.059.176.098.353.118.529s.02.353 0 .529-.059.353-.118.529-.137.353-.235.53-.216.353-.333.529c-.118.177-.235.353-.373.51-.137.157-.274.314-.431.451-.157.137-.314.274-.47.392-.157.118-.314.216-.471.314-.157.098-.314.176-.47.235-.157.059-.314.098-.... [truncated]
                                                    </svg>
                                                </a>
                                                @endif

                                                <a href="{{ route('citas.ticket', $cita) }}" class="p-1.5 text-blue-500 hover:text-blue-700 transition" title="Descargar Ticket QR" target="_blank">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4v-3a2 2 0 00-2-2H5z" />
                                                    </svg>
                                                </a>

                                                <a href="{{ route('pacientes.expediente', $cita->paciente_id) }}" class="p-1.5 text-gray-400 hover:text-primary transition" title="Ver Expediente">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                </a>

                                                @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('recepcion'))
                                                <a href="{{ route('citas.edit', $cita) }}" class="p-1.5 text-gray-400 hover:text-primary transition" title="Editar">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </a>
                                                <form action="{{ route('citas.destroy', $cita) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta cita?');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 transition" title="Eliminar">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-10 text-center text-gray-500 italic">
                                            No se encontraron citas programadas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $citas->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Select2 JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            const commonOptions = {
                placeholder: 'Buscar...',
                allowClear: true,
                width: '100%',
                language: "es",
                ajax: {
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            term: params.term || '',
                            page: params.page || 1
                        };
                    },
                    processResults: function (data, params) {
                        params.page = params.page || 1;
                        return {
                            results: data.results,
                            pagination: {
                                more: (params.page * 15) < (data.total_count || 0)
                            }
                        };
                    },
                    cache: true
                }
            };

            $('#paciente_id_select').select2({
                ...commonOptions,
                placeholder: 'Buscar un paciente por nombre o DNI',
                minimumInputLength: 2,
                ajax: {
                    ...commonOptions.ajax,
                    url: "{{ route('api.search.pacientes') }}",
                    data: function (params) {
                        return {
                            term: params.term, // search term
                        };
                    }
                }
            });

            if ($('#medico_id_select').length) {
                $('#medico_id_select').select2({
                    ...commonOptions,
                    placeholder: 'Buscar un médico',
                    minimumInputLength: 1,
                    ajax: {
                        ...commonOptions.ajax,
                        url: "{{ route('api.search.medicos') }}",
                         data: function (params) {
                            return {
                                term: params.term, // search term
                            };
                        }
                    }
                });
            }
        });
    </script>

    @push('scripts')
    <script>
        // Función específica para marcar asistencia desde el QR
        window.buscarTicketCita = async (ticket) => {
            if (!ticket.toUpperCase().startsWith('TK-')) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Código Inválido',
                    text: 'Solo se permiten tickets de cita (TK-) para marcar asistencia.',
                    confirmButtonColor: '#0ea5e9'
                });
                return;
            }

            Swal.fire({
                title: 'Procesando Asistencia...',
                text: `Ticket: ${ticket}`,
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            try {
                // Llamamos a una ruta que marque la asistencia
                const response = await fetch("{{ route('citas.marcar-asistencia-qr') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ticket: ticket })
                });

                const data = await response.json();

                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Asistencia Marcada!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload(); // Recargar para ver el cambio de estado
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
                    });
                }
            } catch (error) {
                console.error(error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error de Conexión',
                    text: 'No se pudo comunicar con el servidor.'
                });
            }
        };
    </script>
    @endpush
</x-app-layout>
