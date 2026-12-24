<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Actualizar Stock Manual') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('stocks.store') }}">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Artículo -->
                            <div>
                                <x-input-label for="articulo_id" :value="__('Artículo')" />
                                <select id="articulo_id" name="articulo_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    <option value="">Seleccione un artículo</option>
                                    @foreach($articulos as $articulo)
                                        <option value="{{ $articulo->id }}">{{ $articulo->nombre }} ({{ $articulo->codigo }})</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('articulo_id')" class="mt-2" />
                            </div>

                            <!-- Almacén -->
                            <div>
                                <x-input-label for="almacen_id" :value="__('Almacén')" />
                                <select id="almacen_id" name="almacen_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    <option value="">Seleccione un almacén</option>
                                    @foreach($almacenes as $almacen)
                                        <option value="{{ $almacen->id }}">{{ $almacen->nombre }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('almacen_id')" class="mt-2" />
                            </div>

                            <!-- Stock Actual -->
                            <div>
                                <x-input-label for="stock_actual" :value="__('Stock Actual')" />
                                <x-text-input id="stock_actual" class="block mt-1 w-full" type="number" step="0.01" name="stock_actual" :value="old('stock_actual')" required />
                                <x-input-error :messages="$errors->get('stock_actual')" class="mt-2" />
                            </div>

                            <!-- Stock Mínimo -->
                            <div>
                                <x-input-label for="stock_minimo" :value="__('Stock Mínimo')" />
                                <x-text-input id="stock_minimo" class="block mt-1 w-full" type="number" step="0.01" name="stock_minimo" :value="old('stock_minimo')" />
                                <x-input-error :messages="$errors->get('stock_minimo')" class="mt-2" />
                            </div>

                            <!-- Stock Máximo -->
                            <div>
                                <x-input-label for="stock_maximo" :value="__('Stock Máximo')" />
                                <x-text-input id="stock_maximo" class="block mt-1 w-full" type="number" step="0.01" name="stock_maximo" :value="old('stock_maximo')" />
                                <x-input-error :messages="$errors->get('stock_maximo')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button class="ms-3 bg-primary hover:bg-primary-dark">
                                {{ __('Actualizar Stock') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
