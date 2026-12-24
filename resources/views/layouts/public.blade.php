<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', App\Models\Configuracion::get('empresa_nombre', 'Clínica Morconsul'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-900 bg-white min-h-screen flex flex-col relative overflow-x-hidden">
    @php 
        $logoUrl = App\Models\Configuracion::get('logo_url'); 
        $nombreEmpresa = App\Models\Configuracion::get('empresa_nombre', 'Clínica Morconsul');
    @endphp

    <!-- Fondo Mesh Gradient Consistente (Intensificado) -->
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
        <div class="absolute top-[-25%] right-[-20%] w-[85%] h-[85%] rounded-full bg-cyan-200/70 blur-[180px]"></div>
        <div class="absolute bottom-[-25%] left-[-20%] w-[75%] h-[75%] rounded-full bg-blue-200/70 blur-[160px]"></div>
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[55%] h-[55%] rounded-full bg-indigo-100/50 blur-[140px]"></div>
        
        <!-- Patrón de Ondas Orgánicas (Más Visible) -->
        <svg class="absolute bottom-0 left-0 w-full opacity-[0.08] text-indigo-900" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="currentColor" d="M0,160L48,176C96,192,192,208,288,186.7C384,165,480,107,576,112C672,117,768,187,864,192C960,197,1056,139,1152,117.3C1248,96,1344,112,1392,122.7L1440,133.3L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>

        <!-- Marca de Agua del Logo (Más Definida) -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-[0.06] rotate-12">
            @if($logoUrl)
                <img src="{{ $logoUrl }}" alt="" class="w-[700px] h-auto grayscale">
            @else
                <span class="text-[500px] font-black tracking-tighter text-slate-900">M</span>
            @endif
        </div>
    </div>
    
    <!-- Header Público -->
    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-200/50 py-3 sm:py-4 shadow-sm transition-all duration-300">
        <div class="max-w-5xl mx-auto px-4 flex justify-between items-center">
            @if(Auth::check())
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 sm:gap-3">
            @else
                <a href="/" class="flex items-center gap-2 sm:gap-3">
            @endif
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo" class="h-8 sm:h-12 w-auto object-contain">
                @else
                    <div class="w-8 h-8 sm:w-12 sm:h-12 bg-cyan-600 rounded-xl flex items-center justify-center text-white font-bold text-lg sm:text-xl shadow-lg">M</div>
                @endif
                <div class="flex flex-col">
                    <span class="font-black text-sm sm:text-xl tracking-tight text-slate-900 leading-none">{{ $nombreEmpresa }}</span>
                    <span class="text-[8px] sm:text-[10px] uppercase tracking-widest font-black text-cyan-600 mt-0.5 sm:mt-1">Atención al Ciudadano</span>
                </div>
            </a>
            
            @if(Auth::check() && request()->routeIs('libro-reclamaciones.*'))
                <a href="{{ route('reclamaciones.index') }}" class="group flex items-center gap-1.5 sm:gap-2 px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl bg-cyan-50 text-cyan-700 hover:bg-cyan-600 hover:text-white transition-all duration-300 font-black text-[10px] sm:text-xs border border-cyan-100 shadow-sm">
                    <svg class="w-3 h-3 sm:w-4 sm:h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span class="hidden xs:block">Volver al Sistema</span>
                    <span class="xs:hidden">Sistema</span>
                </a>
            @elseif(Auth::check())
                <a href="{{ route('dashboard') }}" class="group flex items-center gap-1.5 sm:gap-2 px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl bg-cyan-50 text-cyan-700 hover:bg-cyan-600 hover:text-white transition-all duration-300 font-black text-[10px] sm:text-xs border border-cyan-100 shadow-sm">
                    <svg class="w-3 h-3 sm:w-4 sm:h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span class="hidden xs:block">Volver al Panel</span>
                    <span class="xs:hidden">Panel</span>
                </a>
            @else
                <a href="/" class="group flex items-center gap-1.5 sm:gap-2 px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl bg-cyan-50 text-cyan-700 hover:bg-cyan-600 hover:text-white transition-all duration-300 font-black text-[10px] sm:text-xs border border-cyan-100 shadow-sm">
                    <svg class="w-3 h-3 sm:w-4 sm:h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span class="hidden xs:block">Volver al Inicio</span>
                    <span class="xs:hidden">Inicio</span>
                </a>
            @endif
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="flex-grow py-12 px-4">
        <div class="max-w-5xl mx-auto">
            <!-- Mensajes Globales -->
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-100 text-red-600 rounded-2xl text-sm font-medium flex items-center gap-3 animate-fade-in">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-2xl text-sm font-medium flex items-center gap-3 animate-fade-in">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Footer Simple -->
    <footer class="py-10 bg-white border-t border-slate-200">
        <div class="max-w-5xl mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <p class="text-slate-400 text-xs font-medium text-center md:text-left">
                    © {{ date('Y') }} {{ App\Models\Configuracion::get('empresa_nombre') }}. Todos los derechos reservados. <br>
                    Este formulario cumple con la normativa vigente de protección al consumidor.
                </p>
                <div class="flex items-center gap-4">
                    <img src="https://www.indecopi.gob.pe/documents/20182/203875/logo-indecopi.png" alt="Indecopi" class="h-10 grayscale opacity-50 hover:grayscale-0 hover:opacity-100 transition-all cursor-help" title="Conforme a normas de INDECOPI">
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
