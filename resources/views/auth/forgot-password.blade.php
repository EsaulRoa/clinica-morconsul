<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $nombreEmpresa = App\Models\Configuracion::get('empresa_nombre', config('app.name', 'Laravel'));
        $faviconUrl = App\Models\Configuracion::get('favicon_url');
        $logoUrl = App\Models\Configuracion::get('logo_url');
        $bgUrl = App\Models\Configuracion::get('login_imagen_url', 'https://images.unsplash.com/photo-1631217816660-ad354d58853b?q=80&w=2040&auto=format&fit=crop');
        $carruselUrls = json_decode(App\Models\Configuracion::get('login_imagenes_urls', '[]'), true) ?: [];
    @endphp

    <title>{{ $nombreEmpresa }} - Recuperar Contraseña</title>

    @if($faviconUrl)
        <link rel="icon" type="image/x-icon" href="{{ $faviconUrl }}">
    @endif

    <!-- Fonts: Outfit for modern look -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #ffffff;
        }
        .form-input-dark {
            background-color: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            color: #0f172a !important;
        }
        .form-input-dark:focus {
            border-color: #06b6d4 !important;
            box-shadow: 0 0 0 4px rgba(6, 182, 212, 0.1) !important;
        }
        .btn-gradient {
            background: linear-gradient(135deg, #0ea5e9 0%, #22d3ee 100%);
            transition: all 0.3s ease;
        }
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(34, 211, 238, 0.4);
        }
    </style>
</head>

<body class="antialiased text-slate-800 selection:bg-cyan-500/30 overflow-hidden bg-white">

    <div class="min-h-screen w-full flex flex-col md:flex-row relative overflow-x-hidden">

        <!-- Fondo Mesh Gradient (Identical to Hero Landing - Boosted Intensity) -->
        <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
            <div class="absolute top-[-25%] right-[-20%] w-[85%] h-[85%] rounded-full bg-cyan-400/60 blur-[180px]"></div>
            <div class="absolute bottom-[-25%] left-[-20%] w-[75%] h-[75%] rounded-full bg-blue-600/60 blur-[160px]"></div>
            <!-- Nueva mancha azulada bajo el formulario (esquina inferior derecha) -->
            <div class="absolute bottom-[-20%] right-[-15%] w-[70%] h-[70%] rounded-full bg-blue-500/50 blur-[150px]"></div>
            <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[55%] h-[55%] rounded-full bg-indigo-400/40 blur-[140px]"></div>
            <div class="absolute top-[5%] left-1/3 w-[50%] h-[50%] rounded-full bg-sky-400/60 blur-[120px]"></div>
        </div>

        <!-- LOGO TOP LEFT -->
        <a href="/" class="absolute top-10 left-10 z-50 flex items-center gap-4 group transition-all duration-300">
            @if($logoUrl)
                <div class="p-2 bg-white/60 backdrop-blur-md rounded-2xl border border-white shadow-xl transition-all group-hover:bg-white/80">
                    <img src="{{ $logoUrl }}" alt="Logo" class="h-10 w-auto object-contain">
                </div>
            @else
                <div class="w-12 h-12 bg-gradient-to-br from-cyan-500 to-blue-500 rounded-2xl flex items-center justify-center text-white font-black text-2xl shadow-xl border border-white transition-all group-hover:scale-105">
                    {{ substr($nombreEmpresa, 0, 1) }}
                </div>
            @endif
            <div class="flex flex-col">
                <span class="text-2xl font-black tracking-tighter text-slate-900 leading-none drop-shadow-sm">{{ $nombreEmpresa }}</span>
                <span class="text-[10px] uppercase font-bold tracking-[0.3em] text-cyan-600 mt-1">Recuperar Acceso</span>
            </div>
        </a>

        <!-- Left Side: Visual Experience (65% Width) -->
        <div class="hidden md:flex w-[65%] h-screen sticky top-0 relative items-end p-10 overflow-hidden">
            
            <!-- Carousel Container -->
            <div class="absolute inset-0 z-0 overflow-hidden">
                @if(count($carruselUrls) > 0)
                    @foreach($carruselUrls as $index => $url)
                        <img src="{{ $url }}" alt="Slide {{ $index }}" 
                             class="carousel-slide absolute inset-0 w-full h-full object-cover object-center transition-opacity duration-[2000ms] ease-in-out opacity-0">
                    @endforeach
                @else
                    <img src="{{ $bgUrl }}" alt="Medical" class="absolute inset-0 w-full h-full object-cover">
                @endif
            </div>

            <!-- Compact Intense Dark Overlays -->
            <div class="absolute inset-0 bg-gradient-to-r from-cyan-950/95 via-cyan-950/40 to-[35%] to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-blue-950/80 to-[20%] to-transparent"></div>
            
            <!-- Content overlay -->
            <div class="relative z-10 animate-fade-up max-w-2xl px-6">
                <h1 class="text-5xl font-black leading-[1.2] tracking-tight text-white uppercase drop-shadow-2xl">
                    RECUPERA TU <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-300 to-sky-300">ACCESO!</span>
                </h1>
            </div>
        </div>

        <!-- Right Side: Recovery Form -->
        <div class="flex-1 min-h-screen flex items-center justify-center p-8 lg:p-16 relative bg-white/95 md:bg-white/40 md:backdrop-blur-2xl border-l border-cyan-100 shadow-2xl">
            
            <div class="w-full max-w-[420px] animate-fade-up" style="animation-delay: 0.1s">
                
                <div class="mb-10">
                    <h2 class="text-5xl font-black text-slate-900 mb-4 tracking-tighter uppercase leading-tight">OLVIDASTE TU CONTRASEÑA?</h2>
                    <p class="text-cyan-600/60 font-semibold text-sm">Ingresa tu correo y te enviaremos el enlace</p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                    @csrf

                    <!-- Email Address -->
                    <div class="space-y-2">
                        <label for="email" class="text-xs font-black text-slate-900 uppercase tracking-widest flex items-center gap-2">
                            <svg class="w-4 h-4 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Correo Electrónico
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="form-input-dark w-full px-5 py-4 rounded-2xl focus:outline-none transition-all duration-300 text-sm font-medium" 
                            placeholder="nombre@ejemplo.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-[10px] font-bold text-rose-500 uppercase tracking-tight" />
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="btn-gradient w-full py-4 rounded-2xl text-white font-black text-sm uppercase tracking-widest shadow-lg active:scale-95 transition-all">
                            Enviar enlace de recuperación
                        </button>
                    </div>

                    <div class="text-center pt-8">
                        <a href="{{ route('login') }}" class="text-sm font-bold text-cyan-600 hover:text-cyan-700 transition-all flex items-center justify-center gap-2 group">
                            <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Volver al inicio de sesión
                        </a>
                    </div>
                </form>

                <div class="text-center pt-12">
                    <p class="text-[10px] text-slate-400 uppercase tracking-widest leading-relaxed">
                        Sistema Administrativo <br>
                        <span class="text-cyan-600 font-black">{{ $nombreEmpresa }}</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Carousel Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const imgSlides = document.querySelectorAll('.carousel-slide');
            let current = 0;
            const total = imgSlides.length;
            const intervalTime = 6000;

            if (total > 0) {
                imgSlides[0].classList.replace('opacity-0', 'opacity-100');
            }

            if (total > 1) {
                function nextSlide() {
                    imgSlides[current].classList.replace('opacity-100', 'opacity-0');
                    current = (current + 1) % total;
                    imgSlides[current].classList.replace('opacity-0', 'opacity-100');
                }
                setInterval(nextSlide, intervalTime);
            }
        });
    </script>

</body>
</html>
