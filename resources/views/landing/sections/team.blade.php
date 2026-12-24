<section id="staff" class="py-24 bg-white relative overflow-hidden" 
         x-data="{ 
            activeSpecialty: 'all',
            showModal: false,
            activeDoctor: null,
            openProfile(doctor) {
                this.activeDoctor = doctor;
                this.showModal = true;
                document.body.style.overflow = 'hidden';
            },
            closeProfile() {
                this.showModal = false;
                this.activeDoctor = null;
                document.body.style.overflow = 'auto';
            }
         }">
    
    <!-- Fondo Mesh Gradient Consistente -->
    <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
        <div class="absolute top-[-25%] right-[-20%] w-[85%] h-[85%] rounded-full bg-cyan-400/60 blur-[180px]"></div>
        <div class="absolute bottom-[-25%] left-[-20%] w-[75%] h-[75%] rounded-full bg-blue-400/60 blur-[160px]"></div>
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[55%] h-[55%] rounded-full bg-indigo-300/40 blur-[140px]"></div>
        <div class="absolute top-[5%] left-1/3 w-[50%] h-[50%] rounded-full bg-sky-300/70 blur-[120px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-12 reveal">
            <div class="max-w-2xl">
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[10px] font-black bg-white/80 backdrop-blur-md text-cyan-600 mb-4 shadow-sm uppercase tracking-[0.2em] border border-cyan-100/50">
                    {{ $config['medicos_subtitulo'] }}
                </span>
                <h2 class="text-4xl font-black text-slate-900 tracking-tight sm:text-5xl">
                    @php
                        $tituloMedicos = $config['medicos_titulo'];
                        $palabrasMed = explode(' ', $tituloMedicos);
                        $ultimaPalabraMed = array_pop($palabrasMed);
                        $restoTituloMed = implode(' ', $palabrasMed);
                    @endphp
                    {{ $restoTituloMed }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-blue-600">{{ $ultimaPalabraMed }}</span>
                </h2>
                <p class="mt-4 text-lg text-slate-500 leading-relaxed font-medium">
                    {{ $config['medicos_desc'] }}
                </p>
            </div>
            <div class="hidden md:block">
                <a href="{{ route('landing.staff') }}" class="group inline-flex items-center px-8 py-4 bg-white text-cyan-600 font-black rounded-2xl shadow-sm border border-cyan-100 hover:bg-cyan-600 hover:text-white transition-all duration-500 transform hover:-translate-y-1">
                    Ver Directorio Completo
                    <svg class="ml-2 w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
        </div>

        <!-- FILTROS -->
        <div class="flex flex-nowrap overflow-x-auto pb-4 gap-3 mb-10 no-scrollbar reveal">
            <button @click="activeSpecialty = 'all'" 
                    :class="activeSpecialty === 'all' ? 'bg-cyan-600 text-white shadow-xl shadow-cyan-200 scale-105' : 'bg-white/80 backdrop-blur-md text-slate-600 hover:bg-white border-slate-100'"
                    class="flex-shrink-0 px-8 py-3.5 rounded-2xl text-xs font-black transition-all duration-300 border uppercase tracking-widest">
                Todos
            </button>
            @php
                $especialidadesFiltro = $medicos->pluck('especialidad')->unique();
            @endphp
            @foreach($especialidadesFiltro as $espNombre)
                <button @click="activeSpecialty = '{{ $espNombre }}'" 
                        :class="activeSpecialty === '{{ $espNombre }}' ? 'bg-cyan-600 text-white shadow-xl shadow-cyan-200 scale-105' : 'bg-white/80 backdrop-blur-md text-slate-600 hover:bg-white border-slate-100'"
                        class="flex-shrink-0 px-8 py-3.5 rounded-2xl text-xs font-black transition-all duration-300 border uppercase tracking-widest">
                    {{ $espNombre }}
                </button>
            @endforeach
        </div>

        <!-- GRID DE MÉDICOS RESTAURADO CON ESTILOS PREMIUM -->
        <div class="flex md:grid md:grid-cols-4 gap-6 overflow-x-auto md:overflow-visible pb-8 snap-x snap-mandatory no-scrollbar reveal">
            @forelse($medicos as $index => $medico)
                <div class="snap-center flex-shrink-0 w-[85%] sm:w-[60%] md:w-full group cursor-pointer" 
                     x-show="activeSpecialty === 'all' || activeSpecialty === '{{ $medico->especialidad }}'"
                     x-transition:enter="transition cubic-bezier(0.34, 1.56, 0.64, 1) duration-500"
                     x-transition:enter-start="opacity-0 scale-90 translate-y-10"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     @click="openProfile({ 
                        id: {{ $medico->id }},
                        nombre: 'Dr. {{ addslashes($medico->nombre) }}',
                        especialidad: '{{ addslashes($medico->especialidad) }}',
                        biografia: '{{ addslashes($medico->biografia) }}',
                        estudios: '{{ addslashes($medico->estudios) }}',
                        cmp: '{{ $medico->cmp }}',
                        rating: '{{ $medico->rating ?? '4.9' }}',
                        colegiado: {{ $medico->colegiado ? 'true' : 'false' }},
                        foto: '{{ $medico->foto }}'
                     })">
                    
                    {{-- CARD MAGAZINE STYLE --}}
                    <div class="relative overflow-hidden rounded-[2rem] aspect-[3/4] shadow-xl group-hover:shadow-2xl group-hover:shadow-slate-300/60 transition-all duration-700">
                        
                        {{-- Skeleton Loader --}}
                        <div class="absolute inset-0 bg-slate-200 animate-pulse z-0"></div>

                        {{-- Foto Full-Card --}}
                        <img src="{{ $medico->foto }}"
                             alt="{{ $medico->nombre }}"
                             loading="lazy"
                             class="absolute inset-0 w-full h-full object-cover z-10 transition-transform duration-700 group-hover:scale-105">

                        {{-- Gradiente permanente (nombre siempre visible) --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/20 to-transparent z-20"></div>

                        {{-- Badge Especialidad (arriba izquierda) --}}
                        <div class="absolute top-4 left-4 z-30">
                            <span class="inline-flex items-center px-3 py-1.5 bg-white/15 backdrop-blur-md text-white text-[9px] font-black rounded-xl border border-white/20 uppercase tracking-widest">
                                {{ $medico->especialidad }}
                            </span>
                        </div>

                        {{-- Badge Disponible (arriba derecha) --}}
                        <div class="absolute top-4 right-4 z-30">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-500/90 backdrop-blur-md text-white text-[9px] font-black rounded-xl">
                                <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span>
                                Disponible
                            </span>
                        </div>

                        {{-- Info permanente (siempre al fondo) --}}
                        <div class="absolute bottom-0 left-0 right-0 z-30 p-5 translate-y-0">
                            <h3 class="text-white font-black text-lg leading-tight mb-0.5">Dr. {{ $medico->nombre }}</h3>
                            
                            {{-- Slogan / CTA - se desliza en hover --}}
                            <div class="overflow-hidden">
                                <div class="transition-all duration-500 ease-out max-h-0 group-hover:max-h-28 opacity-0 group-hover:opacity-100">
                                    @if(!empty($medico->slogan))
                                    <p class="text-white/70 text-[11px] italic leading-relaxed mt-2 line-clamp-2">
                                        "{{ $medico->slogan }}"
                                    </p>
                                    @endif
                                    <div class="mt-3 flex items-center gap-2">
                                        <span class="inline-flex items-center gap-1.5 px-4 py-2 bg-white text-cyan-600 text-[10px] font-black rounded-xl shadow-lg">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            Ver Perfil
                                        </span>
                                        <span class="text-white/40 text-[9px] font-medium">Toca para más info</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center">
                    <p class="text-slate-400 font-bold italic tracking-widest uppercase text-xs">No hay médicos activos en esta especialidad.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-10 text-center md:hidden reveal">
            <a href="{{ route('landing.staff') }}" class="inline-flex items-center justify-center w-full px-8 py-4 bg-white text-cyan-600 font-black rounded-2xl shadow-sm border border-cyan-100 active:bg-cyan-50 transition-all">
                Ver todo el Staff Médico
                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>
    </div>

    <!-- MODAL PERFIL PREMIUM -->
    <div x-show="showModal" x-cloak
         class="fixed inset-0 z-[100] flex items-end md:items-center justify-center"
         x-transition:enter="transition ease-out duration-300"
         x-transition:leave="transition ease-in duration-200">
        
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click.self="closeProfile()"></div>

        <div x-show="showModal" x-cloak
             x-transition:enter="transition cubic-bezier(0.34, 1.56, 0.64, 1) duration-500"
             x-transition:enter-start="translate-y-full md:translate-y-8 md:opacity-0 md:scale-95"
             x-transition:enter-end="translate-y-0 md:opacity-100 md:scale-100"
             x-transition:leave="transition ease-in duration-250"
             x-transition:leave-start="translate-y-0 md:opacity-100"
             x-transition:leave-end="translate-y-full md:opacity-0"
             class="relative bg-white w-full max-w-2xl rounded-t-[2.5rem] md:rounded-[2.5rem] shadow-2xl overflow-hidden mt-auto md:mt-0 max-h-[92vh] flex flex-col">

            <!-- Handle móvil -->
            <div class="md:hidden flex justify-center pt-3 pb-1 flex-shrink-0">
                <div class="w-10 h-1 bg-slate-200 rounded-full"></div>
            </div>

            <!-- HEADER GRADIENTE con foto superpuesta -->
            <div class="relative bg-gradient-to-br from-cyan-600 via-cyan-500 to-blue-600 px-8 pt-8 pb-20 flex-shrink-0">
                <!-- Botón cerrar -->
                <button type="button" @click="closeProfile()"
                        class="absolute top-5 right-5 z-50 w-10 h-10 bg-white/20 hover:bg-white/40 rounded-2xl flex items-center justify-center text-white transition-all hover:scale-110 active:scale-95">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <!-- Patrón decorativo -->
                <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 80%, white 1px, transparent 1px), radial-gradient(circle at 80% 20%, white 1px, transparent 1px); background-size: 30px 30px;"></div>
                <!-- Badge especialidad -->
                <span class="relative inline-flex items-center px-4 py-1.5 bg-white/20 backdrop-blur-sm text-white/90 text-[10px] font-black rounded-xl uppercase tracking-widest border border-white/20 mb-4"
                      x-text="activeDoctor?.especialidad"></span>
                <h2 class="relative text-3xl font-black text-white leading-tight" x-text="activeDoctor?.nombre"></h2>
            </div>

            <!-- FOTO superponiéndose al header -->
            <div class="relative flex-shrink-0 px-8">
                <div class="flex items-end gap-5 -mt-14">
                    <div class="w-28 h-28 rounded-2xl overflow-hidden border-4 border-white shadow-xl flex-shrink-0 bg-slate-100">
                        <img :src="activeDoctor?.foto" class="w-full h-full object-cover" alt="">
                    </div>
                    <!-- Stats rápidas inline -->
                    <div class="pb-2 flex flex-wrap gap-2">
                        <div class="flex items-center gap-1.5 px-3 py-1.5 bg-slate-50 rounded-xl border border-slate-100">
                            <svg class="w-3 h-3 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span class="text-[9px] font-black text-slate-600">CMP: <span class="text-cyan-600" x-text="activeDoctor?.cmp"></span></span>
                        </div>
                        <div class="flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 rounded-xl border border-emerald-100"
                             x-show="activeDoctor?.colegiado">
                            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                            <span class="text-[9px] font-black text-emerald-600">Colegiado Activo</span>
                        </div>
                        <div class="flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 rounded-xl border border-amber-100"
                             x-show="!activeDoctor?.colegiado">
                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span>
                            <span class="text-[9px] font-black text-amber-600">En Renovación</span>
                        </div>
                        <div class="flex items-center gap-1 px-3 py-1.5 bg-amber-50 rounded-xl border border-amber-100">
                            <svg class="w-3 h-3 text-amber-400 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span class="text-[9px] font-black text-amber-600" x-text="(activeDoctor?.rating ?? '4.9') + ' / 5'"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CONTENIDO SCROLLABLE -->
            <div class="flex-1 overflow-y-auto px-6 py-4 space-y-5">

                <!-- Perfil Profesional -->
                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-6 h-6 bg-cyan-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-3.5 h-3.5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <h4 class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Perfil Profesional</h4>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed" x-text="activeDoctor?.biografia"></p>
                </div>

                <!-- Formación Académica -->
                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                        </div>
                        <h4 class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Formación Académica</h4>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed" x-text="activeDoctor?.estudios"></p>
                </div>
            </div>

            <!-- CTA FIJO AL FONDO -->
            <div class="flex-shrink-0 p-4 border-t border-slate-100 bg-white grid grid-cols-2 gap-3">
                <a :href="'{{ route('reserva.index') }}?medico_id=' + activeDoctor?.id"
                   class="flex items-center justify-center gap-2 px-4 py-3.5 bg-cyan-600 text-white text-xs font-black rounded-2xl shadow-lg shadow-cyan-200/50 hover:bg-cyan-700 transition-all active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Agendar Cita
                </a>
                <a href="https://wa.me/{{ $config['telefono'] }}" target="_blank"
                   class="flex items-center justify-center gap-2 px-4 py-3.5 bg-emerald-500 text-white text-xs font-black rounded-2xl shadow-lg shadow-emerald-200/50 hover:bg-emerald-600 transition-all active:scale-95">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.407 3.481 2.241 2.242 3.48 5.226 3.481 8.408-.003 6.555-5.338 11.891-11.893 11.891-2.007-.001-3.967-.506-5.717-1.464l-6.271 1.684zm6.754-3.371l.385.229c1.414.843 3.033 1.288 4.693 1.289h.004c5.454 0 9.893-4.439 9.896-9.895 0-2.643-1.029-5.128-2.9-6.999-1.87-1.871-4.354-2.9-6.997-2.902-5.456 0-9.896 4.44-9.899 9.897 0 1.742.457 3.438 1.321 4.931l.244.421-1.111 4.06 4.155-1.112z"/></svg>
                    WhatsApp
                </a>
            </div>
        </div>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</section>
