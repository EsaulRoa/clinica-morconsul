<x-app-layout>
    @include('ventas.ventas.partials.styles')

    <x-slot name="header">
        <div class="flex justify-between items-center py-1">
            <div class="flex items-center gap-3 ml-2">
                <div class="p-2 bg-primary rounded-xl text-white shadow-lg shadow-indigo-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <h2 class="text-lg font-black text-gray-800 uppercase tracking-tighter">Ventas</h2>
            </div>
            <a href="{{ route('ventas.index') }}" class="inline-flex items-center px-5 py-2 bg-gray-800 text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-gray-700 transition-all gap-2 shadow-md mr-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z"/>
                </svg>
                Gestión de Ventas
            </a>
        </div>
    </x-slot>

    <div class="pos-main-wrapper">
        <div id="notification-container" class="fixed top-5 right-5 z-[2000] flex flex-col gap-3 pointer-events-none w-80"></div>
        
        <form action="{{ route('ventas.store') }}" method="POST" id="ventaForm" class="flex flex-col lg:flex-row w-full h-full">
            @csrf
            
            <!-- 1. SECCIÓN IZQUIERDA: CATÁLOGO -->
            @include('ventas.ventas.partials.catalog')

            <!-- 2. SECCIÓN DERECHA: COBRO -->
            @include('ventas.ventas.partials.billing')
        </form>

        <!-- Pestañas para Móvil -->
        <div class="mobile-tabs">
            <button type="button" id="btn-tab-catalog" onclick="switchTab('catalog')" class="tab-btn active">Catálogo</button>
            <button type="button" id="btn-tab-billing" onclick="switchTab('billing')" class="tab-btn relative">
                Carrito
                <span id="badgeCounterMobile" class="absolute -top-1 -right-1 bg-red-500 text-white text-[8px] w-4 h-4 flex items-center justify-center rounded-full hidden">0</span>
            </button>
        </div>
    </div>

    @include('ventas.ventas.partials.modals')
    @include('ventas.ventas.partials.scripts')

</x-app-layout>
