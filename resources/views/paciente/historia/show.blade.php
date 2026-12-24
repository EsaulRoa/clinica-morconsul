@php
    $logoUrl = \App\Models\Configuracion::get('logo_url');
    $hasLogo = !empty($logoUrl);
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold text-primary uppercase tracking-widest mb-0.5">Mi Perfil Médico</p>
                <h2 class="font-bold text-3xl text-gray-800 leading-tight">Mi Historia Clínica Digital</h2>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="window.print()" class="p-3 bg-white border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition-all shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                </button>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8 pb-12">
        <!-- Resumen de Perfil -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <div class="lg:col-span-1 space-y-6">
                <!-- Tarjeta de Identificación -->
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden p-8 text-center">
                    <div class="w-32 h-32 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6 relative group border-4 border-white shadow-lg shadow-black/5">
                        <span class="text-5xl font-black text-primary">{{ substr($paciente->nombres, 0, 1) }}{{ substr($paciente->apellido_paterno, 0, 1) }}</span>
                    </div>
                    <h3 class="text-xl font-extrabold text-gray-900 mb-1 leading-tight">{{ $paciente->nombre_completo }}</h3>
                    <p class="text-sm text-gray-500 font-medium mb-6 uppercase tracking-wider">{{ $paciente->tipo_documento }}: {{ $paciente->numero_documento }}</p>
                    
                    <div class="grid grid-cols-2 gap-4 py-6 border-y border-gray-50 mb-4">
                        <div class="text-center">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Edad</p>
                            <p class="text-lg font-black text-gray-800">{{ $paciente->edad ?? '—' }} <span class="text-[10px] font-normal text-gray-400">años</span></p>
                        </div>
                        <div class="text-center">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Gabinete</p>
                            <p class="text-lg font-black text-primary">{{ $paciente->historiaClinica->nro_historia_clinica ?? 'S/N' }}</p>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-4 flex flex-col items-center gap-3 border border-gray-100 group hover:border-primary transition-all">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Mi Identidad Digital</p>
                        <div class="relative p-2 bg-white rounded-xl shadow-sm flex items-center justify-center">
                            <!-- QR Base SVG -->
                            <div class="qr-container">
                                {!! QrCode::size(140)->errorCorrection('H')->generate($paciente->qr_token) !!}
                            </div>
                            <!-- Logo Overlay -->
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="bg-white p-1 rounded-lg">
                                    @if($hasLogo)
                                        <img src="{{ $logoUrl }}" class="w-8 h-8 object-contain">
                                    @else
                                        <div class="w-8 h-8 bg-primary/10 rounded flex items-center justify-center">
                                            <span class="text-[10px] font-black text-primary">{{ substr(config('app.name'), 0, 1) }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <p class="text-[9px] font-bold text-gray-400">Muestra este código en recepción</p>
                    </div>
                </div>

                <!-- Detalles Rápidos -->
                <div class="bg-white rounded-3xl p-6 text-slate-800 border border-gray-100 shadow-sm transition-all duration-300">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-6 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-primary rounded-full"></span>
                        Información Vital
                    </h4>
                    <div class="space-y-5">
                        <div class="flex justify-between items-center group">
                            <span class="text-sm text-gray-500">Tipo Sangre</span>
                            <span class="text-sm font-bold bg-slate-50 px-3 py-1 rounded-lg border border-gray-100 transition-colors group-hover:border-primary">{{ $paciente->grupo_sanguineo ?? 'O+' }}</span>
                        </div>
                        <div class="flex justify-between items-center group">
                            <span class="text-sm text-gray-500">Peso Promedio</span>
                            <span class="text-sm font-bold bg-slate-50 px-3 py-1 rounded-lg border border-gray-100 transition-colors group-hover:border-primary">{{ $paciente->peso ?? '—' }} kg</span>
                        </div>
                        <div class="flex justify-between items-center group">
                            <span class="text-sm text-gray-500 dark:text-gray-400">Alergias</span>
                            <span class="text-sm font-bold text-red-500">Ninguna</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-3 space-y-6">
                <!-- Secciones Navegables AlpineJS -->
                <div x-data="{ tab: 'evolucion' }" class="space-y-6">
                    <div class="flex gap-2 overflow-x-auto pb-2 scrollbar-none">
                        <button @click="tab = 'evolucion'" :class="tab === 'evolucion' ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'bg-white text-gray-500 hover:bg-gray-50 border border-gray-100'" class="px-6 py-3 rounded-2xl text-sm font-extrabold transition-all whitespace-nowrap flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Evolución Clínica
                        </button>
                        <button @click="tab = 'recetas'" :class="tab === 'recetas' ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'bg-white text-gray-500 hover:bg-gray-50 border border-gray-100'" class="px-6 py-3 rounded-2xl text-sm font-extrabold transition-all whitespace-nowrap flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            Recetas Médicas
                        </button>
                        <button @click="tab = 'laboratorios'" :class="tab === 'laboratorios' ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'bg-white text-gray-500 hover:bg-gray-50 border border-gray-100'" class="px-6 py-3 rounded-2xl text-sm font-extrabold transition-all whitespace-nowrap flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 01-.586 1.414l-2.828 2.828a2 2 0 01-2.828 0L7.586 10.586A2 2 0 017 9.172V5L8 4z"/></svg>
                            Exámenes Auxiliares
                        </button>
                    </div>

                    <!-- Contenido Tab: Evolucion -->
                    <div x-show="tab === 'evolucion'" x-transition class="space-y-6">
                        @if($paciente->historiaClinica && $paciente->historiaClinica->detalles->count() > 0)
                            @foreach($paciente->historiaClinica->detalles as $detalle)
                            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                                <div class="bg-gray-50/50 px-8 py-4 border-b border-gray-100 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-primary shadow-sm border border-gray-100">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                        <div>
                                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Fecha de Atención</p>
                                            <p class="text-sm font-bold text-gray-800">{{ $detalle->fecha_atencion->format('d/m/Y H:i') }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Médico Tratante</p>
                                        <p class="text-xs font-bold text-primary">{{ $detalle->medico->nombre_completo }}</p>
                                    </div>
                                </div>
                                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <div class="space-y-4">
                                        <div>
                                            <h5 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Motivo de Consulta</h5>
                                            <p class="text-gray-700 leading-relaxed">{{ $detalle->motivo_consulta }}</p>
                                        </div>
                                        <div>
                                            <h5 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 border-t border-gray-50 pt-4">Signos Vitales</h5>
                                            <div class="grid grid-cols-3 gap-4">
                                                <div class="text-center p-3 bg-red-50/30 rounded-xl border border-red-100/30">
                                                    <p class="text-[9px] font-bold text-red-400 uppercase tracking-widest">P.A</p>
                                                    <p class="text-xs font-black text-red-600">{{ $detalle->presion_arterial ?? '—' }}</p>
                                                </div>
                                                <div class="text-center p-3 bg-blue-50/30 rounded-xl border border-blue-100/30">
                                                    <p class="text-[9px] font-bold text-blue-400 uppercase tracking-widest">FC/FR</p>
                                                    <p class="text-xs font-black text-blue-600">{{ $detalle->frecuencia_cardiaca ?? '—' }}</p>
                                                </div>
                                                <div class="text-center p-3 bg-amber-50/30 rounded-xl border border-amber-100/30">
                                                    <p class="text-[9px] font-bold text-amber-400 uppercase tracking-widest">Temp</p>
                                                    <p class="text-xs font-black text-amber-600">{{ $detalle->temperatura ?? '—' }}°C</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="space-y-4 bg-gray-50/50 p-6 rounded-2xl border border-dashed border-gray-200">
                                        <div>
                                            <h5 class="text-xs font-bold text-primary uppercase tracking-widest mb-2 flex items-center gap-2">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                Diagnóstico & Plan
                                            </h5>
                                            <p class="text-sm font-bold text-gray-800 mb-2">{{ $detalle->diagnostico }}</p>
                                            <p class="text-sm text-gray-600 border-l-2 border-primary/20 pl-4 py-1 italic">{{ $detalle->indicaciones }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-12 text-center">
                                <p class="text-gray-400 font-medium">No hay registros de evolución clínica detallados.</p>
                            </div>
                        @endif
                    </div>

                    <!-- Contenido Tab: Recetas -->
                    <div x-show="tab === 'recetas'" x-transition class="space-y-4">
                        @if($paciente->recetas->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @foreach($paciente->recetas as $receta)
                                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col group hover:shadow-xl hover:shadow-primary/5 transition-all">
                                    <div class="p-6">
                                        <div class="flex justify-between items-start mb-6">
                                            <div class="p-3 bg-primary/10 rounded-xl text-primary">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                            </div>
                                            <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest">#{{ str_pad($receta->id, 5, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                        <h5 class="text-sm font-black text-gray-800 mb-1">{{ $receta->fecha_emision->format('d/m/Y') }}</h5>
                                        <p class="text-xs font-bold text-primary mb-4">Dr. {{ $receta->medico->nombre_completo ?? 'Médico' }}</p>
                                        
                                        <div class="space-y-2 border-t border-gray-50 pt-4">
                                            @foreach($receta->detalles as $det)
                                            <div class="flex justify-between items-center bg-gray-50/50 p-2 rounded-lg">
                                                <span class="text-xs font-medium text-gray-700">{{ $det->articulo->nombre ?? 'Medicamento' }}</span>
                                                <span class="text-[10px] font-bold text-gray-400 bg-white px-2 py-0.5 rounded-md border border-gray-100">{{ $det->cantidad }} cant.</span>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="p-4 bg-gray-50 border-t border-gray-100 mt-auto flex justify-between items-center group-hover:bg-primary transition-colors">
                                        <span class="text-xs font-bold text-gray-400 group-hover:text-primary-foreground/70">Válida por 30 días</span>
                                        <a href="{{ route('paciente.recetas.pdf', $receta->id) }}" class="text-xs font-black text-primary group-hover:text-white flex items-center gap-1">
                                            DESCARGAR PDF
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-12 text-center text-gray-400 font-medium">
                                No hay recetas registradas.
                            </div>
                        @endif
                    </div>

                    <!-- Contenido Tab: Laboratorios -->
                    <div x-show="tab === 'laboratorios'" x-transition class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                        @if($paciente->solicitudesLaboratorio->count() > 0)
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest text-left">
                                        <th class="px-8 py-5 font-black">Examen / Análisis</th>
                                        <th class="px-8 py-5 font-black">Fecha Solicitud</th>
                                        <th class="px-8 py-5 font-black">Estado</th>
                                        <th class="px-8 py-5 font-black text-right">Acción</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach($paciente->solicitudesLaboratorio as $solicitud)
                                    <tr class="hover:bg-gray-50/50 transition-colors">
                                        <td class="px-8 py-6">
                                            <div class="flex items-center gap-3">
                                                <div class="w-2 h-8 bg-primary/20 rounded-full"></div>
                                                <div>
                                                    <p class="font-bold text-gray-800">{{ $solicitud->detalles->first()->examen->nombre ?? 'Análisis General' }}</p>
                                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Ref: #SL-{{ $solicitud->id }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6 text-gray-500 font-medium">{{ $solicitud->fecha_solicitud->format('d/m/Y') }}</td>
                                        <td class="px-8 py-6">
                                            @php
                                                $labStatus = match($solicitud->estado) {
                                                    'Pendiente' => 'bg-amber-100 text-amber-700',
                                                    'Completado' => 'bg-emerald-100 text-emerald-700',
                                                    default => 'bg-gray-100 text-gray-600',
                                                };
                                            @endphp
                                            <span class="{{ $labStatus }} text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full border border-current opacity-70">
                                                {{ $solicitud->estado }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-6 text-right">
                                            @if($solicitud->estado === 'Completado')
                                                <button class="text-xs font-black text-primary hover:underline">VER RESULTADOS</button>
                                            @else
                                                <span class="text-xs font-bold text-gray-300">SIN RESULTADOS</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="p-12 text-center text-gray-400 font-medium">
                                No hay resultados de laboratorio disponibles.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
