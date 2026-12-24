<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar') }} {{ $persona->tipo == 'PACIENTE' ? 'Paciente' : 'Proveedor' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 p-8">
                <form action="{{ route('personas.update', $persona) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Foto de Perfil -->
                        <div class="md:col-span-2 relative">
                            <x-input-label for="foto" :value="__('Foto de Perfil')" />
                            <div class="flex items-center gap-4 mt-2 p-4 bg-gray-50 rounded-lg border border-gray-200">
                                <div class="flex-shrink-0">
                                    @if($persona->foto)
                                        <img src="{{ asset('storage/' . $persona->foto) }}" alt="Foto actual" class="w-20 h-20 rounded-md object-cover border border-gray-300">
                                    @else
                                        <div class="w-20 h-20 rounded-md bg-gray-100 flex items-center justify-center border border-gray-300 border-dashed">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-grow">
                                    <input id="foto" type="file" name="foto" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                    <p class="mt-1 text-xs text-gray-500">Suba una nueva foto para actualizar la actual.</p>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('foto')" class="mt-2" />
                        </div>
                        <!-- Documento Tipo -->
                        <div>
                            <x-input-label for="documento_tipo" :value="__('Tipo de Documento')" />
                            <select id="documento_tipo" name="documento_tipo" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary rounded-md shadow-sm">
                                <option value="DNI" {{ $persona->documento_tipo == 'DNI' ? 'selected' : '' }}>DNI</option>
                                <option value="RUC" {{ $persona->documento_tipo == 'RUC' ? 'selected' : '' }}>RUC</option>
                                <option value="C.E." {{ $persona->documento_tipo == 'C.E.' ? 'selected' : '' }}>C.E.</option>
                                <option value="PASAPORTE" {{ $persona->documento_tipo == 'PASAPORTE' ? 'selected' : '' }}>PASAPORTE</option>
                            </select>
                            <x-input-error :messages="$errors->get('documento_tipo')" class="mt-2" />
                        </div>

                        <!-- Documento Número -->
                        <div>
                            <x-input-label for="documento_numero" :value="__('Número de Documento')" />
                            <x-text-input id="documento_numero" name="documento_numero" type="text" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary" :value="old('documento_numero', $persona->documento_numero)" required />
                            <x-input-error :messages="$errors->get('documento_numero')" class="mt-2" />
                        </div>

                        <!-- Nombres -->
                        <div>
                            <x-input-label for="nombres" :value="__('Nombres')" />
                            <x-text-input id="nombres" name="nombres" type="text" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary" :value="old('nombres', $persona->nombres)" required />
                            <x-input-error :messages="$errors->get('nombres')" class="mt-2" />
                        </div>

                        <!-- Apellidos -->
                        <div>
                            <x-input-label for="apellidos" :value="__('Apellidos')" />
                            <x-text-input id="apellidos" name="apellidos" type="text" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary" :value="old('apellidos', $persona->apellidos)" required />
                            <x-input-error :messages="$errors->get('apellidos')" class="mt-2" />
                        </div>

                        <!-- Email -->
                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" name="email" type="email" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary" :value="old('email', $persona->email)" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Teléfono -->
                        <div>
                            <x-input-label for="telefono" :value="__('Teléfono')" />
                            <x-text-input id="telefono" name="telefono" type="text" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary" :value="old('telefono', $persona->telefono)" />
                            <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
                        </div>

                        <!-- Dirección -->
                        <div class="md:col-span-2">
                            <x-input-label for="direccion" :value="__('Dirección')" />
                            <x-text-input id="direccion" name="direccion" type="text" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary" :value="old('direccion', $persona->direccion)" />
                            <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
                        </div>

                        <!-- Fecha de Nacimiento (solo para pacientes) -->
                        @if($persona->tipo == 'PACIENTE')
                        <div>
                            <x-input-label for="fecha_nacimiento" :value="__('Fecha de Nacimiento')" />
                            <x-text-input id="fecha_nacimiento" name="fecha_nacimiento" type="date" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary" :value="old('fecha_nacimiento', $persona->fecha_nacimiento?->format('Y-m-d'))" />
                            <x-input-error :messages="$errors->get('fecha_nacimiento')" class="mt-2" />
                        </div>

                        <!-- Género (solo para pacientes) -->
                        <div>
                            <x-input-label for="genero" :value="__('Género')" />
                            <select id="genero" name="genero" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary rounded-md shadow-sm">
                                <option value="">Seleccione...</option>
                                <option value="M" {{ $persona->genero == 'M' ? 'selected' : '' }}>Masculino</option>
                                <option value="F" {{ $persona->genero == 'F' ? 'selected' : '' }}>Femenino</option>
                            </select>
                            <x-input-error :messages="$errors->get('genero')" class="mt-2" />
                        </div>
                        @endif
                    </div>

                    <div class="flex items-center justify-end mt-8 gap-4 border-t pt-6">
                        <a href="{{ route('personas.index', ['tipo' => strtolower($persona->tipo)]) }}" class="text-sm text-gray-600 hover:text-gray-900 font-medium transition-colors">
                            {{ __('Cancelar') }}
                        </a>
                        <x-primary-button class="bg-primary hover:bg-primary-dark active:bg-blue-800 transition-colors">
                            {{ __('Actualizar Registro') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
