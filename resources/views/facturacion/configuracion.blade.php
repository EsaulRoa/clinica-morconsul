<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center py-1">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-primary rounded-xl text-white shadow-lg shadow-blue-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <h2 class="text-xl font-black text-gray-800 uppercase tracking-tighter">Configuración SUNAT</h2>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Info de Ayuda -->
                <div class="col-span-1 space-y-4">
                    <h3 class="text-lg font-black text-gray-800 uppercase tracking-tight">Estado del Certificado</h3>
                    <p class="text-xs text-gray-500 leading-relaxed font-medium">
                        Para emitir comprobantes electrónicos legales, es necesario configurar tu certificado digital (.pfx) y tus credenciales SOL de SUNAT.
                    </p>
                    
                    @if($sunat->certificado_path)
                        <div class="p-5 bg-emerald-50 border border-emerald-100 rounded-[2rem] space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-3 h-3 bg-emerald-500 rounded-full"></div>
                                <span class="text-xs font-black text-emerald-700 uppercase tracking-widest">Configurado</span>
                            </div>
                            <p class="text-[10px] text-emerald-600 font-bold leading-tight">
                                Certificado cargado correctamente. El sistema está listo para firmar documentos.
                            </p>
                        </div>
                    @else
                        <div class="p-5 bg-rose-50 border border-rose-100 rounded-[2rem] space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-3 h-3 bg-rose-500 rounded-full animate-pulse"></div>
                                <span class="text-xs font-black text-rose-700 uppercase tracking-widest">Sin Configurar</span>
                            </div>
                            <p class="text-[10px] text-rose-600 font-bold leading-tight">
                                El sistema se encuentra en modo SIMULACIÓN. Los comprobantes generados no tienen validez legal ante SUNAT.
                            </p>
                        </div>
                    @endif

                    <div class="p-6 bg-white rounded-[2rem] shadow-sm border border-gray-100">
                        <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4">Requisitos</h4>
                        <ul class="space-y-3">
                            <li class="flex items-center gap-3 text-xs font-bold text-gray-600">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                RUC de la Empresa
                            </li>
                            <li class="flex items-center gap-3 text-xs font-bold text-gray-600">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Usuario y Clave SOL
                            </li>
                            <li class="flex items-center gap-3 text-xs font-bold text-gray-600">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Certificado Digital (.pfx)
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Formulario -->
                <div class="col-span-1 md:col-span-2 bg-white rounded-[2.5rem] shadow-xl shadow-blue-50/50 border border-gray-100 overflow-hidden">
                    <div class="p-8 bg-slate-50 border-b border-gray-100 flex justify-between items-center">
                        <div>
                            <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Credenciales de Emisión</h3>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Configure su conexión oficial con SUNAT</p>
                        </div>
                        <div class="flex items-center gap-2 px-4 py-1.5 {{ $sunat->entorno == 'produccion' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }} rounded-full text-[9px] font-black uppercase tracking-widest">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            {{ $sunat->entorno == 'produccion' ? 'Modo Producción' : 'Modo Pruebas (Beta)' }}
                        </div>
                    </div>

                    <form action="{{ route('facturacion.configuracion.update') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Número de RUC</label>
                                <input type="text" name="ruc" value="{{ old('ruc', $sunat->ruc) }}" placeholder="Ej: 20601234567" class="w-full bg-slate-50 border-none rounded-2xl h-12 px-5 text-sm font-black text-slate-700 focus:ring-2 focus:ring-primary focus:bg-white transition-all">
                                @error('ruc') <p class="text-rose-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Razón Social</label>
                                <input type="text" name="razon_social" value="{{ old('razon_social', $sunat->razon_social) }}" placeholder="Ej: Clinica Salud S.A.C." class="w-full bg-slate-50 border-none rounded-2xl h-12 px-5 text-sm font-black text-slate-700 focus:ring-2 focus:ring-primary focus:bg-white transition-all">
                                @error('razon_social') <p class="text-rose-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Nombre Comercial</label>
                                <input type="text" name="nombre_comercial" value="{{ old('nombre_comercial', $sunat->nombre_comercial) }}" placeholder="Ej: Clinica Salud" class="w-full bg-slate-50 border-none rounded-2xl h-12 px-5 text-sm font-black text-slate-700 focus:ring-2 focus:ring-primary focus:bg-white transition-all">
                                @error('nombre_comercial') <p class="text-rose-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Entorno de Envío</label>
                                <select name="entorno" class="w-full bg-slate-50 border-none rounded-2xl h-12 px-5 text-sm font-black text-slate-700 focus:ring-2 focus:ring-primary focus:bg-white transition-all">
                                    <option value="beta" {{ old('entorno', $sunat->entorno) == 'beta' ? 'selected' : '' }}>BETA (PRUEBAS)</option>
                                    <option value="produccion" {{ old('entorno', $sunat->entorno) == 'produccion' ? 'selected' : '' }}>PRODUCCIÓN</option>
                                </select>
                            </div>
                            
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Usuario SOL (SUNAT)</label>
                                <input type="text" name="usuario_sol" value="{{ old('usuario_sol', $sunat->usuario_sol) }}" placeholder="USUARIO01" class="w-full bg-slate-50 border-none rounded-2xl h-12 px-5 text-sm font-black text-slate-700 focus:ring-2 focus:ring-primary focus:bg-white transition-all">
                                @error('usuario_sol') <p class="text-rose-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Clave SOL (SUNAT)</label>
                                <input type="password" name="clave_sol" value="{{ old('clave_sol', $sunat->clave_sol) }}" placeholder="********" class="w-full bg-slate-50 border-none rounded-2xl h-12 px-5 text-sm font-black text-slate-700 focus:ring-2 focus:ring-primary focus:bg-white transition-all">
                                @error('clave_sol') <p class="text-rose-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Nuevos Campos API -->
                        <div class="p-6 bg-blue-50/50 rounded-[2rem] border border-blue-100/50 space-y-6">
                            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-600">Credenciales API SUNAT (Opcional)</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-blue-400 uppercase tracking-widest ml-1">Client ID</label>
                                    <input type="text" name="client_id" value="{{ old('client_id', $sunat->client_id) }}" placeholder="Identificador de API" class="w-full bg-white border-none rounded-2xl h-12 px-5 text-sm font-black text-slate-700 focus:ring-2 focus:ring-blue-400 transition-all">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-blue-400 uppercase tracking-widest ml-1">Client Secret</label>
                                    <input type="password" name="client_secret" value="{{ old('client_secret', $sunat->client_secret) }}" placeholder="Clave secreta de API" class="w-full bg-white border-none rounded-2xl h-12 px-5 text-sm font-black text-slate-700 focus:ring-2 focus:ring-blue-400 transition-all">
                                </div>
                            </div>
                        </div>

                        <div class="p-6 bg-slate-900 rounded-[2rem] text-white space-y-6">
                            <div class="flex items-center justify-between">
                                <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-primary">Certificado Digital (.pfx)</h4>
                                <span class="px-3 py-1 bg-white/10 rounded-full text-[8px] font-black uppercase tracking-widest">Requerido</span>
                            </div>

                            <div class="relative flex flex-col items-center justify-center border-2 border-dashed border-white/20 rounded-2xl py-8 hover:border-primary/50 transition-all cursor-pointer group">
                                <input type="file" name="certificado" class="absolute inset-0 opacity-0 cursor-pointer">
                                <svg class="w-8 h-8 text-white/30 group-hover:text-primary transition-colors mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <p class="text-[10px] font-black uppercase tracking-widest text-white/50">Haz clic para subir o arrastra el archivo</p>
                                @if($sunat->certificado_path)
                                    <p class="mt-2 text-[9px] text-emerald-400 font-bold uppercase tracking-widest">Ya existe un archivo cargado</p>
                                @endif
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-white/40 uppercase tracking-widest ml-1">Contraseña del Certificado</label>
                                <input type="password" name="certificado_clave" value="{{ old('certificado_clave', $sunat->certificado_clave) }}" placeholder="Contraseña PFX" class="w-full bg-white/5 border-none rounded-2xl h-12 px-5 text-sm font-black text-white focus:ring-2 focus:ring-primary transition-all">
                                @error('certificado_clave') <p class="text-rose-400 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-4">
                            <div class="flex items-center gap-4">
                                <button type="button" class="flex items-center gap-2 px-6 py-3 bg-slate-100 text-slate-600 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-slate-200 transition-all">
                                    Probar Conexión
                                </button>
                            </div>
                            <button type="submit" class="flex items-center gap-2 px-10 py-4 bg-primary text-white rounded-2xl text-[11px] font-black uppercase tracking-[0.2em] shadow-xl shadow-blue-100 hover:bg-primary-dark hover:scale-105 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Guardar Configuración
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
