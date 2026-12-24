<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detalle de Cotización') }} #{{ $cotizacion->serie }}-{{ $cotizacion->numero }}
            </h2>
            <button onclick="window.print()" class="bg-gray-800 text-white px-4 py-2 rounded">Imprimir Presupuesto</button>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 bg-white p-12 shadow-sm rounded-lg" id="printable">
            <div class="flex justify-between items-start mb-8 border-b pb-8">
                <div>
                    <h1 class="text-2xl font-bold text-primary uppercase">Cotización Clínica</h1>
                    <p class="text-sm text-gray-500">Fecha Emisión: {{ $cotizacion->fecha_emision }}</p>
                    <p class="text-sm text-gray-500 font-bold">Válido hasta: {{ $cotizacion->fecha_vencimiento }}</p>
                </div>
                <div class="text-right">
                    <h2 class="text-lg font-bold">Nº {{ $cotizacion->serie }}-{{ $cotizacion->numero }}</h2>
                </div>
            </div>

            <div class="mb-8">
                <h3 class="font-bold border-b mb-2">Cliente / Paciente</h3>
                <p>{{ $cotizacion->paciente->nombre }}</p>
                <p>Dirección: {{ $cotizacion->paciente->direccion ?? '---' }}</p>
            </div>

            <table class="min-w-full mb-8">
                <thead class="bg-gray-100 italic">
                    <tr>
                        <th class="px-4 py-2 text-left">Descripción</th>
                        <th class="px-4 py-2 text-center" style="width: 80px;">Cant.</th>
                        <th class="px-4 py-2 text-right" style="width: 120px;">Unitario</th>
                        <th class="px-4 py-2 text-right" style="width: 120px;">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($cotizacion->detalles as $detalle)
                        <tr>
                            <td class="px-4 py-3">{{ $detalle->articulo->nombre }}</td>
                            <td class="px-4 py-3 text-center">{{ $detalle->cantidad }}</td>
                            <td class="px-4 py-3 text-right">S/ {{ number_format($detalle->precio_unitario, 2) }}</td>
                            <td class="px-4 py-3 text-right">S/ {{ number_format($detalle->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="flex justify-end">
                <div class="w-64">
                    <div class="flex justify-between py-1">
                        <span>Subtotal:</span>
                        <span>S/ {{ number_format($cotizacion->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b">
                        <span>IGV (18%):</span>
                        <span>S/ {{ number_format($cotizacion->igv, 2) }}</span>
                    </div>
                    <div class="flex justify-between py-2 text-xl font-bold">
                        <span>TOTAL:</span>
                        <span>S/ {{ number_format($cotizacion->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-12 text-sm text-gray-500 italic">
                <p>Observaciones: {{ $cotizacion->observaciones ?? 'Sin observaciones adicionales.' }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
