<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detalle Historia Clínica') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('historias-base.edit', $historiasBase) }}" class="inline-flex items-center px-4 py-2 bg-primary text-white rounded-md text-xs font-bold uppercase tracking-widest hover:bg-primary-dark transition">
                    Editar
                </a>
                <a href="{{ route('historias-base.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-md text-xs font-bold uppercase tracking-widest hover:bg-gray-700 transition">
                    Volver
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-blue-100 mb-8">
                <div class="p-8 flex items-center justify-between">
                    <div class="flex items-center space-x-6">
                        <div class="h-20 w-20 rounded-full bg-primary flex items-center justify-center text-white text-3xl font-black">
                            {{ substr($historiasBase->paciente->nombres, 0, 1) }}{{ substr($historiasBase->paciente->apellidos, 0, 1) }}
                        </div>
                        <div>
                            <h1 class="text-3xl font-black text-gray-900">{{ $historiasBase->paciente->nombre_completo }}</h1>
                            <p class="text-gray-500 font-medium">
                                {{ $historiasBase->paciente->documento_tipo }}: {{ $historiasBase->paciente->documento_numero }} | 
                                {{ $historiasBase->paciente->fecha_nacimiento ? $historiasBase->paciente->fecha_nacimiento->age . ' años' : 'Edad no reg.' }} |
                                {{ $historiasBase->paciente->genero == 'M' ? 'Masculino' : 'Femenino' }}
                            </p>
                            <div class="mt-2 text-xs font-bold uppercase tracking-wider text-primary bg-primary-light px-3 py-1 rounded-full inline-block">
                                Historia #{{ $historiasBase->numero_historia }}
                            </div>
                        </div>
                    </div>
                    <div class="text-right hidden md:block">
                        <div class="text-xs text-gray-400 font-bold uppercase tracking-widest">Contacto</div>
                        <div class="text-gray-800 font-bold">{{ $historiasBase->paciente->telefono ?? 'S/T' }}</div>
                        <div class="text-gray-500 text-sm">{{ $historiasBase->paciente->email ?? 'S/E' }}</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="text-lg font-black text-gray-800 mb-4 border-b pb-2">Antecedentes Médicos</h3>
                    <p class="text-sm text-gray-700 whitespace-pre-line">{{ $historiasBase->antecedentes ?? 'Ninguno registrado.' }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="text-lg font-black text-gray-800 mb-4 border-b pb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Alergias
                    </h3>
                    <p class="text-sm text-red-600 font-bold whitespace-pre-line">{{ $historiasBase->alergias ?? 'No registra.' }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 lg:col-span-2">
                    <h3 class="text-lg font-black text-gray-800 mb-4 border-b pb-2">Medicamentos Actuales</h3>
                    <p class="text-sm text-gray-700 whitespace-pre-line">{{ $historiasBase->medicamentos_actuales ?? 'Sin datos.' }}</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                <h3 class="text-lg font-black text-gray-800 mb-4 border-b pb-2">Evoluciones Clínicas</h3>
                @if($historiasBase->detalles->isEmpty())
                    <p class="text-gray-500 italic text-center py-8">No hay evoluciones clínicas registradas.</p>
                @else
                    <div class="space-y-4">
                        @foreach($historiasBase->detalles as $detalle)
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <span class="text-xs font-bold text-primary uppercase">{{ $detalle->fecha_consulta->format('d/m/Y') }}</span>
                                        <p class="text-sm font-bold text-gray-900">{{ $detalle->motivo_consulta }}</p>
                                        <p class="text-xs text-gray-500">Médico: {{ $detalle->medico->nombre_completo }}</p>
                                    </div>
                                </div>
                                <div class="text-sm text-gray-700 mt-2">
                                    <strong>Diagnóstico:</strong> {{ $detalle->diagnostico_presuntivo }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
