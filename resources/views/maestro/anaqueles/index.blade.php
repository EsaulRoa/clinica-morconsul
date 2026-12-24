<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gestión de Anaqueles / Estantes') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('anaqueles.print-tags') }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-slate-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-slate-700 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2-2v4" /></svg>
                    Imprimir Etiquetas
                </a>
                <a href="{{ route('anaqueles.create') }}" class="inline-flex items-center px-4 py-2 bg-primary border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-dark transition">
                    + Nuevo Anaquel
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12" x-data="{ 
        showModal: false, 
        selectedShelf: '', 
        selectedShelfId: '',
        articles: [], 
        loading: false,
        async loadArticles(shelfId, shelfName) {
            this.showModal = true;
            this.selectedShelf = shelfName;
            this.selectedShelfId = shelfId;
            this.loading = true;
            this.articles = [];
            try {
                const response = await fetch(`/api/anaqueles/${shelfId}/articulos`);
                const data = await response.json();
                this.articles = data;
            } catch (error) {
                console.error('Error cargando artículos:', error);
            } finally {
                this.loading = false;
            }
        }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-400 text-emerald-700 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-400 text-red-700 shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                                <tr>
                                    <th class="px-6 py-4">Nombre / Ubicación</th>
                                    <th class="px-6 py-4">Sucursal</th>
                                    <th class="px-6 py-4 text-center">QR Token</th>
                                    <th class="px-6 py-4 text-center">Artículos</th>
                                    <th class="px-6 py-4 text-center">Estado</th>
                                    <th class="px-6 py-4 text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($anaqueles as $anaquel)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-gray-900">{{ $anaquel->nombre }}</div>
                                            <div class="text-xs text-gray-400">{{ $anaquel->descripcion }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-gray-600">
                                            {{ $anaquel->sucursal->nombre ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-2 py-1 bg-slate-100 text-slate-600 rounded text-[10px] font-mono border">
                                                {{ $anaquel->qr_token }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <button @click="loadArticles('{{ $anaquel->id }}', '{{ $anaquel->nombre }}')" 
                                                class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all border border-blue-100">
                                                {{ $anaquel->articulos_count }} PRODUCTOS
                                            </button>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if($anaquel->activo)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                                    Activo
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    Inactivo
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end space-x-2">
                                                <a href="{{ route('anaqueles.print-tag', $anaquel) }}" target="_blank" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition" title="Imprimir QR">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                                    </svg>
                                                </a>
                                                <a href="{{ route('anaqueles.edit', $anaquel) }}" class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition" title="Editar">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </a>
                                                <form action="{{ route('anaqueles.destroy', $anaquel) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este anaquel?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition" title="Eliminar">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                            No se han registrado anaqueles todavía.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-6">
                        {{ $anaqueles->links() }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick View Modal -->
        <div x-show="showModal" 
             class="fixed inset-0 z-50 overflow-y-auto" 
             x-cloak>
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showModal" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0" 
                     x-transition:enter-end="opacity-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100" 
                     x-transition:leave-end="opacity-0" 
                     class="fixed inset-0 transition-opacity" 
                     aria-hidden="true">
                    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
                </div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div x-show="showModal" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full"
                     @click.away="showModal = false">
                    
                    <div class="bg-white px-8 pt-8 pb-6">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight" x-text="'Contenido: ' + selectedShelf"></h3>
                                <p class="text-xs font-bold text-slate-400 mt-1 uppercase tracking-widest">Lista de artículos y ajuste rápido de stock</p>
                            </div>
                            <button @click="showModal = false" class="text-slate-400 hover:text-slate-600 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>

                        <div class="mt-8">
                            <template x-if="loading">
                                <div class="py-12 text-center">
                                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-blue-500 border-t-transparent mb-4"></div>
                                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">Cargando inventario...</p>
                                </div>
                            </template>

                            <template x-if="!loading && articles.length > 0">
                                <div class="overflow-hidden border border-slate-100 rounded-2xl">
                                    <table class="min-w-full divide-y divide-slate-100">
                                        <thead class="bg-slate-50">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-[10px] font-black text-slate-500 uppercase tracking-widest">Artículo</th>
                                                <th class="px-6 py-3 text-left text-[10px] font-black text-slate-500 uppercase tracking-widest">Categoría</th>
                                                <th class="px-6 py-3 text-right text-[10px] font-black text-slate-500 uppercase tracking-widest">Stock</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-slate-50">
                                            <template x-for="art in articles" :key="art.id">
                                                <tr class="hover:bg-blue-50/30 transition">
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <div class="text-sm font-bold text-slate-700" x-text="art.nombre"></div>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-500 uppercase" x-text="art.categoria"></span>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                                        <span class="text-sm font-black" :class="art.stock <= 0 ? 'text-red-500' : 'text-blue-600'" x-text="art.stock + ' ' + art.unidad"></span>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </template>

                            <template x-if="!loading && articles.length === 0">
                                <div class="py-12 text-center bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
                                    <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 00-2 2H6a2 2 0 00-2 2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">Este anaquel está vacío</p>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="bg-slate-50 px-8 py-4 flex justify-end">
                        <button @click="showModal = false" class="px-6 py-2 bg-slate-800 text-white rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-slate-700 transition">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
