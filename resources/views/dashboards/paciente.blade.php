<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="font-black text-2xl text-slate-800 leading-tight">
                    {{ $familiares->count() > 1 ? __('Portal de Salud Familiar') : __('Mi Portal de Salud') }}
                </h2>
                @if($familiares->count() > 1)
                    <p class="text-sm text-slate-500 font-medium tracking-tight">Gestiona la salud de tu familia desde un solo lugar.</p>
                @endif
            </div>
            <div class="flex items-center gap-4">
                <div class="hidden md:flex flex-col items-end">
                    <span class="text-xs font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Código Paciente</span>
                    <span class="text-sm font-mono font-black text-primary leading-none">{{ $pacienteActivo->id ?? '---' }}</span>
                </div>
                <div class="h-12 w-12 rounded-2xl bg-primary/10 border border-primary/20 flex items-center justify-center text-primary font-black shadow-sm transition-all hover:scale-105">
                    {{ substr($pacienteActivo->nombres ?? Auth::user()->name, 0, 1) }}
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:px-6 lg:px-8 space-y-8 min-h-screen">
        
        {{-- Selector de Perfiles (Solo si hay más de uno) --}}
        @if($familiares->count() > 1)
            <div class="bg-white p-4 rounded-[2rem] shadow-sm border border-slate-100">
                <div class="flex items-center justify-between mb-4 px-2">
                    <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Seleccionar Perfil</h4>
                    <span class="text-[10px] font-bold text-primary bg-primary/5 px-2 py-0.5 rounded-full">Cuenta Familiar</span>
                </div>
                <div class="flex flex-wrap gap-4">
                    @foreach($familiares as $familiar)
                        <form action="{{ route('paciente.switch-profile', $familiar->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" 
                                class="flex items-center gap-3 p-2 pr-4 rounded-2xl transition-all border-2 {{ $pacienteActivo->id == $familiar->id ? 'border-primary bg-primary/5 shadow-md shadow-primary/10' : 'border-transparent bg-slate-50 hover:bg-slate-100 hover:border-slate-200' }}">
                                <div class="w-10 h-10 rounded-xl {{ $pacienteActivo->id == $familiar->id ? 'bg-primary text-white' : 'bg-slate-200 text-slate-500' }} flex items-center justify-center font-black text-sm">
                                    {{ substr($familiar->nombres, 0, 1) }}
                                </div>
                                <div class="text-left">
                                    <p class="text-xs font-black {{ $pacienteActivo->id == $familiar->id ? 'text-primary' : 'text-slate-700' }} leading-tight">{{ $familiar->nombres }}</p>
                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">{{ $familiar->pivot->rol }}</p>
                                </div>
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Banner y Navegación Rápida --}}
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            
            {{-- Banner Principal --}}
            <div class="lg:col-span-3 bg-white rounded-[2rem] p-8 text-slate-800 border border-slate-100 shadow-sm relative overflow-hidden flex flex-col justify-center min-h-[220px]">
                <div class="relative z-10">
                    <h3 class="text-3xl md:text-4xl font-black mb-3 tracking-tighter">
                        Viendo a: <span class="text-primary">{{ $pacienteActivo->nombres }}</span> 👋
                    </h3>
                    <p class="text-slate-500 max-w-lg font-medium text-sm md:text-base leading-relaxed">
                        Accede a los resultados, citas y el historial clínico de <span class="text-slate-900 dark:text-white font-bold">{{ $pacienteActivo->nombre_completo }}</span> en tiempo real.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('reserva.index') }}" class="px-6 py-3 bg-primary text-white rounded-xl text-sm font-black hover:bg-primary/90 transition-all shadow-lg shadow-primary/20 uppercase tracking-widest">
                            Nueva Cita
                        </a>
                        <a href="{{ route('paciente.historia') }}" class="px-6 py-3 bg-slate-50 text-slate-600 border border-slate-200 rounded-xl text-sm font-black hover:bg-slate-100 transition-all uppercase tracking-widest">
                            Ficha Médica
                        </a>
                    </div>
                </div>
                {{-- Ilustración de fondo --}}
                <div class="absolute bottom-[-20%] right-[-5%] opacity-10 rotate-12 hidden md:block">
                    <svg class="w-72 h-72" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/>
                    </svg>
                </div>
            </div>

            {{-- Resumen de Mis Datos --}}
            <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100 flex flex-col justify-between">
                <div>
                    <h4 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Perfil Activo</h4>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-slate-50 rounded-lg text-slate-400"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg></div>
                            <span class="text-sm font-black text-slate-700">{{ $pacienteActivo->telefono ?? 'No registrado' }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-slate-50 rounded-lg text-slate-400"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
                            <span class="text-xs font-bold text-slate-500 leading-tight">{{ $pacienteActivo->direccion ?? 'Sin dirección' }}</span>
                        </div>
                    </div>
                </div>
                <a href="{{ route('profile.edit') }}" class="mt-6 flex items-center justify-center gap-2 p-3 bg-slate-50 hover:bg-slate-100 rounded-2xl text-[10px] font-black text-slate-500 uppercase tracking-widest transition-all">
                    Ajustes de Cuenta
                </a>
            </div>

        </div>

        {{-- Alerta de Seguridad --}}
        <div class="flex flex-col md:flex-row items-center gap-4 p-4 bg-amber-50 border border-amber-100 rounded-2xl animate-pulse">
            <div class="bg-amber-100 p-3 rounded-xl text-amber-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <div class="flex-1 text-center md:text-left">
                <h4 class="text-sm font-black text-amber-900 uppercase tracking-tight">Seguridad de Acceso</h4>
                <p class="text-xs text-amber-700 font-medium">Recuerda cambiar tu contraseña regularmente para proteger tu historial médico.</p>
            </div>
            <a href="{{ route('profile.edit') }}" class="w-full md:w-auto px-6 py-2 bg-amber-600 text-white rounded-xl text-xs font-black hover:bg-amber-700 transition-all shadow-sm uppercase tracking-widest text-center">
                Cambiar Contraseña
            </a>
        </div>

        {{-- Cuadrícula de Contenido Principal --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            
            {{-- Columna Izquierda: Citas e Imágenes --}}
            <div class="xl:col-span-2 space-y-8">
                
                {{-- Sección Próximas Citas --}}
                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
                        <h4 class="font-black text-slate-800 flex items-center gap-3">
                            <span class="p-2 bg-primary/10 rounded-lg text-primary"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></span>
                            Mis Próximas Citas
                        </h4>
                        <a href="{{ route('paciente.citas') }}" class="text-[10px] font-black text-primary uppercase tracking-[0.2em] hover:underline">Ver Historial</a>
                    </div>
                    
                    <div class="p-6">
                        @if($proximasCitas->isEmpty())
                            <div class="text-center py-10 bg-slate-50/50 rounded-2xl border border-dashed border-slate-200">
                                <p class="text-slate-400 font-bold text-sm">No tienes citas programadas.</p>
                                <a href="{{ route('reserva.index') }}" class="text-primary font-black text-xs uppercase tracking-widest mt-2 inline-block">Reservar ahora</a>
                            </div>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($proximasCitas as $cita)
                                    <div class="p-5 rounded-2xl bg-white border border-slate-100 hover:border-primary/30 hover:shadow-lg transition-all group flex flex-col justify-between relative overflow-hidden">
                                        <div class="absolute top-0 right-0 p-3 opacity-5 group-hover:opacity-10 transition-opacity">
                                            <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                                        </div>
                                        <div class="relative z-10">
                                            <div class="flex flex-col mb-4">
                                                <span class="text-[9px] font-black text-primary uppercase tracking-widest mb-1">{{ $cita->especialidad?->nombre ?? 'Sin Especialidad' }}</span>
                                                <span class="text-base font-black text-slate-800 leading-tight">Dr. {{ $cita->medico?->nombre_completo ?? 'No asignado' }}</span>
                                            </div>
                                            <div class="flex items-center gap-3 text-xs font-black">
                                                <span class="flex items-center gap-1 text-slate-500 bg-slate-50 px-2.5 py-1 rounded-lg">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                    {{ \Carbon\Carbon::parse($cita->fecha_cita)->format('d M') }}
                                                </span>
                                                <span class="flex items-center gap-1 text-slate-500 bg-slate-50 px-2.5 py-1 rounded-lg">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    {{ \Carbon\Carbon::parse($cita->hora_inicio)->format('H:i') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Sección Ecografías / Imágenes (NUEVA) --}}
                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-6 border-b border-slate-50 bg-indigo-50/20">
                        <h4 class="font-black text-slate-800 flex items-center gap-3">
                            <span class="p-2 bg-indigo-100 rounded-lg text-indigo-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg></span>
                            Estudios de Imagen (Ecografías)
                        </h4>
                    </div>
                    <div class="p-6">
                        @forelse($ecografias as $eco)
                            <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50/50 hover:bg-white hover:shadow-md border border-transparent hover:border-indigo-100 transition-all mb-3 last:mb-0 group">
                                <div class="p-3 bg-white rounded-xl shadow-sm border border-slate-100 group-hover:bg-indigo-50 group-hover:text-indigo-600 transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <div class="flex-1">
                                    <h5 class="text-sm font-black text-slate-800">Resultado de Ecografía</h5>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ \Carbon\Carbon::parse($eco->fecha_solicitud)->format('d F, Y') }}</p>
                                </div>
                                <div class="flex gap-2">
                                    @if($eco->archivo_informe)
                                        <a href="{{ asset('storage/' . $eco->archivo_informe) }}" target="_blank" class="p-2.5 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition-all shadow-sm" title="Descargar Informe">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        </a>
                                    @endif
                                    @if($eco->archivo_imagen)
                                        <a href="{{ asset('storage/' . $eco->archivo_imagen) }}" target="_blank" class="p-2.5 bg-slate-800 text-white rounded-xl hover:bg-black transition-all shadow-sm" title="Ver Imagen">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-6">
                                <p class="text-xs font-bold text-slate-400">No tienes estudios de imagen registrados aún.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Sección Recetas Recientes --}}
                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-6 border-b border-slate-50 bg-emerald-50/20 flex items-center justify-between">
                        <h4 class="font-black text-slate-800 flex items-center gap-3">
                            <span class="p-2 bg-emerald-100 rounded-lg text-emerald-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></span>
                            Mis Últimas Recetas
                        </h4>
                        <a href="{{ route('paciente.recetas') }}" class="text-[10px] font-black text-emerald-600 uppercase tracking-[0.2em] hover:underline">Ver Todas</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-50">
                            <thead>
                                <tr class="bg-slate-50/50">
                                    <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Fecha</th>
                                    <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Médico</th>
                                    <th class="px-6 py-4 text-right"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($recetas as $receta)
                                    <tr class="hover:bg-slate-50/80 transition-all">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm font-black text-slate-800">{{ \Carbon\Carbon::parse($receta->fecha)->format('d/m/Y') }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-xs font-bold text-slate-600">Dr. {{ $receta->medico?->nombre_completo ?? '---' }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right">
                                            <a href="{{ route('paciente.recetas.pdf', $receta->id) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white rounded-xl text-xs font-black hover:bg-emerald-700 transition-all shadow-md shadow-emerald-200">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                                PDF
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-10 text-center text-slate-400 font-bold text-xs uppercase tracking-widest">No hay recetas emitidas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            {{-- Columna Derecha: Mi Perfil / Historia --}}
            <div class="space-y-8">
                
                {{-- Mi Historia Clínica (Ficha Estilo Card Premium) --}}
                <div class="bg-white rounded-[2.5rem] p-8 text-slate-800 shadow-sm relative overflow-hidden border border-slate-100 group transition-all duration-300 hover:shadow-lg">
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-8">
                            <span class="p-3 bg-primary/10 rounded-2xl border border-primary/10 text-primary group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </span>
                            <div class="flex flex-col items-end">
                                <span class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Ficha Clínica</span>
                                <span class="text-[10px] font-mono font-black text-primary">{{ $historia->numero_historia ?? 'HC-0000' }}</span>
                            </div>
                        </div>
                        
                        <div class="space-y-6">
                            <div>
                                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest block mb-2 flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Alergias
                                </span>
                                <div class="p-4 rounded-2xl bg-rose-50/30 border border-rose-100/50 group-hover:border-rose-500/30 transition-colors">
                                    <span class="text-sm {{ ($historia->alergias ?? 'Ninguna') == 'Ninguna' ? 'text-slate-400' : 'text-rose-600 font-black' }}">
                                        {{ $historia->alergias ?? 'No registradas' }}
                                    </span>
                                </div>
                            </div>

                            <div>
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2 flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary"></span> Antecedentes
                                </span>
                                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 group-hover:border-primary/30 transition-colors">
                                    <p class="text-xs text-slate-600 leading-relaxed font-medium">
                                        {{ Str::limit($historia->antecedentes ?? 'No hay antecedentes registrados en tu ficha aún.', 150) }}
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('paciente.historia') }}" class="w-full mt-6 flex items-center justify-center gap-2 p-4 bg-primary text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-primary/90 transition-all shadow-lg shadow-primary/20">
                                Ver Historia Completa
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Resultados / Laboratorio --}}
                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-6 border-b border-slate-50 bg-amber-50/20 flex items-center justify-between">
                        <h4 class="font-black text-slate-800 text-[10px] uppercase tracking-[0.2em] flex items-center gap-3">
                            <span class="p-2 bg-amber-100 rounded-lg text-amber-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg></span>
                            Laboratorios
                        </h4>
                        <a href="{{ route('paciente.laboratorios') }}" class="text-[10px] font-black text-amber-600 hover:underline">Ver Todos</a>
                    </div>
                    <div class="p-4 space-y-3">
                        @forelse($laboratorios as $lab)
                            <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50/50 hover:bg-white border border-transparent hover:border-amber-100 transition-all group">
                                <div class="flex-shrink-0 bg-white p-2.5 rounded-xl shadow-sm border border-slate-100 group-hover:text-amber-600 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                </div>
                                <div class="flex flex-col flex-1">
                                    <span class="text-xs font-black text-slate-800 leading-tight">Orden de Laboratorio</span>
                                    <span class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">{{ \Carbon\Carbon::parse($lab->fecha)->format('d/m/Y') }}</span>
                                </div>
                                <span class="text-[9px] font-black px-2 py-1 bg-amber-100 text-amber-700 rounded-lg">PENDIENTE</span>
                            </div>
                        @empty
                            <div class="py-8 text-center bg-slate-50/50 rounded-2xl border border-dashed border-slate-200">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-relaxed px-4">No tienes órdenes <br> registradas recientemente.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

        </div>

    </div>
</x-app-layout>
