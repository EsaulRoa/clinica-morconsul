<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="bg-blue-100 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-2xl text-gray-800">
                        {{ __('Nuevo') }} {{ $tipo == 'paciente' ? 'Paciente' : 'Proveedor' }}
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">Complete la información del registro</p>
                </div>
            </div>
            <a href="{{ route('personas.index', ['tipo' => $tipo]) }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl border border-gray-200">
                <form action="{{ route('personas.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="tipo" value="{{ $tipo }}">

                    <!-- Header del formulario -->
                    <div class="bg-gradient-to-r from-blue-50 to-blue-100 px-8 py-6 border-b border-blue-200">
                        <h3 class="text-lg font-semibold text-blue-900">Información Personal</h3>
                        <p class="text-sm text-primary-dark mt-1">Los campos marcados con * son obligatorios</p>
                    </div>

                    <div class="p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Foto de Perfil -->
                        <div class="md:col-span-2 relative">
                            <x-input-label for="foto" class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ __('Foto de Perfil') }}
                            </x-input-label>
                            <input id="foto" type="file" name="foto" accept="image/*" class="block mt-2 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all duration-150">
                            <p class="mt-1 text-xs text-gray-500">Formatos permitidos: JPG, PNG, GIF. Máximo 2MB.</p>
                            <x-input-error :messages="$errors->get('foto')" class="mt-2" />
                        </div>
                        <!-- Documento Tipo -->
                        <div class="relative">
                            <x-input-label for="documento_tipo" class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                                </svg>
                                {{ __('Tipo de Documento *') }}
                            </x-input-label>
                            <select id="documento_tipo" name="documento_tipo" class="block mt-2 w-full border-gray-300 focus:border-primary focus:ring-2 focus:ring-blue-200 rounded-lg shadow-sm transition-all duration-150 hover:border-blue-400">
                                <option value="DNI">DNI</option>
                                <option value="RUC">RUC</option>
                                <option value="C.E.">C.E.</option>
                                <option value="PASAPORTE">PASAPORTE</option>
                            </select>
                            <x-input-error :messages="$errors->get('documento_tipo')" class="mt-2" />
                        </div>

                        <!-- Documento Número -->
                        <div class="relative">
                            <x-input-label for="documento_numero" class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                                </svg>
                                {{ __('Número de Documento *') }}
                            </x-input-label>
                            <div class="flex mt-2 gap-2">
                                <x-text-input id="documento_numero" name="documento_numero" type="text" class="block w-full border-gray-300 focus:border-primary focus:ring-2 focus:ring-blue-200 rounded-lg shadow-sm transition-all duration-150 hover:border-blue-400" :value="old('documento_numero')" required placeholder="Ingrese el número" />
                                <button type="button" id="btn-consultar" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    <svg id="icon-search" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    <svg id="icon-loading" class="hidden animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('documento_numero')" class="mt-2" />
                        </div>

                        <!-- Razon Social (Solo RUC) -->
                        <div id="div-razon-social" class="relative {{ old('documento_tipo') == 'RUC' ? '' : 'hidden' }}">
                            <x-input-label for="razon_social" class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                {{ __('Razón Social') }}
                            </x-input-label>
                            <x-text-input id="razon_social" name="razon_social" type="text" class="block mt-2 w-full border-gray-300 focus:border-primary focus:ring-2 focus:ring-blue-200 rounded-lg shadow-sm transition-all duration-150 hover:border-blue-400" :value="old('razon_social')" placeholder="Razón Social de la empresa" />
                            <x-input-error :messages="$errors->get('razon_social')" class="mt-2" />
                        </div>

                        <!-- Nombres -->
                        <div class="relative">
                            <x-input-label for="nombres" class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                {{ __('Nombres *') }}
                            </x-input-label>
                            <x-text-input id="nombres" name="nombres" type="text" class="block mt-2 w-full border-gray-300 focus:border-primary focus:ring-2 focus:ring-blue-200 rounded-lg shadow-sm transition-all duration-150 hover:border-blue-400" :value="old('nombres')" required placeholder="Ingrese los nombres" />
                            <x-input-error :messages="$errors->get('nombres')" class="mt-2" />
                        </div>

                        <!-- Apellidos -->
                        <div class="relative">
                            <x-input-label for="apellidos" class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                {{ __('Apellidos *') }}
                            </x-input-label>
                            <x-text-input id="apellidos" name="apellidos" type="text" class="block mt-2 w-full border-gray-300 focus:border-primary focus:ring-2 focus:ring-blue-200 rounded-lg shadow-sm transition-all duration-150 hover:border-blue-400" :value="old('apellidos')" required placeholder="Ingrese los apellidos" />
                            <x-input-error :messages="$errors->get('apellidos')" class="mt-2" />
                        </div>

                        <!-- Email -->
                        <div class="relative">
                            <x-input-label for="email" class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                {{ __('Email') }}
                            </x-input-label>
                            <x-text-input id="email" name="email" type="email" class="block mt-2 w-full border-gray-300 focus:border-primary focus:ring-2 focus:ring-blue-200 rounded-lg shadow-sm transition-all duration-150 hover:border-blue-400" :value="old('email')" placeholder="ejemplo@correo.com" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Teléfono -->
                        <div class="relative">
                            <x-input-label for="telefono" class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                {{ __('Teléfono') }}
                            </x-input-label>
                            <x-text-input id="telefono" name="telefono" type="text" class="block mt-2 w-full border-gray-300 focus:border-primary focus:ring-2 focus:ring-blue-200 rounded-lg shadow-sm transition-all duration-150 hover:border-blue-400" :value="old('telefono')" placeholder="999 999 999" />
                            <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
                        </div>

                        <!-- Dirección -->
                        <div class="md:col-span-2 relative">
                            <x-input-label for="direccion" class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ __('Dirección') }}
                            </x-input-label>
                            <x-text-input id="direccion" name="direccion" type="text" class="block mt-2 w-full border-gray-300 focus:border-primary focus:ring-2 focus:ring-blue-200 rounded-lg shadow-sm transition-all duration-150 hover:border-blue-400" :value="old('direccion')" placeholder="Av. / Jr. / Calle..." />
                            <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
                        </div>

                        <!-- Fecha de Nacimiento (solo para pacientes) -->
                        @if($tipo == 'paciente')
                        <div class="relative">
                            <x-input-label for="fecha_nacimiento" class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ __('Fecha de Nacimiento') }}
                            </x-input-label>
                            <x-text-input id="fecha_nacimiento" name="fecha_nacimiento" type="date" class="block mt-2 w-full border-gray-300 focus:border-primary focus:ring-2 focus:ring-blue-200 rounded-lg shadow-sm transition-all duration-150 hover:border-blue-400" :value="old('fecha_nacimiento')" />
                            <x-input-error :messages="$errors->get('fecha_nacimiento')" class="mt-2" />
                        </div>

                        <!-- Género (solo para pacientes) -->
                        <div class="relative">
                            <x-input-label for="genero" class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                {{ __('Género') }}
                            </x-input-label>
                            <select id="genero" name="genero" class="block mt-2 w-full border-gray-300 focus:border-primary focus:ring-2 focus:ring-blue-200 rounded-lg shadow-sm transition-all duration-150 hover:border-blue-400">
                                <option value="">Seleccione...</option>
                                <option value="M" {{ old('genero') == 'M' ? 'selected' : '' }}>Masculino</option>
                                <option value="F" {{ old('genero') == 'F' ? 'selected' : '' }}>Femenino</option>
                            </select>
                            <x-input-error :messages="$errors->get('genero')" class="mt-2" />
                        </div>
                        @endif
                    </div>

                    </div>

                    <!-- Footer con botones -->
                    <div class="bg-gray-50 px-8 py-6 border-t border-gray-200 flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            <svg class="w-4 h-4 inline mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Asegúrese de completar todos los campos obligatorios
                        </div>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('personas.index', ['tipo' => $tipo]) }}" class="inline-flex items-center px-5 py-2.5 bg-white border-2 border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 hover:border-gray-400 transition-all duration-150 shadow-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                {{ __('Cancelar') }}
                            </a>
                            <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-lg font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-150">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                {{ __('Guardar Registro') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnConsultar = document.getElementById('btn-consultar');
            const iconSearch = document.getElementById('icon-search');
            const iconLoading = document.getElementById('icon-loading');
            const documentoTipo = document.getElementById('documento_tipo');
            const documentoNumero = document.getElementById('documento_numero');
            const divRazonSocial = document.getElementById('div-razon-social');
            
            // Mostrar/Ocultar Razón Social según tipo documento
            documentoTipo.addEventListener('change', function() {
                if (this.value === 'RUC') {
                    divRazonSocial.classList.remove('hidden');
                } else {
                    divRazonSocial.classList.add('hidden');
                }
            });

            btnConsultar.addEventListener('click', async function() {
                const tipo = documentoTipo.value;
                const numero = documentoNumero.value;

                if (!numero) {
                    alert('Por favor, ingrese un número de documento.');
                    return;
                }

                if (tipo !== 'DNI' && tipo !== 'RUC') {
                    alert('La consulta automática solo está disponible para DNI y RUC.');
                    return;
                }

                // Mostrar loading
                btnConsultar.disabled = true;
                iconSearch.classList.add('hidden');
                iconLoading.classList.remove('hidden');

                try {
                    const response = await fetch(`{{ route('api.consulta-documento') }}?tipo=${tipo}&numero=${numero}`);
                    const result = await response.json();

                    if (result.success) {
                        const data = result.data;
                        if (tipo === 'DNI') {
                            document.getElementById('nombres').value = data.nombres || '';
                            document.getElementById('apellidos').value = `${data.apellidoPaterno || ''} ${data.apellidoMaterno || ''}`.trim();
                        } else if (tipo === 'RUC') {
                            document.getElementById('razon_social').value = data.razonSocial || '';
                            document.getElementById('direccion').value = data.direccion || '';
                            // Para RUC, a veces queremos poner el nombre comercial en nombres si es persona natural
                            document.getElementById('nombres').value = data.razonSocial || '';
                        }
                    } else {
                        alert(result.message || 'No se encontraron resultados.');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Ocurrió un error al realizar la consulta.');
                } finally {
                    // Ocultar loading
                    btnConsultar.disabled = false;
                    iconSearch.classList.remove('hidden');
                    iconLoading.classList.add('hidden');
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
