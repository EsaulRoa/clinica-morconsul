<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nueva Órden de Compra') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('ordenes-compra.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <!-- Proveedor -->
                            <div>
                                <x-input-label for="proveedor_id" :value="__('Proveedor')" />
                                <select id="proveedor_id" name="proveedor_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    <option value="">Seleccione un proveedor</option>
                                    @foreach($proveedores as $proveedor)
                                        <option value="{{ $proveedor->id }}">{{ $proveedor->nombre_completo }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Sucursal -->
                            <div>
                                <x-input-label for="sucursal_id" :value="__('Sucursal')" />
                                <select id="sucursal_id" name="sucursal_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    @foreach($sucursales as $sucursal)
                                        <option value="{{ $sucursal->id }}">{{ $sucursal->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Fecha Emisión -->
                            <div>
                                <x-input-label for="fecha_emision" :value="__('Fecha Emisión')" />
                                <x-text-input id="fecha_emision" class="block mt-1 w-full" type="date" name="fecha_emision" :value="old('fecha_emision', date('Y-m-d'))" required />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Fecha Entrega Estimada -->
                            <div>
                                <x-input-label for="fecha_entrega_estimada" :value="__('Fecha Entrega Estimada')" />
                                <x-text-input id="fecha_entrega_estimada" class="block mt-1 w-full" type="date" name="fecha_entrega_estimada" :value="old('fecha_entrega_estimada')" required />
                            </div>

                            <!-- Observaciones -->
                            <div>
                                <x-input-label for="observaciones" :value="__('Observaciones')" />
                                <textarea id="observaciones" name="observaciones" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" rows="1">{{ old('observaciones') }}</textarea>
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
                                <div class="item-row bg-gray-50 p-4 rounded-lg border border-gray-200 relative">
                                    <button type="button" class="remove-item absolute top-2 right-2 text-red-600 hover:text-red-800 hidden">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                        <div class="md:col-span-2">
                                            <x-input-label value="Artículo" />
                                            <select name="items[0][articulo_id]" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                                <option value="">Seleccione un artículo</option>
                                                @foreach($articulos as $articulo)
                                                    <option value="{{ $articulo->id }}">{{ $articulo->nombre }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <x-input-label value="Cantidad" />
                                            <x-text-input type="number" step="0.01" name="items[0][cantidad]" value="1" min="0.01" class="block mt-1 w-full" required />
                                        </div>
                                        <div>
                                            <x-input-label value="Precio Unit." />
                                            <x-text-input type="number" step="0.01" name="items[0][precio_unitario]" value="0.00" min="0.01" class="block mt-1 w-full" required />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-8 pt-6 border-t">
                            <a href="{{ route('ordenes-compra.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
                                Cancelar
                            </a>
                            <x-primary-button class="bg-primary hover:bg-primary-dark">
                                {{ __('Guardar Órden') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let itemIndex = 1;
        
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
