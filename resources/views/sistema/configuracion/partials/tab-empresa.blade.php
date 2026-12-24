{{-- ===== TAB: DATOS DE EMPRESA ===== --}}
<div x-show="tab === 'empresa'" x-transition>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-base font-semibold text-gray-800 mb-5 flex items-center gap-2">
            <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            Información General de la Clínica
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- Nombre --}}
            <div class="md:col-span-2">
                <label for="empresa_nombre" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                    Nombre de la Empresa / Clínica <span class="text-red-500">*</span>
                </label>
                <input type="text" name="empresa_nombre" id="empresa_nombre"
                    value="{{ old('empresa_nombre', $config['empresa_nombre']) }}"
                    class="w-full border border-gray-200 text-gray-800 placeholder-gray-400 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition-all"
                    placeholder="Ej: Clínica MorConsul S.A.C.">
                @error('empresa_nombre')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- RUC --}}
            <div>
                <label for="empresa_ruc" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">RUC / NIT</label>
                <input type="text" name="empresa_ruc" id="empresa_ruc"
                    value="{{ old('empresa_ruc', $config['empresa_ruc']) }}"
                    class="w-full border border-gray-200 text-gray-800 placeholder-gray-400 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition-all"
                    placeholder="Ej: 20512345678">
            </div>

            {{-- Teléfono --}}
            <div>
                <label for="empresa_telefono" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Teléfono</label>
                <input type="text" name="empresa_telefono" id="empresa_telefono"
                    value="{{ old('empresa_telefono', $config['empresa_telefono']) }}"
                    class="w-full border border-gray-200 text-gray-800 placeholder-gray-400 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition-all"
                    placeholder="Ej: +51 999 888 777">
            </div>

            {{-- Email --}}
            <div>
                <label for="empresa_email" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Correo Electrónico</label>
                <input type="email" name="empresa_email" id="empresa_email"
                    value="{{ old('empresa_email', $config['empresa_email']) }}"
                    class="w-full border border-gray-200 text-gray-800 placeholder-gray-400 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition-all"
                    placeholder="Ej: contacto@clinica.com">
            </div>

            {{-- Dirección --}}
            <div class="md:col-span-2">
                <label for="empresa_direccion" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Dirección</label>
                <textarea name="empresa_direccion" id="empresa_direccion" rows="2"
                    class="w-full border border-gray-200 text-gray-800 placeholder-gray-400 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-violet-400 focus:ring-2 focus:ring-violet-100 transition-all resize-none"
                    placeholder="Ej: Av. Lima 123, San Isidro, Lima">{{ old('empresa_direccion', $config['empresa_direccion']) }}</textarea>
            </div>

        </div>

        <div class="mt-8 border-t border-gray-100 pt-8">
            <h3 class="text-base font-semibold text-gray-800 mb-5 flex items-center gap-2">
                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>
                Redes Sociales y WhatsApp
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- WhatsApp --}}
                <div>
                    <label for="empresa_whatsapp" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">WhatsApp (Línea Directa)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </div>
                        <input type="text" name="empresa_whatsapp" id="empresa_whatsapp"
                            value="{{ old('empresa_whatsapp', $config['empresa_whatsapp']) }}"
                            class="w-full pl-10 border border-gray-200 text-gray-800 placeholder-gray-400 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100 transition-all"
                            placeholder="Ej: +51999888777 (Sólo números)">
                    </div>
                </div>

                {{-- Facebook --}}
                <div>
                    <label for="empresa_facebook" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Link de Facebook</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </div>
                        <input type="url" name="empresa_facebook" id="empresa_facebook"
                            value="{{ old('empresa_facebook', $config['empresa_facebook']) }}"
                            class="w-full pl-10 border border-gray-200 text-gray-800 placeholder-gray-400 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition-all"
                            placeholder="https://facebook.com/tu-clinica">
                    </div>
                </div>

                {{-- Instagram --}}
                <div>
                    <label for="empresa_instagram" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Link de Instagram</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-pink-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        </div>
                        <input type="url" name="empresa_instagram" id="empresa_instagram"
                            value="{{ old('empresa_instagram', $config['empresa_instagram']) }}"
                            class="w-full pl-10 border border-gray-200 text-gray-800 placeholder-gray-400 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100 transition-all"
                            placeholder="https://instagram.com/tu-clinica">
                    </div>
                </div>

                {{-- TikTok --}}
                <div>
                    <label for="empresa_tiktok" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Link de TikTok</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-800" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.56-.5 3.14-1.39 4.41-1.38 1.95-3.66 3.09-5.96 3.1-2.07.01-4.08-.8-5.46-2.26-1.28-1.35-1.93-3.15-1.89-4.99.1-2.9 1.83-5.48 4.62-6.38 1.18-.38 2.45-.44 3.66-.23.11-1.33.02-2.67.06-4.01-1.81-.13-3.67.12-5.3.93-2.18 1.08-3.9 3.03-4.52 5.37-.58 2.15-.36 4.48.56 6.47 1.1 2.37 3.25 4.16 5.8 4.68 2.65.54 5.48.04 7.69-1.46 2.03-1.38 3.39-3.52 3.67-5.94.34-3.11.09-6.24.16-9.35z"/></svg>
                        </div>
                        <input type="url" name="empresa_tiktok" id="empresa_tiktok"
                            value="{{ old('empresa_tiktok', $config['empresa_tiktok']) }}"
                            class="w-full pl-10 border border-gray-200 text-gray-800 placeholder-gray-400 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-gray-800 focus:ring-2 focus:ring-gray-200 transition-all"
                            placeholder="https://tiktok.com/@tu-clinica">
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
