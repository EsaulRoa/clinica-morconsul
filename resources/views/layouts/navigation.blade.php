<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <x-application-logo class="block h-9 w-auto fill-current text-primary" />
                        <span class="text-xl font-bold text-gray-800 tracking-tight">SisClínica</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-primary border-blue-600">
                        {{ __('Escritorio') }}
                    </x-nav-link>

                    <x-nav-link :href="route('personas.index', ['tipo' => 'paciente'])" :active="request()->fullUrlIs(route('personas.index', ['tipo' => 'paciente']) . '*')">
                        {{ __('Pacientes') }}
                    </x-nav-link>

                    <x-nav-link :href="route('personas.index', ['tipo' => 'proveedor'])" :active="request()->fullUrlIs(route('personas.index', ['tipo' => 'proveedor']) . '*')">
                        {{ __('Proveedores') }}
                    </x-nav-link>

                    <x-nav-link :href="route('articulos.index')" :active="request()->routeIs('articulos.*')">
                        {{ __('Artículos') }}
                    </x-nav-link>

                    <x-nav-link :href="route('sucursales.index')" :active="request()->routeIs('sucursales.*')">
                        {{ __('Sucursales') }}
                    </x-nav-link>

                    <!-- Configuración Dropdown -->
                    <div class="hidden sm:flex sm:items-center sm:ms-6">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-semibold rounded-md text-gray-500 bg-white hover:text-primary focus:outline-none transition ease-in-out duration-150">
                                    <div>{{ __('Configuración') }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('maestro.categorias.index')">
                                    {{ __('Categorías') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('maestro.marcas.index')">
                                    {{ __('Marcas') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('maestro.unidades.index')">
                                    {{ __('Unidades de Medida') }}
                                </x-dropdown-link>
                                <hr class="my-1 border-gray-100">
                                <x-dropdown-link :href="route('maestro.especialidades.index')">
                                    {{ __('Especialidades Médicas') }}
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <!-- Compras Dropdown -->
                    <div class="hidden sm:flex sm:items-center sm:ms-6">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-semibold rounded-md text-gray-500 bg-white hover:text-primary focus:outline-none transition ease-in-out duration-150">
                                    <div>{{ __('Compras') }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('ordenes-compra.index')">
                                    {{ __('Órdenes de Compra') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('compras.index')">
                                    {{ __('Compras / Facturas') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('gastos.index')">
                                    {{ __('Gastos / Caja') }}
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <!-- Medical Dropdown -->
                    <div class="hidden sm:flex sm:items-center sm:ms-6">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-semibold rounded-md text-gray-500 bg-white hover:text-primary focus:outline-none transition ease-in-out duration-150">
                                    <div>{{ __('Gestión Médica') }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('citas.index')">
                                    {{ __('Agenda de Citas') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('citas.calendar')">
                                    {{ __('Calendario de Citas') }}
                                </x-dropdown-link>
                                <hr class="my-1 border-gray-100">
                                <x-dropdown-link :href="route('historias-base.index')">
                                    {{ __('Historias Clínicas') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('historias.index')">
                                    {{ __('Evoluciones Clínicas') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('recetas.index')">
                                    {{ __('Recetas Médicas') }}
                                </x-dropdown-link>
                                <hr class="my-1 border-gray-100">
                                <x-dropdown-link :href="route('laboratorio.index')">
                                    {{ __('Laboratorio') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('ecografias.index')">
                                    {{ __('Ecografías') }}
                                </x-dropdown-link>
                                <hr class="my-1 border-gray-100">
                                <x-dropdown-link :href="route('hospitalizacion.index')">
                                    {{ __('Hospitalización') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('comisiones.index')">
                                    {{ __('Comisiones Médicas') }}
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <!-- Almacén Dropdown -->
                    <div class="hidden sm:flex sm:items-center sm:ms-6">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-semibold rounded-md text-gray-500 bg-white hover:text-primary focus:outline-none transition ease-in-out duration-150">
                                    <div>{{ __('Almacén') }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('stocks.index')">
                                    {{ __('Control de Stocks') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('traslados.index')">
                                    {{ __('Traslados') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('inventarios.index')">
                                    {{ __('Inventarios Físicos') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('ajustes.index')">
                                    {{ __('Ajustes de Stock') }}
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <!-- Caja Dropdown -->
                    <div class="hidden sm:flex sm:items-center sm:ms-6">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-semibold rounded-md text-gray-500 bg-white hover:text-primary focus:outline-none transition ease-in-out duration-150">
                                    <div>{{ __('Caja y Bancos') }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('cajas.index')">
                                    {{ __('Gestión de Cajas') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('movimientos-caja.index')">
                                    {{ __('Movimientos de Caja') }}
                                </x-dropdown-link>
                                <hr class="my-1 border-gray-100">
                                <x-dropdown-link :href="route('bancos.index')">
                                    {{ __('Bancos') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('cuentas.index')">
                                    {{ __('Cuentas Bancarias') }}
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <!-- Ventas Dropdown -->
                    <div class="hidden sm:flex sm:items-center sm:ms-6">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-semibold rounded-md text-gray-500 bg-white hover:text-primary focus:outline-none transition ease-in-out duration-150">
                                    <div>{{ __('Ventas') }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('cotizaciones.index')">
                                    {{ __('Presupuestos y Cotizaciones') }}
                                </x-dropdown-link>
                                <hr class="my-1 border-gray-100">
                                <x-dropdown-link :href="route('ventas.index')">
                                    {{ __('Gestión de Ventas') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('guias.index')">
                                {{ __('Guías de Remisión') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('notas.index')">
                                {{ __('Notas de Crédito/Débito') }}
                            </x-dropdown-link>
                            <hr class="my-1 border-gray-100">
                                <x-dropdown-link :href="route('cuentas-cobrar.index')">
                                    {{ __('Cuentas por Cobrar') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('cuentas-pagar.index')">
                                {{ __('Cuentas por Pagar') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('letras.index')">
                                {{ __('Letras y Alertas') }}
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                </div>

                <!-- SUNAT Dropdown -->
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-semibold rounded-md text-gray-500 bg-white hover:text-primary focus:outline-none transition ease-in-out duration-150">
                                <div>{{ __('SUNAT') }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('facturacion.index')">
                                {{ __('Comprobantes Electrónicos') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('facturacion.monitor')">
                                {{ __('Monitor de Pendientes') }}
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                </div>

                <!-- Reportes -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-6 sm:flex">
                    <x-nav-link :href="route('reportes.index')" :active="request()->routeIs('reportes.*')">
                        {{ __('Reportes') }}
                    </x-nav-link>
                </div>

                <!-- Web Dropdown -->
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-semibold rounded-md text-gray-500 bg-white hover:text-primary focus:outline-none transition ease-in-out duration-150">
                                <div>{{ __('Web') }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('cms.index')">
                                {{ __('Gestión de Contenido (CMS)') }}
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                </div>

                <!-- Admin Dropdown -->
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-bold rounded-md text-red-600 bg-white hover:text-red-700 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ __('SISTEMA') }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('roles.index')">
                                {{ __('Roles y Permisos') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('auditoria.index')">
                                {{ __('Registros de Auditoría') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('ajustes.index')">
                                {{ __('Configuración Global') }}
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>
        </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
