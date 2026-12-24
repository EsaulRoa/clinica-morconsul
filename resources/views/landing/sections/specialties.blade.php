<section id="especialidades" class="py-24 bg-white relative overflow-hidden" 
         x-data="{ 
            search: '',
            active: 1,
            isTransitioning: false,
            total: {{ count($especialidades) }},
            autoplayInterval: null,
            showModal: false,
            activeSpecialtyInfo: null,
            init() {
                this.startAutoplay();
            },
            next() {
                if (this.isTransitioning || this.search !== '' || this.showModal) return;
                this.isTransitioning = true;
                this.active++;
                
                if (this.active > this.total) {
                    setTimeout(() => {
                        this.isTransitioning = false;
                        this.active = 1;
                    }, 700);
                } else {
                    setTimeout(() => { this.isTransitioning = false; }, 700);
                }
            },
            prev() {
                if (this.isTransitioning || this.search !== '' || this.showModal) return;
                this.isTransitioning = true;
                this.active--;
                
                if (this.active < 1) {
                    setTimeout(() => {
                        this.isTransitioning = false;
                        this.active = this.total;
                    }, 700);
                } else {
                    setTimeout(() => { this.isTransitioning = false; }, 700);
                }
            },
            startAutoplay() {
                if (this.autoplayInterval) return;
                this.autoplayInterval = setInterval(() => {
                    this.next();
                }, 4000);
            },
            stopAutoplay() {
                clearInterval(this.autoplayInterval);
                this.autoplayInterval = null;
            },
            openSpecialty(spec) {
                this.activeSpecialtyInfo = spec;
                this.showModal = true;
                document.body.style.overflow = 'hidden';
                this.stopAutoplay();
            },
            closeSpecialty() {
                this.showModal = false;
                document.body.style.overflow = 'auto';
                this.startAutoplay();
            },
            get visibleCount() {
                return Array.from($el.querySelectorAll('.specialty-card')).filter(el => {
                    return el.getAttribute('data-name').toLowerCase().includes(this.search.toLowerCase());
                }).length;
            }
         }">
    
    <!-- Fondo Mesh Gradient -->
    <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
        <div class="absolute top-[-25%] left-[-20%] w-[85%] h-[85%] rounded-full bg-cyan-400/60 blur-[180px]"></div>
        <div class="absolute bottom-[-25%] right-[-20%] w-[75%] h-[75%] rounded-full bg-blue-400/60 blur-[160px]"></div>
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[55%] h-[55%] rounded-full bg-indigo-300/40 blur-[140px]"></div>
        <div class="absolute top-[5%] left-1/3 w-[50%] h-[50%] rounded-full bg-sky-300/70 blur-[120px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-12 reveal">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-cyan-50 text-cyan-600 mb-4 uppercase tracking-widest">
                {{ $config['servicios_subtitulo'] }}
            </span>
            <h2 class="text-4xl sm:text-5xl font-black text-slate-900 mb-6 tracking-tight">
                @php
                    $tituloServicios = $config['servicios_titulo'];
                    $palabras = explode(' ', $tituloServicios);
                    $ultimaPalabra = array_pop($palabras);
                    $restoTitulo = implode(' ', $palabras);
                @endphp
                {{ $restoTitulo }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-blue-600">{{ $ultimaPalabra }}</span>
            </h2>
            <p class="text-lg text-slate-500 leading-relaxed mb-8">
                {{ $config['servicios_desc'] }}
            </p>

            <!-- BUSCADOR TIPO LUPA -->
            <div class="relative group max-w-md mx-auto">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 text-slate-400 group-focus-within:text-cyan-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" x-model="search" placeholder="¿Qué especialidad buscas?" 
                       class="block w-full pl-10 pr-4 py-4 bg-white/60 backdrop-blur-md border border-slate-200 rounded-2xl text-sm focus:outline-none focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all shadow-xl shadow-slate-200/40 font-bold">
            </div>
        </div>

        @php
            $colors = [
                ['bg' => 'bg-cyan-500', 'light' => 'bg-cyan-50', 'text' => 'text-cyan-600', 'border' => 'border-cyan-100', 'shadow' => 'shadow-cyan-200/50'],
                ['bg' => 'bg-indigo-500', 'light' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'border' => 'border-indigo-100', 'shadow' => 'shadow-indigo-200/50'],
                ['bg' => 'bg-rose-500', 'light' => 'bg-rose-50', 'text' => 'text-rose-600', 'border' => 'border-rose-100', 'shadow' => 'shadow-rose-200/50'],
                ['bg' => 'bg-emerald-500', 'light' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'border' => 'border-emerald-100', 'shadow' => 'shadow-emerald-200/50'],
                ['bg' => 'bg-amber-500', 'light' => 'bg-amber-50', 'text' => 'text-amber-600', 'border' => 'border-amber-100', 'shadow' => 'shadow-amber-200/50'],
                ['bg' => 'bg-violet-500', 'light' => 'bg-violet-50', 'text' => 'text-violet-600', 'border' => 'border-violet-100', 'shadow' => 'shadow-violet-200/50'],
                ['bg' => 'bg-blue-500', 'light' => 'bg-blue-50', 'text' => 'text-blue-600', 'border' => 'border-blue-100', 'shadow' => 'shadow-blue-200/50'],
                ['bg' => 'bg-orange-500', 'light' => 'bg-orange-50', 'text' => 'text-orange-600', 'border' => 'border-orange-100', 'shadow' => 'shadow-orange-200/50'],
            ];
            
            $specImages = [
                'https://images.unsplash.com/photo-1579684385127-1ef15d508118?q=80&w=800&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1551076805-e1869033e561?q=80&w=800&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?q=80&w=800&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1581594693702-fbdc51b2763b?q=80&w=800&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1504813184591-01572f98c85f?q=80&w=800&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1576091160550-2173dba999ef?q=80&w=800&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1638202993928-7267aad84c31?q=80&w=800&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?q=80&w=800&auto=format&fit=crop',
            ];
        @endphp

        <!-- VISTA ESCRITORIO (Grid Centrado) -->
        <div class="hidden lg:flex flex-wrap justify-center gap-8 reveal">
            @foreach($especialidades as $index => $especialidad)
                @php 
                    $color = $colors[$index % 8];
                    $specImg = $especialidad->imagen_url ?: $specImages[$index % count($specImages)];
                    $cleanDesc = addslashes(trim(preg_replace('/\s+/', ' ', $especialidad->descripcion)));
                @endphp
                <div class="w-[calc(25%-1.5rem)] min-w-[280px] max-w-[320px] specialty-card group relative medical-texture-bg p-8 rounded-[2.5rem] border {{ $color['border'] }} hover:border-transparent transition-all duration-500 flex flex-col overflow-hidden cursor-pointer asymmetric-shadow"
                     x-show="'{{ strtolower($especialidad->nombre) }}'.includes(search.toLowerCase())"
                     data-name="{{ $especialidad->nombre }}"
                     @click="openSpecialty({
                        id: {{ $especialidad->id }},
                        nombre: '{{ addslashes($especialidad->nombre) }}',
                        descripcion: '{{ addslashes(trim(preg_replace('/\s+/', ' ', $especialidad->descripcion))) }}',
                        procedimientos: {{ json_encode($especialidad->procedimientos) }},
                        preparacion: '{{ addslashes(trim(preg_replace('/\s+/', ' ', $especialidad->preparacion))) }}',
                        horario: '{{ addslashes($especialidad->horario) }}',
                        etiqueta: '{{ addslashes($especialidad->etiqueta) }}',
                        precio: '{{ addslashes($especialidad->precio) }}',
                        colorClass: '{{ $color['text'] }}',
                        bgColorClass: '{{ $color['bg'] }}',
                        lightColorClass: '{{ $color['light'] }}',
                        imagen: '{{ $specImg }}'
                     })">
                    <!-- Cabecera de la Tarjeta con Imagen -->
                    <div class="mb-6 relative h-44 -mx-2 -mt-2 overflow-hidden rounded-[2rem] border-4 border-white shadow-lg">
                        <img src="{{ $specImg }}" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
                             alt="{{ $especialidad->nombre }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/40 via-transparent to-transparent opacity-60"></div>
                        
                        <!-- Pequeño Icono Flotante -->
                        <div class="absolute bottom-3 right-3 w-10 h-10 {{ $color['light'] }} backdrop-blur-md rounded-xl flex items-center justify-center {{ $color['text'] }} shadow-lg ring-2 ring-white/50">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 mb-3 group-hover:{{ $color['text'] }} transition-colors relative z-10">{{ $especialidad->nombre }}</h3>
                    <p class="text-slate-500 text-sm leading-relaxed mb-6 flex-grow line-clamp-4 relative z-10">{{ $especialidad->descripcion ?: 'Atención médica de alta calidad.' }}</p>
                    <div class="w-full inline-flex items-center justify-center px-6 py-3 {{ $color['light'] }} {{ $color['text'] }} font-black text-xs rounded-xl transition-all duration-300 group-hover:{{ $color['bg'] }} group-hover:text-white relative z-10">
                        Ver Detalles
                    </div>
                </div>
            @endforeach
        </div>

        <!-- VISTA MÓVIL (Carrusel Infinito Centrado) -->
        <div class="lg:hidden relative reveal px-0" x-show="visibleCount > 0" @mouseenter="stopAutoplay()" @mouseleave="startAutoplay()">
            <div class="flex" 
                 :class="isTransitioning ? 'transition-transform duration-700 ease-in-out' : ''"
                 :style="search === '' ? 'transform: translateX(calc(-' + (active * 94) + '% + 3%))' : 'transform: translateX(0)'"
                 :class="search !== '' ? 'flex-wrap justify-center gap-6' : ''">
                
                @if(count($especialidades) > 0)
                    <!-- Clon Última -->
                    <template x-if="search === ''">
                        <div class="w-[94%] flex-shrink-0 px-1">
                            @php 
                                $last = $especialidades->last(); 
                                $lastCol = $colors[(count($especialidades)-1)%8]; 
                                $lastImg = $last->imagen_url ?: $specImages[(count($especialidades)-1) % count($specImages)];
                                $lastDesc = addslashes(trim(preg_replace('/\s+/', ' ', $last->descripcion)));
                            @endphp
                            <div class="medical-texture-bg p-8 rounded-[2.5rem] border {{ $lastCol['border'] }} flex flex-col h-full min-h-[380px] asymmetric-shadow"
                                 @click="openSpecialty({
                                    id: {{ $last->id }},
                                    nombre: '{{ addslashes($last->nombre) }}',
                                    descripcion: '{{ $lastDesc ?: 'Atención médica especializada con los más altos estándares de calidad.' }}',
                                    colorClass: '{{ $lastCol['text'] }}',
                                    bgColorClass: '{{ $lastCol['bg'] }}',
                                    lightColorClass: '{{ $lastCol['light'] }}',
                                    imagen: '{{ $lastImg }}'
                                 })">
                                <div class="mb-6 relative h-48 -mx-2 -mt-2 overflow-hidden rounded-[2rem] border-4 border-white shadow-lg">
                                    <img src="{{ $lastImg }}" class="w-full h-full object-cover" alt="{{ $last->nombre }}">
                                    <div class="absolute bottom-3 right-3 w-10 h-10 {{ $lastCol['light'] }} rounded-xl flex items-center justify-center {{ $lastCol['text'] }} shadow-lg">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    </div>
                                </div>
                                <h3 class="text-2xl font-black text-slate-900 mb-3">{{ $last->nombre }}</h3>
                                <p class="text-slate-500 text-sm leading-relaxed mb-6 line-clamp-5">{{ $last->descripcion }}</p>
                                <div class="w-full mt-auto inline-flex items-center justify-center px-6 py-4 {{ $lastCol['bg'] }} text-white font-black text-sm rounded-xl">Ver Detalles</div>
                            </div>
                        </div>
                    </template>

                    @foreach($especialidades as $index => $especialidad)
                        @php 
                            $color = $colors[$index % 8]; 
                            $currImg = $especialidad->imagen_url ?: $specImages[$index % count($specImages)];
                            $currDesc = addslashes(trim(preg_replace('/\s+/', ' ', $especialidad->descripcion)));
                        @endphp
                        <div class="specialty-card flex-shrink-0 px-1" 
                             :class="search === '' ? 'w-[94%]' : 'w-full'"
                             x-show="'{{ strtolower($especialidad->nombre) }}'.includes(search.toLowerCase())"
                             data-name="{{ $especialidad->nombre }}">
                            <div class="medical-texture-bg p-8 rounded-[2.5rem] border {{ $color['border'] }} flex flex-col h-full min-h-[380px] asymmetric-shadow"
                                 @click="openSpecialty({
                                    id: {{ $especialidad->id }},
                                    nombre: '{{ addslashes($especialidad->nombre) }}',
                                    descripcion: '{{ $currDesc ?: 'Atención médica especializada con los más altos estándares de calidad.' }}',
                                    colorClass: '{{ $color['text'] }}',
                                    bgColorClass: '{{ $color['bg'] }}',
                                    lightColorClass: '{{ $color['light'] }}',
                                    imagen: '{{ $currImg }}'
                                 })">
                                <div class="mb-6 relative h-48 -mx-2 -mt-2 overflow-hidden rounded-[2rem] border-4 border-white shadow-lg">
                                    <img src="{{ $currImg }}" class="w-full h-full object-cover" alt="{{ $especialidad->nombre }}">
                                    <div class="absolute bottom-3 right-3 w-10 h-10 {{ $color['light'] }} rounded-xl flex items-center justify-center {{ $color['text'] }} shadow-lg">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    </div>
                                </div>
                                <h3 class="text-2xl font-black text-slate-900 mb-3">{{ $especialidad->nombre }}</h3>
                                <p class="text-slate-500 text-sm leading-relaxed mb-6 line-clamp-5">{{ $especialidad->descripcion }}</p>
                                <div class="w-full mt-auto inline-flex items-center justify-center px-6 py-4 {{ $color['bg'] }} text-white font-black text-sm rounded-xl">Ver Detalles</div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Clon Primera -->
                    <template x-if="search === ''">
                        <div class="w-[94%] flex-shrink-0 px-1">
                            @php 
                                $first = $especialidades->first(); 
                                $firstImg = $first->imagen_url ?: $specImages[0];
                                $firstDesc = addslashes(trim(preg_replace('/\s+/', ' ', $first->descripcion)));
                            @endphp
                            <div class="medical-texture-bg p-8 rounded-[2.5rem] border {{ $colors[0]['border'] }} flex flex-col h-full min-h-[380px] asymmetric-shadow"
                                 @click="openSpecialty({
                                    id: {{ $first->id }},
                                    nombre: '{{ addslashes($first->nombre) }}',
                                    descripcion: '{{ $firstDesc ?: 'Atención médica especializada con los más altos estándares de calidad.' }}',
                                    colorClass: '{{ $colors[0]['text'] }}',
                                    bgColorClass: '{{ $colors[0]['bg'] }}',
                                    lightColorClass: '{{ $colors[0]['light'] }}',
                                    imagen: '{{ $firstImg }}'
                                 })">
                                <div class="mb-6 relative h-48 -mx-2 -mt-2 overflow-hidden rounded-[2rem] border-4 border-white shadow-lg">
                                    <img src="{{ $firstImg }}" class="w-full h-full object-cover" alt="{{ $first->nombre }}">
                                    <div class="absolute bottom-3 right-3 w-10 h-10 {{ $colors[0]['light'] }} rounded-xl flex items-center justify-center {{ $colors[0]['text'] }} shadow-lg">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    </div>
                                </div>
                                <h3 class="text-2xl font-black text-slate-900 mb-3">{{ $first->nombre }}</h3>
                                <p class="text-slate-500 text-sm leading-relaxed mb-6 line-clamp-5">{{ $first->descripcion }}</p>
                                <div class="w-full mt-auto inline-flex items-center justify-center px-6 py-4 {{ $colors[0]['bg'] }} text-white font-black text-sm rounded-xl">Ver Detalles</div>
                            </div>
                        </div>
                    </template>
                @endif
            </div>

            <div x-show="search === ''">
                <button @click="prev()" class="absolute left-1 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-full bg-white/80 flex items-center justify-center text-slate-400 border border-slate-100 active:scale-90"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg></button>
                <button @click="next()" class="absolute right-1 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-full bg-white/80 flex items-center justify-center text-slate-400 border border-slate-100 active:scale-90"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></button>
            </div>
        </div>

        <!-- Mensaje No Resultados -->
        <div x-show="search.length > 0 && visibleCount === 0" x-transition class="text-center py-16 bg-white/40 backdrop-blur-md rounded-[2.5rem] border-2 border-dashed border-slate-200">
            <h3 class="text-xl font-black text-slate-900 mb-2">Sin resultados</h3>
            <button @click="search = ''" class="text-cyan-600 font-bold text-sm hover:underline">Ver todas</button>
        </div>
    </div>

    <!-- MODAL INFORMACIÓN DE ESPECIALIDAD -->
    <div x-show="showModal" 
         class="fixed inset-0 z-[100] flex items-center justify-center p-0 md:p-6"
         x-transition:enter="transition ease-out duration-300"
         x-transition:leave="transition ease-in duration-200"
         style="display: none;">
        
        <!-- Backdrop Glassmorphism -->
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-md" @click="closeSpecialty()"></div>

        <!-- Contenido -->
        <div x-show="showModal" 
             x-transition:enter="transition cubic-bezier(0.34, 1.56, 0.64, 1) duration-500"
             x-transition:enter-start="translate-y-full md:translate-y-10 md:opacity-0"
             x-transition:enter-end="translate-y-0 md:opacity-100"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="translate-y-0 md:opacity-100"
             x-transition:leave-end="translate-y-full md:translate-y-10 md:opacity-0"
             class="relative bg-white w-full max-w-2xl rounded-t-[3rem] md:rounded-[3rem] shadow-2xl overflow-hidden mt-auto md:mt-0 max-h-[90vh] flex flex-col">
            <!-- Modal Header / Banner -->
            <div class="relative w-full h-48 md:h-64 shrink-0 overflow-hidden rounded-t-[3rem]">
                <img :src="activeSpecialtyInfo?.imagen" class="w-full h-full object-cover" alt="Especialidad Banner">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent"></div>
                
                <!-- Botón Cerrar Móvil -->
                <div class="absolute top-4 left-1/2 -translate-x-1/2 md:hidden flex justify-center w-full z-10" @click="closeSpecialty()">
                    <div class="w-12 h-1.5 bg-white/50 backdrop-blur-sm rounded-full"></div>
                </div>

                <!-- Botón Cerrar PC -->
                <button @click="closeSpecialty()" class="absolute top-6 right-6 hidden md:flex p-3 bg-white/20 backdrop-blur-md border border-white/20 rounded-2xl text-white hover:bg-white/40 transition-colors z-10">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Cabecera Estática (Fija arriba) -->
            <div class="px-8 md:px-12 pt-8 md:pt-10 pb-6 relative z-20 -mt-16 md:-mt-20 shrink-0 bg-white md:bg-transparent">
                <div class="flex items-end gap-6">
                    <div class="w-24 h-24 rounded-[1.5rem] flex items-center justify-center shadow-xl border-4 border-white shrink-0 bg-white" :class="activeSpecialtyInfo?.lightColorClass">
                        <svg class="w-12 h-12" :class="activeSpecialtyInfo?.colorClass" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div class="pb-2">
                        <span class="inline-block mb-1 mx-0 px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-cyan-600 text-white shadow-lg" x-text="activeSpecialtyInfo?.etiqueta"></span>
                        <h2 class="text-3xl md:text-4xl font-black text-slate-800 leading-tight drop-shadow-sm mt-1" x-text="activeSpecialtyInfo?.nombre"></h2>
                    </div>
                </div>
            </div>

            <!-- Contenido Desplazable -->
            <div class="px-8 md:px-12 pb-12 overflow-y-auto relative z-10 custom-modal-scroll flex-grow">
                <div class="space-y-8">
                    <div>
                        <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Sobre la Especialidad</h4>
                        <p class="text-slate-600 text-lg leading-relaxed font-medium" x-text="activeSpecialtyInfo?.descripcion"></p>
                          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- 1. Procedimientos --}}
                        <div class="p-6 rounded-3xl bg-slate-50 border border-slate-100" x-show="activeSpecialtyInfo?.procedimientos && activeSpecialtyInfo?.procedimientos.length > 0">
                            <h5 class="font-black text-slate-900 mb-4 flex items-center gap-2 text-sm uppercase tracking-wider">
                                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Procedimientos
                            </h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3">
                                <template x-for="(proc, i) in activeSpecialtyInfo.procedimientos" :key="i">
                                    <div class="flex items-start gap-2">
                                        <div class="mt-1 flex-shrink-0 w-1.5 h-1.5 rounded-full bg-emerald-400"></div>
                                        <span class="text-[13px] text-slate-600 font-bold leading-tight" x-text="proc"></span>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- 2. Preparación o Beneficios --}}
                        <div class="p-6 rounded-3xl bg-slate-50 border border-slate-100">
                            <h5 class="font-black text-slate-900 mb-3 flex items-center gap-2 text-sm uppercase tracking-wider">
                                <template x-if="activeSpecialtyInfo?.preparacion">
                                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </template>
                                <template x-if="!activeSpecialtyInfo?.preparacion">
                                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                </template>
                                <span x-text="activeSpecialtyInfo?.preparacion ? 'Preparación' : 'Beneficios'"></span>
                            </h5>
                            <template x-if="activeSpecialtyInfo?.preparacion">
                                <p class="text-[13px] text-slate-500 font-medium whitespace-pre-line leading-relaxed" x-text="activeSpecialtyInfo?.preparacion"></p>
                            </template>
                            <template x-if="!activeSpecialtyInfo?.preparacion">
                                <ul class="text-[13px] text-slate-500 space-y-1.5 font-medium">
                                    <li>• Atención personalizada</li>
                                    <li>• Tecnología de vanguardia</li>
                                    <li>• Staff médico certificado</li>
                                </ul>
                            </template>
                        </div>

                        {{-- 3. Horarios --}}
                        <div class="p-6 rounded-3xl bg-slate-50 border border-slate-100">
                            <h5 class="font-black text-slate-900 mb-3 flex items-center gap-2 text-sm uppercase tracking-wider">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Horarios
                            </h5>
                            <p class="text-[13px] text-slate-500 font-medium" x-text="activeSpecialtyInfo?.horario"></p>
                        </div>

                        {{-- 4. Inversión / Precio --}}
                        <div class="p-6 rounded-3xl bg-cyan-50 border border-cyan-100">
                            <h5 class="font-black text-cyan-900 mb-3 flex items-center gap-2 text-sm uppercase tracking-wider">
                                <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Inversión
                            </h5>
                            <p class="text-sm font-black text-cyan-700" x-text="activeSpecialtyInfo?.precio || 'Consultar precio'"></p>
                        </div>
                    </div>

                    </div>
                </div>

                <!-- Botón de Acción -->
                <div class="mt-12">
                    <a :href="'{{ route('reserva.index') }}?especialidad_id=' + activeSpecialtyInfo?.id" 
                       class="w-full flex items-center justify-center gap-3 px-8 py-5 bg-cyan-600 text-white font-black rounded-2xl shadow-xl shadow-cyan-200 hover:bg-cyan-700 transition-all transform active:scale-95 text-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Agendar Cita en <span x-text="activeSpecialtyInfo?.nombre"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Barra de scroll personalizada para el modal */
        .custom-modal-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .custom-modal-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-modal-scroll::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }
        .custom-modal-scroll::-webkit-scrollbar-thumb:hover {
            background: #cbd5e1;
        }

        /* Iconos Médicos Flotantes Animados y Degradado de Fondo */
        .medical-texture-bg {
            /* Degradado sutil pero vibrante de blanco a celeste médico más intenso */
            background: linear-gradient(145deg, #ffffff 15%, rgba(14, 165, 233, 0.25) 100%);
            position: relative;
            overflow: hidden; /* Evita que los iconos flotantes salgan de los bordes redondeados */
        }
        
        /* Aseguramos que el contenido esté por encima de los iconos de fondo */
        .medical-texture-bg > * {
            position: relative;
            z-index: 10;
        }

        .medical-texture-bg::before,
        .medical-texture-bg::after {
            content: '';
            position: absolute;
            z-index: 0;
            opacity: 0.15; /* Mucho más intenso (15%) para que destaque claro y fuerte */
            pointer-events: none;
            background-size: contain;
            background-repeat: no-repeat;
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Cruz médica grande flotante (esquina inferior izquierda) */
        .medical-texture-bg::before {
            width: 140px;
            height: 140px;
            bottom: -20px;
            left: -20px;
            /* SVG Cruz Médica (Cyan) */
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%230ea5e9'%3E%3Cpath d='M19 10h-5V5h-4v5H5v4h5v5h4v-5h5v-4z'/%3E%3C/svg%3E");
            animation: floatIconBase 9s ease-in-out infinite;
        }

        /* Línea de pulso cardíaco flotante (esquina superior derecha) */
        .medical-texture-bg::after {
            width: 160px;
            height: 160px;
            top: -20px;
            right: -20px;
            opacity: 0.18; /* Ligeramente más fuerte el pulso */
            /* SVG Pulso (Cyan) */
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='1.5' stroke='%230ea5e9'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M3 12h4l3-9 5 18 3-9h3' /%3E%3C/svg%3E");
            animation: floatIconBase 7s ease-in-out infinite reverse;
        }

        @keyframes floatIconBase {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(8deg); }
        }

        /* Reacciones al Hover */
        .medical-texture-bg:hover::before {
            opacity: 0.35; /* Brillo muy notable al pasar el ratón */
            transform: scale(1.15) rotate(15deg);
        }

        .medical-texture-bg:hover::after {
            opacity: 0.35;
            transform: scale(1.15) rotate(-10deg);
        }

        /* Sombra asimétrica y relieve */
        .asymmetric-shadow {
            /* Sombra caída sutil hacia la derecha/abajo y reflejo de relieve arriba/izquierda */
            box-shadow: 14px 20px 32px -12px rgba(0, 0, 0, 0.06),
                        -6px -6px 16px rgba(255, 255, 255, 0.9),
                        inset 0px 0px 0px 1px rgba(255, 255, 255, 1);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            /* Importante para el borde luminoso base */
            border: 1px solid rgba(226, 232, 240, 0.4); 
        }

        .asymmetric-shadow:hover {
            /* Sombra más larga y coloreada al hacer hover, rotación muy leve */
            box-shadow: 20px 28px 45px -14px rgba(14, 165, 233, 0.15),
                        -8px -8px 24px rgba(255, 255, 255, 1),
                        inset 0px 0px 0px 1px rgba(255, 255, 255, 1);
            transform: translateY(-6px) scale(1.01) rotate(-0.5deg);
        }
    </style>
</section>
