<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Notificaciones --}}
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-400 p-4 rounded-r-xl shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="flex-shrink-0 w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-emerald-800">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-black text-gray-800">Parámetros del Sistema</h2>
                    <p class="text-sm text-gray-400 mt-1">Configura la identidad, apariencia y contenido público de tu clínica.</p>
                </div>
                <div class="hidden md:flex items-center gap-3 bg-white p-1.5 rounded-2xl border border-gray-100 shadow-sm">
                    <span class="px-3 py-1.5 bg-violet-50 text-violet-600 text-[10px] font-bold rounded-xl uppercase tracking-wider">Módulo Admin</span>
                    <span class="px-3 py-1.5 bg-gray-50 text-gray-400 text-[10px] font-bold rounded-xl uppercase tracking-wider">v2.1</span>
                </div>
            </div>

            <form action="{{ route('configuracion.update') }}" method="POST" enctype="multipart/form-data" 
                  x-data="configManager()" class="relative">
                @csrf
                @method('PUT')

                {{-- Navegación Lateral (Fija en Escritorio) --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    
                    <div class="lg:col-span-3 space-y-2">
                        <button type="button" @click="tab = 'empresa'"
                            :class="tab === 'empresa' ? 'bg-violet-600 text-white shadow-lg shadow-violet-200 ring-4 ring-violet-50' : 'bg-white text-gray-500 hover:bg-gray-50 border border-gray-100'"
                            class="w-full flex items-center gap-3 px-5 py-4 rounded-2xl transition-all duration-300 group">
                            <div :class="tab === 'empresa' ? 'bg-white/20' : 'bg-violet-50 group-hover:bg-violet-100'" class="w-10 h-10 rounded-xl flex items-center justify-center transition-colors">
                                <svg class="w-5 h-5" :class="tab === 'empresa' ? 'text-white' : 'text-violet-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </div>
                            <div class="text-left">
                                <p class="text-sm font-bold">Empresa</p>
                                <p class="text-[10px] opacity-70 font-medium">Datos generales</p>
                            </div>
                        </button>

                        <button type="button" @click="tab = 'imagenes'"
                            :class="tab === 'imagenes' ? 'bg-violet-600 text-white shadow-lg shadow-violet-200 ring-4 ring-violet-50' : 'bg-white text-gray-500 hover:bg-gray-50 border border-gray-100'"
                            class="w-full flex items-center gap-3 px-5 py-4 rounded-2xl transition-all duration-300 group">
                            <div :class="tab === 'imagenes' ? 'bg-white/20' : 'bg-blue-50 group-hover:bg-blue-100'" class="w-10 h-10 rounded-xl flex items-center justify-center transition-colors">
                                <svg class="w-5 h-5" :class="tab === 'imagenes' ? 'text-white' : 'text-blue-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="text-left">
                                <p class="text-sm font-bold">Imágenes</p>
                                <p class="text-[10px] opacity-70 font-medium">Logos y carrusel</p>
                            </div>
                        </button>

                        <button type="button" @click="tab = 'landing'"
                            :class="tab === 'landing' ? 'bg-violet-600 text-white shadow-lg shadow-violet-200 ring-4 ring-violet-50' : 'bg-white text-gray-500 hover:bg-gray-50 border border-gray-100'"
                            class="w-full flex items-center gap-3 px-5 py-4 rounded-2xl transition-all duration-300 group">
                            <div :class="tab === 'landing' ? 'bg-white/20' : 'bg-orange-50 group-hover:bg-orange-100'" class="w-10 h-10 rounded-xl flex items-center justify-center transition-colors">
                                <svg class="w-5 h-5" :class="tab === 'landing' ? 'text-white' : 'text-orange-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <div class="text-left">
                                <p class="text-sm font-bold">Landing Page</p>
                                <p class="text-[10px] opacity-70 font-medium">Contenido público</p>
                            </div>
                        </button>

                        <div class="flex justify-end pt-4">
                            <button type="submit" id="btn-guardar"
                                class="w-full flex items-center justify-center gap-2 px-8 py-4 bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-500 hover:to-purple-500 text-white text-sm font-black rounded-[1.5rem] transition-all shadow-xl shadow-violet-200 hover:shadow-violet-300 active:scale-95">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Guardar Cambios
                            </button>
                        </div>
                    </div>

                    {{-- Contenido de las Pestañas --}}
                    <div class="lg:col-span-9">
                        @include('sistema.configuracion.partials.tab-empresa')
                        @include('sistema.configuracion.partials.tab-imagenes')
                        @include('sistema.configuracion.partials.tab-landing')
                    </div>
                </div>
            </form>
        </div>
    </div>

    @include('sistema.configuracion.partials.scripts')

</x-app-layout>
