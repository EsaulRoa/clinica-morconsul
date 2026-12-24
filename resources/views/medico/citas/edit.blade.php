<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Cita') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('citas.update', $cita) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Paciente -->
                            <div>
                                <x-input-label for="paciente_id" :value="__('Paciente')" />
                                <select id="paciente_id" name="paciente_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    @foreach($pacientes as $paciente)
                                        <option value="{{ $paciente->id }}" {{ $cita->paciente_id == $paciente->id ? 'selected' : '' }}>
                                            {{ $paciente->nombre_completo }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Médico -->
                            <div>
                                <x-input-label for="medico_id" :value="__('Médico / Especialista')" />
                                <select id="medico_id" name="medico_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    @foreach($medicos as $medico)
                                        <option value="{{ $medico->id }}" {{ $cita->medico_id == $medico->id ? 'selected' : '' }}>
                                            {{ $medico->nombre_completo }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <!-- Especialidad -->
                            <div>
                                <x-input-label for="especialidad_id" :value="__('Especialidad')" />
                                <select id="especialidad_id" name="especialidad_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    <option value="">Seleccione especialidad</option>
                                    @foreach($especialidades as $especialidad)
                                        <option value="{{ $especialidad->id }}" {{ $cita->especialidad_id == $especialidad->id ? 'selected' : '' }}>
                                            {{ $especialidad->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Servicio Médico -->
                            <div>
                                <x-input-label for="servicio_id" :value="__('Servicio Médico')" />
                                <select id="servicio_id" name="servicio_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    <option value="">Seleccione un servicio</option>
                                    @foreach($servicios as $servicio)
                                        <option value="{{ $servicio->id }}" data-especialidad="{{ $servicio->especialidad_id }}" {{ $cita->servicio_id == $servicio->id ? 'selected' : '' }}>
                                            {{ $servicio->nombre }} - S/ {{ number_format($servicio->precio_venta, 2) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Sucursal -->
                            <div>
                                <x-input-label for="sucursal_id" :value="__('Sucursal')" />
                                <select id="sucursal_id" name="sucursal_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    @foreach($sucursales as $sucursal)
                                        <option value="{{ $sucursal->id }}" {{ $cita->sucursal_id == $sucursal->id ? 'selected' : '' }}>
                                            {{ $sucursal->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Estado -->
                            <div>
                                <x-input-label for="estado" :value="__('Estado de la Cita')" />
                                <select id="estado" name="estado" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    @foreach(['PENDIENTE', 'CONFIRMADA', 'ATENDIDA', 'CANCELADA', 'NO_ASISTIO', 'PENDIENTE_PAGO'] as $estado)
                                        <option value="{{ $estado }}" {{ old('estado', $cita->estado) == $estado ? 'selected' : '' }}>
                                            {{ $estado == 'NO_ASISTIO' ? 'NO ASISTIÓ' : ($estado == 'PENDIENTE_PAGO' ? 'PENDIENTE DE PAGO' : $estado) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                            <!-- Fecha -->
                            <div>
                                <x-input-label for="fecha_cita" :value="__('Fecha')" />
                                <x-text-input id="fecha_cita" class="block mt-1 w-full" type="date" name="fecha_cita" :value="old('fecha_cita', $cita->fecha_cita->format('Y-m-d'))" required />
                            </div>

                            <!-- Hora Inicio -->
                            <div>
                                <x-input-label for="hora_inicio" :value="__('Hora Inicio')" />
                                <x-text-input id="hora_inicio" class="block mt-1 w-full" type="time" name="hora_inicio" :value="old('hora_inicio', is_string($cita->hora_inicio) ? substr($cita->hora_inicio, 0, 5) : $cita->hora_inicio?->format('H:i'))" required />
                            </div>

                            <!-- Hora Fin -->
                            <div>
                                <x-input-label for="hora_fin" :value="__('Hora Fin')" />
                                <x-text-input id="hora_fin" class="block mt-1 w-full" type="time" name="hora_fin" :value="old('hora_fin', is_string($cita->hora_fin) ? substr($cita->hora_fin, 0, 5) : $cita->hora_fin?->format('H:i'))" required />
                            </div>

                            <!-- Tipo -->
                            <div>
                                <x-input-label for="tipo_cita" :value="__('Tipo de Cita')" />
                                <select id="tipo_cita" name="tipo_cita" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    <option value="PRIMERA_VEZ" {{ $cita->tipo_cita == 'PRIMERA_VEZ' ? 'selected' : '' }}>PRIMERA VEZ</option>
                                    <option value="CONTROL" {{ $cita->tipo_cita == 'CONTROL' ? 'selected' : '' }}>CONTROL</option>
                                    <option value="SEGUIMIENTO" {{ $cita->tipo_cita == 'SEGUIMIENTO' ? 'selected' : '' }}>SEGUIMIENTO</option>
                                    <option value="EMERGENCIA" {{ $cita->tipo_cita == 'EMERGENCIA' ? 'selected' : '' }}>EMERGENCIA</option>
                                    <option value="WEB" {{ $cita->tipo_cita == 'WEB' ? 'selected' : '' }}>WEB / PORTAL</option>
                                </select>
                            </div>
                        </div>

                        <!-- Observaciones -->
                        <div class="mb-6">
                            <x-input-label for="observaciones" :value="__('Observaciones (Opcional)')" />
                            <textarea id="observaciones" name="observaciones" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" rows="2">{{ old('observaciones', $cita->observaciones) }}</textarea>
                        </div>

                        <div class="flex items-center justify-end mt-4 pt-4 border-t">
                            <a href="{{ route('citas.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
                                Cancelar
                            </a>
                            <x-primary-button class="bg-primary hover:bg-primary-dark">
                                {{ __('Actualizar Cita') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const especialidadSelect = document.getElementById('especialidad_id');
            const servicioSelect = document.getElementById('servicio_id');

            if (especialidadSelect && servicioSelect) {
                const todasLasOpciones = Array.from(servicioSelect.options);

                function filterServicios() {
                    const especialidadId = especialidadSelect.value;
                    const currentServicioId = "{{ $cita->servicio_id }}";
                    
                    servicioSelect.innerHTML = '';
                    servicioSelect.appendChild(todasLasOpciones[0]); // Seleccione un servicio

                    todasLasOpciones.forEach(option => {
                        if (option.value === "") return;
                        const optionEspecialidadId = option.getAttribute('data-especialidad');
                        
                        if (!especialidadId || optionEspecialidadId === especialidadId) {
                            servicioSelect.appendChild(option);
                        }
                    });

                    // Si el servicio actual ya no está en la lista (por cambio de especialidad), resetear
                    const exists = Array.from(servicioSelect.options).some(opt => opt.value == servicioSelect.dataset.lastValue);
                    // Pero en el edit queremos mantener el seleccionado si coincide
                }

                especialidadSelect.addEventListener('change', filterServicios);
                // No ejecutamos filterServicios() al inicio para no perder el valor actual si ya está cargado, 
                // pero si queremos que las opciones estén filtradas.
                const selectedEspecialidad = especialidadSelect.value;
                const currentServicio = servicioSelect.value;
                
                // Filtrar inicialmente pero mantener el seleccionado
                filterServicios();
                servicioSelect.value = currentServicio;
            }
        });
    </script>
</x-app-layout>
