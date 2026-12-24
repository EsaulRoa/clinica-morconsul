<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold text-primary uppercase tracking-widest mb-0.5">Mi Portal</p>
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">Mi Ficha Médica</h2>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto py-12">
        <div class="bg-white rounded-3xl border border-gray-100 shadow-xl p-12 text-center overflow-hidden relative">
            <!-- Partículas de fondo sutiles -->
            <div class="absolute top-0 right-0 -mt-8 -mr-8 w-64 h-64 bg-primary/5 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -mb-8 -ml-8 w-64 h-64 bg-blue-500/5 rounded-full blur-3xl"></div>

            <div class="relative">
                <div class="w-24 h-24 bg-gradient-to-br from-primary/10 to-blue-500/10 rounded-2xl flex items-center justify-center mx-auto mb-8 shadow-inner">
                    <svg class="w-12 h-12 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                
                <h3 class="text-2xl font-bold text-gray-800 mb-4 tracking-tight">Tu Historia Clínica está en camino</h3>
                <p class="text-gray-500 max-w-md mx-auto mb-10 leading-relaxed text-lg">
                    Actualmente no cuentas con registros de atención médica en nuestro sistema. Una vez que asistas a tu primera cita, tu médico generará tu ficha digital aquí.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('reserva.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-4 bg-primary text-white rounded-2xl font-bold shadow-lg shadow-primary/30 hover:shadow-xl hover:-translate-y-0.5 transition-all">
                        <svg class="w-5 h-5 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Reservar mi Primera Cita
                    </a>
                </div>

                <div class="mt-12 pt-8 border-t border-gray-50 flex items-center justify-center gap-8 opacity-50 grayscale hover:grayscale-0 transition-all duration-500">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span class="text-xs font-bold uppercase tracking-widest">Seguro 100%</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span class="text-xs font-bold uppercase tracking-widest">Acceso Inmediato</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
