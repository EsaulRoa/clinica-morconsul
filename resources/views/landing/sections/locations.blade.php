<section id="sedes" class="py-24 bg-white relative overflow-hidden" 
         x-data="{ 
            activeSedeId: {{ $sucursales->first()->id ?? 0 }},
            activeMap: 'https://www.google.com/maps?q={{ urlencode($sucursales->first()->direccion ?? 'Lima, Peru') }}&output=embed',
            activeImage: '{{ $sucursales->first()->imagen_url ?? 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&q=80&w=1200' }}'
         }">
    
    <!-- Fondo Mesh Gradient -->
    <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden text-cyan-400">
        <div class="absolute top-[-25%] right-[-20%] w-[85%] h-[85%] rounded-full bg-cyan-400/30 blur-[180px]"></div>
        <div class="absolute bottom-[-25%] left-[-20%] w-[75%] h-[75%] rounded-full bg-blue-400/30 blur-[160px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:grid lg:grid-cols-12 lg:gap-16 items-start relative z-10">
            <div class="lg:col-span-5 mb-12 lg:mb-0 reveal">
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-cyan-50 text-cyan-600 mb-4 uppercase tracking-widest">
                    {{ $config['sedes_subtitulo'] }}
                </span>
                <h2 class="text-3xl font-black text-slate-900 sm:text-4xl tracking-tight">
                    @php
                        $tituloSedes = $config['sedes_titulo'];
                        $palabrasSed = explode(' ', $tituloSedes);
                        $ultimaPalabraSed = array_pop($palabrasSed);
                        $restoTituloSed = implode(' ', $palabrasSed);
                    @endphp
                    {{ $restoTituloSed }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-blue-600">{{ $ultimaPalabraSed }}</span>
                </h2>
                <p class="mt-4 text-lg text-slate-500 leading-relaxed">
                    {{ $config['sedes_desc'] }}
                </p>

                <div class="mt-10 space-y-4">
                    @forelse($sucursales as $sucursal)
                        @php
                            // Lógica simple para 'Abierto ahora' (Mejora 2)
                            // Si es 24 horas siempre está abierto. Si no, simulamos basado en horario laboral estándar.
                            $is24h = str_contains(strtolower($sucursal->horario), '24 horas');
                            $isOpen = $is24h || (date('H') >= 8 && date('H') < 20 && date('N') <= 6);
                        @endphp
                        <div @click="activeSedeId = {{ $sucursal->id }}; 
                                     activeMap = 'https://www.google.com/maps?q={{ urlencode($sucursal->direccion) }}&output=embed';
                                     activeImage = '{{ $sucursal->imagen_url }}'"
                             class="flex items-start gap-4 p-5 rounded-3xl border-2 transition-all cursor-pointer group relative overflow-hidden"
                             :class="activeSedeId === {{ $sucursal->id }} ? 'bg-white border-cyan-500 shadow-xl shadow-cyan-100/50 scale-[1.02]' : 'bg-white/60 border-slate-100 hover:border-cyan-200 shadow-sm'">
                            
                            <!-- Foto de la Sede (Mejora 3) -->
                            <div class="w-20 h-20 rounded-2xl overflow-hidden flex-shrink-0 shadow-inner border border-slate-100">
                                <img src="{{ $sucursal->imagen_url ?? 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&q=80&w=400' }}" 
                                     class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500" 
                                     alt="{{ $sucursal->nombre }}">
                            </div>

                            <div class="flex-grow">
                                <div class="flex justify-between items-start">
                                    <h4 class="text-lg font-black transition-colors"
                                        :class="activeSedeId === {{ $sucursal->id }} ? 'text-cyan-600' : 'text-slate-900'">
                                        {{ $sucursal->nombre }}
                                    </h4>
                                    <!-- Estado Dinámico (Mejora 2) -->
                                    <span class="flex items-center gap-1.5 px-2 py-0.5 rounded-full {{ $isOpen ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-50 text-slate-500' }} text-[10px] font-black uppercase tracking-tighter">
                                        <span class="flex h-1.5 w-1.5 rounded-full {{ $isOpen ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400' }}"></span>
                                        {{ $isOpen ? 'Abierto' : 'Cerrado' }}
                                    </span>
                                </div>
                                <p class="text-slate-500 text-sm mt-1 leading-tight font-medium">{{ $sucursal->direccion }}</p>
                                
                                <!-- Horario (Mejora 2) -->
                                <div class="mt-3 flex items-center gap-2 text-slate-400 text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="font-bold">{{ $sucursal->horario ?: 'Lunes a Sábado: 8:00 AM - 8:00 PM' }}</span>
                                </div>

                                <div class="mt-4 flex items-center gap-6">
                                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($sucursal->direccion) }}" 
                                       target="_blank" @click.stop
                                       class="group/link text-cyan-600 text-xs font-black flex items-center gap-1.5 hover:underline">
                                        <div class="p-1.5 bg-cyan-50 rounded-lg group-hover/link:bg-cyan-600 group-hover/link:text-white transition-colors">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                        </div>
                                        ¿Cómo llegar?
                                    </a>
                                    <a href="tel:{{ $sucursal->telefono ?? $config['telefono'] }}" 
                                       target="_blank" @click.stop
                                       class="group/link text-slate-500 text-xs font-black flex items-center gap-1.5 hover:text-cyan-600 transition-colors">
                                        <div class="p-1.5 bg-slate-50 rounded-lg group-hover/link:bg-cyan-50 group-hover/link:text-cyan-600 transition-colors">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                        </div>
                                        Llamar
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
                            <p class="text-slate-500 font-bold">Próximamente nuevas sedes.</p>
                        </div>
                    @endforelse
                </div>
            </div>
            
            <div class="lg:col-span-7 relative reveal sticky top-24">
                <!-- Imagen Ampliada de la Sede (Mejora 3) -->
                <div class="mb-6 rounded-[3rem] overflow-hidden h-64 md:h-80 shadow-2xl relative group border-4 border-white">
                    <img :src="activeImage" 
                         class="w-full h-full object-cover transition-all duration-1000 transform group-hover:scale-105" 
                         alt="Vista de la sede">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex items-end p-10">
                        <div>
                            <span class="inline-block px-3 py-1 bg-cyan-500 text-white text-[10px] font-black rounded-lg mb-3 uppercase tracking-widest">Excelencia Médica</span>
                            <h3 class="text-white font-black text-3xl tracking-tight">Instalaciones de Primer Nivel</h3>
                        </div>
                    </div>
                </div>

                <!-- Mapa Interactivo (Mejora 1) -->
                <div class="relative z-10 rounded-[3rem] overflow-hidden shadow-[0_50px_100px_-20px_rgba(0,0,0,0.3)] border-8 border-white bg-white group">
                    <div class="bg-slate-200 aspect-[16/10] relative overflow-hidden">
                         <iframe 
                             :src="activeMap"
                             class="w-full h-full border-0 transition-all duration-700" 
                             :class="activeSedeId ? 'opacity-100' : 'opacity-50'"
                             allowfullscreen="" 
                             loading="lazy">
                         </iframe>
                         <!-- Overlay decorativo -->
                         <div class="absolute inset-0 pointer-events-none ring-1 ring-black/5 inset-0 rounded-[2.5rem]"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
