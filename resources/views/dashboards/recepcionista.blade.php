<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <p class="text-xs font-semibold text-blue-500 uppercase tracking-widest mb-0.5">Gestión de Atención al Paciente</p>
                <h2 class="font-bold text-2xl text-black dark:text-white leading-tight">
                    Recepción: {{ auth()->user()->name }}
                </h2>
            </div>
            <div class="flex items-center gap-2 text-sm text-gray-500 bg-white px-4 py-2 rounded-full border border-gray-100 shadow-sm">
                <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
        </div>
    </x-slot>

    <!-- Estilos de Búsqueda -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--default .select2-selection--single {
            border: 1px solid #e2e8f0; height: 48px; border-radius: 0.75rem; padding: 8px 12px; font-size: 0.875rem; background: white;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 46px; }
    </style>

    <div class="space-y-6">

        {{-- ─── Barra Superior Unificada ─── --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-3">
            <div class="flex items-center justify-between gap-4">
                
                {{-- Buscador con ancho controlado (max 400px) --}}
                <div class="flex-none w-full max-w-[400px]">
                    <select id="quick_patient_search" class="w-full"></select>
                </div>
                
                {{-- Conjunto de botones alineados a la derecha --}}
                <div class="flex items-center gap-2">
                    <a href="{{ route('citas.create') }}" class="px-5 py-3 bg-blue-600 text-white rounded-xl font-bold text-sm shadow-md hover:bg-blue-700 transition-all whitespace-nowrap">
                         Nueva Cita
                    </a>
                    <a href="{{ route('personas.create', ['tipo'=>'paciente']) }}" class="px-5 py-3 bg-white border border-gray-200 text-gray-700 rounded-xl font-bold text-sm hover:bg-gray-50 transition-all whitespace-nowrap">
                        Registrar Paciente
                    </a>
                    <div class="flex items-center bg-gray-50 p-1 rounded-xl border border-gray-100">
                        <x-qr-scanner />
                    </div>
                </div>

            </div>
        </div>

        {{-- ─── KPIs de Gestión ─── --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-blue-600 rounded-2xl p-4 text-white shadow-lg shadow-blue-100 flex items-center justify-between">
                <div><p class="text-[10px] font-bold opacity-80 uppercase">Citas Hoy</p><p class="text-2xl font-black">{{ $citasHoy }}</p></div>
                <div class="p-2 bg-white/20 rounded-xl"><svg class="w-5 h-5 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
            </div>
            <div class="bg-indigo-600 rounded-2xl p-4 text-white shadow-lg shadow-indigo-100 flex items-center justify-between">
                <div><p class="text-[10px] font-bold opacity-80 uppercase">Mañana</p><p class="text-2xl font-black">{{ $citasMañanaCount }}</p></div>
                <div class="p-2 bg-white/20 rounded-xl"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
            </div>
            <div class="bg-emerald-600 rounded-2xl p-4 text-white shadow-lg shadow-emerald-100 flex items-center justify-between">
                <div><p class="text-[10px] font-bold opacity-80 uppercase">Nuevos Hoy</p><p class="text-2xl font-black">{{ $nuevosPacientesHoy }}</p></div>
                <div class="p-2 bg-white/20 rounded-xl"><svg class="w-5 h-5 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg></div>
            </div>
            <div class="bg-gray-800 rounded-2xl p-4 text-white shadow-sm flex items-center justify-between">
                <div><p class="text-[10px] font-bold opacity-80 uppercase">Pacientes</p><p class="text-2xl font-black">{{ number_format($totalPacientes) }}</p></div>
                <div class="p-2 bg-white/20 rounded-xl"><svg class="w-5 h-5 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg></div>
            </div>
        </div>

        {{-- ─── AGENDA DEL DÍA (COLUMNA COMPLETA) ─── --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-gray-50/50 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-black text-gray-800 uppercase tracking-tight text-sm">Citas Programadas para Hoy</h3>
                <a href="{{ route('citas.calendar') }}" class="text-xs font-bold text-blue-500 hover:underline">Calendario Completo →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest bg-gray-50/30">
                            <th class="px-6 py-3">Hora</th>
                            <th class="px-6 py-3">Paciente</th>
                            <th class="px-6 py-3">Médico / Servicio</th>
                            <th class="px-6 py-3">Estado</th>
                            <th class="px-6 py-3 text-right">Llegada</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($proximasCitas as $cita)
                        <tr class="hover:bg-blue-50/20 transition-all group border-l-4 {{ $cita->estado == 'CONFIRMADA' ? 'border-blue-500' : 'border-amber-400' }}">
                            <td class="px-6 py-3"><span class="text-sm font-black text-blue-600">{{ \Carbon\Carbon::parse($cita->hora_inicio)->format('H:i') }}</span></td>
                            <td class="px-6 py-3">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-gray-800 leading-tight">{{ $cita->paciente?->nombre_completo }}</span>
                                    <span class="text-[10px] text-gray-400 font-medium">DNI: {{ $cita->paciente?->documento_numero }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-3">
                                <div class="flex flex-col">
                                    <span class="text-xs font-semibold text-gray-700">Dr. {{ $cita->medico?->apellidos }}</span>
                                    <span class="text-[10px] text-blue-400 font-black uppercase">{{ $cita->especialidad?->nombre }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-3">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $cita->estado == 'CONFIRMADA' ? 'bg-blue-50 text-blue-600' : 'bg-amber-50 text-amber-600' }}">
                                    {{ $cita->estado }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-right">
                                <form action="{{ route('citas.update-status', $cita) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="estado" value="PRESENTE">
                                    <button class="bg-emerald-50 text-emerald-600 px-4 py-1.5 rounded-xl text-[10px] font-black hover:bg-emerald-500 hover:text-white transition-all">LLEGÓ</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="py-12 text-center text-gray-400 text-sm">Sin citas para hoy.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ─── SECCIONES INFERIORES (SALA DE ESPERA Y MÉDICOS) ─── --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Sala de Espera --}}
            <div class="bg-white rounded-2xl border border-emerald-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 bg-emerald-50/30 border-b border-emerald-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                        <h4 class="font-black text-emerald-800 text-xs uppercase tracking-widest">En Sala de Espera</h4>
                    </div>
                    <span class="text-xl font-black text-emerald-600">{{ count($pacientesEnSala) }}</span>
                </div>
                <div class="p-2 space-y-2">
                    @forelse($pacientesEnSala as $p)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl border border-gray-100 shadow-sm">
                        <div>
                            <p class="text-xs font-bold text-gray-800">{{ $p->paciente?->nombre_completo }}</p>
                            <p class="text-[9px] text-gray-400 italic">Atiende: Dr. {{ $p->medico?->apellidos }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-black text-emerald-600">{{ $p->updated_at->diffInMinutes() }}'</p>
                            <p class="text-[8px] text-gray-400 uppercase font-black">Espera</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-xs text-gray-400 text-center py-8 italic">No hay pacientes esperando actualmente.</p>
                    @endforelse
                </div>
            </div>

            {{-- Médicos y Ausencias --}}
            <div class="space-y-6">
                {{-- Médicos --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <h4 class="font-black text-gray-400 text-[10px] uppercase tracking-[0.2em] mb-4">Staff Médico Hoy</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($medicosEnTurno as $m)
                        <div class="flex items-center gap-3 p-2 bg-gray-50/50 rounded-xl border border-gray-100">
                            <div class="relative">
                                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center font-bold text-blue-600 text-xs">
                                    {{ substr($m->nombre_completo, 0, 1) }}
                                </div>
                                <span class="absolute -bottom-1 -right-1 w-3 h-3 border-2 border-white rounded-full {{ $m->estado_actual == 'Atendiendo' ? 'bg-amber-400' : 'bg-emerald-400' }}"></span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] font-bold text-gray-800 truncate">Dr. {{ $m->apellidos }}</p>
                                <p class="text-[9px] text-emerald-500 font-bold uppercase">{{ $m->estado_actual }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Ausencias --}}
                @if(count($citasNoAsistio) > 0)
                <div class="bg-rose-50 border border-rose-100 rounded-2xl p-4 shadow-sm shadow-rose-100/50">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="p-1.5 bg-rose-500 rounded-lg text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h4 class="text-[10px] font-black text-rose-800 uppercase tracking-widest">Ausencias Detectadas</h4>
                    </div>
                    <div class="space-y-2">
                        @foreach($citasNoAsistio as $cn)
                        <div class="flex items-center justify-between bg-white p-2 rounded-lg border border-rose-100 text-[10px] font-bold text-rose-700 shadow-sm">
                            <span>{{ $cn->paciente?->nombre_completo }}</span>
                            <span class="text-rose-300">{{ \Carbon\Carbon::parse($cn->hora_inicio)->format('H:i') }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

        </div>

    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#quick_patient_search').select2({
                placeholder: '🔎 Buscar expediente...', minimumInputLength: 2,
                ajax: {
                    url: "{{ route('api.search.pacientes') }}", dataType: 'json', delay: 250,
                    data: (p) => ({ term: p.term }),
                    processResults: (d) => ({ results: d.results.map(i => ({ id: i.id, text: i.text })) }),
                    cache: true
                },
                width: '100%'
            });
            $('#quick_patient_search').on('select2:select', (e) => { window.location.href = "{{ url('pacientes') }}/" + e.params.data.id + "/expediente"; });
        });
    </script>
</x-app-layout>
