<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('anaqueles.index') }}" class="text-gray-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            </a>
            <h2 class="font-black text-lg text-gray-800 uppercase tracking-tighter">
                {{ $anaquel->nombre }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6 px-4 sm:px-0">
        <div class="max-w-md mx-auto">
            
            <!-- Resumen de Ubicación -->
            <div class="bg-slate-900 rounded-3xl p-6 shadow-2xl mb-8 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -mr-16 -mt-16 blur-2xl"></div>
                <div class="relative z-10">
                    <span class="text-[10px] font-black text-emerald-400 uppercase tracking-[0.2em] mb-2 block">Control de Almacén</span>
                    <h1 class="text-2xl font-black text-white uppercase leading-none mb-2">{{ $anaquel->sucursal->nombre ?? 'Sede Principal' }}</h1>
                    <p class="text-slate-400 text-xs font-medium">{{ $anaquel->descripcion ?? 'Sin descripción adicional' }}</p>
                    
                    <div class="mt-6 flex items-center justify-between border-t border-white/10 pt-4">
                        <div class="flex flex-col">
                            <span class="text-[9px] text-slate-500 font-bold uppercase tracking-widest">Productos</span>
                            <span class="text-xl font-black text-white">{{ count($articulos) }}</span>
                        </div>
                        <div class="bg-emerald-500/20 px-3 py-1 rounded-full border border-emerald-500/30">
                            <span class="text-[10px] font-black text-emerald-400 uppercase tracking-widest">Escaneo Activo</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lista de Artículos -->
            <h3 class="text-[11px] font-black text-gray-400 uppercase tracking-[0.15em] mb-4 ml-2">Artículos en este estante</h3>
            
            <div class="space-y-4">
                @forelse($articulos as $articulo)
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center gap-4 transition-transform active:scale-[0.98]">
                        <!-- Icono / Imagen -->
                        <div class="w-14 h-14 bg-gray-50 rounded-xl flex items-center justify-center border border-gray-100 shrink-0">
                            <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 11v.01" /></svg>
                        </div>

                        <!-- Info -->
                        <div class="flex-1 min-w-0">
                            <span class="text-[8px] font-black text-primary uppercase tracking-widest bg-blue-50 px-1.5 py-0.5 rounded border border-blue-100">{{ $articulo->categoria->nombre }}</span>
                            <h4 class="text-sm font-black text-gray-800 uppercase truncate mt-1 leading-tight">{{ $articulo->nombre }}</h4>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-[10px] font-bold text-gray-400">STOCK:</span>
                                <span class="text-sm font-black {{ $articulo->stocks->sum('stock_actual') <= $articulo->stock_minimo ? 'text-red-500' : 'text-emerald-500' }}">
                                    {{ $articulo->stocks->sum('stock_actual') }} {{ $articulo->unidadMedida->simbolo ?? 'UND' }}
                                </span>
                            </div>
                        </div>

                        <!-- Acciones Rápidas -->
                        <div class="flex flex-col gap-1">
                             <a href="{{ route('articulos.edit', $articulo) }}" class="p-2 bg-slate-50 text-slate-400 rounded-lg hover:bg-slate-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                             </a>
                        </div>
                    </div>
                @empty
                    <div class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-3xl p-12 text-center">
                        <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 00-2 2H6a2 2 0 00-2 2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                        <p class="text-sm font-bold text-gray-400 uppercase tracking-widest">Este anaquel está vacío</p>
                    </div>
                @endforelse
            </div>

            <!-- Footer con Botón de Escaneo Continuo -->
            <div class="mt-12 text-center">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] mb-4">¿Quieres escanear otro estante?</p>
                <x-qr-scanner class="!bg-primary !py-4 !px-8 !rounded-2xl !w-full !shadow-xl !font-black !text-sm hover:!bg-primary-dark transition-all" />
            </div>

        </div>
    </div>
</x-app-layout>
