<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detalle de Venta') }}: {{ $venta->serie }}-{{ $venta->numero }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('ventas.pdf', $venta) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Descargar PDF
                </a>
                <a href="{{ route('ventas.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 transition">
                    Volver
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Información General -->
                <div class="md:col-span-2 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold border-b pb-2 mb-4">Artículos Vendidos</h3>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Descripción</th>
                                        <th class="px-4 py-2 text-center text-xs font-bold text-gray-500 uppercase">Cant.</th>
                                        <th class="px-4 py-2 text-right text-xs font-bold text-gray-500 uppercase">Precio</th>
                                        <th class="px-4 py-2 text-right text-xs font-bold text-gray-500 uppercase">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($venta->detalles as $detalle)
                                        <tr>
                                            <td class="px-4 py-3 text-sm">
                                                <div class="font-semibold text-gray-800">{{ $detalle->articulo->nombre }}</div>
                                                <div class="text-xs text-gray-500">{{ $detalle->articulo->codigo_barras }}</div>
                                            </td>
                                            <td class="px-4 py-3 text-center text-sm">{{ number_format($detalle->cantidad, 2) }}</td>
                                            <td class="px-4 py-3 text-right text-sm">S/ {{ number_format($detalle->precio_unitario, 2) }}</td>
                                            <td class="px-4 py-3 text-right text-sm font-bold">S/ {{ number_format($detalle->total, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="bg-gray-50">
                                        <td colspan="3" class="px-4 py-2 text-right text-sm font-bold">Subtotal:</td>
                                        <td class="px-4 py-2 text-right text-sm font-bold">S/ {{ number_format($venta->subtotal, 2) }}</td>
                                    </tr>
                                    <tr class="bg-gray-50">
                                        <td colspan="3" class="px-4 py-2 text-right text-sm font-bold">IGV (18%):</td>
                                        <td class="px-4 py-2 text-right text-sm font-bold">S/ {{ number_format($venta->igv, 2) }}</td>
                                    </tr>
                                    <tr class="bg-gray-100">
                                        <td colspan="3" class="px-4 py-3 text-right text-base font-bold text-primary">TOTAL:</td>
                                        <td class="px-4 py-3 text-right text-base font-bold text-primary">S/ {{ number_format($venta->total, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Datos del Cliente y Venta -->
                <div class="space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                        <div class="p-6">
                            <h3 class="text-lg font-bold border-b pb-2 mb-4">Información del Cliente</h3>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold">Nombre / Razón Social</p>
                                    @if($venta->cliente)
                                        <p class="text-sm font-semibold">{{ $venta->cliente->razon_social ?: $venta->cliente->nombre_completo }}</p>
                                    @else
                                        <p class="text-sm font-semibold text-red-500 italic">Cliente no encontrado</p>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold">{{ ($venta->cliente && $venta->cliente->documento_tipo) ? $venta->cliente->documento_tipo : 'DOCUMENTO' }}</p>
                                    <p class="text-sm font-semibold">{{ $venta->cliente->documento_numero ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold">Dirección</p>
                                    <p class="text-sm">{{ $venta->cliente->direccion ?? 'No registrada' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                        <div class="p-6">
                            <h3 class="text-lg font-bold border-b pb-2 mb-4">Datos de la Operación</h3>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold">Fecha y Hora</p>
                                    <p class="text-sm">{{ \Carbon\Carbon::parse($venta->fecha_emision)->format('d/m/Y') }} {{ $venta->hora_emision }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold">Sede / Sucursal</p>
                                    <p class="text-sm">{{ $venta->sucursal->nombre }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold">Forma de Pago</p>
                                    <span class="px-2 py-0.5 rounded text-xs font-bold {{ $venta->forma_pago == 'CONTADO' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $venta->forma_pago }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold">Método de Pago</p>
                                    <p class="text-sm font-semibold uppercase">{{ $venta->metodo_pago }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold">Vendedor</p>
                                    <p class="text-sm">{{ $venta->usuario->name }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
