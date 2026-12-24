<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nueva Receta Médica') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('recetas.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Paciente -->
                            <div>
                                <x-input-label for="paciente_id" :value="__('Paciente')" />
                                <select id="paciente_id" name="paciente_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    <option value="">Seleccione un paciente</option>
                                    @foreach($pacientes as $paciente)
                                        <option value="{{ $paciente->id }}">{{ $paciente->nombre_completo }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Médico -->
                            <div>
                                <x-input-label for="medico_id" :value="__('Médico que Prescribe')" />
                                <select id="medico_id" name="medico_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    <option value="">Seleccione un médico</option>
                                    @foreach($medicos as $medico)
                                        <option value="{{ $medico->id }}">{{ $medico->nombre_completo }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Fecha Emisión -->
                            <div>
                                <x-input-label for="fecha_emision" :value="__('Fecha Emisión')" />
                                <x-text-input id="fecha_emision" class="block mt-1 w-full" type="date" name="fecha_emision" :value="old('fecha_emision', date('Y-m-d'))" required />
                            </div>

                            <!-- Cita Relacionada (Opcional) -->
                            <div>
                                <x-input-label for="cita_id" :value="__('Cita Relacionada (Opcional)')" />
                                <select id="cita_id" name="cita_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm">
                                    <option value="">Ninguna</option>
                                    @foreach($citas as $cita)
                                        <option value="{{ $cita->id }}">Cita #{{ $cita->id }} - {{ $cita->paciente->nombre_completo }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Indicaciones Generales -->
                        <div class="mb-6">
                            <x-input-label for="indicaciones_generales" :value="__('Indicaciones Generales')" />
                            <textarea id="indicaciones_generales" name="indicaciones_generales" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" rows="3">{{ old('indicaciones_generales') }}</textarea>
                        </div>

                        <!-- Medicamentos (Simplified) -->
                        <div class="mt-8">
                            <div class="flex items-center justify-between mb-4 border-b pb-2">
                                <h3 class="text-lg font-bold text-gray-800">Medicamentos / Artículos</h3>
                                <button type="button" id="addMedicamento" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Agregar Medicamento
                                </button>
                            </div>
                            
                            <div id="medicamentosContainer" class="space-y-4">
                                <div class="medicamento-item bg-gray-50 p-4 rounded-lg border border-gray-200 relative">
                                    <button type="button" class="remove-medicamento absolute top-2 right-2 text-red-600 hover:text-red-800 hidden">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                        <div class="md:col-span-2">
                                            <x-input-label value="Medicamento" />
                                            <select name="items[0][articulo_id]" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                                <option value="">Seleccione un medicamento</option>
                                                @foreach($articulos as $articulo)
                                                    <option value="{{ $articulo->id }}">{{ $articulo->nombre }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <x-input-label value="Cantidad" />
                                            <x-text-input type="number" name="items[0][cantidad]" value="1" min="1" class="block mt-1 w-full" required />
                                        </div>
                                        <div class="md:col-span-3">
                                            <x-input-label value="Dosis" />
                                            <x-text-input name="items[0][dosis]" class="block mt-1 w-full" placeholder="Ej: 1 tableta" />
                                        </div>
                                        <div>
                                            <x-input-label value="Frecuencia" />
                                            <x-text-input name="items[0][frecuencia]" class="block mt-1 w-full" placeholder="Ej: cada 8 horas" />
                                        </div>
                                        <div>
                                            <x-input-label value="Duración" />
                                            <x-text-input name="items[0][duracion]" class="block mt-1 w-full" placeholder="Ej: 5 días" />
                                        </div>
                                        <div class="md:col-span-3">
                                            <x-input-label value="Indicaciones Específicas" />
                                            <x-text-input name="items[0][indicaciones]" class="block mt-1 w-full" placeholder="Indicaciones adicionales" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            let medicamentoIndex = 1;
                            
                            document.getElementById('addMedicamento').addEventListener('click', function() {
                                const container = document.getElementById('medicamentosContainer');
                                const newItem = document.querySelector('.medicamento-item').cloneNode(true);
                                
                                // Actualizar los nombres de los inputs
                                newItem.querySelectorAll('input, select').forEach(input => {
                                    const name = input.getAttribute('name');
                                    if (name) {
                                        input.setAttribute('name', name.replace(/\[0\]/, `[${medicamentoIndex}]`));
                                        if (input.type === 'number') {
                                            input.value = '1';
                                        } else if (input.tagName === 'SELECT') {
                                            input.selectedIndex = 0;
                                        } else {
                                            input.value = '';
                                        }
                                    }
                                });
                                
                                // Mostrar botón de eliminar
                                newItem.querySelector('.remove-medicamento').classList.remove('hidden');
                                
                                container.appendChild(newItem);
                                medicamentoIndex++;
                                
                                // Mostrar botones de eliminar en todos los items si hay más de uno
                                updateRemoveButtons();
                            });
                            
                            document.addEventListener('click', function(e) {
                                if (e.target.closest('.remove-medicamento')) {
                                    e.target.closest('.medicamento-item').remove();
                                    updateRemoveButtons();
                                }
                            });
                            
                            function updateRemoveButtons() {
                                const items = document.querySelectorAll('.medicamento-item');
                                items.forEach((item, index) => {
                                    const removeBtn = item.querySelector('.remove-medicamento');
                                    if (items.length > 1) {
                                        removeBtn.classList.remove('hidden');
                                    } else {
                                        removeBtn.classList.add('hidden');
                                    }
                                });
                            }
                        </script>

                        <div class="flex items-center justify-end mt-8 pt-6 border-t">
                            <a href="{{ route('recetas.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
                                Cancelar
                            </a>
                            <x-primary-button class="bg-primary hover:bg-primary-dark">
                                {{ __('Emitir Receta') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
