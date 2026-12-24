<!-- MODAL CLIENTE RÁPIDO -->
<div id="quickClientModal" class="hidden fixed inset-0 z-[1000] bg-slate-900/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-[2rem] overflow-hidden shadow-2xl">
        <div class="bg-primary p-6 text-white flex justify-between items-center">
            <h3 class="font-black uppercase tracking-tighter">Nuevo Cliente Rápido</h3>
            <button type="button" onclick="closeQuickClientModal()" class="text-white/70 hover:text-white">&times;</button>
        </div>
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Tipo</label>
                    <select id="q_documento_tipo" class="w-full border-gray-200 rounded-xl text-xs font-bold uppercase h-11">
                        <option value="DNI">DNI</option>
                        <option value="RUC">RUC</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Número</label>
                    <div class="flex gap-2">
                        <input type="text" id="q_documento_numero" class="w-full border-gray-200 rounded-xl text-xs font-bold h-11" placeholder="00000000">
                        <button type="button" id="btn-q-consultar" class="bg-blue-600 text-white px-3 rounded-xl hover:bg-blue-700 transition-colors">
                            <svg id="q-icon-search" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <svg id="q-icon-loading" class="hidden animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
            <div id="q_div_razon_social" class="hidden">
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Razón Social</label>
                <input type="text" id="q_razon_social" class="w-full border-gray-200 rounded-xl text-xs font-bold h-11 uppercase" placeholder="RAZÓN SOCIAL">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Nombres</label>
                    <input type="text" id="q_nombres" class="w-full border-gray-200 rounded-xl text-xs font-bold h-11 uppercase" placeholder="NOMBRES">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Apellidos</label>
                    <input type="text" id="q_apellidos" class="w-full border-gray-200 rounded-xl text-xs font-bold h-11 uppercase" placeholder="APELLIDOS">
                </div>
            </div>
            <button type="button" id="btnGuardarClienteRapido" class="w-full bg-green-600 hover:bg-green-700 text-white font-black py-4 rounded-xl shadow-lg transition-all uppercase tracking-widest text-xs mt-4">
                Guardar y Seleccionar
            </button>
        </div>
    </div>
</div>

<!-- Modal QR Administrador -->
<div id="qrAdminModal">
    <div class="qr-card">
        <div class="qr-header">
            <div class="flex items-center justify-center gap-3 mb-2">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center p-1">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/d/d4/Yape-logo.png" alt="Yape" class="object-contain">
                </div>
            </div>
            <h3 class="text-xl font-black uppercase tracking-tighter">Cobro con Billetera Digital</h3>
            <p class="text-[10px] opacity-80 font-bold uppercase tracking-widest">Escanee para pagar</p>
        </div>
        <div class="qr-body">
            <div class="qr-image-wrapper">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=clinica-morconsul-pos" class="qr-image-admin" id="qrImageDisplay" alt="QR de Pago">
            </div>
            <div class="space-y-4">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Ingrese número de operación</p>
                <input type="text" id="referencia_pago_modal" class="ref-input-pos" placeholder="000000" maxlength="15">
                <button type="button" onclick="confirmPaymentQr()" class="w-full bg-primary hover:bg-primary-dark text-white font-black py-4 rounded-2xl shadow-lg transition-all uppercase tracking-widest text-xs flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    Confirmar Recepción
                </button>
                <button type="button" onclick="closeQrModal()" class="text-gray-400 text-[10px] font-black uppercase tracking-widest hover:text-gray-600 transition-colors">Cancelar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Éxito -->
<div id="successModal">
    <div class="modal-content">
        <div class="success-icon">
            <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h2 class="text-3xl font-black text-gray-800 uppercase tracking-tighter mb-2">¡Venta Exitosa!</h2>
        <div class="vuelto-container">
            <span class="text-xs font-black text-gray-400 uppercase tracking-widest block">Vuelto a entregar</span>
            <span class="vuelto-amount" id="modalVuelto">S/ 0.00</span>
        </div>
        <div class="flex flex-col gap-3">
            <a href="#" id="btnImprimir" target="_blank" class="w-full bg-primary hover:bg-primary-dark text-white font-black py-4 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2 uppercase tracking-widest text-sm">
                Imprimir Comprobante
            </a>
            <button type="button" onclick="resetPOS()" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-black py-4 rounded-xl transition-all uppercase tracking-widest text-xs">Nueva Venta</button>
        </div>
    </div>
</div>

<!-- MODAL BUSCADOR DE TICKETS DE CITA (NUEVO) -->
<div id="ticketCitaModal" class="hidden fixed inset-0 z-[1200] bg-slate-900/90 backdrop-blur-md flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-[2.5rem] overflow-hidden shadow-2xl">
        <div class="bg-gradient-to-br from-blue-600 to-indigo-700 p-8 text-center text-white relative">
             <button type="button" onclick="closeTicketModal()" class="absolute top-4 right-4 text-white/50 hover:text-white">&times;</button>
            <h3 class="text-2xl font-black uppercase tracking-tight">Cargar Cita</h3>
            <p class="text-xs text-blue-100 font-bold uppercase tracking-widest opacity-80">Ingrese el código del ticket</p>
        </div>
        <div class="p-8">
            <input type="text" id="inputTicketCodigo" class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl py-4 px-6 text-center text-2xl font-black text-slate-800 uppercase" placeholder="TK-0000">
            <button type="button" onclick="buscarTicketCita()" id="btnBuscarTicket" class="w-full mt-6 bg-blue-600 hover:bg-blue-700 text-white font-black py-5 rounded-2xl shadow-xl transition-all uppercase tracking-widest text-sm flex items-center justify-center gap-3">
                <span id="textBuscarTicket">Cargar al Carrito</span>
            </button>
        </div>
    </div>
</div>
