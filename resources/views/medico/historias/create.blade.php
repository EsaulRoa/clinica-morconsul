<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-[10px] font-black text-primary uppercase tracking-[0.2em] mb-1">Nueva Atención</p>
                <h2 class="font-extrabold text-3xl text-gray-800 leading-tight">Registrar Evolución Clínica</h2>
            </div>
            <a href="{{ route('historias.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-600 transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Volver al listado
            </a>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto py-8">
        <form action="{{ route('historias.store') }}" method="POST" class="space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Columna Izquierda: Datos del Registro -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white rounded-[2rem] border border-gray-100 shadow-xl shadow-gray-500/5 p-8">
                        <h3 class="text-xs font-black text-primary uppercase tracking-widest mb-6 flex items-center gap-2">
                            <span class="w-2 h-2 bg-primary rounded-full"></span>
                            Asignación
                        </h3>
                        
                        <div class="space-y-5">
                            <div>
                                <x-input-label for="historia_clinica_id" class="text-[10px] font-black text-gray-400 uppercase mb-2" :value="__('Paciente / Historia')" />
                                <select id="historia_clinica_id" name="historia_clinica_id" class="block w-full bg-gray-50 border-transparent focus:border-primary focus:ring-primary rounded-2xl shadow-sm text-sm font-semibold p-3" required>
                                    <option value="">Seleccione historial</option>
                                    @foreach($historias as $h)
                                        <option value="{{ $h->id }}" {{ old('historia_clinica_id') == $h->id ? 'selected' : '' }}>
                                            {{ $h->numero_historia }} - {{ $h->paciente->nombre_completo }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <x-input-label for="medico_id" class="text-[10px] font-black text-gray-400 uppercase mb-2" :value="__('Médico Atendente')" />
                                <select id="medico_id" name="medico_id" class="block w-full bg-gray-50 border-transparent focus:border-primary focus:ring-primary rounded-2xl shadow-sm text-sm font-semibold p-3" required>
                                    @foreach($medicos as $medico)
                                        <option value="{{ $medico->id }}" {{ (old('medico_id') ?? $medicoPreselected) == $medico->id ? 'selected' : '' }}>
                                            {{ $medico->nombre_completo }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <x-input-label for="fecha_consulta" class="text-[10px] font-black text-gray-400 uppercase mb-2" :value="__('Fecha de Atención')" />
                                <x-text-input id="fecha_consulta" class="block w-full bg-gray-50 border-transparent rounded-2xl p-3 text-sm font-semibold" type="date" name="fecha_consulta" :value="old('fecha_consulta', date('Y-m-d'))" required />
                            </div>
                        </div>
                    </div>

                    <!-- Tip de ayuda -->
                    <div class="bg-primary/5 rounded-[2rem] p-8 border border-primary/10">
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-primary/10 rounded-xl flex items-center justify-center text-primary shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="text-xs text-primary/70 leading-relaxed italic">
                                Recuerde que toda evolución debe ser clara y detallada para facilitar el seguimiento de otros especialistas.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Columna Derecha: Evaluación Clínica -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-[2rem] border border-gray-100 shadow-xl shadow-gray-500/5 p-10">
                        <div class="space-y-8">
                            <!-- Motivo de Consulta -->
                            <div>
                                <x-input-label for="motivo_consulta" class="text-[10px] font-black text-gray-400 uppercase mb-3 flex items-center gap-2" :value="__('1. Motivo Principal de Consulta')" />
                                <x-text-input id="motivo_consulta" class="block w-full bg-gray-50 border-transparent rounded-2xl p-4 text-sm font-bold text-gray-800 placeholder:text-gray-300" type="text" name="motivo_consulta" placeholder="Ej. Dolor abdominal persistente..." required :value="old('motivo_consulta')" />
                            </div>

                            <!-- Enfermedad Actual -->
                            <div>
                                <x-input-label for="enfermedad_actual" class="text-[10px] font-black text-gray-400 uppercase mb-3" :value="__('2. Relato / Enfermedad Actual')" />
                                <textarea id="enfermedad_actual" name="enfermedad_actual" class="block w-full bg-gray-50 border-transparent focus:border-primary focus:ring-primary rounded-2xl p-4 text-sm font-medium text-gray-700 h-32 leading-relaxed" placeholder="Describa el inicio y evolución de los síntomas..." required>{{ old('enfermedad_actual') }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <!-- Diagnóstico Presuntivo -->
                                <div>
                                    <x-input-label for="diagnostico_presuntivo" class="text-[10px] font-black text-gray-400 uppercase mb-3" :value="__('3. Diagnóstico Presuntivo')" />
                                    <textarea id="diagnostico_presuntivo" name="diagnostico_presuntivo" class="block w-full bg-gray-50 border-transparent focus:border-primary focus:ring-primary rounded-2xl p-4 text-sm font-bold text-gray-800 h-24" placeholder="CIE-10 o descripción funcional..." required>{{ old('diagnostico_presuntivo') }}</textarea>
                                </div>

                                <!-- Tratamiento / Plan -->
                                <div>
                                    <x-input-label for="tratamiento" class="text-[10px] font-black text-gray-400 uppercase mb-3" :value="__('4. Tratamiento y Plan de Trabajo')" />
                                    <textarea id="tratamiento" name="tratamiento" class="block w-full bg-gray-50 border-transparent focus:border-primary focus:ring-primary rounded-2xl p-4 text-sm font-medium text-gray-700 h-24" placeholder="Indicaciones, medicamentos prescritos..." required>{{ old('tratamiento') }}</textarea>
                                </div>
                            </div>

                            <!-- Observaciones Adicionales -->
                            <div class="pt-4 border-t border-gray-50">
                                <x-input-label for="observaciones" class="text-[10px] font-black text-gray-300 uppercase mb-3" :value="__('Notas Privadas / Observaciones')" />
                                <textarea id="observaciones" name="observaciones" class="block w-full bg-gray-50/50 border-transparent focus:border-primary focus:ring-primary rounded-2xl p-4 text-xs font-medium text-gray-500 h-20" placeholder="Información relevante para control interno...">{{ old('observaciones') }}</textarea>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-12 bg-gray-50 -mx-10 -mb-10 p-6 rounded-b-[2rem]">
                            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-10 py-4 bg-primary text-white rounded-2xl font-black shadow-lg shadow-primary/30 hover:shadow-xl hover:-translate-y-1 transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                GUARDAR HISTORIA CLÍNICA
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
