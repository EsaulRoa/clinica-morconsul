<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nueva Solicitud de Laboratorio') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b border-gray-200">
                <form action="{{ route('laboratorio.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="paciente_id" :value="__('Paciente')" />
                            <select name="paciente_id" id="paciente_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                <option value="">Seleccione un paciente</option>
                                @foreach($pacientes as $paciente)
                                    <option value="{{ $paciente->id }}">{{ $paciente->nombre_completo }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="medico_solicitante_id" :value="__('Médico Solicitante')" />
                            <select name="medico_solicitante_id" id="medico_solicitante_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                <option value="">Seleccione un médico</option>
                                @foreach($medicos as $medico)
                                    <option value="{{ $medico->id }}">{{ $medico->nombre_completo }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <x-input-label for="fecha_solicitud" :value="__('Fecha de Solicitud')" />
                        <x-text-input type="date" name="fecha_solicitud" id="fecha_solicitud" value="{{ date('Y-m-d') }}" class="block mt-1 w-full" required />
                    </div>

                    <div class="mb-4">
                        <x-input-label :value="__('Seleccionar Exámenes')" />
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-2 mt-2">
                            @foreach($examenes as $examen)
                                <label class="flex items-center">
                                    <input type="checkbox" name="examenes[]" value="{{ $examen->id }}" class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary">
                                    <span class="ms-2 text-sm text-gray-600">{{ $examen->nombre }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-4">
                        <x-input-label for="observaciones" :value="__('Observaciones')" />
                        <textarea name="observaciones" id="observaciones" rows="3" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm"></textarea>
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <a href="{{ route('laboratorio.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Cancelar</a>
                        <x-primary-button>
                            {{ __('Guardar Solicitud') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
