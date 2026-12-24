<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Nueva Historia Clínica') }}
            </h2>
            <a href="{{ route('historias-base.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-md text-xs font-bold uppercase tracking-widest hover:bg-gray-700 transition">
                Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('historias-base.store') }}" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <x-input-label for="paciente_id" :value="__('Paciente')" />
                                <select id="paciente_id" name="paciente_id" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                                    <option value="">Seleccione un paciente</option>
                                    @foreach($pacientes as $paciente)
                                        <option value="{{ $paciente->id }}" {{ old('paciente_id') == $paciente->id ? 'selected' : '' }}>
                                            {{ $paciente->nombre_completo }} - {{ $paciente->documento_numero }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('paciente_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <x-input-label for="numero_historia" :value="__('Número de Historia')" />
                                <x-text-input id="numero_historia" class="block mt-1 w-full bg-gray-100" type="text" name="numero_historia" :value="$numeroHistoria" readonly />
                                <p class="mt-1 text-xs text-gray-500 italic">Este número se genera automáticamente</p>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <x-input-label for="antecedentes" :value="__('Antecedentes Médicos')" />
                                <textarea id="antecedentes" name="antecedentes" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" rows="4" placeholder="Antecedentes personales, familiares, quirúrgicos, etc.">{{ old('antecedentes') }}</textarea>
                                @error('antecedentes')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <x-input-label for="alergias" :value="__('Alergias')" />
                                <textarea id="alergias" name="alergias" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" rows="3" placeholder="Alergias conocidas a medicamentos, alimentos, etc.">{{ old('alergias') }}</textarea>
                                @error('alergias')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <x-input-label for="medicamentos_actuales" :value="__('Medicamentos Actuales')" />
                                <textarea id="medicamentos_actuales" name="medicamentos_actuales" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" rows="3" placeholder="Medicamentos que el paciente está tomando actualmente">{{ old('medicamentos_actuales') }}</textarea>
                                @error('medicamentos_actuales')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-8 pt-6 border-t">
                            <a href="{{ route('historias-base.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
                                Cancelar
                            </a>
                            <x-primary-button class="bg-primary hover:bg-primary-dark">
                                {{ __('Crear Historia Clínica') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
