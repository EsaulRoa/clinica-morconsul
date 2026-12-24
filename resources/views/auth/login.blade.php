<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
    $nombreEmpresa = App\Models\Configuracion::get('empresa_nombre', config('app.name', 'Clínica Morconsul'));
    $logoUrl = App\Models\Configuracion::get('logo_url');
    $faviconUrl = App\Models\Configuracion::get('favicon_url');

    // Redes Sociales estrictamente dinámicas (sin valores de ejemplo)
    $facebookUrl = App\Models\Configuracion::get('empresa_facebook');
    $instagramUrl = App\Models\Configuracion::get('empresa_instagram');
    $tiktokUrl = App\Models\Configuracion::get('empresa_tiktok');
    $whatsappRaw = App\Models\Configuracion::get('empresa_whatsapp') ?: App\Models\Configuracion::get('empresa_telefono');
    $whatsappNum = $whatsappRaw ? preg_replace('/[^0-9]/', '', $whatsappRaw) : null;

    // Usamos la nueva imagen generada para el fondo
    $bgUrl = asset('medical_cosmic_login_bg_1774844007617.png');
    @endphp

    <title>{{ $nombreEmpresa }} - Iniciar Sesión</title>

    @if($faviconUrl)
    <link rel="icon" type="image/x-icon" href="{{ $faviconUrl }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(34, 211, 238, 0.4);
        }
        .social-btn {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }
        .social-btn:hover {
            background-color: #f8fafc;
            border-color: #06b6d4;
        }
    </style>
</head>

<body class="antialiased text-slate-800 selection:bg-cyan-500/30 bg-white">

    <div class="min-h-screen w-full flex flex-col md:flex-row relative md:h-screen md:overflow-hidden overflow-x-hidden">

        <!-- Fondo Mesh Gradient (Identical to Hero Landing - Boosted Intensity) -->
        <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
            <div class="absolute top-[-25%] right-[-20%] w-[85%] h-[85%] rounded-full bg-cyan-400/60 blur-[180px]"></div>
            <div class="absolute bottom-[-25%] left-[-20%] w-[75%] h-[75%] rounded-full bg-blue-600/60 blur-[160px]"></div>
            <!-- Nueva mancha azulada bajo el formulario (esquina inferior derecha) -->
            <div class="absolute bottom-[-20%] right-[-15%] w-[70%] h-[70%] rounded-full bg-blue-500/50 blur-[150px]"></div>
            
            <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[55%] h-[55%] rounded-full bg-indigo-400/40 blur-[140px]"></div>
            <div class="absolute top-[5%] left-1/3 w-[50%] h-[50%] rounded-full bg-sky-400/60 blur-[120px]"></div>
        </div>

        <!-- LOGO TOP LEFT (Over all) -->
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
                <span class="text-[10px] uppercase font-bold tracking-[0.3em] text-cyan-600 mt-1">Bienvenido a tu Clínica</span>
            </div>
        </a>

        <!-- Left Side: Visual Experience (65% Width) -->
        <div class="hidden md:flex w-[65%] h-screen sticky top-0 relative items-end p-10 overflow-hidden">
            <!-- Background Carousel -->
            @php
            $carruselUrls = json_decode(App\Models\Configuracion::get('login_imagenes_urls', '[]'), true) ?: [];
            @endphp

            @if(count($carruselUrls) > 0)
            <div id="login-carousel" class="absolute inset-0 w-full h-full">
                @foreach($carruselUrls as $index => $url)
                <img src="{{ $url }}" alt="Background {{ $index }}"
                    class="carousel-slide absolute inset-0 w-full h-full object-cover object-center transition-opacity duration-1000 ease-in-out {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}">
                @endforeach
            </div>
            @else
            <img src="{{ $bgUrl }}" alt="Medical Cosmic" class="absolute inset-0 w-full h-full object-cover object-center">
            @endif
            
            <!-- Compact Intense Dark Overlays (Less Proportion) -->
            <div class="absolute inset-0 bg-gradient-to-r from-cyan-950/95 via-cyan-950/40 to-[35%] to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-blue-950/80 to-[20%] to-transparent"></div>
            
            <!-- Content overlay -->
            <div class="relative z-10 animate-fade-up max-w-2xl px-6">
                <h1 class="text-5xl font-black leading-[1.2] tracking-tight text-white uppercase drop-shadow-2xl">
                    EMPIEZA TU <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-300 to-sky-300">EXPERIENCIA!</span>
                </h1>
            </div>
        </div>

        <!-- Right Side: Login Form (Glassmorphism on all devices) -->
        <div class="flex-1 min-h-[100dvh] flex items-center justify-center relative bg-white/40 backdrop-blur-3xl border-l border-cyan-100 shadow-2xl md:p-10 lg:p-12">
            
            <div class="w-full h-full flex flex-col items-center justify-start relative">
                
                <!-- Spacer to push content down on desktop -->
                <div class="hidden md:block h-[30vh]"></div>
                
                <!-- Visual Header (Mobile Only - Full Width Carousel) -->
                <div id="carousel-mobile" class="md:hidden w-full h-[33vh] relative overflow-hidden mb-0">
                    @foreach($carruselUrls as $index => $url)
                    <div class="carousel-slide absolute inset-0 bg-cover bg-center transition-opacity duration-[2000ms] ease-in-out {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}"
                         style="background-image: url('{{ $url }}')">
                    </div>
                    @endforeach
                    @if(count($carruselUrls) === 0)
                        <div class="carousel-slide absolute inset-0 bg-cover bg-center opacity-100" style="background-image: url('{{ $bgUrl }}')"></div>
                    @endif
                    <!-- Deep Gradient to Merge with Glass Background -->
                    <div class="absolute inset-0 bg-gradient-to-t from-white/40 via-white/10 to-transparent backdrop-blur-[2px] z-10"></div>
                </div>

                <!-- Form Content Container (Padded) -->
                <div class="w-full max-w-[420px] p-8 md:p-0 animate-fade-up text-center" style="animation-delay: 0.1s">

                <div class="mb-8 text-center">
                    <h2 class="text-4xl md:text-5xl font-black text-slate-900 mb-3 tracking-tighter uppercase">INICIAR SESIÓN</h2>
                    <p class="text-cyan-600/60 font-semibold text-xs md:text-sm">Ingresa con tus credenciales de acceso</p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email -->
                    <div class="space-y-2 text-left">
                        <label for="email" class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Correo Electrónico</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-slate-500 group-focus-within:text-cyan-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="tucorreo@ejemplo.com"
                                class="form-input-dark block w-full pl-12 pr-4 py-4 rounded-2xl text-sm font-medium focus:outline-none transition-all">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-500 text-xs font-bold" />
                    </div>

                    <!-- Password -->
                    <div class="space-y-2 text-left">
                        <label for="password" class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Contraseña</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-slate-500 group-focus-within:text-cyan-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                            <input id="password" type="password" name="password" required placeholder="********"
                                class="form-input-dark block w-full pl-12 pr-4 py-4 rounded-2xl text-sm font-medium focus:outline-none transition-all">
                        </div>
                        <div class="flex justify-end">
                            @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[10px] uppercase font-black text-cyan-600 hover:text-cyan-500 transition-colors">¿Olvidaste tu contraseña?</a>
                            @endif
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-500 text-xs font-bold" />
                    </div>

                    <!-- Botón Sign In -->
                    <div class="pt-4">
                        <button type="submit" class="btn-gradient w-full py-4 rounded-2xl text-white font-black text-sm uppercase tracking-widest shadow-xl">
                            Ingresar
                        </button>
                    </div>

                    <!-- Division Social -->
                    <div class="relative py-4">
                        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-cyan-100"></div></div>
                        <div class="relative flex justify-center"><span class="px-4 bg-white md:bg-transparent text-[10px] font-black text-cyan-600/40 uppercase tracking-widest">Visítanos</span></div>
                    </div>

                    <!-- Social Media Links (Small & Colored) -->
                    <div class="flex justify-center gap-4 mb-2">
                        <!-- Facebook -->
                        <a href="{{ $facebookUrl ?: '#' }}" target="_blank" class="w-10 h-10 bg-[#1877F2] text-white rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20 hover:scale-110 transition-all duration-300 {{ !$facebookUrl ? 'opacity-50 grayscale pointer-events-none' : '' }}">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <!-- Instagram -->
                        <a href="{{ $instagramUrl ?: '#' }}" target="_blank" class="w-10 h-10 bg-gradient-to-tr from-[#f9ce34] via-[#ee2a7b] to-[#6228d7] text-white rounded-xl flex items-center justify-center shadow-lg shadow-rose-500/20 hover:scale-110 transition-all duration-300 {{ !$instagramUrl ? 'opacity-50 grayscale pointer-events-none' : '' }}">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.441 1.441 1.441c.795 0 1.439-.645 1.439-1.441s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <!-- TikTok -->
                        <a href="{{ $tiktokUrl ?: '#' }}" target="_blank" class="w-10 h-10 bg-black text-white rounded-xl flex items-center justify-center shadow-lg shadow-slate-900/10 hover:scale-110 transition-all duration-300 {{ !$tiktokUrl ? 'opacity-50 grayscale pointer-events-none' : '' }}">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.17-2.86-.6-4.12-1.31a6.34 6.34 0 0 1-2.48-2.31c-.07 3.32-.03 6.64-.04 9.96a6.5 6.5 0 0 1-1.2 3.86c-1.12 1.53-2.83 2.64-4.66 2.91-1.65.26-3.38-.05-4.83-.91a6.38 6.38 0 0 1-3.21-5.13c-.15-1.92.54-3.87 1.9-5.15 1.34-1.32 3.25-1.92 5.08-1.58.01 1.5.01 3 .01 4.51a3.02 3.02 0 0 0-2.06.6c-.73.57-1.07 1.53-.9 2.45.16.8.84 1.47 1.64 1.64.91.2 1.9-.11 2.48-.83.6-.74.79-1.74.52-2.66-.02-5.49-.01-10.99-.02-16.48z"/></svg>
                        </a>
                        <!-- WhatsApp -->
                        <a href="{{ $whatsappNum ? 'https://wa.me/' . $whatsappNum : '#' }}" target="_blank" class="w-10 h-10 bg-[#25D366] text-white rounded-xl flex items-center justify-center shadow-lg shadow-emerald-500/20 hover:scale-110 transition-all duration-300 {{ !$whatsappNum ? 'opacity-50 grayscale pointer-events-none' : '' }}">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </a>
                    </div>

                    <!-- Footer Text -->
                    <div class="text-center pt-2 mb-2">
                        <p class="text-[9px] text-slate-400 uppercase tracking-wider leading-relaxed">
                            Al registrarte, aceptas nuestros <br>
                            <a href="#" class="text-cyan-600 font-black hover:underline">Términos y Condiciones</a>
                        </p>
                    </div>
                </form>

                <!-- Branding Subtle watermark - Flow Integrated -->
                <div class="mt-4 mb-4 text-[9px] font-black text-slate-400/40 uppercase tracking-[0.2em] pointer-events-none whitespace-nowrap text-center">
                    &copy; {{ date('Y') }} GRUPO AOSC
                </div>

            </div>
        </div>
    </div>

    <!-- Carousel Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Manejador para los carruseles de PC y Móvil
            const carousels = document.querySelectorAll('#login-carousel, #carousel-mobile');
            
            carousels.forEach(carousel => {
                const slides = carousel.querySelectorAll('.carousel-slide');
                if (slides.length <= 1) return;

                let current = 0;
                const total = slides.length;
                const intervalTime = 6000;

                setInterval(() => {
                    slides[current].classList.replace('opacity-100', 'opacity-0');
                    current = (current + 1) % total;
                    slides[current].classList.replace('opacity-0', 'opacity-100');
                }, intervalTime);
            });
        });
    </script>

</body>
</html>