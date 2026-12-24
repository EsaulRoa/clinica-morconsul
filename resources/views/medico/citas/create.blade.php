<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nueva Agenda de Cita') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100 p-8">
                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700">
                        <ul class="list-disc list-inside text-sm font-medium">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('citas.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <!-- Paciente -->
                        <div>
                            <x-input-label for="paciente_search" :value="__('Buscar Paciente')" class="mb-2 font-black text-gray-700 uppercase text-xs tracking-widest" />
                            <div class="flex items-center gap-2 bg-gray-50 rounded-2xl p-2 border border-gray-200 focus-within:border-primary/50 transition-all relative">
                                <div class="pl-3 text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </div>
                                <div class="flex-grow">
                                    <input type="hidden" name="paciente_id" id="paciente_id" required>
                                    <input type="text" id="paciente_search" class="w-full border-none bg-transparent focus:ring-0 text-sm font-bold text-gray-800 placeholder-gray-400 uppercase" placeholder="BUSCAR PACIENTE POR NOMBRE O DNI..." autocomplete="off">
                                    <div id="paciente_results" class="absolute z-50 w-full left-0 top-full mt-2 bg-white border border-gray-100 rounded-xl shadow-xl hidden max-h-60 overflow-y-auto"></div>
                                </div>
                                <div class="flex items-center gap-2 pr-1">
                                    <x-qr-scanner />
                                    <a href="{{ route('personas.create', ['tipo'=>'paciente']) }}" class="w-10 h-10 bg-emerald-500 text-white rounded-xl flex items-center justify-center shadow-lg shadow-emerald-200 hover:bg-emerald-600 transition-all hover:scale-105" title="Nuevo Paciente">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Médico -->
                        <div>
                            <x-input-label for="medico_search" :value="__('Médico')" class="mb-2 font-black text-gray-700 uppercase text-xs tracking-widest" />
                            <div class="flex items-center gap-2 bg-gray-50 rounded-2xl p-2.5 border border-gray-200 focus-within:border-primary/50 transition-all relative cursor-pointer" id="medico_container">
                                <div class="pl-2 text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <div class="flex-grow">
                                    <input type="hidden" name="medico_id" id="medico_id" required>
                                    <input type="text" id="medico_search" class="w-full border-none bg-transparent focus:ring-0 text-sm font-bold text-gray-800 placeholder-gray-400 cursor-pointer pointer-events-none uppercase" placeholder="SELECCIONE UN MÉDICO" readonly autocomplete="off">
                                </div>
                                <div class="pr-3 text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                                
                                <!-- Dropdown de Médicos -->
                                <div id="medico_results" class="absolute z-50 w-full left-0 top-full mt-2 bg-white border border-gray-100 rounded-xl shadow-xl hidden max-h-60 overflow-y-auto">
                                    @foreach($medicos as $medico)
                                        <div class="p-4 hover:bg-primary/10 cursor-pointer border-b border-gray-50 last:border-0 transition-colors medico-option" data-id="{{ $medico->id }}" data-text="{{ $medico->nombre_completo }}">
                                            <span class="font-bold text-xs text-gray-800 uppercase">{{ $medico->nombre_completo }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <!-- Especialidad -->
                        <div>
                            <x-input-label for="especialidad_id" :value="__('Especialidad')" class="mb-2 font-black text-gray-700 uppercase text-xs tracking-widest" />
                            <select id="especialidad_id" name="especialidad_id" class="block w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm font-bold rounded-2xl focus:ring-primary focus:border-primary p-3" required>
                                <option value="">Seleccione especialidad</option>
                                @foreach($especialidades as $especialidad)
                                    <option value="{{ $especialidad->id }}">{{ $especialidad->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Sucursal -->
                        <div>
                            <x-input-label for="sucursal_id" :value="__('Sucursal')" class="mb-2 font-black text-gray-700 uppercase text-xs tracking-widest" />
                            <select id="sucursal_id" name="sucursal_id" class="block w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm font-bold rounded-2xl focus:ring-primary focus:border-primary p-3" required>
                                @foreach($sucursales as $sucursal)
                                    <option value="{{ $sucursal->id }}">{{ $sucursal->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tipo Cita -->
                        <div>
                            <x-input-label for="tipo_cita" :value="__('Modalidad')" class="mb-2 font-black text-gray-700 uppercase text-xs tracking-widest" />
                            <select id="tipo_cita" name="tipo_cita" class="block w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm font-bold rounded-2xl focus:ring-primary focus:border-primary p-3" required>
                                <option value="PRIMERA_VEZ">PRIMERA VEZ</option>
                                <option value="CONTROL">CONTROL</option>
                                <option value="EMERGENCIA">EMERGENCIA</option>
                                <option value="SEGUIMIENTO">SEGUIMIENTO</option>
                            </select>
                        </div>

                        <!-- Servicio Médico -->
                        <div>
                            <x-input-label for="servicio_id" :value="__('Servicio Médico')" class="mb-2 font-black text-gray-700 uppercase text-xs tracking-widest" />
                            <select id="servicio_id" name="servicio_id" class="block w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm font-bold rounded-2xl focus:ring-primary focus:border-primary p-3" required>
                                <option value="">Seleccione un servicio</option>
                                @foreach($servicios as $servicio)
                                    <option value="{{ $servicio->id }}" data-especialidad="{{ $servicio->especialidad_id }}">{{ $servicio->nombre }} - S/ {{ number_format($servicio->precio_venta, 2) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <!-- Fecha -->
                        <div>
                            <x-input-label for="fecha_cita" :value="__('Fecha de la Cita')" class="mb-2 font-black text-gray-700 uppercase text-xs tracking-widest" />
                            <input id="fecha_cita" type="date" name="fecha_cita" value="{{ old('fecha_cita', date('Y-m-d')) }}" class="block w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm font-bold rounded-2xl focus:ring-primary focus:border-primary p-3" required />
                        </div>

                        <!-- Hora Inicio -->
                        <div>
                            <x-input-label for="hora_inicio" :value="__('Hora Inicio')" class="mb-2 font-black text-gray-700 uppercase text-xs tracking-widest" />
                            <input id="hora_inicio" type="time" name="hora_inicio" class="block w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm font-bold rounded-2xl focus:ring-primary focus:border-primary p-3" required />
                        </div>

                        <!-- Hora Fin -->
                        <div>
                            <x-input-label for="hora_fin" :value="__('Hora Fin')" class="mb-2 font-black text-gray-700 uppercase text-xs tracking-widest" />
                            <input id="hora_fin" type="time" name="hora_fin" class="block w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm font-bold rounded-2xl focus:ring-primary focus:border-primary p-3" required />
                        </div>
                    </div>

                    <!-- Observaciones -->
                    <div class="mb-8">
                        <x-input-label for="observaciones" :value="__('Observaciones')" class="mb-2 font-black text-gray-700 uppercase text-xs tracking-widest" />
                        <textarea id="observaciones" name="observaciones" class="block w-full bg-gray-50 border border-gray-200 text-gray-800 text-sm font-medium rounded-2xl focus:ring-primary focus:border-primary p-4" rows="3" placeholder="Escriba alguna observación adicional (opcional)...">{{ old('observaciones') }}</textarea>
                    </div>

                    <div class="flex items-center justify-end mt-8 pt-6 border-t border-gray-100 gap-4">
                        <a href="{{ route('citas.index') }}" class="px-6 py-3 bg-white border border-gray-200 text-gray-700 rounded-2xl font-bold text-sm hover:bg-gray-50 transition-all shadow-sm">
                            Cancelar
                        </a>
                        <button type="submit" class="flex items-center justify-center gap-2 px-8 py-3 bg-primary text-white rounded-2xl font-black text-sm uppercase tracking-widest shadow-lg shadow-primary/30 hover:-translate-y-0.5 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            Reservar Cita
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Custom Search para Pacientes
            const pacienteSearch = document.getElementById('paciente_search');
            const pacienteHidden = document.getElementById('paciente_id');
            const pacienteResults = document.getElementById('paciente_results');
            let timeoutId;

            if (pacienteSearch && pacienteResults) {
                pacienteSearch.addEventListener('input', function() {
                    clearTimeout(timeoutId);
                    const query = this.value;
                    
                    // Resetear si cambia
                    pacienteHidden.value = '';

                    if (query.length < 2) {
                        pacienteResults.classList.add('hidden');
                        return;
                    }

                    timeoutId = setTimeout(() => {
                        fetch(`{{ route('api.search.pacientes') }}?term=${encodeURIComponent(query)}`)
                            .then(response => response.json())
                            .then(data => {
                                pacienteResults.innerHTML = '';
                                const pacientes = data.results || [];
                                if (pacientes.length > 0) {
                                    pacientes.forEach(paciente => {
                                        const div = document.createElement('div');
                                        div.className = 'p-4 hover:bg-primary/10 cursor-pointer border-b border-gray-50 last:border-0 transition-colors flex flex-col';
                                        div.innerHTML = `<span class="font-black text-xs text-gray-800 uppercase">${paciente.text}</span>`;
                                        div.onclick = () => {
                                            pacienteHidden.value = paciente.id;
                                            pacienteSearch.value = paciente.text;
                                            pacienteResults.classList.add('hidden');
                                        };
                                        pacienteResults.appendChild(div);
                                    });
                                    pacienteResults.classList.remove('hidden');
                                } else {
                                    pacienteResults.innerHTML = '<div class="p-4 text-xs text-gray-500 text-center font-bold">NO SE ENCONTRARON PACIENTES</div>';
                                    pacienteResults.classList.remove('hidden');
                                }
                            });
                    }, 300);
                });
            }

            // 2. Custom Dropdown para Médico
            const medicoSearch = document.getElementById('medico_search');
            const medicoHidden = document.getElementById('medico_id');
            const medicoResults = document.getElementById('medico_results');
            const medicoContainer = document.getElementById('medico_container');

            if(medicoSearch && medicoResults && medicoContainer) {
                medicoContainer.addEventListener('click', function(e) {
                    medicoResults.classList.toggle('hidden');
                });

                document.querySelectorAll('.medico-option').forEach(option => {
                    option.addEventListener('click', function(e) {
                        e.stopPropagation();
                        medicoHidden.value = this.getAttribute('data-id');
                        medicoSearch.value = this.getAttribute('data-text');
                        medicoResults.classList.add('hidden');
                    });
                });
            }

            // Cerrar dropdowns al hacer clic fuera
            document.addEventListener('click', function(e) {
                if (pacienteSearch && !pacienteSearch.contains(e.target) && !pacienteResults.contains(e.target) && !e.target.closest('#paciente_search')) {
                    pacienteResults.classList.add('hidden');
                }
                if (medicoContainer && !medicoContainer.contains(e.target)) {
                    medicoResults.classList.add('hidden');
                }
            });

            // 3. Autocompletar hora fin
            const horaInicio = document.getElementById('hora_inicio');
            const horaFin = document.getElementById('hora_fin');

            if (horaInicio && horaFin) {
                horaInicio.addEventListener('change', function() {
                    if (this.value) {
                        let [hours, minutes] = this.value.split(':');
                        let date = new Date();
                        date.setHours(parseInt(hours));
                        date.setMinutes(parseInt(minutes) + 30); // 30 min por defecto

                        let hh = String(date.getHours()).padStart(2, '0');
                        let mm = String(date.getMinutes()).padStart(2, '0');
                        
                        horaFin.value = `${hh}:${mm}`;
                    }
                });
            }
            // 4. Filtrar Servicios Médicos por Especialidad
            const especialidadSelect = document.getElementById('especialidad_id');
            const servicioSelect = document.getElementById('servicio_id');

            if (especialidadSelect && servicioSelect) {
                // Guardamos todas las opciones originales
                const todasLasOpciones = Array.from(servicioSelect.options);

                especialidadSelect.addEventListener('change', function() {
                    const especialidadId = this.value;
                    
                    // Limpiamos el select actual
                    servicioSelect.innerHTML = '';
                    
                    // Volvemos a agregar la opción por defecto
                    servicioSelect.appendChild(todasLasOpciones[0]);

                    // Filtramos y agregamos las opciones correspondientes
                    todasLasOpciones.forEach(option => {
                        if (option.value === "") return; // Skip la opción por defecto
                        
                        const optionEspecialidadId = option.getAttribute('data-especialidad');
                        
                        // Si la opción tiene la misma especialidad, o si no hemos seleccionado especialidad
                        if (!especialidadId || optionEspecialidadId === especialidadId) {
                            servicioSelect.appendChild(option);
                        }
                    });
                });
            }
        });
    </script>
</x-app-layout>
