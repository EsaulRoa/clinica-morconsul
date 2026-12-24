@extends('layouts.public')

@section('content')
<div class="px-4 py-12 flex items-center justify-center min-h-[70vh]">
    <div class="max-w-md w-full bg-white rounded-[2.5rem] shadow-2xl p-10 text-center border border-slate-100 relative overflow-hidden">
        <!-- Decoración -->
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-cyan-500 to-blue-600"></div>
        
        <div class="mb-8 flex justify-center">
            <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 animate-bounce">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
        </div>

        <h1 class="text-3xl font-black text-slate-900 mb-4">¡Reserva Exitosa!</h1>
        
        <p class="text-slate-500 mb-6 font-medium">Su solicitud ha sido recibida. Un asesor se comunicará con usted para confirmar la cita.</p>

        @php
            $usuarioSys = \App\Models\User::where('email', $cita->paciente->email)->first();
            $esNuevoUsuario = $usuarioSys && $usuarioSys->created_at->diffInMinutes(now()) < 15;
        @endphp

        @if($esNuevoUsuario)
        <div class="bg-cyan-50 border border-cyan-100 rounded-2xl p-5 mb-6 text-left shadow-sm">
            <h3 class="text-cyan-800 font-black text-sm mb-2 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                Credenciales del Portal
            </h3>
            <p class="text-cyan-700 text-xs mb-3 font-medium">Hemos habilitado tu cuenta para ver resultados y citas. Inicia sesión con estos datos:</p>
            <div class="space-y-2">
                <div class="flex items-center text-sm">
                    <span class="text-cyan-600 font-bold w-20 text-xs uppercase tracking-wider">Usuario:</span>
                    <span class="text-slate-900 font-black tracking-tight">{{ $cita->paciente->email }}</span>
                </div>
                <div class="flex items-center text-sm">
                    <span class="text-cyan-600 font-bold w-20 text-xs uppercase tracking-wider">Clave:</span>
                    <span class="text-slate-900 font-black tracking-tight">{{ $cita->paciente->documento_numero }}</span>
                </div>
            </div>
            <p class="text-cyan-600/80 text-[10px] mt-3 leading-tight">* Por seguridad, te recomendamos cambiar la contraseña al ingresar por primera vez.</p>
        </div>
        @endif

        <div class="bg-slate-50 rounded-2xl p-6 mb-8 text-left space-y-3 border border-slate-100">
            <div class="flex justify-between text-sm">
                <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Médico</span>
                <span class="text-slate-900 font-black">{{ $cita->medico->nombre_completo }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Especialidad</span>
                <span class="text-slate-900 font-black">{{ $cita->especialidad->nombre }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Fecha</span>
                <span class="text-slate-900 font-black">{{ $cita->fecha_cita->format('d/m/Y') }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Hora</span>
                <span class="text-slate-900 font-black">{{ \Carbon\Carbon::parse($cita->hora_inicio)->format('g:i A') }}</span>
            </div>
        </div>

        <div class="space-y-4">
            <a href="{{ route('reserva.comprobante', $cita) }}" class="block w-full py-4 bg-emerald-600 text-white rounded-xl font-black hover:bg-emerald-700 transition-all shadow-lg flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                DESCARGAR BOLETA (PDF)
            </a>
            <a href="{{ route('citas.ticket.public', $cita->qr_token) }}" class="block w-full py-4 bg-blue-600 text-white rounded-xl font-black hover:bg-blue-700 transition-all shadow-lg flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4v-3a2 2 0 00-2-2H5z"/></svg>
                DESCARGAR TICKET DE CITA (QR)
            </a>
            <a href="/" class="block w-full py-4 bg-slate-900 text-white rounded-xl font-black hover:bg-slate-800 transition-all shadow-lg">
                VOLVER AL INICIO
            </a>
            <p class="text-[10px] text-slate-400 font-medium">Por favor, llegue 15 minutos antes de su cita.</p>
        </div>
    </div>
</div>
@endsection
