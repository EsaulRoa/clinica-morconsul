<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Órden de Compra') }}: {{ $ordenCompra->numero_orden }}
            </h2>
            <a href="{{ route('ordenes-compra.pdf', $ordenCompra) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Imprimir PDF
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('ordenes-compra.update', $ordenCompra) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <!-- Proveedor -->
                            <div>
                                <x-input-label for="proveedor_id" :value="__('Proveedor')" />
                                <select id="proveedor_id" name="proveedor_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    @foreach($proveedores as $proveedor)
                                        <option value="{{ $proveedor->id }}" {{ $ordenCompra->proveedor_id == $proveedor->id ? 'selected' : '' }}>
                                            {{ $proveedor->nombre_completo }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Sucursal -->
                            <div>
                                <x-input-label for="sucursal_id" :value="__('Sucursal')" />
                                <select id="sucursal_id" name="sucursal_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    @foreach($sucursales as $sucursal)
                                        <option value="{{ $sucursal->id }}" {{ $ordenCompra->sucursal_id == $sucursal->id ? 'selected' : '' }}>
                                            {{ $sucursal->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Estado -->
                            <div>
                                <x-input-label for="estado" :value="__('Estado')" />
                                <select id="estado" name="estado" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    @foreach(['PENDIENTE', 'APROBADA', 'RECHAZADA', 'PARCIAL', 'COMPLETADA', 'ANULADA'] as $estado)
                                        <option value="{{ $estado }}" {{ $ordenCompra->estado == $estado ? 'selected' : '' }}>{{ $estado }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <!-- Fecha Emisión -->
                            <div>
                                <x-input-label for="fecha_emision" :value="__('Fecha Emisión')" />
                                <x-text-input id="fecha_emision" class="block mt-1 w-full" type="date" name="fecha_emision" :value="old('fecha_emision', $ordenCompra->fecha_emision)" required />
                            </div>

                            <!-- Fecha Entrega Estimada -->
                            <div>
                                <x-input-label for="fecha_entrega_estimada" :value="__('Fecha Entrega Estimada')" />
                                <x-text-input id="fecha_entrega_estimada" class="block mt-1 w-full" type="date" name="fecha_entrega_estimada" :value="old('fecha_entrega_estimada', $ordenCompra->fecha_entrega_estimada)" required />
                            </div>

                            <!-- Observaciones -->
                            <div>
                                <x-input-label for="observaciones" :value="__('Observaciones')" />
                                <textarea id="observaciones" name="observaciones" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" rows="1">{{ old('observaciones', $ordenCompra->observaciones) }}</textarea>
                            </div>
                        </div>

                        <!-- Detalle de Orden -->
                        <div class="mt-8">
                            <div class="flex items-center justify-between mb-4 border-b pb-2">
                                <h3 class="text-lg font-bold text-gray-800">Detalle de la Orden</h3>
                                <button type="button" id="addItem" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Agregar Artículo
                                </button>
                            </div>
                            
                            <div id="itemsContainer" class="space-y-4">
                                @foreach($ordenCompra->detalles as $index => $detalle)
                                <div class="item-row bg-gray-50 p-4 rounded-lg border border-gray-200 relative">
                                    <button type="button" class="remove-item absolute top-2 right-2 text-red-600 hover:text-red-800 {{ count($ordenCompra->detalles) <= 1 ? 'hidden' : '' }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                        <div class="md:col-span-2">
                                            <x-input-label value="Artículo" />
                                            <select name="items[{{ $index }}][articulo_id]" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                                @foreach($articulos as $articulo)
                                                    <option value="{{ $articulo->id }}" {{ $detalle->articulo_id == $articulo->id ? 'selected' : '' }}>
                                                        {{ $articulo->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <x-input-label value="Cantidad" />
                                            <x-text-input type="number" step="0.01" name="items[{{ $index }}][cantidad]" value="{{ $detalle->cantidad }}" min="0.01" class="block mt-1 w-full" required />
                                        </div>
                                        <div>
                                            <x-input-label value="Precio Unit." />
                                            <x-text-input type="number" step="0.01" name="items[{{ $index }}][precio_unitario]" value="{{ $detalle->precio_unitario }}" min="0.01" class="block mt-1 w-full" required />
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-8 pt-6 border-t">
                            <a href="{{ route('ordenes-compra.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
                                Cancelar
                            </a>
                            <x-primary-button class="bg-primary hover:bg-primary-dark">
                                {{ __('Actualizar Órden') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let itemIndex = {{ count($ordenCompra->detalles) }};
        
        document.getElementById('addItem').addEventListener('click', function() {
            const container = document.getElementById('itemsContainer');
            const newItem = document.querySelector('.item-row').cloneNode(true);
            
            // Update input names with new index
            newItem.querySelectorAll('input, select').forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    input.setAttribute('name', name.replace(/\[\d+\]/, `[${itemIndex}]`));
                    if (input.tagName === 'SELECT') {
                        input.selectedIndex = 0;
                    } else if (input.type === 'number') {
                        input.value = input.name.includes('cantidad') ? '1' : '0.00';
                    }
                }
            });
            
            // Show remove button
            newItem.querySelector('.remove-item').classList.remove('hidden');
            
            container.appendChild(newItem);
            itemIndex++;
            
            updateRemoveButtons();
        });
        
        document.addEventListener('click', function(e) {
            if (e.target.closest('.remove-item')) {
                e.target.closest('.item-row').remove();
                updateRemoveButtons();
            }
        });
        
        function updateRemoveButtons() {
            const items = document.querySelectorAll('.item-row');
            items.forEach((item, index) => {
                const removeBtn = item.querySelector('.remove-item');
                if (items.length > 1) {
                    removeBtn.classList.remove('hidden');
                } else {
                    removeBtn.classList.add('hidden');
                }
            });
        }
    </script>
</x-app-layout>
