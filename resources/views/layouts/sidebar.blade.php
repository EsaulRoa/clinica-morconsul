<!-- Sidebar Navigation -->
<aside 
    x-show="sidebarOpen"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="-translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-300"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full"
    x-data="{ 
        openMaestros: false, 
        openMedico: false, 
        openCompras: false, 
        openVentas: false, 
        openAlmacen: false, 
        openCaja: false, 
        openConfig: false,
        openSunat: false,
        openSistema: false,
        openWeb: false,
        openReclamaciones: false
    }" 
    class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-primary to-primary-dark shadow-2xl border-r border-white/10 flex flex-col"
    @click.away="if(window.innerWidth < 1024) sidebarOpen = false">
    
    <!-- Logo y Header -->
    <div class="flex items-center justify-between h-16 px-6 bg-white/10 backdrop-blur-sm border-b border-white/10">
        @php
            $logoUrl = App\Models\Configuracion::get('logo_url');
            $nombreEmpresa = App\Models\Configuracion::get('empresa_nombre', 'SisClínica');
        @endphp
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 overflow-hidden pl-10">
            <span class="text-lg font-bold text-white tracking-tight truncate">{{ $nombreEmpresa }}</span>
            @if($logoUrl)
                <img src="{{ $logoUrl }}" alt="Logo" class="h-10 w-auto object-contain flex-shrink-0">
            @else
                <div class="w-10 h-10 bg-white rounded flex items-center justify-center shadow-lg shadow-black/5 flex-shrink-0">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            @endif
        </a>

        <!-- Botón cerrar (Solo Móvil) -->
        <button @click="sidebarOpen = false" class="lg:hidden text-white/70 hover:text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 px-3 py-4 overflow-y-auto space-y-1 custom-sidebar-scrollbar overflow-x-hidden">
        
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-3 py-2 text-white/90 rounded-lg hover:bg-white/10 transition-all {{ request()->routeIs('dashboard') ? 'bg-white text-primary shadow-xl shadow-black/5 font-bold' : '' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span class="text-sm truncate">Dashboard</span>
        </a>

        <!-- Maestros -->
        @if(auth()->user()->can('personas.index') || auth()->user()->can('articulos.index') || auth()->user()->can('sucursales.index'))
        <div>
            <button @click="openMaestros = !openMaestros" class="flex items-center justify-between w-full px-3 py-2 text-white/90 rounded-lg hover:bg-white/10 transition-all">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="text-sm">Maestros</span>
                </div>
                <svg class="w-3 h-3 transition-transform" :class="{'rotate-180': openMaestros}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="openMaestros" x-collapse class="ml-3 mt-1 space-y-0.5 border-l border-white/10 pl-2">
                @can('personas.index')
                <a href="{{ route('personas.index', ['tipo' => 'paciente']) }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Pacientes
                </a>
                <a href="{{ route('personal.index', 'medico') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Médicos
                </a>
                <a href="{{ route('personal.index', 'proveedor') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Proveedores
                </a>
                @endcan

                @can('articulos.index')
                <a href="{{ route('articulos.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Artículos
                </a>
                @endcan

                @can('sucursales.index')
                <a href="{{ route('sucursales.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Sucursales
                </a>
                <a href="{{ route('anaqueles.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Anaqueles / Ubicaciones
                </a>
                @endcan
                
                @can('maestro.tablas.index')
                <a href="{{ route('maestro.categorias.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Categorías
                </a>
                <a href="{{ route('maestro.marcas.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Marcas
                </a>
                <a href="{{ route('maestro.unidades.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Unidades
                </a>
                @endcan
            </div>
        </div>
        @endif

        <!-- Gestión Médica (Personal) -->
        @if(auth()->user()->can('citas.index') || auth()->user()->can('historias.index'))
        <div>
            <button @click="openMedico = !openMedico" class="flex items-center justify-between w-full px-3 py-2 text-white/90 rounded-lg hover:bg-white/10 transition-all">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                    <span class="text-sm">Gestión Médica</span>
                </div>
                <svg class="w-3 h-3 transition-transform" :class="{'rotate-180': openMedico}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="openMedico" x-collapse class="ml-3 mt-1 space-y-0.5 border-l border-white/10 pl-2">
                @can('citas.index')
                <a href="{{ route('citas.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Agenda de Citas
                </a>
                @endcan
                
                @can('historias.index')
                <a href="{{ route('historias-base.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Historias Clínicas
                </a>
                @endcan

                @can('recetas.index')
                <a href="{{ route('recetas.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Recetas Médicas
                </a>
                @endcan

                @can('laboratorio.index')
                <a href="{{ route('laboratorio.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Laboratorio
                </a>
                @endcan

                @can('ecografias.index')
                <a href="{{ route('ecografias.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Ecografías e Imágenes
                </a>
                @endcan

                @can('hospitalizacion.index')
                <a href="{{ route('hospitalizacion.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Hospitalización
                </a>
                @endcan

                @can('comisiones.index')
                <a href="{{ route('comisiones.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Comisiones Médicas
                </a>
                @endcan
            </div>
        </div>
        @endif

        <!-- Mi Salud (Paciente) -->
        @if(auth()->user()->hasRole('paciente'))
        <div x-data="{ openSalud: true }">
            <button @click="openSalud = !openSalud" class="flex items-center justify-between w-full px-3 py-2 text-white rounded-lg hover:bg-white/10 transition-all font-bold">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    <span class="text-sm">Mi Salud</span>
                </div>
                <svg class="w-3 h-3 transition-transform" :class="{'rotate-180': openSalud}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="openSalud" x-collapse class="ml-3 mt-1 space-y-0.5 border-l border-white/10 pl-2">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all {{ request()->routeIs('dashboard') ? 'text-white font-bold' : '' }}">
                    Mi Portal
                </a>
                <a href="{{ route('reserva.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Reservar Cita
                </a>
            </div>
        </div>
        @endif

        <!-- Compras -->
        @if(auth()->user()->can('ordenes-compra.index') || auth()->user()->can('compras.index') || auth()->user()->can('gastos.index'))
        <div>
            <button @click="openCompras = !openCompras" class="flex items-center justify-between w-full px-3 py-2 text-white/90 rounded-lg hover:bg-white/10 transition-all">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="text-sm">Compras</span>
                </div>
                <svg class="w-3 h-3 transition-transform" :class="{'rotate-180': openCompras}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="openCompras" x-collapse class="ml-3 mt-1 space-y-0.5 border-l border-white/10 pl-2">
                @can('ordenes-compra.index')
                <a href="{{ route('ordenes-compra.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Órdenes de Compra
                </a>
                @endcan
                @can('compras.index')
                <a href="{{ route('compras.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Compras / Facturas
                </a>
                @endcan
                @can('gastos.index')
                <a href="{{ route('gastos.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Gastos
                </a>
                @endcan
                @can('cuentas-pagar.index')
                <a href="{{ route('cuentas-pagar.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Cuentas por Pagar
                </a>
                @endcan
            </div>
        </div>
        @endif

        <!-- Ventas -->
        @if(auth()->user()->can('ventas.index') || auth()->user()->can('cotizaciones.index'))
        <div>
            <button @click="openVentas = !openVentas" class="flex items-center justify-between w-full px-3 py-2 text-white/90 rounded-lg hover:bg-white/10 transition-all">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-sm">Ventas</span>
                </div>
                <svg class="w-3 h-3 transition-transform" :class="{'rotate-180': openVentas}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="openVentas" x-collapse class="ml-3 mt-1 space-y-0.5 border-l border-white/10 pl-2">
                @can('ventas.create')
                <a href="{{ route('preventas.create') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white bg-white/20 rounded-lg hover:bg-white/30 transition-all font-black border border-white/20 mb-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Generar Ticket (Pre-Venta)
                </a>
                @endcan
                @can('ventas.index')
                <a href="{{ route('ventas.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Gestión de Ventas
                </a>
                @endcan
                @can('cotizaciones.index')
                <a href="{{ route('cotizaciones.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Cotizaciones
                </a>
                @endcan
                @can('cuentas-cobrar.index')
                <a href="{{ route('cuentas-cobrar.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Cuentas por Cobrar
                </a>
                @endcan
                @can('guias.index')
                <a href="{{ route('guias.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Guías de Remisión
                </a>
                @endcan
                @can('notas.index')
                <a href="{{ route('notas.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Notas (Crédito/Débito)
                </a>
                @endcan
            </div>
        </div>
        @endif

        <!-- Almacén -->
        @if(auth()->user()->can('stocks.index') || auth()->user()->can('inventarios.index'))
        <div>
            <button @click="openAlmacen = !openAlmacen" class="flex items-center justify-between w-full px-3 py-2 text-white/90 rounded-lg hover:bg-white/10 transition-all">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span class="text-sm">Almacén</span>
                </div>
                <svg class="w-3 h-3 transition-transform" :class="{'rotate-180': openAlmacen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="openAlmacen" x-collapse class="ml-3 mt-1 space-y-0.5 border-l border-white/10 pl-2">
                @can('stocks.index')
                <a href="{{ route('stocks.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Control de Stocks
                </a>
                @endcan
                
                @can('traslados.index')
                <a href="{{ route('traslados.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Traslados entre Almacenes
                </a>
                @endcan

                @can('inventarios.index')
                <a href="{{ route('inventarios.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Toma de Inventario
                </a>
                @endcan

                @can('ajustes.index')
                <a href="{{ route('ajustes.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Ajustes de Stock
                </a>
                @endcan

                <a href="{{ route('anaqueles.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all border-t border-white/5 mt-1 pt-1">
                    Gestionar Anaqueles
                </a>
            </div>
        </div>
        @endif

        <!-- Caja y Bancos -->
        @if(auth()->user()->can('cajas.index') || auth()->user()->can('bancos.index'))
        <div>
            <button @click="openCaja = !openCaja" class="flex items-center justify-between w-full px-3 py-2 text-white/90 rounded-lg hover:bg-white/10 transition-all">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="text-sm">Caja y Bancos</span>
                </div>
                <svg class="w-3 h-3 transition-transform" :class="{'rotate-180': openCaja}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="openCaja" x-collapse class="ml-3 mt-1 space-y-0.5 border-l border-white/10 pl-2">
                @can('cajas.index')
                <a href="{{ route('cajas.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Gestión de Cajas
                </a>
                @endcan

                @can('bancos.index')
                <a href="{{ route('bancos.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Entidades Bancarias
                </a>
                <a href="{{ route('cuentas.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Cuentas Bancarias
                </a>
                <a href="{{ route('letras.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Gestión de Letras
                </a>
                @endcan
            </div>
        </div>
        @endif

        <!-- Libro de Reclamaciones -->
        @php
            $reclamacionesRoute = auth()->user()->can('reclamaciones.index') 
                ? route('reclamaciones.index') 
                : route('libro-reclamaciones.create');
        @endphp
        <a href="{{ $reclamacionesRoute }}" class="flex items-center gap-2 px-3 py-2 text-white/90 rounded-lg hover:bg-white/10 transition-all {{ request()->routeIs('reclamaciones.*') || request()->routeIs('libro-reclamaciones.*') ? 'bg-white text-primary shadow-xl shadow-black/5 font-bold' : '' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            <span class="text-sm">Libro de Reclamaciones</span>
        </a>

        <!-- Reportes -->
        @can('reportes.index')
        <a href="{{ route('reportes.index') }}" class="flex items-center gap-2 px-3 py-2 text-white/90 rounded-lg hover:bg-white/10 transition-all {{ request()->routeIs('reportes.*') ? 'bg-white text-primary shadow-xl shadow-black/5 font-bold' : '' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <span class="text-sm">Reportes</span>
        </a>
        @endcan

        <!-- Facturación SUNAT -->
        @if(auth()->user()->can('facturacion.monitor'))
        <div>
            <button @click="openSunat = !openSunat" class="flex items-center justify-between w-full px-3 py-2 text-white/90 rounded-lg hover:bg-white/10 transition-all font-bold">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span class="text-sm">FACTURACIÓN SUNAT</span>
                </div>
                <svg class="w-3 h-3 transition-transform" :class="{'rotate-180': openSunat}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="openSunat" x-collapse class="ml-3 mt-1 space-y-0.5 border-l border-white/10 pl-2">
                <a href="{{ route('facturacion.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Monitor de Comprobantes
                </a>
                <a href="{{ route('facturacion.monitor') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Ventas por Enviar
                </a>
                <a href="{{ route('facturacion.configuracion') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white bg-white/10 rounded-lg hover:bg-white/20 transition-all border border-white/10 mt-1 font-bold">
                    ⚙️ Configurar Certificado
                </a>
            </div>
        </div>
        @endif

        <!-- Sistema -->
        @if(auth()->user()->can('usuarios.index') || auth()->user()->can('roles.index'))
        <div>
            <button @click="openSistema = !openSistema" class="flex items-center justify-between w-full px-3 py-2 text-white/90 rounded-lg hover:bg-white/10 transition-all font-bold">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                    <span class="text-sm">SISTEMA</span>
                </div>
                <svg class="w-3 h-3 transition-transform" :class="{'rotate-180': openSistema}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="openSistema" x-collapse class="ml-3 mt-1 space-y-0.5 border-l border-white/10 pl-2">
                @can('usuarios.index')
                <a href="{{ route('usuarios.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Usuarios
                </a>
                @endcan
                @can('roles.index')
                <a href="{{ route('roles.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Roles y Permisos
                </a>
                @endcan
                @can('auditoria.index')
                <a href="{{ route('auditoria.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Auditoría
                </a>
                @endcan
                @can('configuracion.index')
                <a href="{{ route('configuracion.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Configuración Global
                </a>
                @endcan
                @can('cms.index')
                <a href="{{ route('cms.index') }}" class="flex items-center gap-2 px-3 py-1.5 text-xs text-white/70 rounded-lg hover:bg-white/5 hover:text-white transition-all">
                    Gestión Web (CMS)
                </a>
                @endcan
            </div>
        </div>
        @endif

    </nav>

    <!-- User Profile -->
    <div class="px-4 py-4 border-t border-white/10 bg-black/5">
        @auth
        <div x-data="{ openProfile: false }" class="relative">
            <button @click="openProfile = !openProfile" class="flex items-center gap-3 w-full px-4 py-3 text-white rounded-lg hover:bg-white/10 transition-all">
                <div class="w-10 h-10 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center border border-white/20">
                    <span class="text-white font-bold text-xs">{{ substr(Auth::user()->name, 0, 2) }}</span>
                </div>
                <div class="flex-1 text-left">
                    <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-white/60 truncate">{{ Auth::user()->email }}</p>
                </div>
                <svg class="w-4 h-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            
            <div x-show="openProfile" @click.away="openProfile = false" x-collapse class="mt-2 space-y-1">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-xs text-white/70 rounded-lg hover:bg-white/10 hover:text-white transition-all">
                    Mi Perfil
                </a>
                <button type="button" @click="darkMode = !darkMode" class="flex items-center w-full gap-2 px-4 py-2 text-xs text-white/70 rounded-lg hover:bg-white/10 hover:text-white transition-all">
                    <svg x-show="darkMode" class="w-4 h-4" style="display: none;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg x-show="!darkMode" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                    <span x-text="darkMode ? 'Modo Claro' : 'Modo Oscuro'">Modo Oscuro</span>
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 w-full px-4 py-2 text-xs text-red-200 rounded-lg hover:bg-red-500/20 hover:text-white transition-all">
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
        @endauth
    </div>
</aside>
