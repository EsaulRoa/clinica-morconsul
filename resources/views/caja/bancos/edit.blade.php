<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Banco') }}: {{ $banco->nombre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('bancos.update', $banco) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nombre -->
                            <div>
                                <x-input-label for="nombre" :value="__('Nombre del Banco')" />
                                <x-text-input id="nombre" class="block mt-1 w-full" type="text" name="nombre" :value="old('nombre', $banco->nombre)" required autofocus />
                                <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                            </div>

                            <!-- Código -->
                            <div>
                                <x-input-label for="codigo" :value="__('Código / RUC')" />
                                <x-text-input id="codigo" class="block mt-1 w-full" type="text" name="codigo" :value="old('codigo', $banco->codigo)" />
                                <x-input-error :messages="$errors->get('codigo')" class="mt-2" />
                            </div>

                            <!-- Nombre Corto -->
                            <div>
                                <x-input-label for="nombre_corto" :value="__('Nombre Corto')" />
                                <x-text-input id="nombre_corto" class="block mt-1 w-full" type="text" name="nombre_corto" :value="old('nombre_corto', $banco->nombre_corto)" />
                                <x-input-error :messages="$errors->get('nombre_corto')" class="mt-2" />
                            </div>

                            <!-- Estado -->
                            <div class="flex items-center">
                                <label for="activo" class="inline-flex items-center">
                                    <input id="activo" type="checkbox" class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary" name="activo" value="1" {{ $banco->activo ? 'checked' : '' }}>
                                    <span class="ms-2 text-sm text-gray-600">{{ __('Banco Activo') }}</span>
                                </label>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ms-3 bg-primary hover:bg-primary-dark">
                                {{ __('Actualizar Banco') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
