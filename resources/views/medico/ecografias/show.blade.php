<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalle de Solicitud de Ecografía') }} #{{ $solicitud->id }}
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
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="font-bold text-lg mb-2">Observaciones / Informe</h3>
                    <p class="p-4 bg-gray-50 rounded border">{{ $solicitud->observaciones ?? 'Sin observaciones.' }}</p>
                </div>

                @if($solicitud->estado == 'PENDIENTE')
                    <form action="{{ route('ecografias.update', $solicitud->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <x-input-label for="observaciones" :value="__('Registrar Informe / Resultados')" />
                            <textarea name="observaciones" id="observaciones" rows="5" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>{{ $solicitud->observaciones }}</textarea>
                        </div>
                        <div class="flex items-center justify-end">
                            <x-primary-button>
                                {{ __('Marcar como Realizada') }}
                            </x-primary-button>
                        </div>
                    </form>
                @endif
                
                <div class="mt-4">
                    <a href="{{ route('ecografias.index') }}" class="text-primary hover:text-indigo-900">Volver al listado</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
