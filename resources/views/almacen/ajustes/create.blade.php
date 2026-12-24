<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Registrar Ajuste de Stock') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('ajustes.store') }}" id="ajusteForm">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                            <div>
                                <x-input-label for="almacen_id" :value="__('Almacén')" />
                                <select id="almacen_id" name="almacen_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    @foreach($almacenes as $almacen)
                                        <option value="{{ $almacen->id }}">{{ $almacen->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="fecha_ajuste" :value="__('Fecha Ajuste')" />
                                <x-text-input id="fecha_ajuste" class="block mt-1 w-full" type="date" name="fecha_ajuste" value="{{ date('Y-m-d') }}" required />
                            </div>
                            <div>
                                <x-input-label for="tipo_ajuste" :value="__('Tipo de Ajuste')" />
                                <select id="tipo_ajuste" name="tipo_ajuste" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    <option value="Ingreso">Ingreso (Entrada)</option>
                                    <option value="Egreso">Egreso (Salida)</option>
                                </select>
                            </div>
                            <div>
                                <x-input-label for="motivo" :value="__('Motivo')" />
                                <x-text-input id="motivo" class="block mt-1 w-full" type="text" name="motivo" placeholder="Ej: Rotura, Obsequio, etc." required />
                            </div>
                        </div>

                        <div class="mb-6 overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/2">Artículo</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/4">Cantidad</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/4">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="detallesBody" class="bg-white divide-y divide-gray-200">
                                    <!-- Items added here -->
                                </tbody>
                            </table>
                            <div class="mt-4">
                                <button type="button" onclick="addRow()" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    + Agregar Item
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button class="ms-3 bg-primary hover:bg-primary-dark">
                                {{ __('Registrar Ajuste') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let rowCount = 0;
        const articulos = @json($articulos);

        function addRow() {
            const tbody = document.getElementById('detallesBody');
            const tr = document.createElement('tr');
            tr.id = `row-${rowCount}`;
            
            let options = '<option value="">Seleccione...</option>';
            articulos.forEach(art => {
                options += `<option value="${art.id}">${art.nombre}</option>`;
            });

            tr.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap">
                    <select name="items[${rowCount}][articulo_id]" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary text-sm" required>
                        ${options}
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
            document.getElementById(`row-${id}`).remove();
        }

        window.onload = addRow;
    </script>
</x-app-layout>
