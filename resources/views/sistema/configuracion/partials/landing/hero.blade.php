{{-- SUBTAB: HERO --}}
<div x-show="subtab === 'hero'" x-transition>
    
    {{-- Imagen Hero --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
        <h3 class="text-base font-semibold text-gray-800 mb-1 flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Imagen Principal (Hero Landing)
        </h3>
        <p class="text-gray-400 text-xs mb-5">Esta es la imagen principal que aparece junto al carrusel de mensajes. Recomendado: 1000x1000px o similar, máx. 5MB.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
            {{-- Preview --}}
            <div class="flex flex-col items-center gap-3">
                <div class="w-48 h-48 rounded-2xl border-2 border-dashed border-gray-200 flex items-center justify-center bg-gray-50 overflow-hidden">
                    @if($config['hero_image_url'])
                        <img id="hero-preview" src="{{ $config['hero_image_url'] }}" alt="Hero actual" class="w-full h-full object-cover">
                    @else
                        <div id="hero-placeholder" class="flex flex-col items-center gap-2 text-gray-300">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-xs text-center px-4">Usando imagen por defecto</span>
                        </div>
                        <img id="hero-preview" class="hidden w-full h-full object-cover" alt="Vista previa hero">
                    @endif
                </div>
                @if($config['hero_image_url'])
                    <button type="button" onclick="if(confirm('¿Eliminar la imagen del hero?')) document.getElementById('form-delete-hero').submit();"
                        class="text-xs text-red-500 hover:text-red-700 flex items-center gap-1 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Eliminar imagen hero
                    </button>
                @endif
            </div>

            {{-- Zona de carga --}}
            <div>
                <label for="hero-input"
                    class="group flex flex-col items-center justify-center gap-3 w-full h-44 border-2 border-dashed border-gray-200 hover:border-indigo-400 rounded-xl cursor-pointer bg-gray-50 hover:bg-indigo-50 transition-all">
                    <div class="w-10 h-10 rounded-full bg-indigo-100 group-hover:bg-indigo-200 flex items-center justify-center transition-all">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-gray-500 group-hover:text-gray-700 transition-colors">
                            <span class="font-semibold text-indigo-600">Haz clic para subir imagen</span> o arrastra
                        </p>
                        <p class="text-xs text-gray-400 mt-0.5">PNG, JPG, WEBP — Máx. 5MB</p>
                    </div>
                </label>
                <input type="file" id="hero-input" name="hero_image" accept="image/*" class="hidden"
                    onchange="previewImage(this, 'hero-preview', 'hero-placeholder', 'hero-filename')">
                <p id="hero-filename" class="text-xs text-gray-400 mt-2 text-center"></p>
            </div>
        </div>
    </div>

    {{-- Cintillo de Mensajes (Marquee) --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
        <div class="flex justify-between items-center mb-5">
            <div>
                <h3 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                    Cintillo de Mensajes (Promociones)
                </h3>
                <p class="text-gray-400 text-xs mt-1">Mensajes dinámicos que aparecen debajo de la imagen principal.</p>
            </div>
            <button type="button" @click="addMarquee()" class="inline-flex items-center px-3 py-1.5 bg-orange-100 text-orange-700 text-xs font-bold rounded-lg hover:bg-orange-200 transition-colors">
                + Añadir Mensaje
            </button>
        </div>

        <input type="hidden" name="landing_hero_marquee" :value="JSON.stringify(marquee)">

        <div class="space-y-3">
            <template x-for="(item, index) in marquee" :key="index">
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl border border-gray-100">
                    <select x-model="item.type" class="text-xs border-gray-200 rounded-lg focus:ring-orange-500 focus:border-orange-500 font-bold">
                        <option value="promo">Promo (Rojo)</option>
                        <option value="salud">Salud (Azul)</option>
                        <option value="exito">Éxito (Verde)</option>
                    </select>
                    <input type="text" x-model="item.text" class="flex-grow border-gray-200 rounded-lg text-sm focus:ring-orange-500 focus:border-orange-500" placeholder="Escribe el mensaje aquí...">
                    <button type="button" @click="removeMarquee(index)" class="text-gray-400 hover:text-red-500 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </template>
            <div x-show="marquee.length === 0" class="text-center py-6 text-gray-400 border-2 border-dashed border-gray-100 rounded-xl text-xs">
                No hay mensajes en el cintillo. Haz clic en "Añadir Mensaje".
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex justify-between items-center mb-5">
            <div>
                <h3 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    Carrusel de Inicio (Hero)
                </h3>
                <p class="text-gray-400 text-xs mt-1">Gestiona los mensajes que rotan en la portada principal.</p>
            </div>
            <button type="button" @click="addSlide()" class="inline-flex items-center px-3 py-1.5 bg-violet-100 text-violet-700 text-xs font-bold rounded-lg hover:bg-violet-200 transition-colors">
                + Añadir Slide
            </button>
        </div>

        <input type="hidden" name="landing_hero_slides" :value="JSON.stringify(slides)">

        <div class="space-y-4">
            <template x-for="(slide, index) in slides" :key="index">
                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100 relative group">
                    <button type="button" @click="removeSlide(index)" class="absolute top-2 right-2 text-gray-400 hover:text-red-500 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Título Superior (Badge)</label>
                            <input type="text" x-model="slide.pre" class="w-full border-gray-200 rounded-lg text-sm focus:ring-violet-500 focus:border-violet-500" placeholder="Ej: Atención Médica de Calidad">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Texto Resaltado (Gradiente)</label>
                            <input type="text" x-model="slide.highlight" class="w-full border-gray-200 rounded-lg text-sm focus:ring-violet-500 focus:border-violet-500" placeholder="Ej: Mayor Prioridad">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Título Principal</label>
                            <input type="text" x-model="slide.main" class="w-full border-gray-200 rounded-lg text-sm focus:ring-violet-500 focus:border-violet-500" placeholder="Ej: Tu Salud es Nuestra">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Descripción</label>
                            <textarea x-model="slide.desc" rows="2" class="w-full border-gray-200 rounded-lg text-sm focus:ring-violet-500 focus:border-violet-500 resize-none" placeholder="Breve descripción del servicio..."></textarea>
                        </div>
                    </div>
                </div>
            </template>
            <div x-show="slides.length === 0" class="text-center py-8 text-gray-400 border-2 border-dashed border-gray-100 rounded-xl">
                No hay diapositivas configuradas. Haz clic en "Añadir Slide".
            </div>
        </div>
    </div>
</div>
