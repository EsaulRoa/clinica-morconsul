<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Error del Servidor - Clínica Morconsul</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=figtree:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Figtree', sans-serif; }
        .bg-medical { background-color: #ecfeff; }
        .text-primary { color: #06b6d4; }
        .bg-primary { background-color: #06b6d4; }
        .hover-primary:hover { background-color: #0891b2; }
    </style>
</head>
<body class="bg-medical min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full text-center">
        <!-- Icono de Mantenimiento/Error -->
        <div class="mb-8 flex justify-center">
            <div class="relative">
                <div class="absolute inset-0 bg-primary/20 blur-3xl rounded-full"></div>
                <svg class="relative w-48 h-48 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
        </div>

        <h1 class="text-9xl font-black text-primary opacity-20 mb-4">500</h1>
        <h2 class="text-3xl font-extrabold text-slate-800 mb-4 uppercase tracking-tighter">Fallo en el Servidor</h2>
        <p class="text-slate-500 mb-8 font-medium">Estamos experimentando problemas técnicos internos. Nuestro equipo de soporte ya ha sido notificado. Por favor, intenta de nuevo en unos minutos.</p>
        
        <div class="flex flex-col gap-3">
            <button onclick="window.location.reload()" class="inline-flex items-center justify-center px-8 py-4 bg-primary text-white rounded-2xl font-black shadow-xl shadow-cyan-200 hover-primary transform hover:-translate-y-1 transition-all uppercase text-sm tracking-widest">
                Reintentar Ahora
            </button>
            <a href="/" class="text-xs text-primary font-bold uppercase tracking-widest mt-4 hover:underline">
                Ir a la Página Principal
            </a>
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.2em] mt-6">Clínica Morconsul - Soporte IT</p>
        </div>
    </div>
</body>
</html>
