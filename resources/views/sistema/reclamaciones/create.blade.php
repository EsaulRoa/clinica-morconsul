@extends('layouts.public')

@section('content')
<div class="px-2 sm:px-4 relative z-10" x-data="{ step: 1, tipo: '{{ old('tipo_reclamacion', 'Reclamo') }}' }">
    <div class="bg-white/40 backdrop-blur-3xl p-5 sm:p-12 shadow-[0_50px_100px_-20px_rgba(0,0,0,0.15)] rounded-3xl sm:rounded-[3rem] border border-white/50">
        
        <!-- Header -->
        <div class="text-center mb-8 sm:mb-12">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[10px] font-black bg-cyan-50 text-cyan-600 mb-4 uppercase tracking-[0.2em] border border-cyan-100">
                Formulario Oficial
            </span>
            <h1 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">Libro de <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-600 to-blue-600">Reclamaciones</span></h1>
            <p class="text-sm sm:text-base text-slate-500 mt-4 font-medium max-w-2xl mx-auto">Conforme a lo establecido en el Código de Protección y Defensa del Consumidor (Ley N° 29571).</p>
        </div>

        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-8 rounded-xl flex items-start animate-shake">
                <svg class="w-5 h-5 mr-3 text-red-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="font-bold text-sm">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Stepper -->
        <div class="flex justify-center mb-10">
            <div class="flex items-center w-full max-w-md relative">
                <div class="absolute left-0 top-5 w-full h-1 bg-slate-100 rounded-full"></div>
                <div class="absolute left-0 top-5 h-1 bg-cyan-500 rounded-full transition-all duration-500" :style="'width: ' + ((step - 1) * 100) + '%'"></div>
                
                <div class="flex justify-between w-full relative z-10">
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-black transition-all duration-300 ring-4 ring-white shadow-lg"
                             :class="step >= 1 ? 'bg-cyan-500 text-white' : 'bg-slate-100 text-slate-400'">
                            1
                        </div>
                        <span class="text-xs font-bold mt-2" :class="step >= 1 ? 'text-cyan-600' : 'text-slate-400'">Identificación</span>
                    </div>

                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-black transition-all duration-300 ring-4 ring-white shadow-lg"
                             :class="step >= 2 ? 'bg-cyan-500 text-white' : 'bg-slate-100 text-slate-400'">
                            2
                        </div>
                        <span class="text-xs font-bold mt-2" :class="step >= 2 ? 'text-cyan-600' : 'text-slate-400'">Detalle</span>
                    </div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('libro-reclamaciones.store') }}" id="reclamacionesForm" class="space-y-8">
            @csrf
            
            <!-- PASO 1: Identificación -->
            <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" class="space-y-6">
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100">
                    <h2 class="text-lg font-bold text-slate-800 mb-6 flex items-center">
                        <span class="w-8 h-8 bg-cyan-100 text-cyan-600 rounded-lg flex items-center justify-center mr-3 text-sm">1</span>
                        Identificación del Consumidor
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-slate-700 mb-1">Nombre Completo</label>
                            <input type="text" name="nombre_completo" value="{{ old('nombre_completo') }}" required class="w-full border-slate-200 rounded-xl focus:ring-cyan-500 focus:border-cyan-500" placeholder="Ej. Juan Pérez García">
                            <x-input-error :messages="$errors->get('nombre_completo')" class="mt-2" />
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Tipo de Documento</label>
                            <select name="tipo_documento" class="w-full border-slate-200 rounded-xl focus:ring-cyan-500 focus:border-cyan-500">
                                <option value="DNI" {{ old('tipo_documento') == 'DNI' ? 'selected' : '' }}>DNI</option>
                                <option value="RUC" {{ old('tipo_documento') == 'RUC' ? 'selected' : '' }}>RUC</option>
                                <option value="Carnet de Extranjería" {{ old('tipo_documento') == 'Carnet de Extranjería' ? 'selected' : '' }}>Carnet de Extranjería</option>
                                <option value="Pasaporte" {{ old('tipo_documento') == 'Pasaporte' ? 'selected' : '' }}>Pasaporte</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">N° Documento</label>
                            <input type="text" name="numero_documento" value="{{ old('numero_documento') }}" required class="w-full border-slate-200 rounded-xl focus:ring-cyan-500 focus:border-cyan-500" placeholder="Ej. 70001234">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Celular / Teléfono</label>
                            <input type="text" name="telefono" value="{{ old('telefono') }}" required class="w-full border-slate-200 rounded-xl focus:ring-cyan-500 focus:border-cyan-500" placeholder="Ej. 987654321">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Correo Electrónico</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="w-full border-slate-200 rounded-xl focus:ring-cyan-500 focus:border-cyan-500" placeholder="ejemplo@correo.com">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-slate-700 mb-1">Dirección</label>
                            <input type="text" name="direccion" value="{{ old('direccion') }}" required class="w-full border-slate-200 rounded-xl focus:ring-cyan-500 focus:border-cyan-500" placeholder="Av. Principal 123, Distrito">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-end gap-4 mt-8">
                    <button type="button" @click="step = 2" class="w-full sm:w-auto bg-cyan-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-cyan-700 transition-all">
                        Siguiente: Detalle del Caso
                    </button>
                </div>
            </div>

            <!-- PASO 2: Detalle del Reclamo -->
            <div x-show="step === 2" x-transition:enter="transition ease-out duration-300" style="display:none;" class="space-y-6">
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100">
                    <h2 class="text-lg font-bold text-slate-800 mb-6 flex items-center">
                        <span class="w-8 h-8 bg-cyan-100 text-cyan-600 rounded-lg flex items-center justify-center mr-3 text-sm">2</span>
                        Detalle del Reclamo o Queja
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Tipo de Solicitud</label>
                            <select name="tipo_reclamacion" x-model="tipo" class="w-full border-slate-200 rounded-xl focus:ring-cyan-500 focus:border-cyan-500 font-bold text-cyan-700">
                                <option value="Reclamo">Reclamo</option>
                                <option value="Queja">Queja</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Bien Contratado</label>
                            <select name="tipo_bien" class="w-full border-slate-200 rounded-xl focus:ring-cyan-500 focus:border-cyan-500">
                                <option value="Servicio" {{ old('tipo_bien') == 'Servicio' ? 'selected' : '' }}>Servicio</option>
                                <option value="Producto" {{ old('tipo_bien') == 'Producto' ? 'selected' : '' }}>Producto</option>
                            </select>
                        </div>

                        <!-- Cajas de Ayuda Contextual -->
                        <div class="md:col-span-2 my-2 text-sm">
                            <div x-show="tipo === 'Reclamo'" 
                                 x-transition:enter="transition ease-out duration-300" 
                                 class="bg-cyan-50 border border-cyan-100 border-l-4 border-l-cyan-500 p-4 rounded-r-lg">
                                <p class="text-cyan-800"><strong class="font-black">Definición de Reclamo:</strong> Aplica cuando existe una disconformidad directamente relacionada con el <b>producto adquirido o servicio contratado</b>. (Ej. El tratamiento no funcionó, se cobró de más).</p>
                            </div>
                            
                            <div x-show="tipo === 'Queja'" style="display: none;"
                                 x-transition:enter="transition ease-out duration-300" 
                                 class="bg-amber-50 border border-amber-100 border-l-4 border-l-amber-500 p-4 rounded-r-lg">
                                <p class="text-amber-800"><strong class="font-black">Definición de Queja:</strong> Aplica ante una insatisfacción respecto a la <b>atención al público o un trato inadecuado</b> recibido por nuestro personal.</p>
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-slate-700 mb-1">Detalle del caso (Explique qué sucedió)</label>
                            <textarea name="detalle_reclamacion" rows="5" class="w-full border-slate-200 rounded-xl focus:ring-cyan-500 focus:border-cyan-500" required placeholder="Por favor describa los hechos de manera cronológica...">{{ old('detalle_reclamacion') }}</textarea>
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-slate-700 mb-1">Pedido del Consumidor (Qué solución espera)</label>
                            <textarea name="pedido_consumidor" rows="3" class="w-full border-slate-200 rounded-xl focus:ring-cyan-500 focus:border-cyan-500" required placeholder="Indique qué acción espera por parte de nosotros...">{{ old('pedido_consumidor') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-4 mt-8">
                    <button type="button" @click="step = 1" class="w-full sm:w-auto bg-white border border-slate-200 text-slate-600 px-8 py-3 rounded-xl font-bold text-center">Volver</button>
                    <button type="submit" class="w-full sm:w-auto bg-cyan-600 text-white px-10 py-3 rounded-xl font-black shadow-xl hover:bg-cyan-700 transform hover:-translate-y-1 transition-all text-center">
                        ENVIAR RECLAMACIÓN
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
