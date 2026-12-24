@php
    $logoUrl = \App\Models\Configuracion::get('logo_url');
    // Fallback si no hay logo: usar un icono o iniciales
    $hasLogo = !empty($logoUrl);
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-[10px] font-black text-primary uppercase tracking-[0.2em] mb-1">Archivo Médico Digital</p>
                <h2 class="font-extrabold text-3xl text-gray-800 leading-tight">Expediente Clínico</h2>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('personas.index', ['tipo' => 'paciente']) }}" class="px-5 py-2.5 bg-white border border-gray-200 text-gray-500 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-gray-50 transition-all shadow-sm">
                    Volver a Pacientes
                </a>
                <button onclick="window.print()" class="p-2.5 bg-primary text-white rounded-xl shadow-lg shadow-primary/20 hover:shadow-xl transition-all">
                    <svg class="w-5 h-5 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                </button>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8 pb-12">
        <!-- Patient Hero Banner -->
        <div class="relative overflow-hidden bg-white rounded-[2.5rem] border border-slate-100 shadow-xl p-8 md:p-12 text-slate-800">
            <!-- Background Decorative Elements -->
            <div class="absolute top-0 right-0 w-96 h-96 bg-primary/5 rounded-full blur-[100px] -mr-48 -mt-48"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-primary/5 rounded-full blur-[80px] -ml-32 -mb-32"></div>

            <div class="relative flex flex-col md:flex-row items-center gap-8 md:gap-12">
                <div class="relative shrink-0">
                    <div class="w-32 h-32 md:w-40 md:h-40 rounded-[2.5rem] bg-gradient-to-br from-primary to-blue-600 p-1 shadow-2xl shadow-primary/20">
                        <div class="w-full h-full bg-slate-50 rounded-[2.3rem] flex items-center justify-center border-4 border-white overflow-hidden relative">
                            <span class="text-5xl md:text-6xl font-black text-transparent bg-clip-text bg-gradient-to-br from-primary to-blue-600">
                                {{ substr($paciente->nombres, 0, 1) }}{{ substr($paciente->apellidos, 0, 1) }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex-1 text-center md:text-left space-y-4">
                    <div>
                        <div class="flex flex-wrap items-center justify-center md:justify-start gap-3 mb-2">
                            <span class="px-3 py-1 bg-primary/20 text-primary-light text-[10px] font-black uppercase tracking-widest rounded-lg border border-primary/30">
                                Historia #{{ $paciente->historiaClinica->numero_historia ?? 'S/N' }}
                            </span>
                        </div>
                        <h1 class="text-4xl md:text-5xl font-black tracking-tight leading-tight">
                            {{ $paciente->nombre_completo }}
                        </h1>
                    </div>

                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-x-8 gap-y-4 text-sm font-bold text-slate-400">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-4 0a2 2 0 012-2h2a2 2 0 012 2v1m-4 0h4"/></svg>
                            {{ $paciente->documento_tipo }}: <span class="text-slate-900">{{ $paciente->documento_numero }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ $paciente->fecha_nacimiento ? $paciente->fecha_nacimiento->age . ' años' : 'Edad no reg.' }}
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            {{ $paciente->telefono ?? 'Sin teléfono' }}
                        </div>
                    </div>
                </div>

                <div class="shrink-0 flex items-center justify-center gap-4 bg-slate-50 p-6 rounded-[2rem] border border-slate-100 flex-col md:flex-row">
                    <div class="text-center px-4 border-b md:border-b-0 md:border-r border-slate-200 pb-4 md:pb-0">
                        <p class="text-[9px] font-black uppercase text-slate-400 tracking-widest mb-1">Estado Médico</p>
                        <p class="text-sm font-black text-emerald-500">EN CONTROL</p>
                    </div>
                    <!-- Patient ID QR -->
                    <div class="flex flex-col items-center gap-2 p-3 bg-white rounded-2xl shadow-sm border border-slate-100 group">
                        <div class="relative p-1 bg-white flex items-center justify-center">
                            <!-- QR Base SVG -->
                            <div class="qr-container">
                                @if($paciente->qr_token)
                                    {!! QrCode::size(100)->errorCorrection('H')->generate($paciente->qr_token) !!}
                                @else
                                    <div class="w-[100px] h-[100px] bg-slate-100 flex items-center justify-center rounded-lg">
                                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 17h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                    </div>
                                @endif
                            </div>
                            <!-- Logo Overlay -->
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="bg-white p-1 rounded-lg shadow-sm">
                                    @if($hasLogo)
                                        <img src="{{ $logoUrl }}" class="w-6 h-6 object-contain">
                                    @else
                                        <div class="w-6 h-6 bg-primary/10 rounded flex items-center justify-center">
                                            <span class="text-[8px] font-black text-primary">{{ substr(config('app.name'), 0, 1) }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <p class="text-[8px] font-black text-slate-400 uppercase tracking-tighter">ID Digital</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar: Clinical Notes & Alerts -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-[2rem] border border-gray-100 shadow-xl shadow-gray-500/5 p-8 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-red-500/5 rounded-full -mr-16 -mt-16 blur-2xl"></div>
                    
                    <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-6 flex items-center gap-2">
                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        Alertas Médicas
                    </h3>
                    
                    <div class="space-y-6">
                        <div class="p-4 bg-red-50 rounded-2xl border border-red-100">
                            <p class="text-[9px] font-black text-red-400 uppercase tracking-widest mb-1">Alergias</p>
                            <p class="text-sm font-extrabold text-red-800">{{ $paciente->historiaClinica->alergias ?? 'No registra alergias.' }}</p>
                        </div>

                        <div>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-2">Antecedentes</p>
                            <p class="text-sm text-gray-600 leading-relaxed italic">
                                "{{ $paciente->historiaClinica->antecedentes ?? 'Sin antecedentes.' }}"
                            </p>
                        </div>

                        <div>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-2">Medicación Actual</p>
                            <div class="bg-gray-50 p-4 rounded-2xl text-xs font-bold text-gray-500 border border-gray-100">
                                {{ $paciente->historiaClinica->medicamentos_actuales ?? 'No consume.' }}
                            </div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('historias.create') }}" class="block w-full text-center p-6 bg-primary text-white rounded-[2rem] font-black shadow-xl shadow-primary/20 hover:shadow-2xl hover:scale-[1.02] transition-all">
                    NUEVA EVOLUCIÓN
                </a>
            </div>

            <!-- Main Interactive Timeline -->
            <div class="lg:col-span-3 space-y-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-black text-gray-800 tracking-tight flex items-center gap-3">
                        <span class="w-10 h-1 bg-primary rounded-full"></span>
                        Línea de Tiempo Médica
                    </h2>
                </div>

                @if($timeline->isEmpty())
                    <div class="bg-white rounded-[2.5rem] border-2 border-dashed border-gray-200 p-20 text-center">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-200">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="text-lg font-black text-gray-400 uppercase tracking-widest">Sin Actividad Médica</h3>
                    </div>
                @else
                    <div class="relative space-y-8 pl-12 before:absolute before:left-[1.15rem] before:top-2 before:bottom-2 before:w-[2px] before:bg-gradient-to-b before:from-primary/20 before:via-blue-200 before:to-transparent">
                        @foreach($timeline as $event)
                            <div class="relative group">
                                <!-- Dot Descriptor -->
                                <div class="absolute -left-[3.05rem] top-0 w-10 h-10 rounded-2xl border-4 border-white shadow-xl flex items-center justify-center transition-all group-hover:scale-110 z-10
                                    @if($event['color'] == 'blue') bg-primary shadow-primary/20
                                    @elseif($event['color'] == 'indigo') bg-indigo-500 shadow-indigo-500/20
                                    @elseif($event['color'] == 'green') bg-emerald-500 shadow-emerald-500/20
                                    @elseif($event['color'] == 'yellow') bg-amber-500 shadow-amber-500/20
                                    @elseif($event['color'] == 'purple') bg-purple-500 shadow-purple-500/20
                                    @else bg-gray-500 @endif">
                                    
                                    @if($event['tipo'] == 'EVOLUCION')
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    @elseif($event['tipo'] == 'CITA')
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    @elseif($event['tipo'] == 'RECETA')
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                    @else
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 01-.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                                    @endif
                                </div>

                                <!-- Card Content -->
                                <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-xl hover:shadow-gray-500/5 transition-all overflow-hidden">
                                    <div class="px-8 py-5 border-b border-gray-50 bg-gray-50/30 flex justify-between items-center transition-colors">
                                        <div class="flex items-center gap-4">
                                            <div class="text-center bg-white px-3 py-1.5 rounded-xl border border-gray-100 shadow-sm">
                                                <p class="text-[10px] font-black text-gray-800 uppercase leading-none">{{ $event['fecha']->format('d') }}</p>
                                                <p class="text-[8px] font-bold text-primary uppercase leading-none mt-1">{{ $event['fecha']->translatedFormat('M') }}</p>
                                            </div>
                                            <div>
                                                <span class="text-[9px] font-black uppercase tracking-widest text-slate-400">{{ $event['titulo'] }}</span>
                                                <h4 class="text-sm font-black text-gray-800 leading-tight">{{ $event['subtitulo'] }}</h4>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            @if($event['tipo'] == 'RECETA')
                                                <a href="{{ route('recetas.pdf', $event['detalle']) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-600 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-emerald-600 hover:text-white transition-all shadow-sm">
                                                    Ver PDF
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="px-8 py-6">
                                        <div class="text-sm text-gray-600 leading-relaxed font-medium">
                                            @if($event['tipo'] == 'EVOLUCION')
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                                    <div>
                                                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">Motivo</p>
                                                        <p class="text-sm text-gray-800 italic">"{{ $event['contenido'] }}"</p>
                                                    </div>
                                                    <div>
                                                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">Diagnóstico</p>
                                                        <p class="text-sm font-black text-gray-900">{{ $event['detalle']->diagnostico_presuntivo }}</p>
                                                    </div>
                                                </div>
                                            @else
                                                <p class="italic text-gray-500">"{{ $event['contenido'] ?? 'Sin observaciones.' }}"</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
