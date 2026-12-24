<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <nav class="flex mb-1" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-2">
                        <li class="inline-flex items-center">
                            <span class="text-[10px] font-bold text-primary uppercase tracking-[0.2em]">Configuración</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-3 h-3 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em]">Backups</span>
                        </li>
                    </ol>
                </nav>
                <h2 class="font-black text-3xl text-gray-800 dark:text-white leading-tight tracking-tight">
                    Gestión de <span class="text-primary">Backups</span>
                </h2>
            </div>
            <div class="flex items-center gap-3">
                <form action="{{ route('backups.create') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center justify-center gap-2 px-6 py-3 bg-emerald-500 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-emerald-200 hover:-translate-y-0.5 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                        Generar Backup Ahora
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6 pb-12">
        
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-600 px-6 py-4 rounded-3xl flex items-center gap-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span class="text-sm font-bold">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-600 px-6 py-4 rounded-3xl flex items-center gap-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                <span class="text-sm font-bold">{{ session('error') }}</span>
            </div>
        @endif

        <div class="bg-white dark:bg-gray-800 rounded-[2.5rem] p-8 border border-gray-100 dark:border-gray-700 shadow-sm">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-xl font-black text-gray-800 dark:text-white tracking-tight">Historial de Backups</h3>
                    <p class="text-sm text-gray-400 font-medium">Archivos almacenados localmente</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-100 dark:border-gray-700">
                            <th class="pb-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Archivo</th>
                            <th class="pb-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Tamaño</th>
                            <th class="pb-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Fecha de Creación</th>
                            <th class="pb-4 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                        @forelse($backups as $backup)
                            <tr class="group hover:bg-gray-50/50 dark:hover:bg-gray-900/30 transition-colors">
                                <td class="py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 text-emerald-500 flex items-center justify-center">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                                        </div>
                                        <span class="text-sm font-bold text-gray-700 dark:text-gray-200 uppercase">{{ $backup['file_name'] }}</span>
                                    </div>
                                </td>
                                <td class="py-5">
                                    <span class="text-xs font-black text-gray-400 uppercase">{{ $backup['file_size'] }}</span>
                                </td>
                                <td class="py-5">
                                    <span class="text-xs font-black text-gray-400 uppercase">{{ $backup['last_modified'] }}</span>
                                </td>
                                <td class="py-5 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('backups.download', $backup['file_name']) }}" class="p-2.5 bg-primary/10 text-primary rounded-xl hover:bg-primary hover:text-white transition-all shadow-sm" title="Descargar al explorador">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        </a>
                                        <form action="{{ route('backups.delete', $backup['file_name']) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este backup?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2.5 bg-rose-50 text-rose-500 rounded-xl hover:bg-rose-500 hover:text-white transition-all shadow-sm">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 text-center">
                                    <div class="flex flex-col items-center gap-4">
                                        <div class="w-16 h-16 rounded-full bg-gray-50 flex items-center justify-center text-gray-300">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-black text-gray-400 uppercase tracking-widest">No hay backups generados todavía</p>
                                            <p class="text-[10px] text-gray-300 font-bold mt-1 uppercase">Haz clic en el botón superior para crear el primero</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Alerta Informativa sobre Google Drive --}}
        <div class="bg-blue-50/50 dark:bg-blue-900/10 rounded-3xl p-6 border border-blue-100 dark:border-blue-900/50 flex items-start gap-4">
            <div class="w-12 h-12 bg-blue-100 text-blue-500 rounded-2xl flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <h4 class="text-sm font-black text-blue-800 dark:text-blue-300 uppercase tracking-tight mb-1">Backup en la Nube</h4>
                <p class="text-xs text-blue-600/80 dark:text-blue-400 font-medium leading-relaxed">
                    Si configuras las credenciales de Google Drive en el archivo <code class="font-black">.env</code>, el sistema enviará automáticamente una copia a tu nube cada vez que se genere un backup. Esto garantiza que tus datos estén seguros incluso si el servidor local falla.
                </p>
            </div>
        </div>

    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
    </style>
</x-app-layout>
