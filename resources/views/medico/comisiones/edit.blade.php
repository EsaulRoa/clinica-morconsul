<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Comisión') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('comisiones.update', $comisione) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <x-input-label for="medico_id" :value="__('Médico')" />
                                <select name="medico_id" id="medico_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    <option value="">Seleccione un médico</option>
                                    @foreach($medicos as $medico)
                                        <option value="{{ $medico->id }}" {{ old('medico_id', $comisione->medico_id) == $medico->id ? 'selected' : '' }}>
                                            {{ $medico->nombre_completo }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('medico_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <x-input-label for="paciente_referido_id" :value="__('Paciente Referido')" />
                                <select name="paciente_referido_id" id="paciente_referido_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    <option value="">Seleccione un paciente</option>
                                    @foreach($pacientes as $paciente)
                                        <option value="{{ $paciente->id }}" {{ old('paciente_referido_id', $comisione->paciente_referido_id) == $paciente->id ? 'selected' : '' }}>
                                            {{ $paciente->nombre_completo }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('paciente_referido_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div>
                                <x-input-label for="fecha_comision" :value="__('Fecha de Comisión')" />
                                <x-text-input id="fecha_comision" class="block mt-1 w-full" type="date" name="fecha_comision" :value="old('fecha_comision', $comisione->fecha_comision)" required />
                                @error('fecha_comision')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <x-input-label for="monto_venta" :value="__('Monto de Venta (S/)')" />
                                <x-text-input id="monto_venta" class="block mt-1 w-full" type="number" step="0.01" name="monto_venta" :value="old('monto_venta', $comisione->monto_venta)" required />
                                @error('monto_venta')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <x-input-label for="porcentaje_comision" :value="__('% Comisión')" />
                                <x-text-input id="porcentaje_comision" class="block mt-1 w-full" type="number" step="0.01" name="porcentaje_comision" :value="old('porcentaje_comision', $comisione->porcentaje_comision)" required />
                                @error('porcentaje_comision')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-6">
                            <x-input-label for="concepto" :value="__('Concepto')" />
                            <x-text-input id="concepto" class="block mt-1 w-full" type="text" name="concepto" :value="old('concepto', $comisione->concepto)" />
                            @error('concepto')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <x-input-label for="observaciones" :value="__('Observaciones')" />
                            <textarea id="observaciones" name="observaciones" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" rows="3">{{ old('observaciones', $comisione->observaciones) }}</textarea>
                            @error('observaciones')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end mt-6 pt-6 border-t">
                            <a href="{{ route('comisiones.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
                                Cancelar
                            </a>
                            <x-primary-button class="bg-primary hover:bg-primary-dark">
                                {{ __('Actualizar Comisión') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
