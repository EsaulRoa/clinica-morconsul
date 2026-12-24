<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <nav class="flex mb-1" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-2">
                        <li class="inline-flex items-center">
                            <span class="text-[10px] font-bold text-primary uppercase tracking-[0.2em]">Estrategia y Finanzas</span>
                        </li>
                    </ol>
                </nav>
                <h2 class="font-black text-3xl text-gray-800 dark:text-white leading-tight tracking-tight">
                    Panel <span class="text-primary">Administrativo</span>
                </h2>
            </div>
            <div class="flex items-center gap-3">
                <div class="bg-white dark:bg-gray-800 p-2 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center gap-3 px-4">
                    <div class="text-right">
                        <p class="text-[10px] font-bold text-gray-400 uppercase leading-none">{{ now()->translatedFormat('l') }}</p>
                        <p class="text-sm font-black text-gray-700 dark:text-gray-200">{{ now()->format('d M, Y') }}</p>
                    </div>
                    <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center text-primary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <!-- ApexCharts CDN -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <div class="space-y-6 pb-12">

        {{-- ─── KPIs FINANCIEROS (Fila 1) ─── --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <!-- Utilidad del Día -->
            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm relative overflow-hidden group">
                <p class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest mb-1">Utilidad Neta Hoy</p>
                <div class="flex items-baseline gap-1">
                    <span class="text-xl font-bold text-gray-400">S/</span>
                    <h3 class="text-3xl font-black text-gray-800 dark:text-white">{{ number_format($utilidadHoy, 2) }}</h3>
                </div>
                <p class="mt-4 text-[10px] text-gray-400 font-medium">Ingresos - Gastos operativos</p>
                <div class="absolute -right-4 -bottom-4 opacity-5 group-hover:scale-110 transition-transform">
                    <svg class="w-24 h-24 text-emerald-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>

            <!-- Cuentas por Cobrar -->
            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm relative overflow-hidden group">
                <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Por Cobrar (Cartera)</p>
                <div class="flex items-baseline gap-1">
                    <span class="text-xl font-bold text-gray-400">S/</span>
                    <h3 class="text-3xl font-black text-gray-800 dark:text-white">{{ number_format($cuentasPorCobrar, 2) }}</h3>
                </div>
                <p class="mt-4 text-[10px] text-gray-400 font-medium">Créditos pendientes de cobro</p>
                <div class="absolute -right-4 -bottom-4 opacity-5 group-hover:scale-110 transition-transform text-primary">
                    <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>

            <!-- Cuentas por Pagar -->
            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm relative overflow-hidden group">
                <p class="text-[10px] font-bold text-rose-500 uppercase tracking-widest mb-1">Por Pagar (Deuda)</p>
                <div class="flex items-baseline gap-1">
                    <span class="text-xl font-bold text-gray-400">S/</span>
                    <h3 class="text-3xl font-black text-gray-800 dark:text-white">{{ number_format($cuentasPorPagar, 2) }}</h3>
                </div>
                <p class="mt-4 text-[10px] text-gray-400 font-medium">Obligaciones con proveedores</p>
                <div class="absolute -right-4 -bottom-4 opacity-5 group-hover:scale-110 transition-transform text-rose-500">
                    <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                </div>
            </div>

            <!-- Ticket Promedio -->
            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm relative overflow-hidden group">
                <p class="text-[10px] font-bold text-violet-500 uppercase tracking-widest mb-1">Ticket Promedio</p>
                <div class="flex items-baseline gap-1">
                    <span class="text-xl font-bold text-gray-400">S/</span>
                    <h3 class="text-3xl font-black text-gray-800 dark:text-white">{{ number_format($ticketPromedio, 2) }}</h3>
                </div>
                <p class="mt-4 text-[10px] text-gray-400 font-medium">Gasto promedio por paciente</p>
                <div class="absolute -right-4 -bottom-4 opacity-5 group-hover:scale-110 transition-transform text-violet-500">
                    <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M15 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm-9-2V7H4v3H1v2h3v3h2v-3h3v-2H6zm9 4c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                </div>
            </div>
        </div>

        {{-- ─── Centro de Búsqueda Estilo POS ─── --}}
        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-2">
            <div class="flex flex-col lg:flex-row gap-2">
                <div class="flex-grow flex items-center gap-2 bg-gray-50 dark:bg-gray-900/50 rounded-2xl p-2 border border-transparent focus-within:border-primary/30 transition-all">
                    <div class="pl-3 text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <div class="flex-grow relative">
                        <input type="text" id="quick_patient_search" class="w-full border-none bg-transparent focus:ring-0 text-sm font-bold uppercase placeholder-gray-400" placeholder="BUSCAR PACIENTE..." autocomplete="off">
                        <div id="quick_patient_results" class="absolute z-50 w-full left-0 bg-white mt-1 border border-gray-200 rounded-xl shadow-2xl hidden max-h-60 overflow-y-auto"></div>
                    </div>
                    <div class="flex items-center gap-1 pr-1">
                        <x-qr-scanner />
                        <a href="{{ route('personas.create', ['tipo'=>'paciente']) }}" class="w-10 h-10 bg-emerald-500 text-white rounded-xl flex items-center justify-center shadow-lg shadow-emerald-200 hover:bg-emerald-600 transition-all" title="Nuevo Paciente">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                        </a>
                    </div>
                </div>
                <div class="flex items-center gap-2 p-1">
                    <a href="{{ route('citas.create') }}" class="flex-1 lg:flex-none flex items-center justify-center gap-2 px-6 py-3 bg-primary text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-200 hover:-translate-y-0.5 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Nueva Cita
                    </a>
                </div>
            </div>
        </div>

        {{-- ─── Gráfico y Conversión (Fila 2) ─── --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            <!-- Gráfico de Ventas (2/3) -->
            <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-[2.5rem] p-8 border border-gray-100 dark:border-gray-700 shadow-sm flex flex-col overflow-hidden">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-xl font-black text-gray-800 dark:text-white tracking-tight">Rendimiento Financiero</h3>
                        <p class="text-sm text-gray-400 font-medium">Histórico de ventas (7 días)</p>
                    </div>
                </div>
                <div id="revenueChart" class="w-full min-h-[350px] flex-grow" 
                    data-series="{{ json_encode($chartData ?? []) }}" 
                    data-labels="{{ json_encode($chartLabels ?? []) }}">
                </div>
            </div>

            <!-- Monitor de Conversión (1/3) -->
            <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] p-8 border border-gray-100 dark:border-gray-700 shadow-sm flex flex-col">
                <h3 class="text-xl font-black text-gray-800 dark:text-white tracking-tight mb-6">Mundo Paciente</h3>
                
                <div class="space-y-6">
                    <!-- Pacientes Nuevos -->
                    <div class="bg-blue-50 dark:bg-blue-900/20 p-5 rounded-3xl border border-blue-100 dark:border-blue-800">
                        <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest mb-1">Pacientes Nuevos (Mes)</p>
                        <h4 class="text-4xl font-black text-blue-600 dark:text-blue-400">{{ $pacientesNuevosMes }}</h4>
                        <p class="text-[10px] mt-2 text-blue-400">Pacientes registrados desde el día 1</p>
                    </div>

                    <!-- Tasa de Inasistencia -->
                    <div class="bg-orange-50 dark:bg-orange-900/20 p-5 rounded-3xl border border-orange-100 dark:border-orange-800">
                        <p class="text-[10px] font-black text-orange-500 uppercase tracking-widest mb-1">Tasa de Inasistencia (Hoy)</p>
                        <div class="flex items-center gap-3">
                            <h4 class="text-4xl font-black text-orange-600 dark:text-orange-400">{{ number_format($tasaNoShow, 1) }}%</h4>
                            <div class="flex-grow bg-orange-200 dark:bg-orange-800 h-2 rounded-full overflow-hidden">
                                <div class="bg-orange-500 h-full inasistencia-bar" data-width="{{ $tasaNoShow }}"></div>
                            </div>
                        </div>
                        <p class="text-[10px] mt-2 text-orange-400 italic">"Gente que reservó y no asistió"</p>
                    </div>

                    <!-- Staff del Día -->
                    <div class="pt-4 border-t border-gray-100 dark:border-gray-700">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4">Top Médicos Hoy</p>
                        <div class="space-y-4">
                            @foreach($rankingMedicos as $index => $rank)
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center font-black text-xs text-gray-400">
                                    {{ $index + 1 }}
                                </div>
                                <div class="flex-grow">
                                    <p class="text-xs font-bold text-gray-700 dark:text-white line-clamp-1">{{ $rank->medico->nombre_completo ?? 'N/A' }}</p>
                                </div>
                                <span class="bg-primary/10 text-primary text-[10px] font-black px-2 py-1 rounded-md">{{ $rank->total }} Citas</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ─── Riesgos y Auditoría (Fila 3) ─── --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Monitor de Riesgos -->
            <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] p-8 border border-gray-100 dark:border-gray-700 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-black text-gray-800 dark:text-white tracking-tight">Alertas de Riesgo</h3>
                    <span class="text-[10px] font-black bg-rose-50 text-rose-500 px-3 py-1 rounded-full uppercase tracking-widest">Atención Crítica</span>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-5 bg-rose-50/50 dark:bg-rose-900/10 rounded-3xl border border-rose-100 dark:border-rose-900/50">
                        <p class="text-[10px] font-black text-rose-500 uppercase tracking-widest mb-1">Insumos por Vencer</p>
                        <h4 class="text-3xl font-black text-rose-600 dark:text-rose-400">{{ $articulosPorVencer }}</h4>
                        <p class="text-[10px] mt-1 text-rose-400 italic">Vencimiento < 30 días</p>
                    </div>
                    <div class="p-5 bg-orange-50/50 dark:bg-orange-900/10 rounded-3xl border border-orange-100 dark:border-orange-900/50">
                        <p class="text-[10px] font-black text-orange-500 uppercase tracking-widest mb-1">Quiebre de Stock</p>
                        <h4 class="text-3xl font-black text-orange-600 dark:text-orange-400">{{ $alertasStock }}</h4>
                        <p class="text-[10px] mt-1 text-orange-400 italic">Por debajo del mínimo</p>
                    </div>
                </div>
                
                <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-900/50 rounded-2xl border border-dashed border-gray-200 dark:border-gray-700 overflow-hidden relative">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Reclamos del Libro</p>
                    <div class="flex items-center gap-4 text-sm font-bold text-gray-500 italic">
                        <svg class="w-8 h-8 opacity-20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                        <span>Sección en monitoreo automático...</span>
                    </div>
                </div>
            </div>

            <!-- Auditoría Operativa -->
            <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] p-8 border border-gray-100 dark:border-gray-700 shadow-sm">
                <h3 class="text-xl font-black text-gray-800 dark:text-white tracking-tight mb-6">Actividad de Caja (Auditoría)</h3>
                <div class="space-y-4">
                    @foreach($auditoriaCaja as $mov)
                    <div class="flex items-start gap-4 p-4 rounded-3xl border border-gray-50 dark:border-gray-700 hover:bg-gray-50/50 transition-colors">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $mov->tipo == 'INGRESO' ? 'bg-emerald-50 text-emerald-500' : 'bg-rose-50 text-rose-500' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                @if($mov->tipo == 'INGRESO')
                                    <path d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                                @else
                                    <path d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                                @endif
                            </svg>
                        </div>
                        <div class="flex-grow">
                            <div class="flex items-center justify-between mb-1">
                                <p class="text-xs font-black text-gray-800 dark:text-white uppercase">{{ $mov->concepto }}</p>
                                <span class="text-[10px] font-black {{ $mov->tipo == 'INGRESO' ? 'text-emerald-500' : 'text-rose-500' }}">
                                    {{ $mov->tipo == 'INGRESO' ? '+' : '-' }} S/ {{ number_format($mov->monto, 2) }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Ejecutado por: {{ $mov->usuario->name ?? 'Sistema' }}</span>
                                <span class="text-[9px] text-gray-300">● {{ $mov->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- ─── Panel de Acceso Rápido (Accesibilidad) ─── --}}
        <div>
            <h3 class="text-xl font-black text-gray-800 dark:text-white tracking-tight mb-4">Gestiones Rápidas</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @php
                    $shortcuts = [
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />', 'label' => 'Abrir Caja', 'desc' => 'Gestión de dinero', 'route' => route('cajas.index'), 'color' => 'blue'],
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />', 'label' => 'Usuarios', 'desc' => 'Roles y permisos', 'route' => route('usuarios.index'), 'color' => 'indigo'],
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />', 'label' => 'Reportes', 'desc' => 'Analítica global', 'route' => route('reportes.index'), 'color' => 'violet'],
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />', 'label' => 'Backups', 'desc' => 'Copias de seguridad', 'route' => route('backups.index'), 'color' => 'emerald'],
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />', 'label' => 'Ajustes', 'desc' => 'Configuración', 'route' => route('configuracion.index'), 'color' => 'slate'],
                    ];
                @endphp
                @foreach($shortcuts as $sc)
                <a href="{{ $sc['route'] }}" class="bg-white dark:bg-gray-800 p-5 rounded-3xl border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-md hover:border-{{ $sc['color'] }}-300 dark:hover:border-{{ $sc['color'] }}-600 hover:-translate-y-1 transition-all group flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-{{ $sc['color'] }}-50 dark:bg-{{ $sc['color'] }}-900/30 text-{{ $sc['color'] }}-500 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $sc['icon'] !!}</svg>
                    </div>
                    <div>
                        <span class="block text-sm font-black text-gray-800 dark:text-gray-100">{{ $sc['label'] }}</span>
                        <span class="block text-[10px] font-bold text-gray-400 mt-0.5">{{ $sc['desc'] }}</span>
                    </div>
                </a>
                @endforeach
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- BLOQUE 0: ESTILOS DINÁMICOS ---
            document.querySelectorAll('.inasistencia-bar').forEach(bar => {
                const width = bar.getAttribute('data-width') || 0;
                bar.style.width = width + '%';
            });

            // --- BLOQUE 1: ANALÍTICA (GRÁFICO) ---
            try {
                const chartElement = document.querySelector("#revenueChart");
                if (chartElement) {
                    const seriesData = JSON.parse(chartElement.getAttribute('data-series') || '[]');
                    const categories = JSON.parse(chartElement.getAttribute('data-labels') || '[]');

                    var options = {
                        series: [{ name: 'Ventas (S/)', data: seriesData }],
                        chart: { type: 'area', height: 350, toolbar: { show: false }, zoom: { enabled: false } },
                        colors: ['#3b82f6'],
                        stroke: { curve: 'smooth', width: 4 },
                        fill: { type: 'gradient', gradient: { opacityFrom: 0.45, opacityTo: 0.05 } },
                        xaxis: { categories: categories, labels: { style: { colors: '#94a3b8', fontWeight: 600 } } },
                        grid: { borderColor: '#f1f1f1', padding: { right: 25, left: 15 } }
                    };
                    new ApexCharts(chartElement, options).render();
                }
            } catch (e) { console.error("Chart Error:", e); }

            // --- BLOQUE 2: BÚSQUEDA INTERACTIVA ESTILO POS ---
            const searchInput = document.getElementById('quick_patient_search');
            const resultsDiv = document.getElementById('quick_patient_results');
            let timeoutId;

            if (searchInput && resultsDiv) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(timeoutId);
                    const query = this.value;

                    if (query.length < 2) {
                        resultsDiv.classList.add('hidden');
                        return;
                    }

                    timeoutId = setTimeout(() => {
                        fetch(`{{ route('api.search.pacientes') }}?term=${encodeURIComponent(query)}`)
                            .then(response => response.json())
                            .then(data => {
                                resultsDiv.innerHTML = '';
                                const pacientes = data.results || [];
                                if (pacientes.length > 0) {
                                    pacientes.forEach(paciente => {
                                        const div = document.createElement('div');
                                        div.className = 'p-3 hover:bg-primary/10 cursor-pointer border-b border-gray-100 last:border-0 transition-colors flex flex-col';
                                        div.innerHTML = `
                                            <span class="font-black text-xs text-gray-800 uppercase">${paciente.text}</span>
                                        `;
                                        div.onclick = () => {
                                            window.location.href = `{{ url('pacientes') }}/${paciente.id}/expediente`;
                                        };
                                        resultsDiv.appendChild(div);
                                    });
                                    resultsDiv.classList.remove('hidden');
                                } else {
                                    resultsDiv.innerHTML = '<div class="p-3 text-xs text-gray-500 text-center font-bold">NO SE ENCONTRARON PACIENTES</div>';
                                    resultsDiv.classList.remove('hidden');
                                }
                            });
                    }, 300); // 300ms delay for performance
                });

                // Ocultar al hacer clic fuera
                document.addEventListener('click', function(e) {
                    if (!searchInput.contains(e.target) && !resultsDiv.contains(e.target)) {
                        resultsDiv.classList.add('hidden');
                    }
                });
            }
        });
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
    </style>
</x-app-layout>
