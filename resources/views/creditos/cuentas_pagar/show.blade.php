<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalle de Cuenta por Pagar') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Info de la Cuenta -->
                <div class="md:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-bold mb-4 border-b pb-2">Resumen</h3>
                        <p class="text-sm text-gray-600">Proveedor:</p>
                        <p class="font-bold mb-3">{{ $cuenta->proveedor->nombre }}</p>
                        
                        <p class="text-sm text-gray-600">Fecha Emisión:</p>
                        <p class="font-bold mb-3">{{ $cuenta->fecha_emision }}</p>

                        <p class="text-sm text-gray-600">Monto Original:</p>
                        <p class="font-bold mb-3 text-lg">S/ {{ number_format($cuenta->monto_original, 2) }}</p>

                        <p class="text-sm text-gray-600">Saldo Pendiente:</p>
                        <p class="font-bold mb-3 text-2xl text-red-600">S/ {{ number_format($cuenta->saldo_actual, 2) }}</p>

                        <p class="text-sm text-gray-600">Estado:</p>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $cuenta->estado == 'PAGADA' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $cuenta->estado }}
                        </span>
                    </div>

                    @can('cuentas-pagar.pagar')
                    @if($cuenta->saldo_actual > 0)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mt-6">
                            <h3 class="text-lg font-bold mb-4 border-b pb-2">Registrar Amortización</h3>
                            <form action="{{ route('cuentas-pagar.amortizar', $cuenta->id) }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <x-input-label for="monto" value="Monto a Pagar" />
                                    <x-text-input id="monto" name="monto" type="number" step="0.01" class="block mt-1 w-full" value="{{ $cuenta->saldo_actual }}" required />
                                </div>
                                <div class="mb-4">
                                    <x-input-label for="caja_id" value="Caja / Origen Fondos" />
                                    <select name="caja_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                        @foreach($cajas as $caja)
                                            <option value="{{ $caja->id }}">{{ $caja->nombre }} (Saldo: S/ {{ number_format($caja->saldo_actual, 2) }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <x-input-label for="metodo_pago" value="Método de Pago" />
                                    <select name="metodo_pago" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                        <option value="Efectivo">Efectivo</option>
                                        <option value="Transferencia">Transferencia</option>
                                        <option value="Cheque">Cheque</option>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <x-input-label for="observaciones" value="Observaciones" />
                                    <x-text-input id="observaciones" name="observaciones" type="text" class="block mt-1 w-full" />
                                </div>
                                <x-primary-button class="w-full justify-center bg-primary">Pagar ahora</x-primary-button>
                            </form>
                        </div>
                    @endif
                    @endcan
                </div>

                <!-- Historial de Pagos -->
                <div class="md:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-bold mb-4 border-b pb-2">Historial de Amortizaciones</h3>
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Monto</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Observaciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($cuenta->amortizaciones as $amort)
                                    <tr>
                                        <td class="px-4 py-2 text-sm text-gray-900">{{ $amort->numero_cuota }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">{{ $amort->fecha_pago }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-900 font-bold">S/ {{ number_format($amort->monto_pagado, 2) }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">{{ $amort->observaciones }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-gray-400">
                                            No hay pagos registrados.
                                            <div class="flex gap-2 justify-center mt-4">
                                                <a href="{{ route('cuentas-pagar.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded text-sm">Volver</a>
                                                <a href="{{ route('letras.create-pagar', ['cuenta_id' => $cuenta->id]) }}" class="bg-primary text-white px-4 py-2 rounded text-sm">Canjear por Letra</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
