<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-[10px] font-black text-amber-500 uppercase tracking-[0.2em] mb-1">Edición de Registro</p>
                <h2 class="font-extrabold text-3xl text-gray-800 leading-tight">Modificar Evolución Clínica</h2>
            </div>
            <a href="{{ route('historias.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-600 transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Volver al listado
            </a>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto py-8">
        <form action="{{ route('historias.update', $historia) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Columna Izquierda: Datos del Registro -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white rounded-[2rem] border border-gray-100 shadow-xl shadow-gray-500/5 p-8">
                        <h3 class="text-xs font-black text-amber-500 uppercase tracking-widest mb-6 flex items-center gap-2">
                            <span class="w-2 h-2 bg-amber-500 rounded-full"></span>
                            Metadatos
                        </h3>
                        
                        <div class="space-y-5">
                            <div>
                                <x-input-label for="historia_clinica_id" class="text-[10px] font-black text-gray-400 uppercase mb-2" :value="__('Paciente / Historia')" />
                                <select id="historia_clinica_id" name="historia_clinica_id" class="block w-full bg-gray-50 border-transparent focus:border-primary focus:ring-primary rounded-2xl shadow-sm text-sm font-semibold p-3" required>
                                    @foreach($historias as $h)
                                        <option value="{{ $h->id }}" {{ $historia->historia_clinica_id == $h->id ? 'selected' : '' }}>
                                            {{ $h->numero_historia }} - {{ $h->paciente->nombre_completo }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <x-input-label for="medico_id" class="text-[10px] font-black text-gray-400 uppercase mb-2" :value="__('Médico Atendente')" />
                                <select id="medico_id" name="medico_id" class="block w-full bg-gray-50 border-transparent focus:border-primary focus:ring-primary rounded-2xl shadow-sm text-sm font-semibold p-3" required>
                                    @foreach($medicos as $medico)
                                        <option value="{{ $medico->id }}" {{ $historia->medico_id == $medico->id ? 'selected' : '' }}>
                                            {{ $medico->nombre_completo }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <x-input-label for="fecha_consulta" class="text-[10px] font-black text-gray-400 uppercase mb-2" :value="__('Fecha de Atención')" />
                                <x-text-input id="fecha_consulta" class="block w-full bg-gray-50 border-transparent rounded-2xl p-3 text-sm font-semibold" type="date" name="fecha_consulta" :value="old('fecha_consulta', $historia->fecha_consulta->format('Y-m-d'))" required />
                            </div>
                        </div>
                    </div>

                    <div class="bg-amber-50 rounded-[2rem] p-8 border border-amber-100">
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-amber-200/50 rounded-xl flex items-center justify-center text-amber-700 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </div>
                            <p class="text-xs text-amber-700 leading-relaxed font-medium">
                                Está editando un registro existente. Los cambios quedarán auditados en el sistema para fines legales.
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
                                <x-text-input id="motivo_consulta" class="block w-full bg-gray-50 border-transparent rounded-2xl p-4 text-sm font-bold text-gray-800" type="text" name="motivo_consulta" required :value="old('motivo_consulta', $historia->motivo_consulta)" />
                            </div>

                            <!-- Enfermedad Actual -->
                            <div>
                                <x-input-label for="enfermedad_actual" class="text-[10px] font-black text-gray-400 uppercase mb-3" :value="__('2. Relato / Enfermedad Actual')" />
                                <textarea id="enfermedad_actual" name="enfermedad_actual" class="block w-full bg-gray-50 border-transparent focus:border-primary focus:ring-primary rounded-2xl p-4 text-sm font-medium text-gray-700 h-32 leading-relaxed" required>{{ old('enfermedad_actual', $historia->enfermedad_actual) }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <!-- Diagnóstico Presuntivo -->
                                <div>
                                    <x-input-label for="diagnostico_presuntivo" class="text-[10px] font-black text-gray-400 uppercase mb-3" :value="__('3. Diagnóstico')" />
                                    <textarea id="diagnostico_presuntivo" name="diagnostico_presuntivo" class="block w-full bg-gray-50 border-transparent focus:border-primary focus:ring-primary rounded-2xl p-4 text-sm font-bold text-gray-800 h-24" required>{{ old('diagnostico_presuntivo', $historia->diagnostico_presuntivo) }}</textarea>
                                </div>

                                <!-- Tratamiento / Plan -->
                                <div>
                                    <x-input-label for="tratamiento" class="text-[10px] font-black text-gray-400 uppercase mb-3" :value="__('4. Plan de Tratamiento')" />
                                    <textarea id="tratamiento" name="tratamiento" class="block w-full bg-gray-50 border-transparent focus:border-primary focus:ring-primary rounded-2xl p-4 text-sm font-medium text-gray-700 h-24" required>{{ old('tratamiento', $historia->tratamiento) }}</textarea>
                                </div>
                            </div>

                            <!-- Observaciones Adicionales -->
                            <div class="pt-4 border-t border-gray-50">
                                <x-input-label for="observaciones" class="text-[10px] font-black text-gray-300 uppercase mb-3" :value="__('Notas Privadas / Observaciones')" />
                                <textarea id="observaciones" name="observaciones" class="block w-full bg-gray-50/50 border-transparent focus:border-primary focus:ring-primary rounded-2xl p-4 text-xs font-medium text-gray-500 h-20">{{ old('observaciones', $historia->observaciones) }}</textarea>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-12 bg-gray-50 -mx-10 -mb-10 p-6 rounded-b-[2rem] gap-4">
                            <a href="{{ route('historias.index') }}" class="px-8 py-4 text-sm font-bold text-gray-400 hover:text-gray-600 transition-colors">
                                Descartar Cambios
                            </a>
                            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-10 py-4 bg-amber-500 text-white rounded-2xl font-black shadow-lg shadow-amber-500/30 hover:shadow-xl hover:-translate-y-1 transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                ACTUALIZAR REGISTRO
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
