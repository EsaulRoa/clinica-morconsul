{{-- SUBTAB: MÉDICOS --}}
<div x-show="subtab === 'medicos'" x-transition>
    
    {{-- Cabecera de la Sección --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6 font-sans">
        <h3 class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            Configuración de Sección de Staff
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1.5">Subtítulo (Badge)</label>
                <input type="text" name="landing_medicos_subtitulo" value="{{ $config['landing_medicos_subtitulo'] }}" class="w-full border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1.5">Título Principal</label>
                <input type="text" name="landing_medicos_titulo" value="{{ $config['landing_medicos_titulo'] }}" class="w-full border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-400">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1.5">Descripción General</label>
                <textarea name="landing_medicos_desc" rows="2" class="w-full border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-400 resize-none">{{ $config['landing_medicos_desc'] }}</textarea>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-8 py-6 bg-gray-50/50 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-gray-800">Seleccionar Médicos Destacados</h3>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-0.5">Activa para editar el perfil público</p>
            </div>
        </div>

        <input type="hidden" name="landing_medicos_info" :value="JSON.stringify(medicosInfo)">

        <div class="p-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($medicosDisponibles as $medico)
                <div class="relative bg-white rounded-3xl border-2 transition-all p-5 shadow-sm"
                     :class="isMedicoActivo({{ $medico->id }}) ? 'border-cyan-500 bg-cyan-50/10' : 'border-gray-100'">
                    
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-14 h-14 rounded-2xl bg-gray-100 border border-gray-200 overflow-hidden">
                            <template x-if="previewUrls['medico_' + {{ $medico->id }}] || medicosInfo.find(m => m.id == {{ $medico->id }})?.foto_url">
                                <img :src="previewUrls['medico_' + {{ $medico->id }}] || medicosInfo.find(m => m.id == {{ $medico->id }})?.foto_url" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!(previewUrls['medico_' + {{ $medico->id }}] || medicosInfo.find(m => m.id == {{ $medico->id }})?.foto_url)">
                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                            </template>
                        </div>

                        <button type="button" 
                                @click="toggleMedico({{ $medico->id }}, '{{ addslashes($medico->nombre_completo) }}')"
                                class="relative inline-flex items-center h-6 w-11 rounded-full transition-colors focus:outline-none"
                                :class="isMedicoActivo({{ $medico->id }}) ? 'bg-cyan-500' : 'bg-gray-300'">
                            <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform duration-200"
                                  :class="isMedicoActivo({{ $medico->id }}) ? 'translate-x-6' : 'translate-x-1'"></span>
                        </button>
                    </div>

                    <h4 class="text-xs font-black text-slate-800 mb-1">{{ $medico->nombre_completo }}</h4>
                    <p class="text-[9px] text-gray-400 font-bold uppercase">{{ $medico->especialidades->first()->nombre ?? 'Medicina General' }}</p>

                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                        <span class="text-[9px] font-black uppercase" :class="isMedicoActivo({{ $medico->id }}) ? 'text-cyan-600' : 'text-gray-300'">
                             <span x-show="isMedicoActivo({{ $medico->id }})">● ACTIVO</span>
                             <span x-show="!isMedicoActivo({{ $medico->id }})">OCULTO</span>
                        </span>

                        <button type="button" 
                                x-show="isMedicoActivo({{ $medico->id }})"
                                @click="openMedEdit({{ $medico->id }})"
                                class="bg-cyan-600 text-white px-3 py-1.5 rounded-xl text-[9px] font-black hover:bg-cyan-700 transition-colors flex items-center gap-1 shadow-md shadow-cyan-100">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            EDITAR
                        </button>
                    </div>
                </div>
                {{-- Input de archivo estático (nombre fijo para que PHP lo reciba correctamente) --}}
                <input type="file"
                       id="medico_foto_{{ $medico->id }}"
                       name="medico_foto_{{ $medico->id }}"
                       accept="image/*"
                       class="hidden"
                       @change="
                           previewUrls['medico_{{ $medico->id }}'] = URL.createObjectURL($event.target.files[0]);
                           const m = medicosInfo.find(m => m.id == {{ $medico->id }});
                           if (m) m.foto_url = previewUrls['medico_{{ $medico->id }}'];
                       ">
            @endforeach
        </div>
    </div>

    {{-- MODAL EDICIÓN MÉDICO (INDEPENDIENTE) --}}
    <div x-show="showModalMed" 
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
         x-cloak>
        <div class="bg-white w-full max-w-2xl rounded-[2.5rem] shadow-2xl overflow-hidden" @click.away="closeMedEdit()">
            <div class="bg-gradient-to-r from-cyan-600 to-blue-600 px-8 py-8 relative">
                <button type="button" @click="closeMedEdit()" class="absolute top-6 right-6 text-white/50 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                <h3 class="text-2xl font-black text-white" x-text="currentEditingMedico.nombre"></h3>
                <p class="text-cyan-100 text-[10px] font-bold uppercase tracking-widest mt-1">Configuración Perfil Público</p>
            </div>

            <div class="p-8 max-h-[70vh] overflow-y-auto">
                {{-- Foto Premium --}}
                <div class="flex flex-col md:flex-row gap-6 items-center mb-8 border-b border-gray-100 pb-8">
                    <div class="w-32 h-32 rounded-2xl bg-gray-50 border-2 border-dashed border-gray-200 overflow-hidden relative group">
                        <template x-if="previewUrls['medico_' + editingIdMed] || currentEditingMedico.foto_url">
                            <img :src="previewUrls['medico_' + editingIdMed] || currentEditingMedico.foto_url" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!(previewUrls['medico_' + editingIdMed] || currentEditingMedico.foto_url)">
                            <div class="text-gray-300 flex flex-col items-center justify-center h-full">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <span class="text-[8px] font-bold uppercase">Sin Foto Web</span>
                            </div>
                        </template>
                    </div>
                    <div class="flex-grow">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Foto Profesional para la Landing</label>
                        <p class="text-[9px] text-gray-400 mb-3">El archivo se sube junto con el formulario al guardar.</p>
                        <div class="flex gap-3">
                            {{-- Dispara el input estático correcto mediante su ID fijo --}}
                            <button type="button"
                                    @click="document.getElementById('medico_foto_' + editingIdMed).click()"
                                    class="px-4 py-2 bg-cyan-600 text-white text-[10px] font-black rounded-xl hover:bg-cyan-700 transition-colors">
                                Seleccionar Foto Nueva
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- CMP --}}
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">
                            N° CMP (Colegio Médico del Perú)
                        </label>
                        <input type="text" x-model="currentEditingMedico.cmp_web"
                               placeholder="Ej: 12345"
                               class="w-full border-gray-100 bg-gray-50 rounded-xl text-sm py-3 px-4 focus:ring-cyan-500/20">
                    </div>
                    {{-- Rating --}}
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">
                            Calificación (del 1.0 al 5.0)
                        </label>
                        <input type="number" x-model="currentEditingMedico.rating"
                               min="1" max="5" step="0.1" placeholder="Ej: 4.9"
                               class="w-full border-gray-100 bg-gray-50 rounded-xl text-sm py-3 px-4 focus:ring-cyan-500/20">
                    </div>
                    {{-- Estado Colegiado --}}
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">
                            Estado de Colegiatura
                        </label>
                        <div class="flex gap-3">
                            <label class="flex items-center gap-2 px-4 py-2 rounded-xl border cursor-pointer transition-all"
                                   :class="currentEditingMedico.colegiado ? 'bg-emerald-50 border-emerald-300 text-emerald-700' : 'bg-gray-50 border-gray-200 text-gray-400'">
                                <input type="radio" x-model="currentEditingMedico.colegiado" :value="true" class="hidden">
                                <span class="w-2 h-2 rounded-full" :class="currentEditingMedico.colegiado ? 'bg-emerald-500' : 'bg-gray-300'"></span>
                                <span class="text-[10px] font-black uppercase">Colegiado Activo</span>
                            </label>
                            <label class="flex items-center gap-2 px-4 py-2 rounded-xl border cursor-pointer transition-all"
                                   :class="!currentEditingMedico.colegiado ? 'bg-amber-50 border-amber-300 text-amber-700' : 'bg-gray-50 border-gray-200 text-gray-400'">
                                <input type="radio" x-model="currentEditingMedico.colegiado" :value="false" class="hidden">
                                <span class="w-2 h-2 rounded-full" :class="!currentEditingMedico.colegiado ? 'bg-amber-500' : 'bg-gray-300'"></span>
                                <span class="text-[10px] font-black uppercase">En Renovación</span>
                            </label>
                        </div>
                    </div>
                    {{-- Slogan --}}
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Frase Destacada (Slogan)</label>
                        <input type="text" x-model="currentEditingMedico.slogan"
                               placeholder="Ej: Especialista en recuperación acelerada..."
                               class="w-full border-gray-100 bg-gray-50 rounded-xl text-sm py-3 px-4 focus:ring-cyan-500/20">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Biografía Web</label>
                        <textarea x-model="currentEditingMedico.biografia" rows="4" class="w-full border-gray-100 bg-gray-50 rounded-xl text-sm py-3 px-4 focus:ring-cyan-500/20 resize-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Estudios / Logros</label>
                        <textarea x-model="currentEditingMedico.estudios" rows="4" class="w-full border-gray-100 bg-gray-50 rounded-xl text-sm py-3 px-4 focus:ring-cyan-500/20 resize-none"></textarea>
                    </div>

                </div>
            </div>

            <div class="bg-gray-50 px-8 py-6 flex items-center justify-end">
                <button type="button" @click="closeMedEdit()" class="px-8 py-3 bg-gray-800 text-white text-[10px] font-black rounded-xl hover:bg-gray-700 transition-all shadow-lg active:scale-95">
                    Confirmar Cambios
                </button>
            </div>
        </div>
    </div>
</div>
