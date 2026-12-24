<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalle de Hospitalización') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <h3 class="font-bold text-lg mb-2">Información del Paciente</h3>
                        <p><strong>Paciente:</strong> {{ $hospitalizacion->paciente->nombre }}</p>
                        <p><strong>Médico Tratante:</strong> {{ $hospitalizacion->medico->nombre }}</p>
                        <p><strong>Sucursal:</strong> {{ $hospitalizacion->sucursal->nombre }}</p>
                        <p><strong>Habitación:</strong> {{ $hospitalizacion->numero_habitacion }}</p>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg mb-2">Estado del Internamiento</h3>
                        <p><strong>Ingreso:</strong> {{ $hospitalizacion->fecha_ingreso }} {{ $hospitalizacion->hora_ingreso }}</p>
                        <p><strong>Estado Actual:</strong> 
                            <span class="px-2 py-1 rounded-full text-xs font-bold {{ $hospitalizacion->estado == 'INTERNADO' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                {{ $hospitalizacion->estado }}
                            </span>
                        </p>
                        @if($hospitalizacion->estado == 'ALTA')
                            <p><strong>Fecha Alta:</strong> {{ $hospitalizacion->fecha_alta }} {{ $hospitalizacion->hora_alta }}</p>
                        @endif
                    </div>
                </div>

                <div class="mb-8">
                    <h3 class="font-bold text-lg mb-2">Motivo y Diagnóstico</h3>
                    <div class="p-4 bg-gray-50 rounded border mb-4">
                        <strong>Motivo:</strong><br>{{ $hospitalizacion->motivo_ingreso }}
                    </div>
                    <div class="p-4 bg-gray-50 rounded border">
                        <strong>Diagnóstico inicial:</strong><br>{{ $hospitalizacion->diagnostico_ingreso }}
                    </div>
                </div>

                @if($hospitalizacion->estado == 'INTERNADO')
                    <div class="border-t pt-6">
                        <h3 class="font-bold text-lg mb-4 text-red-600">Registrar Alta Médica</h3>
                        <form action="{{ route('hospitalizacion.alta', $hospitalizacion->id) }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <x-input-label for="fecha_alta" :value="__('Fecha Alta')" />
                                    <x-text-input type="date" name="fecha_alta" value="{{ date('Y-m-d') }}" class="block mt-1 w-full" />
                                </div>
                                <div>
                                    <x-input-label for="hora_alta" :value="__('Hora Alta')" />
                                    <x-text-input type="time" name="hora_alta" value="{{ date('H:i') }}" class="block mt-1 w-full" />
                                </div>
                            </div>
                            <div class="mb-4">
                                <x-input-label for="observaciones" :value="__('Observaciones de Alta / Tratamiento a seguir')" />
                                <textarea name="observaciones" rows="4" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required></textarea>
                            </div>
                            <div class="flex justify-end">
                                <x-primary-button class="bg-red-600 hover:bg-red-700">
                                    {{ __('Confirmar Alta Médica') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
