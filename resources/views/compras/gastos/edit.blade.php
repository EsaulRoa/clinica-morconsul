<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Gasto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('gastos.update', $gasto) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Descripción -->
                            <div>
                                <x-input-label for="descripcion" :value="__('Descripción / Detalle')" />
                                <x-text-input id="descripcion" class="block mt-1 w-full" type="text" name="descripcion" :value="old('descripcion', $gasto->descripcion)" required />
                            </div>

                            <!-- Número Documento -->
                            <div>
                                <x-input-label for="numero_documento" :value="__('N° Documento / Recibo')" />
                                <x-text-input id="numero_documento" class="block mt-1 w-full" type="text" name="numero_documento" :value="old('numero_documento', $gasto->numero_documento)" required />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <!-- Categoría -->
                            <div>
                                <x-input-label for="categoria_gasto_id" :value="__('Categoría del Gasto')" />
                                <select id="categoria_gasto_id" name="categoria_gasto_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    @foreach($categorias as $categoria)
                                        <option value="{{ $categoria->id }}" {{ $gasto->categoria_gasto_id == $categoria->id ? 'selected' : '' }}>
                                            {{ $categoria->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Fecha -->
                            <div>
                                <x-input-label for="fecha" :value="__('Fecha')" />
                                <x-text-input id="fecha" class="block mt-1 w-full" type="date" name="fecha" :value="old('fecha', $gasto->fecha->format('Y-m-d'))" required />
                            </div>

                            <!-- Monto -->
                            <div>
                                <x-input-label for="monto" :value="__('Monto (S/)')" />
                                <x-text-input id="monto" class="block mt-1 w-full" type="number" step="0.01" name="monto" :value="old('monto', $gasto->monto)" required />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <!-- Método de Pago -->
                            <div>
                                <x-input-label for="metodo_pago" :value="__('Método de Pago')" />
                                <select id="metodo_pago" name="metodo_pago" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    <option value="EFECTIVO" {{ $gasto->metodo_pago == 'EFECTIVO' ? 'selected' : '' }}>EFECTIVO</option>
                                    <option value="TRANSFERENCIA" {{ $gasto->metodo_pago == 'TRANSFERENCIA' ? 'selected' : '' }}>TRANSFERENCIA</option>
                                    <option value="TARJETA" {{ $gasto->metodo_pago == 'TARJETA' ? 'selected' : '' }}>TARJETA</option>
                                </select>
                            </div>

                            <!-- Sucursal -->
                            <div>
                                <x-input-label for="sucursal_id" :value="__('Sucursal')" />
                                <select id="sucursal_id" name="sucursal_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    @foreach($sucursales as $sucursal)
                                        <option value="{{ $sucursal->id }}" {{ $gasto->sucursal_id == $sucursal->id ? 'selected' : '' }}>
                                            {{ $sucursal->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Observaciones -->
                            <div>
                                <x-input-label for="observaciones" :value="__('Observaciones (Opcional)')" />
                                <textarea id="observaciones" name="observaciones" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" rows="1">{{ old('observaciones', $gasto->observaciones) }}</textarea>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('gastos.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
                                Cancelar
                            </a>
                            <x-primary-button class="bg-primary hover:bg-primary-dark">
                                {{ __('Actualizar Gasto') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
