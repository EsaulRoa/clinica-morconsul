<div id="billing-section" class="billing-section flex flex-col h-full bg-white border-l border-gray-200">
    <!-- Header Carrito -->
    <div class="bg-primary py-3 px-4 flex justify-between items-center text-white shrink-0">
        <div class="flex items-center font-bold text-xs uppercase tracking-wide gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            PRODUCTOS
        </div>
        <span class="bg-white text-primary px-2.5 py-0.5 rounded-full font-black text-[11px]" id="badgeCounter">0</span>
    </div>

    <!-- Cabecera Tabla -->
    <div class="grid grid-cols-12 gap-0 bg-[#ebebeb] px-4 py-2 text-[10px] font-bold text-gray-500 uppercase border-b border-gray-300 shrink-0">
        <div class="col-span-5">NOMBRE</div>
        <div class="col-span-2 text-center">CANT.</div>
        <div class="col-span-2 text-center">P. UNIT</div>
        <div class="col-span-3 text-right">TOTAL</div>
    </div>

    <!-- Lista de Carrito -->
    <div class="cart-items-scroll custom-scrollbar flex-grow bg-white relative" id="cartList" style="min-height: 150px;">
        <div id="emptyCart" class="absolute inset-0 flex flex-col items-center justify-center opacity-30">
            <svg class="w-16 h-16 mb-2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
            </svg>
            <p class="text-[11px] font-bold uppercase tracking-widest text-gray-500">SIN PRODUCTOS</p>
        </div>
    </div>

    <!-- Sección de Entradas / Accesos directos -->
    <div class="p-3 bg-white shrink-0 shadow-[0_-4px_10px_rgba(0,0,0,0.03)] z-10">
        
        <!-- Ocultos necesarios -->
        <input type="hidden" name="cita_id" id="cita_id_hidden" value="">
        <input type="hidden" name="preventa_token" id="preventa_token_hidden" value="">
        <input type="hidden" name="sucursal_id" value="{{ $sucursales->firstWhere('principal', true)->id ?? ($sucursales->first()->id ?? 1) }}">
        <input type="hidden" name="caja_id" value="{{ $cajas->first()->id ?? 1 }}">

        <!-- Dropdowns como en la imagen -->
        <div class="grid grid-cols-3 gap-2 mb-3">
            <select name="tipo_documento" id="tipo_documento" class="w-full border border-gray-300 rounded-lg flex items-center px-3 h-10 text-[10px] font-bold text-gray-700 bg-white focus:border-primary focus:ring-0 uppercase appearance-none" style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 24 24%22 stroke=%22currentColor%22%3E%3Cpath stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%222%22 d=%22M19 9l-7 7-7-7%22%3E%3C/path%3E%3C/svg%3E'); background-position: right 0.5rem center; background-size: 1.2em; background-repeat: no-repeat;" required>
                <option value="BOLETA">BOLETA</option>
                <option value="FACTURA">FACTURA</option>
                <option value="TICKET">TICKET</option>
            </select>
            <select name="forma_pago" class="w-full border border-gray-300 rounded-lg px-3 h-10 text-[10px] font-bold text-gray-700 bg-white focus:border-primary focus:ring-0 uppercase appearance-none" style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 24 24%22 stroke=%22currentColor%22%3E%3Cpath stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%222%22 d=%22M19 9l-7 7-7-7%22%3E%3C/path%3E%3C/svg%3E'); background-position: right 0.5rem center; background-size: 1.2em; background-repeat: no-repeat;">
                <option value="CONTADO">CONTADO</option>
                <option value="CREDITO">CRÉDITO</option>
            </select>
            <select name="metodo_pago" id="metodo_pago" class="w-full border border-gray-300 rounded-lg px-2 h-10 text-[10px] font-bold text-primary bg-white focus:border-primary focus:ring-0 uppercase appearance-none" style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 stroke=%22currentColor%22 viewBox=%220 0 24 24%22%3E%3Cpath stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%222%22 d=%22M19 9l-7 7-7-7%22%3E%3C/path%3E%3C/svg%3E'); background-position: right 0.5rem center; background-size: 1.2em; background-repeat: no-repeat;" required>
                <option value="EFECTIVO">💵 EFECTIVO</option>
                <option value="YAPE_PLIN">📱 YAPE/PLIN</option>
                <option value="TRANSFERENCIA">🏦 TRANSFERENCIA</option>
                <option value="TARJETA">💳 TARJETA</option>
            </select>
        </div>

        <div id="referencia_container" class="hidden mb-3">
            <input type="text" name="referencia_pago" id="referencia_pago" class="w-full border-gray-300 rounded-lg text-xs font-bold uppercase h-10 shadow-sm focus:border-primary focus:ring-0" placeholder="N° DE REFERENCIA / OPERACIÓN">
        </div>

        <!-- Buscador Cliente Fila de Botones -->
        <div class="flex gap-2">
            <div class="flex-grow">
                <input type="text" id="cliente_search" class="w-full border border-gray-300 rounded-lg text-[11px] font-bold uppercase h-10 px-3 shadow-sm focus:border-primary focus:ring-0 placeholder-gray-400" placeholder="BUSCAR CLIENTE..." autocomplete="off">
                <div id="cliente_results" class="absolute z-50 w-full bg-white mt-1 border border-gray-200 rounded-lg shadow-xl hidden max-h-40 overflow-y-auto"></div>
                <input type="hidden" name="cliente_id" id="cliente_id">
            </div>
            <!-- SE CAMBIÓ LA BÚSQUEDA DEL BOTON VERDE PARA QUE LLAME A LA FUNCION DE LA OTRA IA (openQuickClientModal) PARA NO ROMPER SU CÓDIGO -->
            <button type="button" onclick="openQuickClientModal()" class="bg-[#10b981] text-white w-10 h-10 rounded-lg hover:bg-green-600 transition-colors flex items-center justify-center font-black text-xl shadow-sm shrink-0">
                +
            </button>
            <button type="button" id="btnClearClient" class="bg-[#ef4444] text-white w-10 h-10 rounded-lg hover:bg-red-600 transition-colors flex items-center justify-center font-black text-xl shadow-sm shrink-0">
                ×
            </button>
        </div>

    </div>

    <!-- Área de Pagos Cyan Fuerte (Base) -->
    <div class="bg-primary p-3 text-white shrink-0 border-t border-white/10">
        
        <!-- Recibido vs Vuelto (Cajas Teal Oscuro Grandes) -->
        <div class="grid grid-cols-2 gap-3 mb-2">
            <div>
                <p class="text-[10px] font-black uppercase mb-1 tracking-wider text-white/80">PAGO RECIBIDO</p>
                <div class="bg-black/20 rounded-lg h-12 flex items-center justify-center px-2 border border-black/30 shadow-inner">
                    <input type="number" name="monto_recibido" id="montoRecibido" step="0.01" class="w-full bg-transparent border-none text-center text-[26px] leading-none font-black text-[#f36f6f] focus:ring-0 p-0" placeholder="0.00" value="">
                </div>
            </div>
            <div>
                <p class="text-[10px] font-black uppercase mb-1 tracking-wider text-white/80 text-right" id="vueltoLabel">VUELTO</p>
                <div class="bg-black/20 rounded-lg h-12 flex items-center justify-center px-4 border border-black/30 shadow-inner font-black text-[#2dd4bf] text-[26px] leading-none tracking-tighter w-full overflow-hidden whitespace-nowrap">
                    <span id="vueltoDisplay">S/ 0.00</span>
                </div>
            </div>
        </div>

        <!-- Lineas Subtotales Comprimidas -->
        <div class="flex justify-between items-center text-[9px] font-bold uppercase mb-1 opacity-90 tracking-widest text-white/80">
            <span>SUBTOTAL</span>
            <span class="text-xs font-black" id="subtotalDisplay">S/ 0.00</span>
        </div>
        <div class="flex justify-between items-center text-[9px] font-bold uppercase mb-2 opacity-90 tracking-widest text-white/80">
            <span>IGV (18%)</span>
            <span class="text-xs font-black" id="igvDisplay">S/ 0.00</span>
        </div>

        <!-- Total General Amarillo Fuerte Reducido -->
        <div class="flex justify-between items-center mb-3 pt-2" style="border-top: 1px solid rgba(255,255,255,0.15)">
            <span class="text-xs font-bold uppercase tracking-widest text-white">TOTAL A PAGAR</span>
            <span class="text-3xl leading-none font-black text-[#fbbf24] tracking-tighter" id="totalGeneral">S/ 0.00</span>
        </div>

        <!-- Boton Finalizar Comprimido -->
        <button type="submit" id="btnFinalizar" class="w-full bg-white/20 text-white font-black py-2.5 rounded-lg shadow-sm hover:bg-white/30 transition-all uppercase tracking-widest text-[10px] flex items-center justify-center gap-2 border border-white/20">
            <span id="btnText">FINALIZAR OPERACIÓN</span>
            <span id="btnLoading" class="hidden">Procesando...</span>
        </button>
    </div>
</div>
