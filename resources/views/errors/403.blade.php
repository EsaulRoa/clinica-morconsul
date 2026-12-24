<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acceso Denegado - Clínica Morconsul</title>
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
        <!-- Icono de Seguridad -->
        <div class="mb-8 flex justify-center">
            <div class="relative">
                <div class="absolute inset-0 bg-rose-100 blur-3xl rounded-full"></div>
                <svg class="relative w-48 h-48 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 15v2m0 0v2m0-2h2m-2 0H10m11 3a9 9 0 11-18 0 9 9 0 0118 0zM10 9a2 2 0 114 0 2 2 0 01-4 0z" />
                </svg>
            </div>
        </div>

        <h1 class="text-9xl font-black text-primary opacity-20 mb-4">403</h1>
        <h2 class="text-3xl font-extrabold text-slate-800 mb-4 uppercase tracking-tighter">Acceso Restringido</h2>
        <p class="text-slate-500 mb-8 font-medium">No tienes los permisos necesarios para acceder a esta área. Si crees que esto es un error, contacta con el administrador del sistema.</p>
        
        <div class="flex flex-col gap-3">
            <a href="/dashboard" class="inline-flex items-center justify-center px-8 py-4 bg-primary text-white rounded-2xl font-black shadow-xl shadow-cyan-200 hover-primary transform hover:-translate-y-1 transition-all uppercase text-sm tracking-widest">
                Regresar a mi Panel
            </a>
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.2em] mt-4">Clínica Morconsul - Seguridad del Sistema</p>
        </div>
    </div>
</body>
</html>
