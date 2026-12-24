@extends('layouts.public')

@section('content')
<div class="px-4 py-12 flex items-center justify-center min-h-[70vh]">
    <div class="max-w-md w-full bg-white rounded-[2.5rem] shadow-2xl p-10 text-center border border-slate-100 relative overflow-hidden">
        <!-- Decoración -->
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-red-500 to-rose-600"></div>
        
        <div class="mb-8 flex justify-center">
            <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center text-red-600 animate-shake">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </div>
        </div>

        <h1 class="text-3xl font-black text-slate-900 mb-4">¡Pago Rechazado!</h1>
        <p class="text-slate-500 mb-8 font-medium">Tu pago no ha podido ser procesado. Por favor, verifica tus datos o intenta con otro medio de pago.</p>

        <div class="bg-slate-50 rounded-2xl p-6 mb-8 text-left space-y-3 border border-slate-100">
            <div class="flex justify-between text-sm">
                <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Cita ID</span>
                <span class="text-slate-900 font-black">{{ $cita->id }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Estado de Pago</span>
                <span class="text-red-600 font-black">{{ $cita->payment_status }}</span>
            </div>
            @if($cita->payment_id)
            <div class="flex justify-between text-sm">
                <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">ID Transacción</span>
                <span class="text-slate-900 font-black">{{ $cita->payment_id }}</span>
            </div>
            @endif
        </div>

        <div class="space-y-4">
            <a href="{{ route('reserva.index') }}" class="block w-full py-4 bg-red-600 text-white rounded-xl font-black hover:bg-red-700 transition-all shadow-lg">
                INTENTAR DE NUEVO
            </a>
            <a href="/" class="block w-full py-4 bg-slate-900 text-white rounded-xl font-black hover:bg-slate-800 transition-all shadow-lg">
                VOLVER AL INICIO
            </a>
        </div>
    </div>
</div>
@endsection
