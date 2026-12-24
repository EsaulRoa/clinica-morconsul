<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php
            $nombreEmpresa = App\Models\Configuracion::get('empresa_nombre', config('app.name', 'Laravel'));
            $faviconUrl = App\Models\Configuracion::get('favicon_url');
            $loginImageUrl = App\Models\Configuracion::get('login_imagen_url');
        @endphp

        <title>{{ $nombreEmpresa }}</title>

        @if($faviconUrl)
            <link rel="icon" type="image/x-icon" href="{{ $faviconUrl }}">
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Outfit', sans-serif; }
        </style>
    </head>
    <body class="antialiased selection:bg-primary/20">
        <div class="min-h-screen flex flex-col sm:flex-row bg-[#F8FAFC]">
            <!-- Left Side: Visual/Branding -->
            <div class="hidden sm:flex sm:w-1/2 bg-primary items-center justify-center p-12 relative overflow-hidden">
                @if($loginImageUrl)
                    <img src="{{ $loginImageUrl }}" alt="Login Image" class="absolute inset-0 w-full h-full object-cover">
                    <!-- Modern Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-br from-primary/90 via-primary/70 to-transparent"></div>
                @else
                    <div class="absolute inset-0 bg-primary"></div>
                @endif
                
                <div class="z-10 text-center animate-fade-up">
                    <!-- Clinic Logo -->
                    <div class="mb-8 relative inline-block">
                        <div class="absolute -inset-4 bg-white/20 blur-2xl rounded-full"></div>
                        @if(App\Models\Configuracion::get('logo_url'))
                            <img src="{{ App\Models\Configuracion::get('logo_url') }}" alt="Logo" class="relative mx-auto h-24 w-auto object-contain">
                        @else
                            <svg class="relative mx-auto h-24 w-auto text-white drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0zM12 18a6 6 0 00.374-12c-.215-.013-.432-.013-.647 0A6 6 0 006 12m18 0a6 6 0 00-6-6M12 12h.01M12 20h.01"></path>
                            </svg>
                        @endif
                    </div>
                    <h2 class="text-5xl font-bold text-white mb-6 drop-shadow-md tracking-tight">{{ $nombreEmpresa }}</h2>
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20">
                        <p class="text-white text-lg font-medium tracking-wide">Gestión Médica Integral y Profesional</p>
                    </div>
                </div>

                <!-- Animated Decorative elements -->
                <div class="absolute top-0 right-0 w-80 h-80 bg-white opacity-10 rounded-full -mr-40 -mt-40 blur-3xl animate-pulse"></div>
                <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-blue-400 opacity-20 rounded-full -ml-40 -mb-40 blur-3xl animate-pulse" style="animation-delay: 2s"></div>
            </div>

            <!-- Right Side: Login Form -->
            <div class="flex-1 flex justify-center items-center p-6 sm:p-12 relative">
                <!-- Subtle background pattern/blobs -->
                <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-primary/5 rounded-full blur-3xl"></div>
                <div class="absolute bottom-1/4 right-1/4 w-64 h-64 bg-blue-200/5 rounded-full blur-3xl"></div>

                <div class="w-full sm:max-w-md z-10 animate-fade-up" style="animation-delay: 0.2s">
                    <div class="glass-card p-10 rounded-3xl border border-white/40">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
