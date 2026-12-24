<div id="catalog-section" class="catalog-section active">
    <!-- Buscador Fijo Superior -->
    <div class="p-4 bg-primary-dark border-b border-primary">
        <div class="flex flex-col sm:flex-row gap-2 mb-3">
            <div class="relative flex-grow">
                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-primary-light">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text" id="productSearch" placeholder="BUSCAR PRODUCTO..." class="block w-full pl-12 pr-4 py-3 bg-white border-primary rounded-xl focus:ring-2 focus:ring-primary text-sm font-bold uppercase tracking-widest transition-all">
            </div>
            <button type="button" onclick="filterCategory('all', this)" class="category-btn px-6 bg-primary border border-primary text-white text-[12px] font-black uppercase rounded-xl shadow-md active-cat hover:bg-primary-dark transition-colors">TODO</button>
            <x-qr-scanner class="!bg-slate-800 !shadow-none !py-3" />
        </div>
        
        <!-- Barra de Categorías Dinámica -->
        <div id="categoryContainer" class="flex gap-3 overflow-x-auto pb-2 custom-scrollbar-thin">
            @foreach($categorias as $cat)
                <button type="button" onclick="filterCategory('{{ $cat->id }}', this)" class="category-btn px-6 py-2.5 bg-white text-gray-600 text-[12px] font-black uppercase rounded-xl shadow-md whitespace-nowrap hover:bg-primary-light hover:text-primary-dark transition-colors border border-gray-200">{{ $cat->nombre }}</button>
            @endforeach
        </div>
    </div>

    <!-- Grid con su propio scroll -->
    <div class="catalog-scroll custom-scrollbar">
        <div class="pos-grid" id="productGrid">
            @foreach($articulos as $art)
                @php
                    $stock = $art->stocks->sum('stock_actual') ?? 0;
                    $isService = $art->tipo == 'SERVICIO';
                    $outOfStock = !$isService && $stock <= 0;
                    $catName = $art->categoria->nombre ?? 'S/C';
                @endphp
                <div class="product-card group {{ $outOfStock ? 'out-of-stock' : '' }}" 
                     data-id="{{ $art->id }}" 
                     data-nombre="{{ $art->nombre }}" 
                     data-precio="{{ $art->precio_venta }}" 
                     data-category="{{ $art->categoria_id }}"
                     data-category-name="{{ $catName }}"
                     data-stock="{{ $stock }}"
                     data-tipo="{{ $art->tipo }}"
                     data-ubicacion="{{ $art->anaquel->nombre ?? 'S/U' }}"
                     onclick="{{ $outOfStock ? '' : 'addToCart(this)' }}">
                    
                    <span class="category-badge">{{ $catName }}</span>
                    
                    <div class="flex-grow flex flex-col items-center justify-center p-4">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-3 transition-transform group-hover:rotate-12 bg-primary-light/50 text-primary">
                            @if($isService)
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            @else
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 01-.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                </svg>
                            @endif
                        </div>
                        
                        <div class="product-name">
                            {{ $art->nombre }}
                        </div>
                        
                        <div class="mt-4 flex items-center justify-between w-full">
                            <div class="flex flex-col">
                                <span class="text-[8px] font-bold text-slate-400 uppercase tracking-tighter">Disponible</span>
                                <span class="text-[10px] font-black {{ $stock > 5 || $isService ? 'text-primary' : 'text-rose-600' }}">
                                    {{ $isService ? 'ILIMITADO' : number_format($stock, 0) . ' UDS' }}
                                </span>
                            </div>
                            <div class="price-bubble shadow-indigo-100">
                                S/ {{ number_format($art->precio_venta, 2) }}
                            </div>
                        </div>

                        <!-- Ubicación -->
                        <div class="mt-2 w-full pt-2 border-t border-slate-50">
                            <span class="text-[9px] font-black text-slate-400 uppercase flex items-center justify-center gap-1.5 tracking-tighter">
                                <svg class="w-2.5 h-2.5 text-primary/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ $art->anaquel->nombre ?? 'SIN UBICACIÓN' }}
                            </span>
                        </div>
                    </div>

                    <!-- Barra de Stock -->
                    <div class="stock-bar {{ $isService ? 'bg-blue-400' : ($outOfStock ? 'bg-red-500' : 'bg-green-500') }}"></div>
                </div>
            @endforeach
        </div>
    </div>
</div>
