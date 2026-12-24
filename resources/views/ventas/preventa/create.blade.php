<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-2xl text-slate-800 leading-tight uppercase tracking-tighter">
                {{ __('Nueva Pre-Venta (Generar Ticket)') }}
            </h2>
            <div class="flex items-center gap-4">
                <a href="{{ route('preventas.index') }}" class="flex items-center gap-2 px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-slate-200 transition-all border border-slate-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Ver Historial
                </a>
                <span class="text-xs font-bold text-slate-400 bg-slate-100 px-3 py-1 rounded-full uppercase tracking-widest">Módulo Consultor</span>
            </div>
        </div>
    </x-slot>

    <div class="py-6" x-data="preVentaHandler()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex gap-6 h-[calc(100vh-180px)]">
            
            <!-- Panel Izquierdo: Buscador y Tabla -->
            <div class="flex-grow flex flex-col bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <!-- Buscador y Categorías -->
                <div class="p-6 bg-slate-50/50 border-b border-slate-100">
                    <div class="flex flex-col md:flex-row gap-4">
                        <div class="relative flex-grow">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </span>
                            <input type="text" x-model="search" placeholder="Buscar por nombre o código..." 
                                class="block w-full pl-12 pr-4 py-3 bg-white border-slate-200 rounded-2xl focus:ring-2 focus:ring-primary focus:border-primary text-sm font-bold transition-all shadow-sm">
                        </div>
                        <div class="flex gap-2 overflow-x-auto pb-1 custom-scrollbar-thin">
                            <button @click="categoryFilter = 'all'" :class="categoryFilter === 'all' ? 'bg-primary text-white' : 'bg-white text-slate-500'" 
                                class="px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-sm border border-slate-100 transition-all">Todo</button>
                            @foreach($categorias as $cat)
                                <button @click="categoryFilter = '{{ $cat->id }}'" :class="categoryFilter === '{{ $cat->id }}' ? 'bg-primary text-white' : 'bg-white text-slate-500'"
                                    class="px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-sm border border-slate-100 transition-all whitespace-nowrap">{{ $cat->nombre }}</button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Tabla de Resultados -->
                <div class="flex-grow overflow-y-auto custom-scrollbar">
                    <table class="w-full text-left border-collapse">
                        <thead class="sticky top-0 bg-white z-10">
                            <tr class="bg-slate-50/80">
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Código</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Artículo</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Ubicación</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Stock</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Precio</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <template x-for="art in filteredArticulos" :key="art.id">
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="px-6 py-4">
                                        <span class="text-xs font-bold text-slate-400 group-hover:text-primary transition-colors" x-text="art.codigo"></span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-black text-slate-800 uppercase leading-tight" x-text="art.nombre"></span>
                                            <span class="text-[9px] font-bold text-slate-400" x-text="art.categoria.nombre"></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-tighter">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span x-text="art.anaquel ? art.anaquel.nombre : 'S/U'"></span>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <span class="text-xs font-black" :class="art.current_stock <= 0 ? 'text-rose-500' : 'text-emerald-600'" x-text="art.current_stock + ' UDS'"></span>
                                    </td>
                                    <td class="px-6 py-4 text-right font-black text-slate-700 text-sm">
                                        S/ <span x-text="parseFloat(art.precio_venta).toFixed(2)"></span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <button @click="addItem(art)" :disabled="art.current_stock <= 0"
                                            :class="art.current_stock <= 0 ? 'opacity-30 cursor-not-allowed grayscale' : 'hover:scale-110 active:scale-95 bg-primary text-white shadow-lg shadow-blue-100'"
                                            class="w-10 h-10 rounded-2xl flex items-center justify-center transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Panel Derecho: Carrito/Ticket -->
            <div class="w-96 flex flex-col bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 bg-slate-800 text-white">
                    <h3 class="text-sm font-black uppercase tracking-widest flex items-center gap-3">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 11-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        Lista del Ticket
                    </h3>
                </div>
                
                <div class="flex-grow overflow-y-auto p-4 flex flex-col gap-3 custom-scrollbar">
                    <template x-if="cart.length === 0">
                        <div class="flex-grow flex flex-col items-center justify-center text-slate-300 opacity-50">
                            <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <p class="text-[10px] font-black uppercase tracking-widest">Selecciona productos</p>
                        </div>
                    </template>
                    
                    <template x-for="(item, index) in cart" :key="index">
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex flex-col gap-2 relative group animate-fade-in">
                            <button @click="removeItem(index)" class="absolute -top-2 -right-2 w-6 h-6 bg-rose-500 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-lg">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                            <div class="flex justify-between items-start">
                                <span class="text-[10px] font-black text-slate-800 uppercase leading-tight w-40" x-text="item.nombre"></span>
                                <span class="text-xs font-black text-slate-600">S/ <span x-text="(item.precio * item.cantidad).toFixed(2)"></span></span>
                            </div>
                            <div class="flex items-center justify-between mt-1">
                                <div class="flex items-center gap-2 bg-white rounded-lg border border-slate-200 p-1 shadow-sm">
                                    <button @click="updateQty(index, -1)" class="w-6 h-6 flex items-center justify-center text-slate-400 hover:text-primary transition-colors">-</button>
                                    <span class="w-8 text-center text-xs font-black text-slate-700" x-text="item.cantidad"></span>
                                    <button @click="updateQty(index, 1)" class="w-6 h-6 flex items-center justify-center text-slate-400 hover:text-primary transition-colors">+</button>
                                </div>
                                <span class="text-[8px] font-bold text-indigo-500 uppercase" x-text="item.ubicacion"></span>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="p-6 bg-slate-50 border-t border-slate-200">
                    <div class="flex justify-between items-end mb-4">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Estimado</span>
                        <span class="text-2xl font-black text-slate-800">S/ <span x-text="cartTotal.toFixed(2)"></span></span>
                    </div>
                    <button @click="generateTicket" :disabled="cart.length === 0 || loading"
                        class="w-full py-4 bg-primary text-white rounded-2xl font-black uppercase tracking-widest shadow-xl shadow-blue-100 hover:bg-primary-dark transition-all flex items-center justify-center gap-3 disabled:opacity-50 disabled:grayscale">
                        <span x-show="!loading">Generar Ticket QR</span>
                        <span x-show="loading">Procesando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .custom-scrollbar-thin::-webkit-scrollbar { height: 4px; }
        .custom-scrollbar-thin::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        
        @keyframes fade-in { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
        .animate-fade-in { animation: fade-in 0.2s ease-out forwards; }
    </style>

    <script>
        function preVentaHandler() {
            return {
                search: '',
                categoryFilter: 'all',
                loading: false,
                articulos: (@json($articulos) || []).map(a => ({
                    ...a,
                    current_stock: (a.stocks || []).reduce((acc, s) => acc + parseFloat(s.stock_actual || 0), 0)
                })),
                cart: [],
                
                get filteredArticulos() {
                    return this.articulos.filter(a => {
                        const matchSearch = a.nombre.toLowerCase().includes(this.search.toLowerCase()) || 
                                          a.codigo.toLowerCase().includes(this.search.toLowerCase());
                        const matchCategory = this.categoryFilter === 'all' || a.categoria_id == this.categoryFilter;
                        return matchSearch && matchCategory;
                    });
                },

                get cartTotal() {
                    return this.cart.reduce((acc, item) => acc + (item.precio * item.cantidad), 0);
                },

                addItem(art) {
                    const existing = this.cart.find(i => i.articulo_id === art.id);
                    if (existing) {
                        if (existing.cantidad < art.current_stock) {
                            existing.cantidad++;
                        }
                    } else {
                        this.cart.push({
                            articulo_id: art.id,
                            nombre: art.nombre,
                            precio: art.precio_venta,
                            cantidad: 1,
                            ubicacion: art.anaquel ? art.anaquel.nombre : 'S/U',
                            max_stock: art.current_stock
                        });
                    }
                },

                removeItem(index) {
                    this.cart.splice(index, 1);
                },

                updateQty(index, delta) {
                    const item = this.cart[index];
                    const newQty = item.cantidad + delta;
                    if (newQty > 0 && newQty <= item.max_stock) {
                        item.cantidad = newQty;
                    }
                },

                async generateTicket() {
                    this.loading = true;
                    try {
                        const response = await fetch("{{ route('preventas.store') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                items: this.cart.map(i => ({
                                    articulo_id: i.articulo_id,
                                    cantidad: i.cantidad
                                }))
                            })
                        });
                        
                        const result = await response.json();
                        if (result.success) {
                            window.open(result.redirect, '_blank');
                            this.cart = [];
                            Swal.fire({
                                icon: 'success',
                                title: 'Ticket Generado',
                                text: 'El ticket de pre-venta se ha generado y guardado correctamente.',
                                timer: 3000,
                                confirmButtonColor: '#0ea5e9'
                            });
                        }
                    } catch (error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'No se pudo generar la pre-venta. Por favor, intente de nuevo.',
                            confirmButtonColor: '#f43f5e'
                        });
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }
    </script>
</x-app-layout>
