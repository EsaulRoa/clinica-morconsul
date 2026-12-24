<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Registrar Ingreso de Hospitalización') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b border-gray-200">
                <form action="{{ route('hospitalizacion.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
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
                            <x-input-label for="medico_tratante_id" :value="__('Médico Tratante')" />
                            <select name="medico_tratante_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                <option value="">Seleccione un médico</option>
                                @foreach($medicos as $medico)
                                    <option value="{{ $medico->id }}">{{ $medico->nombre_completo }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="sucursal_id" :value="__('Sucursal')" />
                            <select name="sucursal_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                @foreach($sucursales as $sucursal)
                                    <option value="{{ $sucursal->id }}">{{ $sucursal->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <x-input-label for="numero_habitacion" :value="__('Nº Habitación')" />
                            <x-text-input type="text" name="numero_habitacion" class="block mt-1 w-full" required />
                        </div>
                        <div>
                            <x-input-label for="fecha_ingreso" :value="__('Fecha Ingreso')" />
                            <x-text-input type="date" name="fecha_ingreso" value="{{ date('Y-m-d') }}" class="block mt-1 w-full" required />
                        </div>
                        <div>
                            <x-input-label for="hora_ingreso" :value="__('Hora Ingreso')" />
                            <x-text-input type="time" name="hora_ingreso" value="{{ date('H:i') }}" class="block mt-1 w-full" required />
                        </div>
                    </div>

                    <div class="mb-4">
                        <x-input-label for="motivo_ingreso" :value="__('Motivo de Ingreso')" />
                        <textarea name="motivo_ingreso" rows="3" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required></textarea>
                    </div>

                    <div class="mb-4">
                        <x-input-label for="diagnostico_ingreso" :value="__('Diagnóstico Inicial')" />
                        <textarea name="diagnostico_ingreso" rows="3" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm"></textarea>
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <x-primary-button>
                            {{ __('Registrar Ingreso') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
