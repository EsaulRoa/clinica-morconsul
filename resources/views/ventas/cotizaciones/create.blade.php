<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Generar Nueva Cotización') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b border-gray-200">
                <form action="{{ route('cotizaciones.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <x-input-label for="paciente_id" :value="__('Paciente')" />
                            <select name="paciente_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                <option value="">Seleccione un paciente</option>
                                @foreach($pacientes as $paciente)
                                    <option value="{{ $paciente->id }}">{{ $paciente->nombre_completo }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="observaciones" :value="__('Observaciones')" />
                            <x-text-input type="text" name="observaciones" class="block mt-1 w-full" placeholder="Validez de la oferta, etc." />
                        </div>
                    </div>

                    <!-- Items Section -->
                    <div class="mb-6">
                        <h3 class="font-bold text-lg mb-4">Servicios / Artículos</h3>
                        <table class="min-w-full divide-y divide-gray-200" id="table-items">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs uppercase">Artículo/Servicio</th>
                                    <th class="px-4 py-2 text-left text-xs uppercase" style="width: 100px;">Cant.</th>
                                    <th class="px-4 py-2 text-left text-xs uppercase" style="width: 120px;">Precio</th>
                                    <th class="px-4 py-2 text-left text-xs uppercase" style="width: 120px;">Total</th>
                                    <th class="px-4 py-2 text-right text-xs uppercase"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Dynamic rows via JS -->
                            </tbody>
                        </table>
                        <button type="button" onclick="addRow()" class="mt-4 text-sm text-primary font-bold">+ Agregar Línea</button>
                    </div>

                    <div class="flex flex-col items-end gap-2 mb-6">
                        <p class="text-xl font-bold">Total: S/ <span id="total-span">0.00</span></p>
                        <input type="hidden" name="total" id="total-input" value="0">
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <x-primary-button>
                            {{ __('Guardar Cotización') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let rowIdx = 0;
        function addRow() {
            const tbody = document.querySelector('#table-items tbody');
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="px-4 py-2">
                    <select name="items[\${rowIdx}][articulo_id]" class="w-full border-gray-300 rounded-md" onchange="updatePrice(this, \${rowIdx})">
                        <option value="">Seleccione...</option>
                        @foreach($articulos as $a)
                            <option value="{{ $a->id }}" data-price="{{ $a->precio_venta }}">{{ $a->nombre }}</option>
                        @endforeach
                    </select>
                </td>
                <td class="px-4 py-2"><input type="number" name="items[\${rowIdx}][cantidad]" value="1" min="1" class="w-full border-gray-300 rounded-md" onchange="calculateTotal()"></td>
                <td class="px-4 py-2"><input type="number" step="0.01" name="items[\${rowIdx}][precio]" class="w-full border-gray-300 rounded-md" onchange="calculateTotal()"></td>
                <td class="px-4 py-2"><span class="item-total">0.00</span></td>
                <td class="px-4 py-2 text-right"><button type="button" onclick="this.closest('tr').remove(); calculateTotal()" class="text-red-500">X</button></td>
            `;
            tbody.appendChild(row);
            rowIdx++;
        }

        function updatePrice(select, idx) {
            const price = select.options[select.selectedIndex].dataset.price;
            const inputPrice = select.closest('tr').querySelector('input[name*="[precio]"]');
            inputPrice.value = price;
            calculateTotal();
        }

        function calculateTotal() {
            let grandTotal = 0;
            document.querySelectorAll('#table-items tbody tr').forEach(tr => {
                const qty = tr.querySelector('input[name*="[cantidad]"]').value;
                const price = tr.querySelector('input[name*="[precio]"]').value;
                const total = (qty * price) || 0;
                tr.querySelector('.item-total').innerText = total.toFixed(2);
                grandTotal += total;
            });
            document.getElementById('total-span').innerText = grandTotal.toFixed(2);
            document.getElementById('total-input').value = grandTotal;
        }

        // Add first row
        addRow();
    </script>
</x-app-layout>
