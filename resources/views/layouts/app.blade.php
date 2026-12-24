<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
    $nombreEmpresa = App\Models\Configuracion::get('empresa_nombre', config('app.name', 'Laravel'));
    $faviconUrl = App\Models\Configuracion::get('favicon_url');
    @endphp

    <title>{{ $nombreEmpresa }}</title>

    @if($faviconUrl)
    <link rel="icon" type="image/x-icon" href="{{ $faviconUrl }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Dynamic Color Palette Styles (Overrides Vite Fallbacks) -->
    @if(isset($themePalette) && !empty($themePalette))
    <style>
        :root {
            --primary-color: {{ $themePalette['primary'] ?? '#0ea5e9' }};
            --primary-dark: {{ $themePalette['primary-dark'] ?? '#0369a1' }};
            --primary-light: {{ $themePalette['primary-light'] ?? '#e0f2fe' }};
            --secondary-color: {{ $themePalette['secondary'] ?? '#64748b' }};
        }
    </style>
    @endif

    <!-- Dark Mode Initializer to prevent Flash of Unstyled Content -->
    <script>
        if (localStorage.getItem('darkMode') === 'true' || (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>

<body class="font-sans antialiased text-gray-900 bg-gray-50 dark:bg-[#020617] dark:text-gray-100 transition-colors duration-300" 
      x-data="{ sidebarOpen: window.innerWidth >= 1024, darkMode: localStorage.getItem('darkMode') === 'true' }"
      x-init="$watch('darkMode', val => { localStorage.setItem('darkMode', val); val ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark') })">
    <!-- Floating Toggle Button -->
    <button @click="sidebarOpen = !sidebarOpen" 
            class="fixed top-4 left-4 z-[60] p-2 bg-white dark:bg-slate-900/50 dark:backdrop-blur-md border border-gray-200 dark:border-slate-800 rounded-lg shadow-md text-gray-600 dark:text-gray-300 hover:text-primary dark:hover:text-primary transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-primary/20"
            :class="sidebarOpen && window.innerWidth >= 1024 ? 'lg:translate-x-0' : ''">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            <path x-show="sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10M4 18h16" />
        </svg>
    </button>

    <div class="min-h-screen flex overflow-hidden">
        <!-- Sidebar Navigation -->
        @include('layouts.sidebar')

        <!-- Overlay para móviles -->
        <div x-show="sidebarOpen && window.innerWidth < 1024" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false" 
             class="fixed inset-0 z-40 bg-black/50 lg:hidden">
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 transition-all duration-300"
             :class="sidebarOpen ? 'lg:ml-64' : 'ml-0'">
            
            <!-- Top Header Bar -->
            <header class="bg-white dark:bg-slate-900/40 dark:backdrop-blur-xl border-b border-gray-200 dark:border-slate-800/60 shadow-sm sticky top-0 z-30 transition-colors duration-300">
                <div class="px-4 sm:px-6 lg:px-8 py-4">
                    <div class="flex items-center">
                        <!-- Header Content Slot Container -->
                        <div class="w-full transition-all duration-300"
                             :class="!sidebarOpen || window.innerWidth < 1024 ? 'pl-12' : 'pl-0'">
                            @isset($header)
                                {{ $header }}
                            @else
                                <div class="flex items-center justify-between">
                                    <h2 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-gray-100 truncate">
                                        {{ ucfirst(request()->segment(1) ?? 'Dashboard') }}
                                    </h2>
                                </div>
                            @endisset
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-4 sm:p-6 lg:p-8 overflow-y-auto">
                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>

</html>