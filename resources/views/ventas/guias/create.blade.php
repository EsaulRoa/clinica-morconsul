<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nueva Guía de Remisión') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <form action="{{ route('guias.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <x-input-label for="venta_id" value="Venta de Referencia (Opcional)" />
                                <select name="venta_id" id="venta_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="">-- Sin Venta --</option>
                                    @foreach(App\Models\Venta::latest()->take(20)->get() as $v)
                                        <option value="{{ $v->id }}" {{ (isset($venta) && $venta->id == $v->id) ? 'selected' : '' }}>
                                            {{ $v->serie }}-{{ $v->numero }} ({{ $v->cliente->nombre_completo }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="cliente_id" value="Cliente" />
                                <select name="cliente_id" id="cliente_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
                                    <option value="">Seleccione un cliente</option>
                                    @foreach($clientes as $cliente)
                                        <option value="{{ $cliente->id }}" {{ (isset($venta) && $venta->persona_id == $cliente->id) ? 'selected' : '' }}>
                                            {{ $cliente->nombre_completo }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <x-input-label for="sucursal_origen_id" value="Sucursal Origen" />
                                <select name="sucursal_origen_id" id="sucursal_origen_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
                                    @foreach($sucursales as $sucursal)
                                        <option value="{{ $sucursal->id }}">{{ $sucursal->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="sucursal_destino_id" value="Sucursal Destino" />
                                <select name="sucursal_destino_id" id="sucursal_destino_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
                                    @foreach($sucursales as $sucursal)
                                        <option value="{{ $sucursal->id }}">{{ $sucursal->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="transportista_id" value="Transportista" />
                                <select name="transportista_id" id="transportista_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
                                    <option value="">Seleccione un transportista</option>
                                    @foreach($transportistas as $trans)
                                        <option value="{{ $trans->id }}">{{ $trans->nombre_completo }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <x-input-label for="fecha_emision" value="Fecha de Emisión" />
                                <x-text-input type="date" name="fecha_emision" id="fecha_emision" value="{{ date('Y-m-d') }}" class="block mt-1 w-full" required />
                            </div>
                            <div>
                                <x-input-label for="motivo_traslado" value="Motivo de Traslado" />
                                <x-text-input type="text" name="motivo_traslado" id="motivo_traslado" value="VENTA" class="block mt-1 w-full" />
                            </div>
                        </div>

                        <div class="mb-4">
                            <h3 class="font-bold mb-2">Artículos a Trasladar</h3>
                            <table class="min-w-full divide-y divide-gray-200" id="itemsTable">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-bold text-gray-500">Artículo</th>
                                        <th class="px-4 py-2 text-left text-xs font-bold text-gray-500">Cantidad</th>
                                        <th class="px-4 py-2 text-right text-xs font-bold text-gray-500">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($venta)
                                        @foreach($venta->detalles as $index => $detalle)
                                            <tr>
                                                <td class="px-4 py-2">
                                                    <input type="hidden" name="items[{{ $index }}][articulo_id]" value="{{ $detalle->articulo_id }}">
                                                    {{ $detalle->articulo->nombre }}
                                                </td>
                                                <td class="px-4 py-2">
                                                    <x-text-input type="number" name="items[{{ $index }}][cantidad]" value="{{ $detalle->cantidad }}" class="w-20" required />
                                                </td>
                                                <td class="px-4 py-2 text-right">
                                                    <button type="button" class="text-red-600 hover:text-red-900 remove-row">Eliminar</button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                            <div class="mt-4">
                                <x-secondary-button id="addItem">Agregar Artículo Manualmente</x-secondary-button>
                            </div>
                        </div>

                        <div class="flex justify-end mt-4">
                            <x-primary-button>Emitir Guía de Remisión</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let itemCount = {{ $venta ? count($venta->detalles) : 0 }};
        const artikulos = @json(App\Models\Articulo::select('id', 'nombre')->get());

        document.getElementById('addItem').addEventListener('click', function() {
            const tbody = document.querySelector('#itemsTable tbody');
            const row = document.createElement('tr');
            
            let options = artikulos.map(a => `<option value="${a.id}">${a.nombre}</option>`).join('');
            
            row.innerHTML = `
                <td class="px-4 py-2">
                    <select name="items[${itemCount}][articulo_id]" class="w-full border-gray-300 rounded-md shadow-sm">
                        ${options}
                    </select>
                </td>
                <td class="px-4 py-2">
                    <x-text-input type="number" name="items[${itemCount}][cantidad]" value="1" class="w-20" required />
                </td>
                <td class="px-4 py-2 text-right">
                    <button type="button" class="text-red-600 hover:text-red-900 remove-row">Eliminar</button>
                </td>
            `;
            tbody.appendChild(row);
            itemCount++;
            
            row.querySelector('.remove-row').addEventListener('click', function() {
                row.remove();
            });
        });

        document.querySelectorAll('.remove-row').forEach(btn => {
            btn.addEventListener('click', function() {
                this.closest('tr').remove();
            });
        });
    </script>
</x-app-layout>
