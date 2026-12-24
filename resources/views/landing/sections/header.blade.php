<header x-data="{ mobileMenuOpen: false, scrolled: false }" 
        @scroll.window="scrolled = (window.pageYOffset > 20) ? true : false"
        :class="{ 'glass-header border-b border-cyan-100/60 shadow-sm': scrolled, 'bg-transparent': !scrolled }"
        class="fixed top-0 w-full z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4 md:justify-start md:space-x-10">
            <div class="flex justify-start lg:w-0 lg:flex-1">
                <a href="{{ route('landing') }}" class="flex items-center gap-2">
                    @if($config['logo'])
                        <img class="h-10 w-auto sm:h-12" src="{{ asset('storage/'.$config['logo']) }}" alt="{{ $config['nombre'] }}">
                    @else
                        <div class="w-10 h-10 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-xl flex items-center justify-center shadow-md">
                            <span class="text-white font-bold text-xl">M</span>
                        </div>
                    @endif
                    <span class="font-bold text-lg sm:text-xl tracking-tight text-slate-800">{{ $config['nombre'] }}</span>
                </a>
            </div>
            
            <div class="-mr-2 -my-2 md:hidden">
                <button @click="mobileMenuOpen = true" type="button" class="bg-white rounded-lg p-2 inline-flex items-center justify-center text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-cyan-400">
                    <span class="sr-only">Abrir menú</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <nav class="hidden md:flex space-x-8 items-center">
                <a href="{{ route('landing') }}#inicio" class="text-base font-medium text-gray-600 hover:text-cyan-500 transition-colors">Inicio</a>
                <a href="{{ route('landing') }}#especialidades" class="text-base font-medium text-gray-600 hover:text-cyan-500 transition-colors">Servicios</a>
                <a href="{{ route('landing') }}#staff" class="text-base font-medium text-gray-600 hover:text-cyan-500 transition-colors">Médicos</a>
                <a href="{{ route('landing') }}#sedes" class="text-base font-medium text-gray-600 hover:text-cyan-500 transition-colors">Sedes</a>
                
                <div class="h-6 w-px bg-gray-200"></div>
                
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-base font-medium text-gray-600 hover:text-cyan-500">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-base font-medium text-gray-600 hover:text-cyan-500">Entrar</a>
                    @endauth
                @endif
                
                <a href="{{ route('reserva.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 border border-transparent rounded-xl shadow-md text-base font-semibold text-white bg-cyan-500 hover:bg-cyan-600 transition-all transform hover:-translate-y-0.5">
                    Reservar Cita
                </a>
            </nav>
        </div>
    </div>

    <!-- Mobile menu -->
    <div x-show="mobileMenuOpen" 
         x-transition:enter="duration-200 ease-out" 
         x-transition:enter-start="opacity-0 scale-95" 
         x-transition:enter-end="opacity-100 scale-100" 
         x-transition:leave="duration-100 ease-in" 
         x-transition:leave-start="opacity-100 scale-100" 
         x-transition:leave-end="opacity-0 scale-95" 
         class="absolute top-0 inset-x-0 p-2 transition transform origin-top-right md:hidden z-50">
        <div class="rounded-2xl shadow-xl ring-1 ring-black ring-opacity-5 bg-white divide-y-2 divide-gray-50">
            <div class="pt-5 pb-6 px-5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-cyan-500 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold">M</span>
                        </div>
                        <span class="font-bold text-lg text-slate-800">{{ $config['nombre'] }}</span>
                    </div>
                    <div class="-mr-2">
                        <button @click="mobileMenuOpen = false" type="button" class="bg-white rounded-md p-2 inline-flex items-center justify-center text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-cyan-400">
                            <span class="sr-only">Cerrar menú</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="mt-6">
                    <nav class="grid gap-y-4">
                        <a @click="mobileMenuOpen = false" href="{{ route('landing') }}#inicio" class="text-base font-medium text-gray-900 hover:text-cyan-500">Inicio</a>
                        <a @click="mobileMenuOpen = false" href="{{ route('landing') }}#especialidades" class="text-base font-medium text-gray-900 hover:text-cyan-500">Servicios</a>
                        <a @click="mobileMenuOpen = false" href="{{ route('landing') }}#staff" class="text-base font-medium text-gray-900 hover:text-cyan-500">Médicos</a>
                        <a @click="mobileMenuOpen = false" href="{{ route('landing') }}#sedes" class="text-base font-medium text-gray-900 hover:text-cyan-500">Sedes</a>
                    </nav>
                </div>
            </div>
            <div class="py-6 px-5 space-y-6">
                <a href="{{ route('reserva.index') }}" class="w-full flex items-center justify-center px-4 py-3 border border-transparent rounded-xl shadow-md text-base font-bold text-white bg-cyan-500 hover:bg-cyan-600">
                    Reservar Cita
                </a>
                @if (Route::has('login'))
                    @auth
                        <p class="text-center text-base font-medium text-gray-500">
                            <a href="{{ url('/dashboard') }}" class="text-cyan-500 hover:text-cyan-400">Ir al Dashboard</a>
                        </p>
                    @else
                        <p class="text-center text-base font-medium text-gray-500">
                            ¿Ya eres paciente? <a href="{{ route('login') }}" class="text-cyan-500 hover:text-cyan-400">Entrar</a>
                        </p>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</header>
