<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Registrar Nuevo Traslado') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('traslados.store') }}" id="trasladoForm">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                            <div>
                                <x-input-label for="almacen_origen_id" :value="__('Almacén Origen')" />
                                <select id="almacen_origen_id" name="almacen_origen_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    @foreach($almacenes as $almacen)
                                        <option value="{{ $almacen->id }}">{{ $almacen->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="almacen_destino_id" :value="__('Almacén Destino')" />
                                <select id="almacen_destino_id" name="almacen_destino_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    @foreach($almacenes as $almacen)
                                        <option value="{{ $almacen->id }}">{{ $almacen->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="fecha_traslado" :value="__('Fecha Traslado')" />
                                <x-text-input id="fecha_traslado" class="block mt-1 w-full" type="date" name="fecha_traslado" value="{{ date('Y-m-d') }}" required />
                            </div>
                        </div>

                        <div class="mb-6">
                            <x-input-label for="observaciones" :value="__('Observaciones')" />
                            <textarea id="observaciones" name="observaciones" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" rows="2"></textarea>
                        </div>

                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Detalles del Traslado</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200" id="detallesTable">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/2">Artículo</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/4">Cantidad</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/4">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="detallesBody" class="bg-white divide-y divide-gray-200">
                                        <!-- Items will be added here via JS -->
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-4">
                                <button type="button" onclick="addRow()" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    + Agregar Item
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button class="ms-3 bg-primary hover:bg-primary-dark">
                                {{ __('Registrar Traslado') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let rowCount = 0;

        function addRow() {
            const tbody = document.getElementById('detallesBody');
            const tr = document.createElement('tr');
            tr.id = `row-${rowCount}`;
            tr.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap">
                    <select name="items[${rowCount}][articulo_id]" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary text-sm" required>
                        <option value="">Seleccione...</option>
                        @foreach($articulos as $articulo)
                            <option value="{{ $articulo->id }}">{{ $articulo->nombre }}</option>
                        @endforeach
                    </select>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <input type="number" name="items[${rowCount}][cantidad]" step="0.01" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary text-sm" required>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button type="button" onclick="removeRow(${rowCount})" class="text-red-600 hover:text-red-900 font-bold">Remover</button>
                </td>
            `;
            tbody.appendChild(tr);
            rowCount++;
        }

        function removeRow(id) {
            const row = document.getElementById(`row-${id}`);
            row.remove();
        }

        // Initialize with one row
        window.onload = addRow;
    </script>
</x-app-layout>
