<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Artículo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 p-8">
                <form action="{{ route('articulos.update', $articulo) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Código -->
                        <div>
                            <x-input-label for="codigo" :value="__('Código Interno')" />
                            <x-text-input id="codigo" name="codigo" type="text" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary" :value="old('codigo', $articulo->codigo)" required />
                            <x-input-error :messages="$errors->get('codigo')" class="mt-2" />
                        </div>

                        <!-- Código de Barras -->
                        <div>
                            <x-input-label for="codigo_barras" :value="__('Código de Barras (EAN-13)')" />
                            <div class="relative">
                                <x-text-input id="codigo_barras" name="codigo_barras" type="text" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary pl-10" :value="old('codigo_barras', $articulo->codigo_barras)" placeholder="Escanee o digite el código" />
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                    </svg>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('codigo_barras')" class="mt-2" />
                        </div>

                        <!-- Nombre -->
                        <div>
                            <x-input-label for="nombre" :value="__('Nombre del Artículo')" />
                            <x-text-input id="nombre" name="nombre" type="text" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary" :value="old('nombre', $articulo->nombre)" required />
                            <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                        </div>

                        <!-- Categoría -->
                        <div>
                            <x-input-label for="categoria_id" :value="__('Categoría')" />
                            <select id="categoria_id" name="categoria_id" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary rounded-md shadow-sm">
                                <option value="">Seleccione Categoría</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" {{ old('categoria_id', $articulo->categoria_id) == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('categoria_id')" class="mt-2" />
                        </div>

                        <!-- Especialidad Médica (Solo Consultas) -->
                        <div id="especialidad_container" style="display: none;">
                            <x-input-label for="especialidad_id" :value="__('Especialidad Médica')" />
                            <select id="especialidad_id" name="especialidad_id" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary rounded-md shadow-sm">
                                <option value="">Ninguna Especialidad</option>
                                @foreach($especialidades as $especialidad)
                                    <option value="{{ $especialidad->id }}" {{ old('especialidad_id', $articulo->especialidad_id) == $especialidad->id ? 'selected' : '' }}>
                                        {{ $especialidad->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('especialidad_id')" class="mt-2" />
                        </div>

                        <!-- Marca -->
                        <div>
                            <x-input-label for="marca_id" :value="__('Marca')" />
                            <select id="marca_id" name="marca_id" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary rounded-md shadow-sm">
                                <option value="">Seleccione Marca</option>
                                @foreach($marcas as $marca)
                                    <option value="{{ $marca->id }}" {{ old('marca_id', $articulo->marca_id) == $marca->id ? 'selected' : '' }}>
                                        {{ $marca->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('marca_id')" class="mt-2" />
                        </div>

                        <!-- Unidad de Medida -->
                        <div>
                            <x-input-label for="unidad_medida_id" :value="__('Unidad de Medida')" />
                            <select id="unidad_medida_id" name="unidad_medida_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm">
                                <option value="">Seleccione Unidad</option>
                                @foreach($unidades as $unidad)
                                    <option value="{{ $unidad->id }}" {{ old('unidad_medida_id', $articulo->unidad_medida_id) == $unidad->id ? 'selected' : '' }}>{{ $unidad->nombre }} ({{ $unidad->simbolo }})</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('unidad_medida_id')" class="mt-2" />
                        </div>

                        <!-- Ubicación / Anaquel -->
                        <div>
                            <x-input-label for="anaquel_id" :value="__('Ubicación (Anaquel)')" />
                            <select id="anaquel_id" name="anaquel_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm">
                                <option value="">Sin Ubicación Asignada</option>
                                @foreach($anaqueles as $anaquel)
                                    <option value="{{ $anaquel->id }}" {{ old('anaquel_id', $articulo->anaquel_id) == $anaquel->id ? 'selected' : '' }}>
                                        {{ $anaquel->nombre }} {{ $anaquel->sucursal ? '('.$anaquel->sucursal->nombre.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('anaquel_id')" class="mt-2" />
                        </div>

                        <!-- Precio Compra -->
                        <div>
                            <x-input-label for="precio_compra" :value="__('Precio Compra')" />
                            <x-text-input id="precio_compra" name="precio_compra" type="number" step="0.01" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary" :value="old('precio_compra', $articulo->precio_compra)" required />
                            <x-input-error :messages="$errors->get('precio_compra')" class="mt-2" />
                        </div>

                        <!-- Precio Venta -->
                        <div>
                            <x-input-label for="precio_venta" :value="__('Precio Venta')" />
                            <x-text-input id="precio_venta" name="precio_venta" type="number" step="0.01" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary" :value="old('precio_venta', $articulo->precio_venta)" required />
                            <x-input-error :messages="$errors->get('precio_venta')" class="mt-2" />
                        </div>

                        <!-- Stock Mínimo -->
                        <div>
                            <x-input-label for="stock_minimo" :value="__('Stock Mínimo')" />
                            <x-text-input id="stock_minimo" name="stock_minimo" type="number" step="0.01" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary" :value="old('stock_minimo', $articulo->stock_minimo)" />
                            <x-input-error :messages="$errors->get('stock_minimo')" class="mt-2" />
                        </div>

                        <!-- Descripción -->
                        <div class="md:col-span-2">
                            <x-input-label for="descripcion" :value="__('Descripción')" />
                            <textarea id="descripcion" name="descripcion" rows="3" class="block mt-1 w-full border-gray-200 focus:border-primary focus:ring-primary rounded-md shadow-sm">{{ old('descripcion', $articulo->descripcion) }}</textarea>
                            <x-input-error :messages="$errors->get('descripcion')" class="mt-2" />
                        </div>

                        <!-- Checkboxes -->
                        <div class="md:col-span-2 flex gap-6">
                            <div class="flex items-center">
                                <input id="es_servicio" name="es_servicio" type="checkbox" value="1" {{ old('es_servicio', $articulo->es_servicio) ? 'checked' : '' }} class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary">
                                <span class="ms-2 text-sm text-gray-600">{{ __('Es un Servicio') }}</span>
                            </div>
                            <div class="flex items-center">
                                <input id="es_medicamento" name="es_medicamento" type="checkbox" value="1" {{ old('es_medicamento', $articulo->es_medicamento) ? 'checked' : '' }} class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary">
                                <span class="ms-2 text-sm text-gray-600">{{ __('Es un Medicamento') }}</span>
                            </div>
                            <div class="flex items-center">
                                <input id="activo" name="activo" type="checkbox" value="1" {{ old('activo', $articulo->activo) ? 'checked' : '' }} class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary">
                                <span class="ms-2 text-sm text-gray-600">{{ __('Activo') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-8 gap-4 border-t pt-6">
                        <a href="{{ route('articulos.index') }}" class="text-sm text-gray-600 hover:text-gray-900 font-medium transition-colors">
                            {{ __('Cancelar') }}
                        </a>
                        <x-primary-button class="bg-primary hover:bg-primary-dark active:bg-blue-800 transition-colors">
                            {{ __('Actualizar Artículo') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const categoriaSelect = document.getElementById('categoria_id');
            const especialidadContainer = document.getElementById('especialidad_container');
            const especialidadSelect = document.getElementById('especialidad_id');

            function toggleEspecialidad() {
                if (categoriaSelect.selectedIndex >= 0) {
                    const option = categoriaSelect.options[categoriaSelect.selectedIndex];
                    const text = option.text.toUpperCase().trim();
                    
                    if (text === 'CONSULTAS') {
                        especialidadContainer.style.display = 'block';
                    } else {
                        especialidadContainer.style.display = 'none';
                        especialidadSelect.value = '';
                    }
                }
            }

            categoriaSelect.addEventListener('change', toggleEspecialidad);
            toggleEspecialidad(); // Ejecutar al inicio para cargar estado actual
        });
    </script>
</x-app-layout>
