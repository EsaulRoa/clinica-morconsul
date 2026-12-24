<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reporte de Citas Médicas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Filtros -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6">
                    <form method="GET" action="{{ route('reportes.citas-medicas') }}" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <!-- Período -->
                            <div>
                                <label for="periodo" class="block text-sm font-medium text-gray-700 mb-1">Período</label>
                                <select name="periodo" id="periodo" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary" onchange="toggleFechaInputs()">
                                    <option value="diario" {{ $periodo == 'diario' ? 'selected' : '' }}>Diario</option>
                                    <option value="semanal" {{ $periodo == 'semanal' ? 'selected' : '' }}>Semanal</option>
                                    <option value="mensual" {{ $periodo == 'mensual' ? 'selected' : '' }}>Mensual</option>
                                </select>
                            </div>

                            <!-- Fecha (para diario y semanal) -->
                            <div id="fecha-input" class="{{ $periodo == 'mensual' ? 'hidden' : '' }}">
                                <label for="fecha" class="block text-sm font-medium text-gray-700 mb-1">Fecha</label>
                                <input type="date" name="fecha" id="fecha" value="{{ $fecha }}" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary">
                            </div>

                            <!-- Mes y Año (para mensual) -->
                            <div id="mes-input" class="{{ $periodo != 'mensual' ? 'hidden' : '' }}">
                                <label for="mes" class="block text-sm font-medium text-gray-700 mb-1">Mes</label>
                                <select name="mes" id="mes" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary">
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ (request('mes', now()->month) == $i) ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create(null, $i)->translatedFormat('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <div id="anio-input" class="{{ $periodo != 'mensual' ? 'hidden' : '' }}">
                                <label for="anio" class="block text-sm font-medium text-gray-700 mb-1">Año</label>
                                <select name="anio" id="anio" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary">
                                    @for($i = now()->year; $i >= now()->year - 5; $i--)
                                        <option value="{{ $i }}" {{ (request('anio', now()->year) == $i) ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>

                            <!-- Botón -->
                            <div class="flex items-end">
                                <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-4 rounded-md transition-colors">
                                    Generar Reporte
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Título del Reporte -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-6 rounded-lg shadow-lg">
                <h3 class="text-2xl font-bold">{{ $titulo }}</h3>
                <p class="text-blue-100 mt-1">Total de citas: {{ $estadisticas['total'] }}</p>
            </div>

            <!-- Estadísticas -->
            <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
                <div class="bg-white p-4 rounded-lg shadow border-l-4 border-gray-400">
                    <p class="text-gray-600 text-sm font-medium">Total</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $estadisticas['total'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow border-l-4 border-yellow-400">
                    <p class="text-gray-600 text-sm font-medium">Pendientes</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $estadisticas['pendientes'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow border-l-4 border-blue-400">
                    <p class="text-gray-600 text-sm font-medium">Confirmadas</p>
                    <p class="text-2xl font-bold text-primary">{{ $estadisticas['confirmadas'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow border-l-4 border-green-400">
                    <p class="text-gray-600 text-sm font-medium">Atendidas</p>
                    <p class="text-2xl font-bold text-green-600">{{ $estadisticas['atendidas'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow border-l-4 border-red-400">
                    <p class="text-gray-600 text-sm font-medium">Canceladas</p>
                    <p class="text-2xl font-bold text-red-600">{{ $estadisticas['canceladas'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow border-l-4 border-gray-400">
                    <p class="text-gray-600 text-sm font-medium">No Asistió</p>
                    <p class="text-2xl font-bold text-gray-600">{{ $estadisticas['no_asistio'] }}</p>
                </div>
            </div>

            <!-- Resúmenes -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Citas por Médico -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Citas por Médico</h4>
                        <div class="space-y-3">
                            @forelse($citasPorMedico as $item)
                                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $item['medico'] }}</p>
                                        <p class="text-sm text-gray-600">Atendidas: {{ $item['atendidas'] }}</p>
                                    </div>
                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-bold">{{ $item['total'] }}</span>
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-4">No hay datos</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Citas por Especialidad -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Citas por Especialidad</h4>
                        <div class="space-y-3">
                            @forelse($citasPorEspecialidad as $item)
                                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                    <p class="font-medium text-gray-800">{{ $item['especialidad'] }}</p>
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full font-bold">{{ $item['total'] }}</span>
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-4">No hay datos</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Listado de Citas -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Detalle de Citas</h4>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                                    <th class="px-4 py-3 font-semibold">Fecha</th>
                                    <th class="px-4 py-3 font-semibold">Hora</th>
                                    <th class="px-4 py-3 font-semibold">Paciente</th>
                                    <th class="px-4 py-3 font-semibold">Médico</th>
                                    <th class="px-4 py-3 font-semibold">Especialidad</th>
                                    <th class="px-4 py-3 font-semibold">Estado</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($citas as $cita)
                                    <tr class="hover:bg-primary-light transition-colors">
                                        <td class="px-4 py-3 text-sm text-gray-800">
                                            {{ \Carbon\Carbon::parse($cita->fecha_cita)->format('d/m/Y') }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            {{ \Carbon\Carbon::parse($cita->hora_inicio)->format('H:i') }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-800 font-medium">
                                            {{ $cita->paciente->nombre_completo ?? 'N/A' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-800">
                                            {{ $cita->medico->nombre_completo ?? 'N/A' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            {{ $cita->especialidad->nombre ?? 'N/A' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm">
                                            @php
                                                $estadoClasses = [
                                                    'PENDIENTE' => 'bg-yellow-100 text-yellow-800',
                                                    'CONFIRMADA' => 'bg-blue-100 text-blue-800',
                                                    'ATENDIDA' => 'bg-green-100 text-green-800',
                                                    'CANCELADA' => 'bg-red-100 text-red-800',
                                                    'NO_ASISTIO' => 'bg-gray-100 text-gray-800',
                                                ];
                                            @endphp
                                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $estadoClasses[$cita->estado] ?? 'bg-gray-100 text-gray-800' }}">
                                                {{ str_replace('_', ' ', $cita->estado) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                            No se encontraron citas para el período seleccionado
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function toggleFechaInputs() {
            const periodo = document.getElementById('periodo').value;
            const fechaInput = document.getElementById('fecha-input');
            const mesInput = document.getElementById('mes-input');
            const anioInput = document.getElementById('anio-input');

            if (periodo === 'mensual') {
                fechaInput.classList.add('hidden');
                mesInput.classList.remove('hidden');
                anioInput.classList.remove('hidden');
            } else {
                fechaInput.classList.remove('hidden');
                mesInput.classList.add('hidden');
                anioInput.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>
