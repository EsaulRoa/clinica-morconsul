<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalle de Solicitud de Laboratorio') }} #{{ $solicitud->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <p><strong>Paciente:</strong> {{ $solicitud->paciente->nombre }}</p>
                        <p><strong>Médico:</strong> {{ $solicitud->medico->nombre }}</p>
                        <p><strong>Fecha:</strong> {{ $solicitud->fecha_solicitud }}</p>
                    </div>
                    <div>
                        <p><strong>Estado:</strong> {{ $solicitud->estado }}</p>
                        <p><strong>Observaciones:</strong> {{ $solicitud->observaciones }}</p>
                    </div>
                </div>

                <form action="{{ route('laboratorio.resultados', $solicitud->id) }}" method="POST">
                    @csrf
                    <h3 class="font-bold text-lg mb-4">Exámenes y Resultados</h3>
                    <table class="min-w-full divide-y divide-gray-200 border">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Examen</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Resultado</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($solicitud->detalles as $detalle)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $detalle->examen->nombre }}</td>
                                    <td class="px-6 py-4">
                                        @if($solicitud->estado == 'PENDIENTE')
                                            <x-text-input type="text" name="resultados[{{ $detalle->id }}]" value="{{ $detalle->resultado }}" class="w-full" />
                                        @else
                                            {{ $detalle->resultado }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if($solicitud->estado == 'PENDIENTE')
                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Guardar y Marcar como Completado') }}
                            </x-primary-button>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
