@extends('landing.layouts.app')

@section('content')
<div class="relative pt-32 pb-20 min-h-screen overflow-hidden bg-white">
    <!-- Fondo Mesh Gradient (Mismo que la Landing) -->
    <div class="absolute inset-0 z-0 pointer-events-none">
        <div class="absolute top-[-10%] right-[-10%] w-[70%] h-[70%] rounded-full bg-cyan-400/30 blur-[120px]"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[60%] h-[60%] rounded-full bg-blue-400/30 blur-[100px]"></div>
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[40%] h-[40%] rounded-full bg-indigo-200/20 blur-[100px]"></div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="bg-white/80 backdrop-blur-2xl rounded-[2.5rem] shadow-[0_32px_64px_-16px_rgba(0,0,0,0.1)] overflow-hidden reveal border border-white/50">
            <!-- Header de la página con degradado moderno -->
            <div class="bg-gradient-to-br from-cyan-600 via-cyan-700 to-blue-800 py-16 px-8 md:px-16 relative overflow-hidden">
                <!-- Decoración sutil en el header -->
                <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/2 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                
                <h1 class="text-4xl md:text-5xl font-black text-white leading-[1.1] tracking-tight">
                    {{ $pagina->titulo }}
                </h1>
                <div class="mt-6 flex items-center gap-4 text-cyan-50/80 text-sm font-medium">
                    <span class="flex items-center gap-2 bg-white/10 px-4 py-2 rounded-full backdrop-blur-md">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Actualizado: {{ $pagina->updated_at->format('d/m/Y') }}
                    </span>
                </div>
            </div>

            <!-- Contenido -->
            <div class="p-8 md:p-16">
                <div class="cms-content text-gray-700 leading-relaxed text-lg">
                    {!! $pagina->contenido !!}
                </div>
                
                <div class="mt-16 pt-8 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-6">
                    <p class="text-sm text-gray-500 italic">
                        Esta es una página oficial de {{ $config['nombre'] }}.
                    </p>
                    <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-cyan-600 font-bold hover:text-cyan-700 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Volver al Inicio
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Estilos para el contenido del CMS para que se vea premium y coincida con el editor */
    .cms-content h1 { font-size: 2.5rem; font-weight: 800; color: #111827; margin-top: 2.5rem; margin-bottom: 1.5rem; line-height: 1.2; }
    .cms-content h2 { font-size: 2rem; font-weight: 700; color: #1f2937; margin-top: 2rem; margin-bottom: 1.25rem; line-height: 1.3; }
    .cms-content h3 { font-size: 1.5rem; font-weight: 700; color: #374151; margin-top: 1.5rem; margin-bottom: 1rem; line-height: 1.4; }
    .cms-content p { font-size: 1.125rem; line-height: 1.7; color: #4b5563; margin-bottom: 1.25rem; }
    
    /* Listas con mejor indentación */
    .cms-content ul { list-style-type: disc; margin-left: 1.5rem; margin-bottom: 1.5rem; }
    .cms-content ul li { margin-bottom: 0.5rem; padding-left: 0.5rem; }
    .cms-content ol { list-style-type: decimal; margin-left: 1.5rem; margin-bottom: 1.5rem; }
    .cms-content ol li { margin-bottom: 0.5rem; padding-left: 0.5rem; }
    
    .cms-content strong { font-weight: 700; color: #111827; }
    .cms-content a { color: #0891b2; text-decoration: underline; transition: color 0.2s; }
    .cms-content a:hover { color: #0e7490; }
    .cms-content blockquote { border-left: 4px solid #0891b2; padding-left: 1.5rem; font-style: italic; color: #4b5563; margin-bottom: 1.5rem; padding-top: 0.5rem; padding-bottom: 0.5rem; background-color: #f9fafb; border-radius: 0 0.5rem 0.5rem 0; }
    
    /* Soporte para Tablas de CKEditor */
    .cms-content table { @apply w-full mb-8 border-collapse overflow-hidden rounded-xl shadow-sm border border-gray-200; }
    .cms-content table th { @apply bg-gray-50 text-left p-4 font-bold text-gray-900 border border-gray-200; }
    .cms-content table td { @apply p-4 border border-gray-200; }
    
    /* Soporte para Imágenes y Figuras */
    .cms-content figure { @apply mb-8 flex flex-col items-center; }
    .cms-content figure img { @apply rounded-2xl shadow-lg max-w-full h-auto transition-transform duration-500 hover:scale-[1.02]; }
    .cms-content figure figcaption { @apply mt-3 text-sm text-gray-500 italic text-center bg-gray-100 py-1 px-4 rounded-full; }
    
    /* Alineación de texto */
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .text-left { text-align: left; }
    .text-justify { text-align: justify; }

    /* Estilo para imágenes redimensionadas inline */
    .cms-content .image { display: inline-block; margin: 1em; }
    .cms-content .image-style-side { float: right; margin-left: 1.5em; max-width: 50%; }
</style>
@endsection
