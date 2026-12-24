@extends('layouts.public')

@section('content')
    <div class="px-2 sm:px-4 relative z-10">
        <div class="max-w-2xl mx-auto py-12">
            <div class="bg-white/90 backdrop-blur-3xl p-8 sm:p-16 shadow-[0_50px_100px_-20px_rgba(0,0,0,0.15)] rounded-3xl sm:rounded-[3rem] border border-white/50 text-center relative overflow-hidden">
                
                <!-- Circulo de fondo decorativo -->
                <div class="absolute top-[-25%] right-[-20%] w-[85%] h-[85%] rounded-full bg-emerald-400/20 blur-[120px] pointer-events-none"></div>

                <div class="mx-auto flex items-center justify-center h-20 w-20 sm:h-24 sm:w-24 rounded-full bg-emerald-100 mb-8 sm:mb-10 shadow-lg shadow-emerald-200 border-4 border-white relative z-10 transition-transform hover:scale-110">
                    <svg class="h-10 w-10 sm:h-12 sm:w-12 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                
                <h1 class="text-3xl sm:text-4xl font-black text-slate-800 tracking-tight leading-tight relative z-10">¡Reclamación <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-500 to-teal-500">Registrada</span>!</h1>
                <p class="text-slate-500 mt-4 leading-relaxed font-medium mb-8 sm:text-lg relative z-10">
                    Hemos recibido su solicitud y la procesaremos a la brevedad. 
                    Se ha enviado una copia de su reclamación al correo electrónico proporcionado.
                </p>
                
                <div class="mt-8 bg-slate-50 border border-slate-200 rounded-3xl p-6 shadow-inner relative z-10">
                    <p class="text-xs sm:text-sm font-black text-slate-400 uppercase tracking-widest mb-3">Su código de seguimiento oficial es:</p>
                    <div class="inline-block px-8 py-4 bg-white rounded-2xl border border-slate-100 shadow-md">
                        <p class="text-2xl sm:text-4xl font-mono font-black text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-blue-600 tracking-widest">
                            {{ $reclamacion->correlativo }}
                        </p>
                    </div>
                </div>

                <div class="mt-12 relative z-10 flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('landing') }}" class="w-full sm:w-auto inline-flex justify-center items-center px-8 py-4 bg-slate-900 border border-transparent rounded-xl font-bold text-white hover:bg-slate-800 focus:ring-2 focus:ring-slate-900 focus:ring-offset-2 transition-all shadow-xl shadow-slate-900/20 hover:-translate-y-1">
                        <svg class="mr-2 -ml-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        Volver al Inicio
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
