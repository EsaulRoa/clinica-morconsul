<div x-show="tab === 'landing'" x-transition>
    
    {{-- Navegación de Sub-pestañas --}}
    <div class="flex flex-wrap gap-2 mb-6 bg-gray-50 p-1.5 rounded-xl border border-gray-100">
        <button type="button" @click="subtab = 'hero'"
            :class="subtab === 'hero' ? 'bg-white text-violet-600 shadow-sm ring-1 ring-black/5' : 'text-gray-500 hover:text-gray-700'"
            class="flex-1 py-2 text-xs font-bold rounded-lg transition-all flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Inicio (Hero)
        </button>
        <button type="button" @click="subtab = 'servicios'"
            :class="subtab === 'servicios' ? 'bg-white text-cyan-600 shadow-sm ring-1 ring-black/5' : 'text-gray-500 hover:text-gray-700'"
            class="flex-1 py-2 text-xs font-bold rounded-lg transition-all flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
            Servicios
        </button>
        <button type="button" @click="subtab = 'medicos'"
            :class="subtab === 'medicos' ? 'bg-white text-blue-600 shadow-sm ring-1 ring-black/5' : 'text-gray-500 hover:text-gray-700'"
            class="flex-1 py-2 text-xs font-bold rounded-lg transition-all flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Médicos
        </button>
        <button type="button" @click="subtab = 'sedes'"
            :class="subtab === 'sedes' ? 'bg-white text-emerald-600 shadow-sm ring-1 ring-black/5' : 'text-gray-500 hover:text-gray-700'"
            class="flex-1 py-2 text-xs font-bold rounded-lg transition-all flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Sedes
        </button>
    </div>

    @include('sistema.configuracion.partials.landing.hero')
    @include('sistema.configuracion.partials.landing.servicios')
    @include('sistema.configuracion.partials.landing.medicos')
    @include('sistema.configuracion.partials.landing.sedes')

</div>
