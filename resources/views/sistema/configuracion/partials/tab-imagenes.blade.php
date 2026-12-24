{{-- ===== TAB: IMÁGENES Y LOGO ===== --}}
<div x-show="tab === 'imagenes'" x-transition>
    <div class="space-y-6">

        {{-- === LOGO PRINCIPAL === --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-base font-semibold text-gray-800 mb-1 flex items-center gap-2">
                <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Logo Principal
            </h3>
            <p class="text-gray-400 text-xs mb-5">Aparece en la barra lateral y documentos. Recomendado: PNG transparente, máx. 2MB.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                {{-- Preview --}}
                <div class="flex flex-col items-center gap-3">
                    <div class="w-48 h-32 rounded-xl border-2 border-dashed border-gray-200 flex items-center justify-center bg-gray-50 overflow-hidden">
                        @if($config['logo_url'])
                            <img id="logo-preview" src="{{ $config['logo_url'] }}" alt="Logo actual" class="max-h-full max-w-full object-contain p-2">
                        @else
                            <div id="logo-placeholder" class="flex flex-col items-center gap-2 text-gray-300">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-xs">Sin logo</span>
                            </div>
                            <img id="logo-preview" class="hidden max-h-full max-w-full object-contain p-2" alt="Vista previa">
                        @endif
                    </div>
                    @if($config['logo_url'])
                        <button type="button" onclick="if(confirm('¿Eliminar el logo actual?')) document.getElementById('form-delete-logo').submit();"
                            class="text-xs text-red-500 hover:text-red-700 flex items-center gap-1 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Eliminar logo
                        </button>
                    @endif
                </div>

                {{-- Zona de carga --}}
                <div>
                    <label for="logo-input"
                        class="group flex flex-col items-center justify-center gap-3 w-full h-36 border-2 border-dashed border-gray-200 hover:border-violet-400 rounded-xl cursor-pointer bg-gray-50 hover:bg-violet-50 transition-all">
                        <div class="w-10 h-10 rounded-full bg-violet-100 group-hover:bg-violet-200 flex items-center justify-center transition-all">
                            <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-gray-500 group-hover:text-gray-700 transition-colors">
                                <span class="font-semibold text-violet-600">Haz clic para subir</span> o arrastra aquí
                            </p>
                            <p class="text-xs text-gray-400 mt-0.5">PNG, JPG, SVG, WEBP — Máx. 2MB</p>
                        </div>
                    </label>
                    <input type="file" id="logo-input" name="logo" accept="image/*" class="hidden"
                        onchange="previewImage(this, 'logo-preview', 'logo-placeholder', 'logo-filename')">
                    <p id="logo-filename" class="text-xs text-gray-400 mt-2 text-center"></p>
                </div>
            </div>
        </div>

        {{-- === IMÁGENES DE LOGIN === --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-base font-semibold text-gray-800 mb-1 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
                Imágenes del Carrusel de Login
            </h3>
            <p class="text-gray-400 text-xs mb-5">Se muestran intercaladas automáticamente en el inicio de sesión. Puedes subir hasta 5 imágenes. Recomendado: 1200×800px, máx. 5MB cada una.</p>

            @php
                $carruselUrls = json_decode(App\Models\Configuracion::get('login_imagenes_urls', '[]'), true) ?: [];
                $antiguaImagen = App\Models\Configuracion::get('login_imagen_url');
            @endphp

            @if(count($carruselUrls) > 0)
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
                    @foreach($carruselUrls as $index => $url)
                        <div class="relative group rounded-xl overflow-hidden border border-gray-200 aspect-video">
                            <img src="{{ $url }}" class="w-full h-full object-cover" alt="Carrusel {{ $index + 1 }}">
                            <button type="button" onclick="if(confirm('¿Eliminar esta imagen del carrusel?')) document.getElementById('form-delete-carrusel-{{ $index }}').submit();"
                                class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center text-white text-xs font-semibold gap-1">
                                <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Eliminar
                            </button>
                        </div>
                    @endforeach
                </div>
            @elseif($antiguaImagen)
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="relative group rounded-xl overflow-hidden border border-gray-200 aspect-video max-w-[200px]">
                        <img src="{{ $antiguaImagen }}" class="w-full h-full object-cover">
                        <button type="button" onclick="if(confirm('¿Eliminar esta imagen antigua?')) document.getElementById('form-delete-login').submit();"
                            class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center text-white text-xs font-semibold gap-1">
                            <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Eliminar
                        </button>
                    </div>
                </div>
                <p class="text-xs text-amber-600 mb-4 bg-amber-50 p-3 rounded-lg border border-amber-200">Tienes una imagen en formato antiguo de 1 elemento. Sube imágenes nuevas para activar el carrusel.</p>
            @endif

            @if(count($carruselUrls) < 5)
                <div>
                    <label for="login-input"
                        class="group flex flex-col items-center justify-center gap-3 w-full h-36 border-2 border-dashed border-gray-200 hover:border-blue-400 rounded-xl cursor-pointer bg-gray-50 hover:bg-blue-50 transition-all">
                        <div class="w-10 h-10 rounded-full bg-blue-100 group-hover:bg-blue-200 flex items-center justify-center transition-all">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-gray-500 group-hover:text-gray-700 transition-colors">
                                <span class="font-semibold text-blue-600">Sube imágenes al carrusel</span> o arrástralas aquí
                            </p>
                            <p class="text-xs text-gray-400 mt-0.5">Puedes elegir múltiples archivos seleccionándolos al mismo tiempo</p>
                        </div>
                    </label>
                    <input type="file" id="login-input" name="login_imagenes[]" multiple accept="image/*" class="hidden"
                        onchange="document.getElementById('login-filename').textContent = '📸 ' + this.files.length + ' imágenes listas para guardar'">
                    <p id="login-filename" class="text-xs text-blue-600 font-semibold mt-2 text-center"></p>
                </div>
            @else
                <div class="p-4 bg-gray-50 border border-gray-200 rounded-xl text-center text-sm text-gray-500 font-medium">
                    Has alcanzado el límite máximo de 5 imágenes seguras.
                </div>
            @endif
        </div>

        {{-- === FAVICON === --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-base font-semibold text-gray-800 mb-1 flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                </svg>
                Favicon del Sitio
            </h3>
            <p class="text-gray-400 text-xs mb-5">Ícono en la pestaña del navegador. Recomendado: PNG 32×32px, máx. 512KB.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                {{-- Preview --}}
                <div class="flex flex-col items-center gap-2">
                    <div class="w-20 h-20 rounded-xl border-2 border-dashed border-gray-200 flex items-center justify-center bg-gray-50 overflow-hidden">
                        @if($config['favicon_url'])
                            <img id="favicon-preview" src="{{ $config['favicon_url'] }}" alt="Favicon" class="max-h-full max-w-full object-contain p-1">
                        @else
                            <div id="favicon-placeholder" class="flex flex-col items-center text-gray-300">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                </svg>
                            </div>
                            <img id="favicon-preview" class="hidden max-h-full max-w-full object-contain p-1" alt="Vista previa favicon">
                        @endif
                    </div>
                    <span class="text-xs text-gray-400">32×32 px</span>
                </div>

                {{-- Zona de carga --}}
                <div>
                    <label for="favicon-input"
                        class="group flex flex-col items-center justify-center gap-3 w-full h-28 border-2 border-dashed border-gray-200 hover:border-amber-400 rounded-xl cursor-pointer bg-gray-50 hover:bg-amber-50 transition-all">
                        <div class="w-8 h-8 rounded-full bg-amber-100 group-hover:bg-amber-200 flex items-center justify-center transition-all">
                            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-gray-500 group-hover:text-gray-700 transition-colors">
                                <span class="font-semibold text-amber-600">Subir favicon</span>
                            </p>
                            <p class="text-xs text-gray-400 mt-0.5">PNG, ICO — Máx. 512KB</p>
                        </div>
                    </label>
                    <input type="file" id="favicon-input" name="favicon" accept="image/*,.ico" class="hidden"
                        onchange="previewImage(this, 'favicon-preview', 'favicon-placeholder', 'favicon-filename')">
                    <p id="favicon-filename" class="text-xs text-gray-400 mt-2 text-center"></p>
                </div>
            </div>
        </div>

    </div>
</div>
