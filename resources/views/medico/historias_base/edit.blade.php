<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Historia Clínica') }}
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
                    <div class="mb-6 p-4 bg-primary-light border border-blue-200 rounded-lg">
                        <div class="flex items-center space-x-4">
                            <div class="h-12 w-12 rounded-full bg-primary flex items-center justify-center text-white text-xl font-black">
                                {{ substr($historiasBase->paciente->nombres, 0, 1) }}{{ substr($historiasBase->paciente->apellidos, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ $historiasBase->paciente->nombre_completo }}</h3>
                                <p class="text-sm text-gray-600">Historia N°: {{ $historiasBase->numero_historia }}</p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('historias-base.update', $historiasBase) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="space-y-6">
                            <div>
                                <x-input-label for="antecedentes" :value="__('Antecedentes Médicos')" />
                                <textarea id="antecedentes" name="antecedentes" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" rows="4" placeholder="Antecedentes personales, familiares, quirúrgicos, etc.">{{ old('antecedentes', $historiasBase->antecedentes) }}</textarea>
                                @error('antecedentes')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <x-input-label for="alergias" :value="__('Alergias')" />
                                <textarea id="alergias" name="alergias" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" rows="3" placeholder="Alergias conocidas a medicamentos, alimentos, etc.">{{ old('alergias', $historiasBase->alergias) }}</textarea>
                                @error('alergias')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <x-input-label for="medicamentos_actuales" :value="__('Medicamentos Actuales')" />
                                <textarea id="medicamentos_actuales" name="medicamentos_actuales" class="block mt-1 w-full border-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm" rows="3" placeholder="Medicamentos que el paciente está tomando actualmente">{{ old('medicamentos_actuales', $historiasBase->medicamentos_actuales) }}</textarea>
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
                                {{ __('Actualizar Historia Clínica') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
