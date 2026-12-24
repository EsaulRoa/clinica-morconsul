<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<script>
    window.isPOSPage = true; // Variable global para restringir el escáner
    // Lógica de Pestañas Móvil (Fiel al original)
    window.switchTab = function(tab) {
        const catalogTab = document.getElementById('catalog-section');
        const billingTab = document.getElementById('billing-section');
        const btnCatalog = document.getElementById('btn-tab-catalog');
        const btnBilling = document.getElementById('btn-tab-billing');
        if (tab === 'catalog') {
            catalogTab.classList.add('active');
            billingTab.classList.remove('active');
            btnCatalog.classList.add('active');
            btnBilling.classList.remove('active');
        } else {
            catalogTab.classList.remove('active');
            billingTab.classList.add('active');
            btnCatalog.classList.remove('active');
            btnBilling.classList.add('active');
        }
    };

    let itemIndex = 0;
    const cartList = document.getElementById('cartList');
    const emptyCart = document.getElementById('emptyCart');
    const badgeCounter = document.getElementById('badgeCounter');
    const badgeCounterMobile = document.getElementById('badgeCounterMobile');
    const totalDisplay = document.getElementById('totalGeneral');
    const montoRecibido = document.getElementById('montoRecibido');
    const vueltoDisplay = document.getElementById('vueltoDisplay');

    $(document).ready(function() {
        // --- BUSCADOR NATIVO DE CLIENTE ---
        const searchInput = document.getElementById('cliente_search');
        const resultsDiv = document.getElementById('cliente_results');
        const hiddenId = document.getElementById('cliente_id');
        const btnClear = document.getElementById('btnClearClient');
        let searchTimeout;
        window.isScanMode = false; // Flag para modo de escaneo

        if (searchInput && resultsDiv) {
            // Mostrar resultados o interceptar escaneo
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const query = this.value.trim();
                
                // --- MODO ESCANEO DE TICKET ---
                if (window.isScanMode) {
                    // Si llega a la longitud mínima o se escaneó un QR entero
                    if (query.toUpperCase().startsWith('TK-') && query.length >= 7) {
                        buscarTicketCita(query);
                    } else if (query.length === 32) {
                        buscarTicketCita(query);
                    }
                    return; // No hacer búsqueda normal en DB
                }
                
                // --- MODO NORMAL DE BÚSQUEDA ---
                if (query.length < 2) {
                    resultsDiv.classList.add('hidden');
                    return;
                }

                resultsDiv.classList.remove('hidden');
                resultsDiv.innerHTML = '<div class="p-3 text-[10px] text-gray-400 font-bold uppercase tracking-widest text-center">Buscando...</div>';

                searchTimeout = setTimeout(async () => {
                    try {
                        const response = await fetch("{{ route('ventas.search-clientes') }}?q=" + encodeURIComponent(query));
                        const data = await response.json();

                        if (data.length === 0) {
                            resultsDiv.innerHTML = '<div class="p-3 text-[10px] text-gray-500 font-bold uppercase tracking-widest text-center">No se encontraron clientes</div>';
                            return;
                        }

                        resultsDiv.innerHTML = '';
                        data.forEach(client => {
                            const item = document.createElement('div');
                            item.className = 'p-3 hover:bg-[#e0f7fa] border-b border-gray-100 cursor-pointer flex flex-col transition-colors';
                            item.innerHTML = `
                                <span class="text-[11px] font-black text-gray-800 uppercase">${client.nombres} ${client.apellidos}</span>
                                <span class="text-[9px] font-bold text-[#0aa4ba] uppercase tracking-widest">DNI: ${client.documento_numero}</span>
                            `;
                            item.onclick = function() {
                                searchInput.value = `${client.nombres} ${client.apellidos}`;
                                hiddenId.value = client.id;
                                resultsDiv.classList.add('hidden');
                            };
                            resultsDiv.appendChild(item);
                        });
                    } catch (error) {
                        resultsDiv.innerHTML = '<div class="p-3 text-[10px] text-red-500 font-bold uppercase text-center tracking-widest">Error de conexión</div>';
                    }
                }, 300);
            });

            // Ocultar al clickear afuera
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !resultsDiv.contains(e.target)) {
                    resultsDiv.classList.add('hidden');
                }
            });

            // Capturar la tecla ENTER para modo escaneo (si escriben solo el número y presionan Enter)
            searchInput.addEventListener('keydown', function(e) {
                if (window.isScanMode && e.key === 'Enter') {
                    e.preventDefault();
                    if (this.value.trim().length > 0) {
                        buscarTicketCita(this.value.trim());
                    }
                }
            });

            // Limpiar buscador y salir de modo escaneo
            if (btnClear) {
                btnClear.addEventListener('click', function() {
                    searchInput.value = '';
                    hiddenId.value = '';
                    document.getElementById('cita_id_hidden').value = '';
                    resultsDiv.classList.add('hidden');
                    
                    if (window.isScanMode) {
                        window.isScanMode = false;
                        searchInput.placeholder = "BUSCAR CLIENTE...";
                        searchInput.classList.remove('bg-amber-50', 'border-amber-300', 'text-amber-900', 'placeholder-amber-400');
                        searchInput.classList.add('bg-white');
                    }
                    searchInput.focus();
                });
            }

            // Cambiar modo según tipo de documento (FACTURA/BOLETA vs TICKET)
            const tipoDocSelect = document.getElementById('tipo_documento');
            if (tipoDocSelect) {
                tipoDocSelect.addEventListener('change', function() {
                    const selectedDoc = this.value;
                    const clienteSearchInput = document.getElementById('cliente_search').value;
                    
                    // Validación preventiva
                    if (selectedDoc === 'FACTURA' && clienteSearchInput && !clienteSearchInput.includes('RUC') && !clienteSearchInput.includes('10')) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Atención',
                            text: 'Ha seleccionado FACTURA, asegúrese de seleccionar un cliente con RUC.',
                            confirmButtonColor: '#0aa4ba'
                        });
                    }

                    if (this.value === 'FACTURA' || this.value === 'BOLETA') {
                        if (window.isScanMode) {
                            window.isScanMode = false;
                            searchInput.placeholder = "BUSCAR CLIENTE...";
                            searchInput.classList.remove('bg-amber-50', 'border-amber-300', 'text-amber-900', 'placeholder-amber-400');
                            searchInput.classList.add('bg-white');
                            searchInput.value = '';
                        }
                    } else if (this.value === 'TICKET') {
                        if (!window.isScanMode) {
                            window.isScanMode = true;
                            searchInput.value = 'TK-';
                            searchInput.placeholder = "🔍 INGRESE NÚMERO O ESCANEE...";
                            searchInput.classList.remove('bg-white');
                            searchInput.classList.add('bg-amber-50', 'border-amber-300', 'text-amber-900', 'placeholder-amber-400');
                            searchInput.focus();
                        }
                    }
                });
            }
        }
    });

    window.addToCart = function(card) {
        const id = card.getAttribute('data-id');
        const nombre = card.getAttribute('data-nombre');
        const precio = parseFloat(card.getAttribute('data-precio'));
        const stock = parseFloat(card.getAttribute('data-stock'));
        const tipo = card.getAttribute('data-tipo');
        const ubicacion = card.getAttribute('data-ubicacion') || 'S/U';

        const existingRow = cartList.querySelector(`[data-product-id="${id}"]`);
        if (existingRow) {
            const inputCantidad = existingRow.querySelector('input[name*="[cantidad]"]');
            inputCantidad.value = parseFloat(inputCantidad.value) + 1;
            updateTotals();
            return;
        }

        renderCartItem(id, nombre, precio, 1, stock, tipo, false, null, ubicacion);
    };

    function renderCartItem(id, nombre, precio, cantidad, stock, tipo, isCita = false, citaData = null, ubicacion = 'S/U') {
        emptyCart.classList.add('hidden');
        let itemHtml = '';
        
        if (isCita && citaData) {
            // TARJETA DE PREVISUALIZACIÓN DE CITA (REEMPLAZA AL PRODUCTO NORMAL)
            itemHtml = `
            <div id="row_${itemIndex}" data-product-id="${id}" data-tipo="${tipo}" class="flex flex-col border-b border-gray-200 bg-[#f8fafc] py-4 px-5 relative overflow-hidden group w-full">
                <div class="absolute top-0 left-0 w-1 h-full bg-amber-400"></div>
                <div class="flex justify-between items-start mb-3">
                    <div class="flex flex-col gap-0.5">
                        <span class="text-[9px] font-black text-amber-600 uppercase tracking-widest bg-amber-100/80 px-2 py-0.5 rounded w-fit mb-1 border border-amber-200 shadow-sm">CITA MÉDICA - PAGO TICKET</span>
                        <h4 class="text-[13px] font-black text-gray-800 uppercase tracking-wider">${citaData.paciente_nombre}</h4>
                        <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">DNI: ${citaData.paciente_documento}</span>
                        <input type="hidden" name="articulos[${itemIndex}][id]" value="${id}">
                        <input type="hidden" name="articulos[${itemIndex}][cantidad]" value="1">
                        <input type="hidden" name="articulos[${itemIndex}][precio]" value="${precio}">
                    </div>
                    <button type="button" onclick="removeItem(${itemIndex})" class="text-gray-400 hover:text-red-500 transition-all bg-white border border-gray-200 hover:border-red-200 hover:bg-red-50 rounded-lg p-1.5 shadow-sm shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-3 w-full flex flex-col gap-2 mt-1">
                    <div class="flex justify-between items-center pb-2 border-b border-gray-50">
                        <div class="flex items-center gap-2">
                            <div class="bg-blue-50 p-2 rounded-lg text-blue-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[9px] text-gray-400 font-bold uppercase tracking-wider">Médico Asignado</span>
                                <span class="text-[11px] font-black text-gray-800">Dr. ${citaData.medico_nombre}</span>
                            </div>
                        </div>
                        <div class="text-right flex flex-col items-end">
                            <span class="text-[9px] text-gray-400 font-bold uppercase tracking-wider mb-0.5">Especialidad</span>
                            <span class="text-[10px] font-black text-[#0aa4ba] uppercase tracking-wider bg-[#e0f7fa] px-2 py-0.5 rounded-md border border-[#b2ebf2]">${citaData.especialidad}</span>
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center pt-1">
                        <div class="flex items-center gap-2">
                            <div class="bg-emerald-50 p-2 rounded-lg text-emerald-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[9px] text-gray-400 font-bold uppercase tracking-wider">Fecha y Hora</span>
                                <span class="text-[11px] font-black text-gray-800">${citaData.fecha_cita} | <span class="text-emerald-600">${citaData.hora_inicio}</span></span>
                            </div>
                        </div>
                        <div class="text-right flex flex-col items-end justify-center">
                            <span class="text-[9px] text-gray-400 font-bold uppercase tracking-wider mb-0.5">Importe Total</span>
                            <div class="flex items-baseline gap-1">
                                <span class="text-[11px] font-bold text-gray-400">S/</span>
                                <span class="text-[18px] font-black text-[#0aa4ba] leading-none item-total" data-base-price="${precio}">${parseFloat(precio).toFixed(2)}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;
        } else {
            itemHtml = `
            <div id="row_${itemIndex}" data-product-id="${id}" data-stock="${stock}" data-tipo="${tipo}" class="grid grid-cols-12 gap-0 items-center border-b border-gray-200 bg-white py-3 px-4">
                <div class="col-span-5">
                    <h4 class="text-[10px] font-black text-gray-700 truncate tracking-wide uppercase">${nombre}</h4>
                    <span class="text-[8px] font-bold text-indigo-500 uppercase flex items-center gap-1 mt-0.5">
                        <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        ${ubicacion}
                    </span>
                    <input type="hidden" name="articulos[${itemIndex}][id]" value="${id}">
                </div>
                <div class="col-span-2 text-center">
                    <input type="number" name="articulos[${itemIndex}][cantidad]" value="${cantidad}" step="0.1" class="w-12 h-8 text-[11px] font-bold text-center border-gray-300 rounded-lg shadow-sm focus:border-[#0aa4ba] focus:ring-0 mx-auto" onchange="updateTotals()">
                </div>
                <div class="col-span-2 text-center text-[11px] font-bold text-gray-400">${parseFloat(precio).toFixed(2)}<input type="hidden" name="articulos[${itemIndex}][precio]" value="${precio}"></div>
                <div class="col-span-3 text-right flex items-center justify-end">
                    <span class="item-total text-[11px] font-bold text-[#0aa4ba] mr-3">${(precio * cantidad).toFixed(2)}</span>
                    <button type="button" onclick="removeItem(${itemIndex})" class="text-[#ef4444] hover:text-red-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </div>
            </div>`;
        }
        
        cartList.insertAdjacentHTML('beforeend', itemHtml);
        itemIndex++;
        updateTotals();
    }

    window.removeItem = function(index) {
        document.getElementById(`row_${index}`).remove();
        updateTotals();
        if (cartList.querySelectorAll('[id^="row_"]').length === 0) emptyCart.classList.remove('hidden');
    };

    function updateTotals() {
        let total = 0;
        let count = 0;
        cartList.querySelectorAll('[id^="row_"]').forEach(item => {
            const p = parseFloat(item.querySelector('input[name*="[precio]"]').value);
            const c = parseFloat(item.querySelector('input[name*="[cantidad]"]').value);
            const t = p * c;
            item.querySelector('.item-total').innerText = t.toFixed(2);
            total += t;
            count++;
        });

        // 1. Mostrar Cantidades y Totales Generales
        totalDisplay.innerText = `S/ ${total.toFixed(2)}`;
        badgeCounter.innerText = count;
        if(badgeCounterMobile) { 
            badgeCounterMobile.innerText = count; 
            badgeCounterMobile.style.display = count > 0 ? 'flex' : 'none'; 
        }

        // 2. Desglosar Subtotal e IGV (Asumiendo que el Precio ya incluye IGV)
        // Ejemplo: Si Total = 50.00 -> Subtotal = 42.37, IGV = 7.63
        const subtotal = total / 1.18;
        const igv = total - subtotal;
        
        const subtotalEl = document.getElementById('subtotalDisplay');
        const igvEl = document.getElementById('igvDisplay');
        if(subtotalEl) subtotalEl.innerText = `S/ ${subtotal.toFixed(2)}`;
        if(igvEl) igvEl.innerText = `S/ ${igv.toFixed(2)}`;

        // 3. Auto-rellenar monto recibido si no ha sido modificado manualmente o está vacío
        if (montoRecibido.dataset.auto === "1" || !montoRecibido.value) { 
             montoRecibido.value = total.toFixed(2); 
             montoRecibido.dataset.auto = "1"; // Restaurar flag si estaba vacío
        }

        calculateChange();
    }

    function calculateChange() {
        const total = parseFloat(totalDisplay.innerText.replace('S/ ', ''));
        const recibido = parseFloat(montoRecibido.value) || 0;
        const diff = recibido - total;
        
        const label = document.getElementById('vueltoLabel');
        const display = document.getElementById('vueltoDisplay');
        
        if (diff < 0) {
            label.innerText = 'FALTA';
            label.classList.add('text-red-300');
            label.classList.remove('text-[#e0f7fa]');
            display.innerText = `S/ ${Math.abs(diff).toFixed(2)}`;
            display.classList.remove('text-[#2dd4bf]');
            display.classList.add('text-red-400');
        } else {
            label.innerText = 'VUELTO';
            label.classList.remove('text-red-300');
            label.classList.add('text-[#e0f7fa]');
            display.innerText = `S/ ${diff.toFixed(2)}`;
            display.classList.remove('text-red-400');
            display.classList.add('text-[#2dd4bf]');
        }
    }

    montoRecibido.addEventListener('input', () => { montoRecibido.dataset.auto = 0; calculateChange(); });

    // Filtros Categoría (Original)
    window.filterCategory = function(catId, element) {
        document.querySelectorAll('.category-btn').forEach(btn => btn.classList.remove('bg-primary', 'text-white'));
        element.classList.add('bg-primary', 'text-white');
        const cards = document.getElementsByClassName('product-card');
        Array.from(cards).forEach(card => {
            const c = card.getAttribute('data-category');
            card.style.display = (catId === 'all' || c === catId) ? 'flex' : 'none';
        });
    };

    // --- HELPER PARA ALERTAS PROFESIONALES ---
    window.showProfessionalError = (message, errors = null) => {
        let content = `<div class="text-left font-sans">`;
        content += `<p class="font-bold text-slate-700 mb-2">${message}</p>`;
        
        if (errors) {
            content += `<ul class="space-y-1">`;
            const translations = {
                'validation.required': 'Este campo es obligatorio',
                'validation.numeric': 'Debe ser un valor numérico',
                'validation.min.string': 'Es demasiado corto',
                'validation.unique': 'Este registro ya existe',
                'The quantity field is required': 'La cantidad es obligatoria',
                'The selected': 'El seleccionado',
                'is invalid': 'no es válido',
                'The price field is required': 'El precio es obligatorio'
            };

            const errorLines = errors.split('\n');
            errorLines.forEach(line => {
                if (line.trim()) {
                    let translatedLine = line;
                    Object.keys(translations).forEach(key => {
                        translatedLine = translatedLine.replace(key, translations[key]);
                    });
                    content += `<li class="flex items-center gap-2 text-xs text-rose-500 font-medium italic">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                        ${translatedLine}
                    </li>`;
                }
            });
            content += `</ul>`;
        }
        content += `</div>`;

        Swal.fire({
            icon: 'error',
            title: '<span class="font-black uppercase tracking-tighter text-2xl">¡Atención!</span>',
            html: content,
            confirmButtonText: 'ENTENDIDO',
            confirmButtonColor: '#0ea5e9',
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl font-black tracking-widest px-8 py-3'
            }
        });
    };

    const ventaForm = document.getElementById('ventaForm');
    ventaForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const tipoDoc = document.getElementById('tipo_documento').value;
        const clienteTexto = document.getElementById('cliente_search').value;
        const clienteId = document.getElementById('cliente_id').value;

        if (!clienteId) {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Debe seleccionar un cliente antes de finalizar.' });
            return;
        }

        // VALIDACIÓN RUC PARA FACTURA
        if (tipoDoc === 'FACTURA') {
            const matches = clienteTexto.match(/\d+/g);
            const docNum = matches ? matches[matches.length - 1] : "";
            
            if (docNum.length !== 11) {
                Swal.fire({
                    icon: 'error',
                    title: 'RUC Requerido',
                    text: 'Para emitir una FACTURA es obligatorio que el cliente tenga un RUC válido (11 dígitos).',
                    confirmButtonColor: '#f43f5e'
                });
                return;
            }
        }

        const total = parseFloat(totalDisplay.innerText.replace('S/ ', ''));
        const recibido = parseFloat(montoRecibido.value) || 0;
        if (recibido < total) {
            Swal.fire({
                icon: 'error',
                title: 'Fondos Insuficientes',
                text: `El dinero recibido (S/ ${recibido.toFixed(2)}) no cubre el Total a Pagar (S/ ${total.toFixed(2)}).`,
                confirmButtonColor: '#f43f5e'
            });
            montoRecibido.focus();
            return;
        }

        const formData = new FormData(this);
        try {
            const response = await fetch(this.action, { 
                method: 'POST', 
                body: formData, 
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } 
            });
            const data = await response.json();
            
            if (response.ok) {
                if (data.success) {
                    document.getElementById('modalVuelto').innerText = `S/ ${data.vuelto}`;
                    
                    // Manejar múltiples ventas para impresión
                    const btnContainer = document.getElementById('btnImprimir').parentElement;
                    btnContainer.innerHTML = ''; // Limpiar botones anteriores
                    
                    data.ventas.forEach(v => {
                        const btn = document.createElement('a');
                        btn.href = `/ventas/${v.id}/pdf`;
                        btn.target = '_blank';
                        btn.className = 'w-full bg-primary text-white font-black py-4 rounded-xl shadow-lg hover:bg-indigo-700 transition-all uppercase tracking-widest text-[11px] flex items-center justify-center gap-3 mb-2';
                        btn.innerHTML = `
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                            Imprimir ${v.serie_numero}
                        `;
                        btnContainer.appendChild(btn);
                    });

                    // Añadir botón de Nueva Venta SIEMPRE al final
                    const btnNueva = document.createElement('button');
                    btnNueva.type = 'button';
                    btnNueva.onclick = () => location.reload();
                    btnNueva.className = 'w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-black py-4 rounded-xl transition-all uppercase tracking-widest text-xs mt-2 border-2 border-slate-200';
                    btnNueva.innerText = 'Nueva Operación';
                    btnContainer.appendChild(btnNueva);

                    document.getElementById('successModal').style.display = 'flex';
                    document.getElementById('successModal').classList.add('active');
                } else { 
                    showProfessionalError(data.message || 'La operación falló'); 
                }
            } else if (response.status === 422) {
                const errors = data.errors ? Object.values(data.errors).flat().join('\n') : data.message;
                showProfessionalError("Por favor revisa los siguientes errores:", errors);
            } else {
                showProfessionalError(data.message || 'Ocurrió un error en el servidor.');
            }
        } catch (error) { 
            console.error(error); 
            showProfessionalError('Error al intentar comunicarse con el servidor.');
        }
    });

    window.resetPOS = () => location.reload();
    
    // QR Modal
    const metodoPagoSelect = document.getElementById('metodo_pago');
    metodoPagoSelect.addEventListener('change', function() {
        if (this.value === 'YAPE_PLIN') document.getElementById('qrAdminModal').style.display = 'flex';
        else if (this.value !== 'EFECTIVO') document.getElementById('referencia_container').classList.remove('hidden');
        else document.getElementById('referencia_container').classList.add('hidden');
    });

    window.closeQrModal = () => { document.getElementById('qrAdminModal').style.display = 'none'; metodoPagoSelect.value = 'EFECTIVO'; };
    window.confirmPaymentQr = () => {
        const val = document.getElementById('referencia_pago_modal').value;
        if (!val) return Swal.fire({ icon: 'warning', text: 'Ingrese el número de operación' });
        document.getElementById('referencia_pago').value = val;
        document.getElementById('referencia_container').classList.remove('hidden');
        document.getElementById('qrAdminModal').style.display = 'none';
    };

    // --- NUEVA FUNCIÓN TICKET DE CITA ---
    window.buscarTicketCita = async (codigo) => {
        if (!codigo) return;
        
        const searchInput = document.getElementById('cliente_search');
        searchInput.value = "Buscando Ticket...";
        searchInput.disabled = true;

        try {
            const response = await fetch("{{ route('api.citas.find-ticket') }}?ticket=" + encodeURIComponent(codigo));
            const data = await response.json();
            
            if (data.success) {
                // 1. Restaurar buscador de cliente y autocompletar
                window.isScanMode = false;
                searchInput.classList.remove('bg-amber-50', 'border-amber-300', 'text-amber-900', 'placeholder-amber-400');
                searchInput.classList.add('bg-white');
                searchInput.value = `${data.cita.paciente_nombre} (${data.cita.paciente_documento})`;
                
                // 2. Llenar Hidden Inputs
                document.getElementById('cliente_id').value = data.cita.paciente_id;
                document.getElementById('cita_id_hidden').value = data.cita.id;
                
                // 3. Obtener el precio, si la cita es 0 tomar el precio temporal del catálogo
                let precioCita = parseFloat(data.cita.monto) || window.tempConsultaPrecio || 0;
                
                // 4. Inyectar Previsualización en el carrito
                renderCartItem(data.cita.servicio_id || 1, 'CONSULTA MÉDICA', precioCita, 1, 0, 'SERVICIO', true, data.cita);
                
            } else { 
                showProfessionalError(data.message); 
                searchInput.value = '';
                searchInput.placeholder = "🔍 ESCANEE O INGRESE TICKET...";
            }
        } catch (e) { 
            showProfessionalError('Error de conexión con el servidor.');
            searchInput.value = '';
        } finally {
            searchInput.disabled = false;
            searchInput.focus();
        }
    };

    // --- GESTIÓN DE CLIENTE RÁPIDO Y RENIEC/SUNAT ---
    window.openQuickClientModal = () => {
        document.getElementById('quickClientModal').classList.remove('hidden');
        document.getElementById('q_documento_numero').focus();
    };

    window.closeQuickClientModal = () => {
        document.getElementById('quickClientModal').classList.add('hidden');
    };

    // Alternar campos según tipo de documento (DNI/RUC)
    const qDocTipo = document.getElementById('q_documento_tipo');
    if (qDocTipo) {
        qDocTipo.addEventListener('change', function() {
            const isRuc = this.value === 'RUC';
            document.getElementById('q_div_razon_social').classList.toggle('hidden', !isRuc);
            document.getElementById('q_nombres').parentElement.classList.toggle('hidden', isRuc);
            document.getElementById('q_apellidos').parentElement.classList.toggle('hidden', isRuc);
        });
    }

    // Consulta a RENIEC/SUNAT
    document.getElementById('btn-q-consultar')?.addEventListener('click', async function() {
        const tipo = qDocTipo.value;
        const num = document.getElementById('q_documento_numero').value.trim();
        if (num.length < 8) return alert('Número de documento inválido');

        const btn = this;
        const iconSearch = document.getElementById('q-icon-search');
        const iconLoading = document.getElementById('q-icon-loading');

        btn.disabled = true;
        iconSearch.classList.add('hidden');
        iconLoading.classList.remove('hidden');

        try {
            const response = await fetch(`{{ route('api.consulta-documento') }}?tipo=${tipo}&numero=${num}`);
            const data = await response.json();

            if (data.success) {
                if (tipo === 'DNI') {
                    document.getElementById('q_nombres').value = data.data.nombres;
                    document.getElementById('q_apellidos').value = `${data.data.apellidoPaterno} ${data.data.apellidoMaterno}`;
                } else {
                    document.getElementById('q_razon_social').value = data.data.nombre;
                }
            } else {
                alert(data.message || 'No se encontró el documento');
            }
        } catch (e) {
            alert('Error al consultar el servicio');
        } finally {
            btn.disabled = false;
            iconSearch.classList.remove('hidden');
            iconLoading.classList.add('hidden');
        }
    });

    // Guardar Cliente Rápido y Seleccionar en el POS
    document.getElementById('btnGuardarClienteRapido')?.addEventListener('click', async function() {
        const tipo = qDocTipo.value;
        const docNumero = document.getElementById('q_documento_numero').value.trim();
        const nombres = document.getElementById('q_nombres').value.trim();
        const apellidos = document.getElementById('q_apellidos').value.trim();
        const razonSocial = document.getElementById('q_razon_social')?.value.trim() || '';

        // Validación mínima
        if (!docNumero) { alert('Ingresa el número de documento.'); return; }
        if (tipo === 'DNI' && !nombres) { alert('Ingresa los nombres.'); return; }
        if (tipo === 'RUC' && !razonSocial) { alert('Ingresa la razón social.'); return; }

        const btn = this;
        btn.disabled = true;
        btn.innerText = 'Guardando...';

        const payload = {
            tipo: 'CLIENTE',
            documento_tipo: tipo,
            documento_numero: docNumero,
            nombres: tipo === 'DNI' ? nombres : razonSocial,
            apellidos: tipo === 'DNI' ? apellidos : '',
            razon_social: tipo === 'RUC' ? razonSocial : '',
            activo: 1
        };

        try {
            const response = await fetch("{{ route('personas.quick-store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify(payload)
            });
            const data = await response.json();

            if (response.ok && data.success) {
                // Poblar el buscador nativo de clientes
                const nombreMostrar = tipo === 'RUC' ? razonSocial : `${nombres} ${apellidos}`.trim();
                const searchInput = document.getElementById('cliente_search');
                const hiddenId = document.getElementById('cliente_id');
                searchInput.value = `${nombreMostrar} (${docNumero})`;
                hiddenId.value = data.data.id;

                // Limpiar y cerrar modal
                document.getElementById('q_documento_numero').value = '';
                document.getElementById('q_nombres').value = '';
                document.getElementById('q_apellidos').value = '';
                if (document.getElementById('q_razon_social')) document.getElementById('q_razon_social').value = '';
                closeQuickClientModal();
            } else {
                alert(data.message || 'Error al guardar cliente.');
            }
        } catch (e) {
            alert('Error de conexión al guardar el cliente.');
        } finally {
            btn.disabled = false;
            btn.innerText = 'Guardar y Seleccionar';
        }
    });
    // --- GLOBAL BARCODE LISTENER ---
    let barcodeBuffer = "";
    let lastKeyTime = Date.now();

    document.addEventListener("keydown", function(e) {
        const now = Date.now();
        
        // Ignorar si el foco está en un input de texto (excepto si es el de búsqueda de cliente en modo escaneo)
        const activeElement = document.activeElement;
        const isInput = activeElement.tagName === "INPUT" || activeElement.tagName === "TEXTAREA";
        
        // Si el delay entre teclas es pequeño (< 50ms), es probablemente un scanner
        if (now - lastKeyTime > 100) {
            barcodeBuffer = "";
        }

        if (e.key.length === 1) {
            barcodeBuffer += e.key;
        }

        lastKeyTime = now;

        if (e.key === "Enter" && barcodeBuffer.length >= 3) {
            const code = barcodeBuffer.toUpperCase();
            
            // 1. Prioridad: Citas Médicas (TK-) - EXCLUSIVO POS
            if (code.startsWith('TK-')) {
                e.preventDefault();
                processTicketCita(code);
                barcodeBuffer = "";
                return;
            }

            // 2. Prioridad: Pedidos de Pre-venta (PED-)
            if (code.startsWith('PED-')) {
                e.preventDefault();
                processOrderToken(code);
                barcodeBuffer = "";
                return;
            }

            // 3. Prioridad: Productos (Código de barras)
            if (!isInput || (activeElement.id === 'cliente_search' && !window.isScanMode)) {
                e.preventDefault();
                processBarcode(code);
                barcodeBuffer = "";
            }
        }
    });

    window.processTicketCita = async (ticket) => {
        showToast(`Buscando Cita: ${ticket}...`);
        try {
            const response = await fetch(`/api/citas/find-ticket?ticket=${ticket}`);
            const data = await response.json();
            
            if (data.success) {
                const cita = data.cita;
                
                // 1. Seleccionar al cliente automáticamente en el POS
                const clienteOption = new Option(`${cita.paciente_nombre} (${cita.paciente_documento})`, cita.paciente_id, true, true);
                $('#cliente_id').append(clienteOption).trigger('change');
                
                // 2. Guardar el ID de la cita en un campo oculto (si existe) para vincularla
                if (document.getElementById('cita_id')) {
                    document.getElementById('cita_id').value = cita.id;
                }

                // 3. Agregar el servicio de la consulta al carrito
                if (cita.servicio_id) {
                    // Verificamos si ya está en el carrito
                    const existingRow = cartList.querySelector(`[data-product-id="${cita.servicio_id}"]`);
                    if (!existingRow) {
                        renderCartItem(
                            cita.servicio_id, 
                            `${cita.servicio_nombre} (Dr. ${cita.medico_nombre})`, 
                            cita.monto, 
                            1, 
                            999, 
                            'SERVICIO', 
                            false, 
                            null, 
                            'CONSULTORIO'
                        );
                        updateTotals();
                    }
                }
                
                showToast(`Cita cargada: ${cita.paciente_nombre}`);
            } else {
                alert(data.message || 'Cita no encontrada o ya pagada');
            }
        } catch (error) {
            console.error(error);
            alert('Error de conexión al buscar la cita');
        }
    }

    window.processOrderToken = async (token) => {
        showToast(`Cargando Pedido: ${token}...`);
        try {
            const response = await fetch(`/api/preventas/${token}`);
            const data = await response.json();
            
            if (data.items) {
                // Guardar el token de la preventa para cerrarla al finalizar
                if (document.getElementById('preventa_token_hidden')) {
                    document.getElementById('preventa_token_hidden').value = token;
                }

                // Limpiar carrito si se desea o preguntar (aquí lo acumulamos)
                data.items.forEach(item => {
                    const existingRow = cartList.querySelector(`[data-product-id="${item.id}"]`);
                    if (existingRow) {
                        const inputCantidad = existingRow.querySelector('input[name*="[cantidad]"]');
                        inputCantidad.value = parseFloat(inputCantidad.value) + parseFloat(item.cantidad);
                    } else {
                        renderCartItem(item.id, item.nombre, item.precio, item.cantidad, 999, 'PRODUCTO', false, null, item.ubicacion);
                    }
                });
                updateTotals();
                showToast(`Pedido ${token} cargado`);
            } else {
                alert(data.error || 'Error al cargar pedido');
            }
        } catch (error) {
            alert('Error de conexión al cargar pedido');
        }
    }

    async function processBarcode(code) {
        // Sonido de confirmación opcional (beep)
        try {
            const response = await fetch("{{ route('api.articulos.find-barcode') }}?barcode=" + encodeURIComponent(code));
            const data = await response.json();
            
            if (data.success) {
                const art = data.articulo;
                // Verificar si ya existe en el carrito
                const existingRow = cartList.querySelector(`[data-product-id="${art.id}"]`);
                if (existingRow) {
                    const inputCantidad = existingRow.querySelector('input[name*="[cantidad]"]');
                    inputCantidad.value = parseFloat(inputCantidad.value) + 1;
                    updateTotals();
                } else {
                    renderCartItem(art.id, art.nombre, art.precio, 1, art.stock, art.tipo);
                }
                
                // Mostrar notificación visual rápida
                showToast(`Agregado: ${art.nombre}`);
            } else {
                console.warn("Código no reconocido:", code);
            }
        } catch (error) {
            console.error("Error buscando barcode:", error);
        }
    }

    function showToast(message) {
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-20 left-1/2 -translate-x-1/2 bg-slate-800 text-white px-6 py-3 rounded-2xl shadow-2xl z-[100] text-xs font-bold uppercase tracking-widest animate-bounce';
        toast.innerText = message;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 2000);
    }
</script>
