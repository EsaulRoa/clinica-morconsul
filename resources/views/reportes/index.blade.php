<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard de Reportes e Inteligencia') }}
            </h2>
            <div class="text-xs font-bold text-gray-400 uppercase tracking-widest">
                Actualizado: {{ now()->format('d/m/Y H:i') }}
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Key Metrics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="text-xs font-bold text-gray-400 uppercase mb-1">Pacientes Totales</div>
                    <div class="text-3xl font-black text-primary">{{ number_format($stats['total_pacientes']) }}</div>
                    <div class="text-xs text-blue-400 mt-1">Crecimiento constante</div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="text-xs font-bold text-gray-400 uppercase mb-1">Ingresos del Mes</div>
                    <div class="text-3xl font-black text-primary">S/ {{ number_format($stats['ingresos_mes'], 2) }}</div>
                    <div class="text-xs text-emerald-400 mt-1">Ventas facturadas</div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="text-xs font-bold text-gray-400 uppercase mb-1">Citas en Espera</div>
                    <div class="text-3xl font-black text-amber-500">{{ $stats['citas_pendientes'] }}</div>
                    <div class="text-xs text-amber-400 mt-1">Por atender</div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="text-xs font-bold text-gray-400 uppercase mb-1">Stock Crítico</div>
                    <div class="text-3xl font-black text-red-600">{{ $stats['stock_bajo'] }}</div>
                    <div class="text-xs text-red-400 mt-1">Artículos bajo mínimo</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Ventas vs Gastos Chart -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h3 class="text-lg font-black text-gray-800 mb-6">Desempeño Financiero (6 meses)</h3>
                    <div class="relative w-full h-[300px]">
                        <canvas id="financeChart"></canvas>
                    </div>
                </div>

                <!-- Citas por Estado Chart -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h3 class="text-lg font-black text-gray-800 mb-6">Estado de la Agenda Medica</h3>
                    <div class="flex items-center">
                        <div class="w-1/2">
                            <div class="relative h-[250px] w-full">
                                <canvas id="citasChart"></canvas>
                            </div>
                        </div>
                        <div class="w-1/2 pl-8">
                            <ul class="space-y-3">
                                @foreach($citasPorEstado as $item)
                                    <li class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-gray-500 uppercase">{{ $item->estado }}</span>
                                        <span class="text-sm font-black text-gray-800">{{ $item->total }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Top Medicos List -->
                <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-black text-gray-800">Productividad Médica (Top Attendances)</h3>
                        <a href="{{ route('reportes.productividad-medica') }}" class="text-xs font-bold text-primary hover:underline">Ver detalle →</a>
                    </div>
                    <div class="space-y-4">
                        @foreach($topMedicos as $medico)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-primary-light transition">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-primary font-bold">
                                        {{ substr($medico->nombres, 0, 1) }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-bold text-gray-800">{{ $medico->nombre_completo }}</div>
                                        <div class="text-xs text-gray-400 font-medium">Médico Especialista</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-lg font-black text-primary">{{ $medico->citas_count }}</div>
                                    <div class="text-xs text-gray-400 font-bold uppercase">Citas</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Quick Reports Menu -->
                <div class="bg-primary p-6 rounded-xl shadow-lg text-white">
                    <h3 class="text-lg font-black mb-6">Reportes Detallados</h3>
                    <div class="space-y-3">
                        <a href="{{ route('reportes.ventas') }}" class="flex items-center p-3 bg-white/10 rounded-lg hover:bg-white/20 transition group">
                            <div class="p-2 bg-white/20 rounded-md group-hover:bg-blue-500 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m.599-2.101V15a5.002 5.002 0 01-4.599-4.599M12 15a5.002 5.002 0 01-4.599-4.599"></path></svg>
                            </div>
                            <span class="ml-3 font-bold">Ventas por Rango</span>
                        </a>
                        <a href="{{ route('reportes.cuentas-cobrar') }}" class="flex items-center p-3 bg-white/10 rounded-lg hover:bg-white/20 transition group">
                            <div class="p-2 bg-white/20 rounded-md group-hover:bg-blue-500 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                            </div>
                            <span class="ml-3 font-bold">Cuentas por Cobrar</span>
                        </a>
                        <a href="{{ route('reportes.stock') }}" class="flex items-center p-3 bg-white/10 rounded-lg hover:bg-white/20 transition group">
                            <div class="p-2 bg-white/20 rounded-md group-hover:bg-blue-500 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            </div>
                            <span class="ml-3 font-bold">Inventario Crítico</span>
                        </a>
                    </div>
                    <div class="mt-8 pt-8 border-t border-white/10">
                        <p class="text-xs text-white/60 font-medium">Usa estos reportes para auditoría legal y exportación de datos.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js Dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Finance Chart (Ventas vs Gastos)
            const ctxFinance = document.getElementById('financeChart').getContext('2d');
            new Chart(ctxFinance, {
                type: 'line',
                data: {
                    labels: {!! json_encode($meses) !!},
                    datasets: [
                        {
                            label: 'Ingresos (Ventas)',
                            data: {!! json_encode($ventasData) !!},
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            fill: true,
                            tension: 0.4,
                            pointRadius: 5
                        },
                        {
                            label: 'Gastos',
                            data: {!! json_encode($gastosData) !!},
                            borderColor: '#ef4444',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            fill: true,
                            tension: 0.4,
                            pointRadius: 5
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top' }
                    }
                }
            });

            // Citas Chart (Pie)
            const ctxCitas = document.getElementById('citasChart').getContext('2d');
            new Chart(ctxCitas, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($citasPorEstado->pluck('estado')) !!},
                    datasets: [{
                        data: {!! json_encode($citasPorEstado->pluck('total')) !!},
                        backgroundColor: [
                            '#3b82f6', // PENDIENTE
                            '#10b981', // ATENDIDA
                            '#eab308', // CONFIRMADA
                            '#ef4444', // CANCELADA
                            '#6b7280'  // NO_ASISTIO
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false }
                    },
                    cutout: '70%'
                }
            });
        });
    </script>
</x-app-layout>
