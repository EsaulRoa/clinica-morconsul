<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Sucursal') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 p-8">
                <form action="{{ route('sucursales.update', ['sucursale' => $sucursal->id]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Código -->
                        <div>
                            <x-input-label for="codigo" :value="__('Código Sucursal')" />
                            <x-text-input id="codigo" name="codigo" type="text" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary" :value="old('codigo', $sucursal->codigo)" required />
                            <x-input-error :messages="$errors->get('codigo')" class="mt-2" />
                        </div>

                        <!-- Nombre -->
                        <div>
                            <x-input-label for="nombre" :value="__('Nombre de Sucursal')" />
                            <x-text-input id="nombre" name="nombre" type="text" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary" :value="old('nombre', $sucursal->nombre)" required />
                            <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                        </div>

                        <!-- Dirección -->
                        <div class="md:col-span-2">
                            <x-input-label for="direccion" :value="__('Dirección')" />
                            <x-text-input id="direccion" name="direccion" type="text" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary" :value="old('direccion', $sucursal->direccion)" required />
                            <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
                        </div>

                        <!-- Teléfono -->
                        <div>
                            <x-input-label for="telefono" :value="__('Teléfono')" />
                            <x-text-input id="telefono" name="telefono" type="text" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary" :value="old('telefono', $sucursal->telefono)" required />
                            <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
                        </div>

                        <!-- Email -->
                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" name="email" type="email" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary" :value="old('email', $sucursal->email)" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Checkboxes -->
                        <div class="md:col-span-2 flex gap-6">
                            <div class="flex items-center">
                                <input id="principal" name="principal" type="checkbox" value="1" {{ old('principal', $sucursal->principal) ? 'checked' : '' }} class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary">
                                <span class="ms-2 text-sm text-gray-600">{{ __('¿Es la sucursal principal?') }}</span>
                            </div>
                            <div class="flex items-center">
                                <input id="activo" name="activo" type="checkbox" value="1" {{ old('activo', $sucursal->activo) ? 'checked' : '' }} class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary">
                                <span class="ms-2 text-sm text-gray-600">{{ __('Activo') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-8 gap-4 border-t pt-6">
                        <a href="{{ route('sucursales.index') }}" class="text-sm text-gray-600 hover:text-gray-900 font-medium transition-colors">
                            {{ __('Cancelar') }}
                        </a>
                        <x-primary-button class="bg-primary hover:bg-primary-dark active:bg-blue-800 transition-colors">
                            {{ __('Actualizar Sucursal') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
