<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalle de Guía de Remisión') }}: {{ $guia->serie }}-{{ $guia->numero }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-bold border-b pb-2 mb-4 text-primary">Información General</h3>
                        <p><strong>Fecha de Emisión:</strong> {{ $guia->fecha_emision }}</p>
                        <p><strong>Cliente:</strong> {{ $guia->cliente->nombre }}</p>
                        <p><strong>Motivo Traslado:</strong> {{ $guia->motivo_traslado }}</p>
                        <p><strong>Venta Ref:</strong> {{ $guia->venta ? $guia->venta->serie . '-' . $guia->venta->numero : 'N/A' }}</p>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold border-b pb-2 mb-4 text-primary">Logística</h3>
                        <p><strong>Origen:</strong> {{ $guia->sucursalOrigen->nombre }}</p>
                        <p><strong>Destino:</strong> {{ $guia->sucursalDestino->nombre }}</p>
                        <p><strong>Transportista:</strong> {{ $guia->transportista->nombre }}</p>
                        <p><strong>Estado:</strong> {{ $guia->estado }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-bold mb-4">Artículos Trasladados</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Artículo</th>
                                <th class="px-4 py-2 text-right text-xs font-bold text-gray-500 uppercase">Cantidad</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($guia->detalles as $detalle)
                                <tr>
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $detalle->articulo->nombre }}</td>
                                    <td class="px-4 py-2 text-sm text-right font-bold">{{ $detalle->cantidad }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="mt-4 flex gap-4">
                <a href="{{ route('guias.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Volver</a>
                <button onclick="window.print()" class="bg-primary text-white px-4 py-2 rounded">Imprimir Guía</button>
            </div>
        </div>
    </div>
</x-app-layout>
