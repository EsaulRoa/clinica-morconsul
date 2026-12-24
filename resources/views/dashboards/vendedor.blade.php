<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <p class="text-xs font-semibold text-emerald-500 uppercase tracking-widest mb-0.5">Módulo de Caja y Ventas</p>
                <h2 class="font-bold text-2xl text-black dark:text-white leading-tight">
                    Terminal de Venta: {{ auth()->user()->name }}
                </h2>
            </div>
            <div class="flex items-center gap-2 text-sm text-gray-500 bg-white px-4 py-2 rounded-full border border-gray-100 shadow-sm">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                <span>{{ now()->format('d/m/Y H:i') }}</span>
            </div>
        </div>
    </x-slot>

    <!-- Estilos de Búsqueda -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--default .select2-selection--single {
            border: 1px solid #e2e8f0;
            height: 48px;
            border-radius: 0.75rem;
            padding: 8px 12px;
            font-size: 0.875rem;
            background: white;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 46px;
        }
    </style>

    <div class="space-y-6">

        {{-- ─── Barra de Búsqueda Rápida ─── --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
            <div class="flex flex-col md:flex-row gap-4 items-center">
                <div class="flex-1 w-full">
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 ml-1">Buscar Paciente para Cobro</label>
                    <select id="quick_patient_search" class="w-full"></select>
                </div>
                <div class="hidden md:block w-px h-12 bg-gray-100"></div>
                <div class="flex gap-2">
                    <x-qr-scanner />
                </div>
            </div>
        </div>

        {{-- ─── KPI Cards Financieras ─── --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            
            {{-- Recaudado Hoy --}}
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:-translate-y-1 transition-all">
                <div class="flex items-start justify-between mb-4">
                    <div class="p-2.5 bg-emerald-50 rounded-xl">
                        <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-black text-gray-800">S/ {{ number_format($ingresosHoy, 2) }}</p>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mt-1">Mis ventas de Hoy</p>
                <div class="mt-4 flex items-center gap-2">
                    <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">{{ $totalVentasHoy }} transacciones</span>
                </div>
            </div>

            {{-- Estado de mi Caja --}}
            <div class="bg-white rounded-2xl p-5 border {{ $cajaActiva ? 'border-emerald-100' : 'border-rose-100' }} shadow-sm">
                <div class="flex items-start justify-between mb-4">
                    <div class="p-2.5 {{ $cajaActiva ? 'bg-emerald-50' : 'bg-rose-50' }} rounded-xl">
                        <svg class="w-6 h-6 {{ $cajaActiva ? 'text-emerald-500' : 'text-rose-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    @if($cajaActiva)
                        <span class="text-[10px] font-bold bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full uppercase tracking-tighter">ABIERTA</span>
                    @else
                        <span class="text-[10px] font-bold bg-rose-100 text-rose-700 px-2 py-0.5 rounded-full uppercase tracking-tighter">CERRADA</span>
                    @endif
                </div>
                <p class="text-3xl font-black text-gray-800">
                    S/ {{ $cajaActiva ? number_format($cajaActiva->saldo_actual, 2) : '0.00' }}
                </p>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mt-1">Saldo en Efectivo</p>
                <a href="{{ route('cajas.index') }}" class="mt-4 text-xs font-bold {{ $cajaActiva ? 'text-emerald-600' : 'text-rose-600' }} flex items-center gap-1 hover:underline">
                    {{ $cajaActiva ? 'Gestionar caja' : 'Abrir mi caja ahora' }} 
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            {{-- Acciones Rápidas --}}
            <div class="grid grid-cols-1 gap-3">
                <a href="{{ route('ventas.create') }}" class="flex items-center justify-center h-full gap-3 bg-emerald-500 hover:bg-emerald-600 text-white rounded-2xl font-bold transition-all shadow-lg shadow-emerald-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nueva Venta
                </a>
                <a href="{{ route('ventas.index') }}" class="flex items-center justify-center h-full gap-3 bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 rounded-2xl font-bold transition-all">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    Historial de Ventas
                </a>
            </div>

        </div>

        {{-- ─── Agenda de Cobranza (Citas del Día) ─── --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-1.5 h-5 bg-emerald-500 rounded-full"></div>
                    <h3 class="font-bold text-gray-800 text-lg">Citas por Cobrar hoy</h3>
                </div>
                <span class="text-xs font-medium text-gray-500 uppercase tracking-widest">{{ now()->translatedFormat('l, d F') }}</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th class="px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider">Hora</th>
                            <th class="px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider">Paciente</th>
                            <th class="px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider">Servicio / Médico</th>
                            <th class="px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider text-right">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($proximasCitas as $cita)
                        <tr class="hover:bg-emerald-50/30 transition-colors">
                            <td class="px-6 py-4">
                                <span class="text-sm font-black text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg">
                                    {{ \Carbon\Carbon::parse($cita->hora_inicio)->format('H:i') }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-gray-800">{{ $cita->paciente?->nombre_completo ?? 'Paciente' }}</span>
                                    <span class="text-xs text-gray-400">DNI: {{ $cita->paciente?->documento_numero ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-medium text-gray-700">{{ $cita->especialidad?->nombre ?? 'Consulta' }}</span>
                                    <span class="text-[10px] text-gray-400 font-bold uppercase">Dr. {{ $cita->medico?->apellidos ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('ventas.create', ['paciente_id' => $cita->paciente_id]) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-500 text-white rounded-xl text-xs font-bold hover:bg-emerald-600 transition-all shadow-md shadow-emerald-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    Cobrar Cita
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-400">
                                <p>No hay citas registradas para hoy.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Scripts de Búsqueda -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#quick_patient_search').select2({
                placeholder: 'Buscar por nombre o DNI...',
                minimumInputLength: 2,
                ajax: {
                    url: "{{ route('api.search.pacientes') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return { term: params.term };
                    },
                    processResults: function (data) {
                        return {
                            results: data.results.map(function(item) {
                                return { id: item.id, text: item.text };
                            })
                        };
                    },
                    cache: true
                },
                width: '100%'
            });

            $('#quick_patient_search').on('select2:select', function (e) {
                const data = e.params.data;
                window.location.href = "{{ route('ventas.create') }}?paciente_id=" + data.id;
            });
        });
    </script>
</x-app-layout>
