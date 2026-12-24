{{-- SUBTAB: SERVICIOS --}}
<div x-show="subtab === 'servicios'" x-transition>
    
    {{-- Cabecera de la Sección --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6 font-sans">
        <h3 class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
            </svg>
            Configuración de Servicios
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1.5">Subtítulo (Badge)</label>
                <input type="text" name="landing_servicios_subtitulo" value="{{ $config['landing_servicios_subtitulo'] }}" class="w-full border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-cyan-100 focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1.5">Título Principal</label>
                <input type="text" name="landing_servicios_titulo" value="{{ $config['landing_servicios_titulo'] }}" class="w-full border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-cyan-100 focus:border-cyan-400">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1.5">Descripción General</label>
                <textarea name="landing_servicios_desc" rows="2" class="w-full border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-cyan-100 focus:border-cyan-400 resize-none">{{ $config['landing_servicios_desc'] }}</textarea>
            </div>
        </div>
    </div>

    {{-- Parrilla de Especialidades --}}
    <div class="mb-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-gray-800">Seleccionar Especialidades</h3>
                <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest">Activa y configura qué mostrar en la landing</p>
            </div>
            <div class="flex items-center gap-2 px-3 py-1.5 bg-gray-100 rounded-lg">
                <span class="text-[10px] font-black text-gray-500" x-text="especialidadesInfo.length"></span>
                <span class="text-[10px] font-bold text-gray-400">ACTIVOS</span>
            </div>
        </div>

        <input type="hidden" name="landing_especialidades_info" :value="JSON.stringify(especialidadesInfo)">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($especialidadesDisponibles as $esp)
                @php $id = $esp->id; @endphp
                <div class="group relative bg-white border rounded-2xl p-4 transition-all duration-300"
                     :class="isEspecialidadActiva({{ $id }}) ? 'border-cyan-500 ring-4 ring-cyan-50 shadow-md' : 'border-gray-100 grayscale hover:grayscale-0 hover:border-gray-200 shadow-sm'">
                    
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center transition-colors"
                             :class="isEspecialidadActiva({{ $id }}) ? 'bg-cyan-500 text-white' : 'bg-gray-100 text-gray-400'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        
                        {{-- Toggle Switch --}}
                        <div @click="toggleEspecialidad({{ $id }}, '{{ $esp->nombre }}')" 
                             class="relative inline-flex items-center cursor-pointer">
                            <div class="w-10 h-5 rounded-full transition-colors duration-200"
                                 :class="isEspecialidadActiva({{ $id }}) ? 'bg-cyan-500' : 'bg-gray-200'"></div>
                            <div class="absolute left-1 top-1 w-3 h-3 bg-white rounded-full transition-transform duration-200"
                                 :class="isEspecialidadActiva({{ $id }}) ? 'translate-x-5' : 'translate-x-0'"></div>
                        </div>
                    </div>

                    <h4 class="text-sm font-black mb-1 truncate" :class="isEspecialidadActiva({{ $id }}) ? 'text-gray-800' : 'text-gray-400'">
                        {{ $esp->nombre }}
                    </h4>
                    
                    <div class="flex items-center justify-between mt-3">
                        <span class="text-[9px] font-black uppercase tracking-tighter"
                              :class="isEspecialidadActiva({{ $id }}) ? 'text-cyan-500' : 'text-gray-300'">
                            <span x-show="isEspecialidadActiva({{ $id }})">✓ En Landing</span>
                            <span x-show="!isEspecialidadActiva({{ $id }})">Fuera</span>
                        </span>
                        
                        {{-- Botón Editar (Solo si está activo) --}}
                        <button type="button" 
                                x-show="isEspecialidadActiva({{ $id }})"
                                @click="openEdit({{ $id }})"
                                class="p-2 bg-gray-50 text-gray-500 hover:bg-cyan-500 hover:text-white rounded-lg transition-all active:scale-95 shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- MODAL GLOBAL DE EDICIÓN --}}
    <div x-show="showModal" 
         class="fixed inset-0 z-[100] overflow-y-auto" 
         x-cloak
         @keydown.escape.window="closeEdit()"
         @keydown.enter.prevent>
        
        {{-- Overlay --}}
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" 
             x-show="showModal"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="closeEdit()"></div>

        {{-- Contenedor del Modal --}}
        <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
            <div class="relative transform overflow-hidden rounded-[2rem] bg-white shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100"
                 x-show="showModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 @click.away="closeEdit()">
                
                {{-- Master Header del Modal --}}
                <div class="bg-gradient-to-r from-cyan-600 to-blue-600 px-6 py-8 relative">
                    <button type="button" @click="closeEdit()" class="absolute top-6 right-6 text-white/50 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white shadow-inner">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-cyan-200 uppercase tracking-[0.2em] mb-1">Configuración Landing</p>
                            <h3 class="text-2xl font-black text-white leading-none" x-text="currentEditing.nombre"></h3>
                        </div>
                    </div>
                </div>

                {{-- Cuerpo del Modal --}}
                <div class="px-8 py-8 overflow-y-auto max-h-[70vh] bg-white">
                    
                    {{-- Sección de Imagen de Especialidad --}}
                    <div class="mb-8 p-4 bg-gray-50 rounded-2xl border border-gray-100 flex flex-col md:flex-row items-center gap-6">
                        <div class="w-32 h-32 rounded-xl bg-white border-2 border-dashed border-gray-200 overflow-hidden flex items-center justify-center flex-shrink-0 group relative">
                            <template x-if="previewUrls[editingId] || currentEditing.imagen_url">
                                <img :src="previewUrls[editingId] || currentEditing.imagen_url" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!(previewUrls[editingId] || currentEditing.imagen_url)">
                                <div class="text-gray-300 flex flex-col items-center">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span class="text-[8px] font-bold uppercase mt-1">Sin Imagen</span>
                                </div>
                            </template>
                        </div>
                        <div class="flex-1 text-center md:text-left">
                            <h4 class="text-sm font-black text-gray-700 mb-1">Imagen de la Especialidad</h4>
                            <p class="text-xs text-gray-400 mb-4">Esta imagen se mostrará en la sección de servicios de la landing.</p>
                            
                            <label :for="'img_input_' + editingId" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 rounded-lg text-xs font-bold text-gray-600 cursor-pointer hover:bg-gray-100 transition-colors shadow-sm">
                                <svg class="w-4 h-4 mr-2 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                Seleccionar Imagen
                            </label>
                            {{-- Inputs dinámicos para cada especialidad --}}
                            <template x-for="esp in especialidadesInfo" :key="esp.id">
                                <input type="file" 
                                       :id="'img_input_' + esp.id" 
                                       :name="'esp_img_' + esp.id" 
                                       class="hidden" 
                                       accept="image/*"
                                       x-show="editingId == esp.id"
                                       @change="previewEspecialidadImage($event, esp.id)">
                            </template>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Título / Badge (Opcional)</label>
                            <input type="text" x-model="currentEditing.titulo_alt" class="w-full border-gray-100 bg-gray-50 rounded-xl text-sm focus:ring-2 focus:ring-cyan-500/20 py-3" :placeholder="currentEditing.nombre">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Etiqueta Inferior</label>
                            <input type="text" x-model="currentEditing.etiqueta" class="w-full border-gray-100 bg-gray-50 rounded-xl text-sm focus:ring-2 focus:ring-cyan-500/20 py-3">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Descripción Detallada</label>
                            <textarea x-model="currentEditing.desc_alt" rows="3" class="w-full border-gray-100 bg-gray-50 rounded-xl text-sm focus:ring-2 focus:ring-cyan-500/20 py-3 resize-none" placeholder="Explica el servicio..."></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <div class="flex items-center justify-between mb-2">
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest">Procedimientos Recomendados</label>
                                <button type="button" @click="addProcedimiento(editingId)" 
                                        class="px-3 py-1 bg-cyan-100 text-cyan-700 text-[10px] font-bold rounded-lg hover:bg-cyan-200 transition-colors">
                                    + Añadir Procedimiento
                                </button>
                            </div>
                            <div class="space-y-2">
                                <template x-for="(proc, index) in currentEditing.procedimientos" :key="index">
                                    <div class="flex items-center gap-2 group">
                                        <div class="flex-shrink-0 w-6 h-6 rounded-full bg-cyan-50 border border-cyan-100 flex items-center justify-center text-[10px] font-black text-cyan-600" x-text="index + 1"></div>
                                        <input type="text" x-model="currentEditing.procedimientos[index]" 
                                               class="flex-grow border-gray-100 bg-gray-50 rounded-xl text-sm focus:ring-2 focus:ring-cyan-500/20 py-2.5" 
                                               placeholder="Ej: Análisis de sangre, Ecografía...">
                                        <button type="button" @click="removeProcedimiento(editingId, index)" 
                                                class="text-gray-300 hover:text-red-500 transition-colors opacity-0 group-hover:opacity-100">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </template>
                                <div x-show="!currentEditing.procedimientos || currentEditing.procedimientos.length === 0" 
                                     class="text-center py-4 text-gray-400 border-2 border-dashed border-gray-50 rounded-xl text-[10px] uppercase font-bold">
                                    No hay procedimientos. Haz clic en "Añadir".
                                </div>
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Preparación / Requisitos</label>
                            <textarea x-model="currentEditing.preparacion" rows="3" class="w-full border-gray-100 bg-gray-50 rounded-xl text-sm focus:ring-2 focus:ring-cyan-500/20 py-3 resize-none" placeholder="Instrucciones previas para el paciente..."></textarea>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Horario Específico</label>
                            <input type="text" x-model="currentEditing.horario" class="w-full border-gray-100 bg-gray-50 rounded-xl text-sm focus:ring-2 focus:ring-cyan-500/20 py-3">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Precio / Inversión</label>
                            <input type="text" x-model="currentEditing.precio" class="w-full border-gray-100 bg-gray-50 rounded-xl text-sm focus:ring-2 focus:ring-cyan-500/20 py-3" placeholder="Ej: S/ 100.00 o Desde S/ 80">
                        </div>
                    </div>
                </div>

                {{-- Footer del Modal --}}
                <div class="bg-gray-50 px-8 py-6 flex items-center justify-between">
                    <p class="text-[10px] text-gray-400 font-bold italic">Los cambios se guardarán al pulsar el botón principal "Guardar Cambios".</p>
                    <button type="button" 
                            @click="closeEdit()"
                            class="px-8 py-3 bg-gray-800 text-white text-xs font-black rounded-xl hover:bg-gray-700 transition-all active:scale-95 shadow-lg shadow-gray-200">
                        Listo
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
