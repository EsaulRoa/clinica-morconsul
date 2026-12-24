<div x-data="qrScannerComponent()" @keydown.escape.window="stopScanner()">
    
    <!-- Trigger Button -->
    <button @click="startScanner()" type="button" {{ $attributes->merge(['class' => 'flex items-center gap-2 px-4 py-2 bg-gray-900 text-white rounded-xl hover:bg-black transition-all shadow-lg shadow-gray-200 group']) }}>
        <svg class="w-5 h-5 text-primary group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        <span class="text-xs font-bold uppercase tracking-widest">Escanear QR</span>
    </button>

    <!-- Modal Scanner -->
    <div x-show="open" 
         x-cloak
         class="fixed inset-0 z-[100] overflow-y-auto" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div class="flex items-center justify-center min-h-screen p-4 text-center sm:block sm:p-0">
            <!-- Background Overlay -->
            <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm" @click="stopScanner()"></div>

            <!-- Modal Content -->
            <div class="inline-block align-bottom bg-white dark:bg-slate-900 rounded-[2.5rem] text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-white/10">
                <div class="p-6 border-b border-gray-100 dark:border-slate-800 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-black text-gray-800 dark:text-white tracking-tight">Asistente de Escaneo QR</h3>
                        <p class="text-[10px] font-bold text-primary uppercase tracking-[0.2em]">Cámara en vivo</p>
                    </div>
                    <button @click="stopScanner()" class="p-2 hover:bg-gray-100 dark:hover:bg-slate-800 rounded-full transition-colors focus:outline-none">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="p-8">
                    <!-- Error Alert -->
                    <div x-show="error" class="mb-6 p-4 bg-rose-50 border border-rose-100 rounded-2xl flex items-start gap-3">
                        <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <p class="text-sm font-medium text-rose-800" x-text="error"></p>
                    </div>

                    <!-- Loading State -->
                    <div x-show="loading && !error" class="flex flex-col items-center justify-center py-12">
                        <div class="w-12 h-12 border-4 border-primary border-t-transparent rounded-full animate-spin"></div>
                        <p class="mt-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Iniciando cámara...</p>
                    </div>

                    <!-- Scanner Viewport -->
                    <div x-show="!error" id="qr-reader" class="rounded-3xl overflow-hidden shadow-inner border-2 border-primary/20 bg-black aspect-square"></div>
                    
                    <div class="mt-8 text-center" x-show="!error">
                        <p class="text-xs text-slate-400 font-medium">Apunta la cámara al código QR del paciente, ticket o pedido</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- QR Library & Logic -->
    @once
        <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            function qrScannerComponent() {
                return {
                    open: false,
                    scanner: null,
                    loading: false,
                    error: null,

                    playBeep() {
                        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                        const oscillator = audioCtx.createOscillator();
                        const gainNode = audioCtx.createGain();

                        oscillator.connect(gainNode);
                        gainNode.connect(audioCtx.destination);

                        oscillator.type = 'sine';
                        oscillator.frequency.setValueAtTime(880, audioCtx.currentTime); // Tono A5
                        gainNode.gain.setValueAtTime(0.1, audioCtx.currentTime);

                        oscillator.start();
                        oscillator.stop(audioCtx.currentTime + 0.1);
                    },

                    startScanner() {
                        this.open = true;
                        this.loading = true;
                        this.error = null;

                        // Validar contexto seguro
                        if (!window.isSecureContext && window.location.hostname !== 'localhost' && window.location.hostname !== '127.0.0.1') {
                            this.error = 'Error de Seguridad: El navegador bloquea la cámara porque el sitio no usa HTTPS. Por favor, usa una conexión segura o accede vía localhost.';
                            this.loading = false;
                            return;
                        }

                        this.$nextTick(async () => {
                            try {
                                if (!this.scanner) {
                                    this.scanner = new Html5Qrcode('qr-reader');
                                }
                                
                                const config = { fps: 10, qrbox: { width: 250, height: 250 } };
                                
                                await this.scanner.start(
                                    { facingMode: 'environment' }, 
                                    config, 
                                    (text) => this.onScanSuccess(text)
                                );
                                
                                this.loading = false;
                            } catch (err) {
                                this.loading = false;
                                this.error = 'No se pudo iniciar la cámara. Asegúrate de dar los permisos y de que no esté siendo usada por otra app.';
                                console.error(err);
                            }
                        });
                    },

                    async stopScanner() {
                        try {
                            if (this.scanner && this.scanner.isScanning) {
                                await this.scanner.stop();
                            }
                        } catch (e) {
                            console.error('Error al detener scanner:', e);
                        } finally {
                            this.open = false;
                            this.error = null;
                            this.loading = false;
                        }
                    },

                    async onScanSuccess(decodedText) {
                        this.playBeep();
                        if(this.scanner && this.scanner.isScanning) {
                            this.scanner.pause();
                        }
                        
                        this.loading = true;
                        
                        // Lógica de Redirección
                        if (decodedText.startsWith(window.location.origin)) {
                            window.location.href = decodedText;
                        } else {
                            await this.processCustomCode(decodedText);
                        }
                    },

                    async processCustomCode(code) {
                        const upperCode = code.toUpperCase();

                        // 1. Caso Pre-Venta (PED-)
                        if (upperCode.startsWith('PED-')) {
                            if (typeof window.processOrderToken === 'function') {
                                await window.processOrderToken(upperCode);
                                await this.stopScanner();
                                return; // DETENER AQUÍ para evitar redirección
                            }
                        }

                        // 2. Caso Ticket de Cita (TK-)
                        if (upperCode.startsWith('TK-')) {
                            if (typeof window.buscarTicketCita === 'function') {
                                await window.buscarTicketCita(upperCode);
                                await this.stopScanner();
                                return; // DETENER AQUÍ para evitar redirección
                            }
                        }

                        // 3. Caso Numérico o Otros (Llamada al Servidor para redirección normal)
                        if (/^\d+$/.test(code) || upperCode.length > 5) {
                            try {
                                const response = await fetch('/api/qr/process', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                    },
                                    body: JSON.stringify({ code: code })
                                });
                                
                                const data = await response.json();
                                
                                if (data.success) {
                                    Swal.fire({
                                        title: '¡Éxito!',
                                        text: data.message,
                                        icon: 'success',
                                        timer: 2000
                                    }).then(() => {
                                        window.location.href = data.redirect;
                                    });
                                } else {
                                    this.error = data.message || 'Código no reconocido.';
                                    if(this.scanner) this.scanner.resume();
                                }
                            } catch (err) {
                                this.error = 'Error al procesar el código.';
                                if(this.scanner) this.scanner.resume();
                            }
                        } else {
                            this.error = 'El código QR no pertenece a este sistema.';
                            setTimeout(() => { if(this.scanner) this.scanner.resume(); }, 3000);
                        }
                        this.loading = false;
                    }
                }
            }
        </script>
    @endonce
</div>

<style>
    [x-cloak] { display: none !important; }
    #qr-reader { border: none !important; }
    #qr-reader__scan_region { background: white; }
    #qr-reader img { display: none !important; }
    #qr-reader__dashboard { display: none !important; }
</style>
