<section id="inicio" class="relative overflow-hidden min-h-screen flex items-center pt-24 pb-16 sm:pt-32 lg:pt-36 sm:pb-32 bg-white">
    <!-- Fondo Mesh Gradient Super Vibrante -->
    <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
        <!-- Gran resplandor cyan vibrante arriba a la derecha -->
        <div class="absolute top-[-25%] right-[-20%] w-[85%] h-[85%] rounded-full bg-cyan-400/60 blur-[180px]"></div>
        <!-- Resplandor azul profundo abajo a la izquierda -->
        <div class="absolute bottom-[-25%] left-[-20%] w-[75%] h-[75%] rounded-full bg-blue-400/60 blur-[160px]"></div>
        <!-- Mancha central violeta/indigo para profundidad tridimensional -->
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[55%] h-[55%] rounded-full bg-indigo-300/40 blur-[140px]"></div>
        <!-- Resplandor extra sky intenso en el centro superior -->
        <div class="absolute top-[5%] left-1/3 w-[50%] h-[50%] rounded-full bg-sky-300/70 blur-[120px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 -translate-y-12 sm:-translate-y-16 lg:-translate-y-24 mt-2">
        <div class="lg:grid lg:grid-cols-12 lg:gap-12 items-center">
            <div class="text-center lg:text-left md:max-w-2xl md:mx-auto lg:col-span-6 reveal pt-2 lg:pt-6" 
                 x-data="{ 
                    activeSlide: 0, 
                    slides: {{ json_encode($config['hero_slides']) }} 
                 }"
                 x-init="setInterval(() => activeSlide = (activeSlide + 1) % slides.length, 6000)">
                
                <div class="min-h-[14rem] sm:min-h-[18rem] lg:min-h-[20rem] flex flex-col justify-center items-center lg:items-start translate-y-0 opacity-100 transition-all duration-1000">
                    <!-- Badge Móvil Persistente: Carrusel Horizontal Infinito -->
                    <div class="sm:hidden mb-4 overflow-hidden w-full max-w-[320px] mx-auto py-1">
                        <div class="flex animate-marquee-fast whitespace-nowrap items-center w-max">
                            <div class="flex items-center gap-4 px-2 text-[10px] font-black text-slate-800/50 uppercase tracking-[0.15em]">
                                <span>Salud y Bienestar</span> <span class="text-cyan-500/30">|</span>
                                <span>Tecnología Avanzada</span> <span class="text-cyan-500/30">|</span>
                                <span>Médicos de Élite</span> <span class="text-cyan-500/30">|</span>
                                <span>Confianza y Seguridad</span> <span class="text-cyan-500/30">|</span>
                            </div>
                            <div class="flex items-center gap-4 px-2 text-[10px] font-black text-slate-800/50 uppercase tracking-[0.15em]">
                                <span>Salud y Bienestar</span> <span class="text-cyan-500/30">|</span>
                                <span>Tecnología Avanzada</span> <span class="text-cyan-500/30">|</span>
                                <span>Médicos de Élite</span> <span class="text-cyan-500/30">|</span>
                                <span>Confianza y Seguridad</span> <span class="text-cyan-500/30">|</span>
                            </div>
                        </div>
                    </div>

                    <template x-for="(slide, index) in slides" :key="index">
                        <div x-show="activeSlide === index"
                             x-transition:enter="transition ease-out duration-700"
                             x-transition:enter-start="opacity-0 translate-y-8"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-300 absolute"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-8"
                             class="w-full">
                            
                            <!-- Badge Desktop/Tablet Original -->
                            <span class="hidden sm:inline-flex items-center px-4 py-1.5 rounded-full text-[10px] sm:text-xs font-bold bg-cyan-100 text-cyan-700 mb-6 uppercase tracking-wider">
                                <span class="flex h-2 w-2 rounded-full bg-cyan-500 mr-2 animate-ping"></span>
                                <span x-text="slide.pre"></span>
                            </span>
                            
                            <h1 class="text-4xl tracking-tight font-black text-slate-900 sm:text-6xl lg:text-5xl xl:text-7xl leading-[1.15] sm:leading-[1.1]">
                                <span class="block" x-text="slide.main"></span>
                                <span class="block text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-blue-500" x-text="slide.highlight"></span>
                            </h1>
                            
                            <p class="mt-4 sm:mt-6 text-base sm:text-xl lg:text-lg xl:text-xl text-slate-500 leading-relaxed max-w-lg mx-auto lg:ml-0" x-text="slide.desc">
                            </p>
                        </div>
                    </template>
                </div>

                <!-- Indicadores -->
                <div class="flex space-x-3 mt-6 sm:mt-4 mb-8 justify-center lg:justify-start">
                    <template x-for="(slide, index) in slides" :key="index">
                        <button @click="activeSlide = index" 
                                class="h-1.5 rounded-full transition-all duration-500"
                                :class="activeSlide === index ? 'w-10 bg-cyan-600' : 'w-4 bg-slate-200 hover:bg-slate-300'"></button>
                    </template>
                </div>

                <div class="mt-8 flex flex-col sm:flex-row justify-center lg:justify-start gap-4 px-4 sm:px-0">
                    <a href="{{ route('reserva.index') }}" class="group relative inline-flex items-center justify-center px-8 py-4 font-bold text-white transition-all duration-200 bg-cyan-600 rounded-2xl shadow-xl shadow-cyan-200 hover:bg-cyan-700 transform hover:-translate-y-1 w-full sm:w-auto text-base">
                        Agendar Cita Online
                        <svg class="w-5 h-5 ml-2 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                    <a href="#especialidades" class="flex items-center justify-center px-8 py-4 text-base font-bold text-slate-700 bg-white border-2 border-slate-100 rounded-2xl hover:bg-slate-50 hover:border-slate-200 transition-all transform hover:-translate-y-1 shadow-sm w-full sm:w-auto">
                        Nuestros Servicios
                    </a>
                </div>

                <div class="mt-10 sm:mt-12 flex flex-col sm:flex-row items-center gap-6 justify-center lg:justify-start">
                    <div class="flex -space-x-3">
                        @foreach([1,2,3,4] as $i)
                        <img class="inline-block h-10 w-10 sm:h-12 sm:w-12 rounded-full ring-4 ring-white object-cover shadow-sm" src="https://i.pravatar.cc/100?u={{ $i }}" alt="Paciente {{ $i }}">
                        @endforeach
                    </div>
                    <div class="hidden sm:block h-10 w-px bg-slate-200"></div>
                    <div class="text-center sm:text-left">
                        <p class="text-sm font-bold text-slate-900">+5,000 Pacientes Atendidos</p>
                        <div class="flex items-center justify-center sm:justify-start text-amber-400">
                            @foreach(range(1,5) as $star)
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endforeach
                            <span class="ml-2 text-xs font-bold text-slate-400 italic">4.9/5 valoración</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 sm:mt-12 lg:mt-8 lg:col-span-6 relative reveal">
                <div class="relative animate-float">
                    <div class="relative mx-auto w-full max-w-[280px] sm:max-w-none aspect-square group">
                        @if($config['hero_image'])
                            <img class="w-full h-full object-contain transition-transform duration-700 group-hover:scale-105 drop-shadow-2xl"
                                src="{{ $config['hero_image'] }}"
                                alt="{{ $config['nombre'] }}">
                        @else
                            <img class="w-full h-full object-contain transition-transform duration-700 group-hover:scale-105 drop-shadow-2xl"
                                src="https://images.unsplash.com/photo-1551076805-e1869033e561?q=80&w=1000&auto=format&fit=crop"
                                alt="Atención Médica Profesional">
                        @endif

                        <!-- Badge con Carrusel Infinito y Sombra Hiperrealista -->
                        <div class="absolute -bottom-6 sm:-bottom-10 left-0 right-0 mx-2 sm:mx-6 bg-white/70 backdrop-blur-xl py-3 sm:py-4 rounded-2xl sm:rounded-3xl shadow-[0_20px_50px_-12px_rgba(0,0,0,0.15)] sm:shadow-[0_45px_100px_-20px_rgba(0,0,0,0.3)] border border-white/60 overflow-hidden transition-all duration-500 hover:shadow-[0_30px_60px_-15px_rgba(0,0,0,0.2)]">
                            <div class="flex animate-marquee whitespace-nowrap items-center w-max">
                                <!-- Bloque de Mensajes (Repetido dos veces para el bucle infinito) -->
                                @foreach([1, 2] as $repeat)
                                    <div class="flex items-center gap-8 sm:gap-16 px-6 sm:px-12">
                                        @foreach($config['marquee'] as $item)
                                            <div class="flex items-center gap-3 sm:gap-4">
                                                @if($item['type'] === 'promo')
                                                    <span class="px-2 py-0.5 sm:px-2.5 sm:py-1 bg-red-500 text-white text-[9px] sm:text-[10px] font-black rounded-lg shadow-sm shadow-red-200 uppercase tracking-tighter">🔥 Promo</span>
                                                @elseif($item['type'] === 'salud')
                                                    <span class="px-2 py-0.5 sm:px-2.5 sm:py-1 bg-blue-500 text-white text-[9px] sm:text-[10px] font-black rounded-lg shadow-sm shadow-blue-200 uppercase tracking-tighter">🛡️ Salud</span>
                                                @else
                                                    <span class="px-2 py-0.5 sm:px-2.5 sm:py-1 bg-green-500 text-white text-[9px] sm:text-[10px] font-black rounded-lg shadow-sm shadow-green-200 uppercase tracking-tighter">⭐ Éxito</span>
                                                @endif
                                                <span class="text-slate-900 font-black text-xs sm:text-sm tracking-tight">{{ $item['text'] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            animation: marquee 30s linear infinite;
        }
        .animate-marquee-fast {
            animation: marquee 15s linear infinite;
        }
        .animate-marquee:hover, .animate-marquee-fast:hover {
            animation-play-state: paused;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
    </style>
</section>