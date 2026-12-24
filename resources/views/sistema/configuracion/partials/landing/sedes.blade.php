{{-- SUBTAB: SEDES --}}
<div x-show="subtab === 'sedes'" x-transition>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Sección: Nuestras Sedes
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Subtítulo (Badge)</label>
                <input type="text" name="landing_sedes_subtitulo" value="{{ $config['landing_sedes_subtitulo'] }}" class="w-full border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-100 focus:border-emerald-400 transition-all shadow-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Título Principal</label>
                <input type="text" name="landing_sedes_titulo" value="{{ $config['landing_sedes_titulo'] }}" class="w-full border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-100 focus:border-emerald-400 transition-all shadow-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Descripción de la Sección</label>
                <textarea name="landing_sedes_desc" rows="3" class="w-full border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-100 focus:border-emerald-400 transition-all shadow-sm resize-none">{{ $config['landing_sedes_desc'] }}</textarea>
            </div>
        </div>
    </div>
</div>
