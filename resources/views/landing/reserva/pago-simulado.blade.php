<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasarela de Pago Segura | {{ $config['nombre'] }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --mp-blue: #009ee3;
            --mp-dark-blue: #007eb5;
            --mp-bg: #f5f5f5;
            --text-main: #333;
            --text-muted: #666;
            --border-color: #e6e6e6;
            --success: #00a650;
            --error: #f04449;
            --warning: #ffad00;
            --yape-purple: #742284;
            --plin-cyan: #00d1ce;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--mp-bg);
            color: var(--text-main);
            line-height: 1.6;
        }

        .header {
            background-color: var(--mp-blue);
            color: white;
            padding: 15px 0;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .container {
            max-width: 500px;
            margin: 30px auto;
            padding: 0 15px;
        }

        .payment-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        /* Tabs Navigation */
        .tabs-nav {
            display: flex;
            background: #f8f8f8;
            border-bottom: 1px solid var(--border-color);
        }

        .tab-btn {
            flex: 1;
            padding: 15px;
            border: none;
            background: none;
            cursor: pointer;
            font-weight: 500;
            color: var(--text-muted);
            transition: all 0.3s;
            border-bottom: 3px solid transparent;
            font-size: 0.9rem;
        }

        .tab-btn.active {
            color: var(--mp-blue);
            border-bottom-color: var(--mp-blue);
            background: white;
        }

        .tab-btn:hover:not(.active) {
            background: #eee;
        }

        .card-header {
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .summary-box {
            background: #fcfcfc;
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .total-row {
            border-top: 1px dashed var(--border-color);
            padding-top: 15px;
            margin-top: 15px;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--mp-blue);
        }

        .form-body {
            padding: 25px;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        input:focus {
            outline: none;
            border-color: var(--mp-blue);
        }

        .input-row {
            display: flex;
            gap: 15px;
        }

        .pay-btn {
            width: 100%;
            background-color: var(--mp-blue);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .pay-btn:hover {
            background-color: var(--mp-dark-blue);
            transform: translateY(-1px);
        }

        /* QR Styles */
        .qr-container {
            text-align: center;
            padding: 20px 0;
        }

        .qr-image {
            width: 180px;
            height: 180px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .wallets-icons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .wallet-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            font-size: 0.8rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .wallet-logo {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            margin-bottom: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .yape-label { color: var(--yape-purple); }
        .plin-label { color: var(--plin-cyan); }

        .mp-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            margin-top: 20px;
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        .test-info {
            margin-top: 30px;
            background: #fff8e1;
            border: 1px solid #ffecb3;
            padding: 15px;
            border-radius: 8px;
            font-size: 0.85rem;
        }

        .test-info h4 {
            color: #ff8f00;
            margin-bottom: 8px;
        }

        /* Spinner */
        .spinner {
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-top: 3px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            display: none;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(255,255,255,0.9);
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        @media (max-width: 600px) {
            .container { margin-top: 0; padding:0; }
            .payment-card { border-radius: 0; box-shadow: none; }
        }
    </style>
</head>
<body>

    <div class="header">
        <h2 style="font-weight: 400;">Pagar con Mercado Pago</h2>
        <p style="font-size: 0.9rem; opacity: 0.8;">{{ $config['nombre'] }}</p>
    </div>

    <div class="container">
        <div class="payment-card">
            <!-- Tabs Navigation -->
            <div class="tabs-nav">
                <button class="tab-btn active" onclick="switchTab('card')">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                    Tarjeta
                </button>
                <button class="tab-btn" onclick="switchTab('qr')">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect><line x1="7" y1="7" x2="7" y2="7"></line><line x1="17" y1="7" x2="17" y2="7"></line><line x1="17" y1="17" x2="17" y2="17"></line><line x1="7" y1="17" x2="7" y2="17"></line></svg>
                    Billetera Digital / QR
                </button>
            </div>

            <div class="summary-box">
                <div class="summary-row">
                    <span>{{ $cita->especialidad->nombre }}</span>
                    <span>S/ {{ number_format($cita->monto_total, 2) }}</span>
                </div>
                <div class="summary-row" style="font-size: 0.8rem; color: var(--text-muted);">
                    <span>Dr/a. {{ $cita->medico->apellidos }}</span>
                    <span>1x</span>
                </div>
                <div class="total-row summary-row">
                    <span>Total</span>
                    <span>S/ {{ number_format($cita->monto_total, 2) }}</span>
                </div>
            </div>

            <!-- Tab Content: Card -->
            <div id="card-content" class="tab-content active">
                <div class="form-body">
                    <div class="form-group">
                        <label>Número de tarjeta</label>
                        <input type="text" id="card_number" placeholder="4500 0000 0000 1234" value="4500000000001234">
                    </div>

                    <div class="input-row">
                        <div class="form-group" style="flex: 2;">
                            <label>Vencimiento</label>
                            <input type="text" placeholder="MM/AA" value="12/28">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>CVV</label>
                            <input type="password" placeholder="123" value="123">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Nombre en la tarjeta</label>
                        <input type="text" value="{{ $cita->paciente->nombres }} {{ $cita->paciente->apellidos }}">
                    </div>

                    <button class="pay-btn" onclick="procesarPago('card')">
                        <div class="spinner" id="btn-spinner-card"></div>
                        <span id="btn-text-card">Pagar S/ {{ number_format($cita->monto_total, 2) }}</span>
                    </button>
                </div>
            </div>

            <!-- Tab Content: QR / Wallets -->
            <div id="qr-content" class="tab-content">
                <div class="form-body">
                    <div class="qr-container">
                        <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 20px;">Escanea el código QR desde tu app favorita</p>
                        
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=clinica-morconsul-payment-{{ $cita->id }}" class="qr-image" alt="QR de Pago">
                        
                        <div class="wallets-icons">
                            <div class="wallet-item">
                                <div class="wallet-logo" style="background-color: var(--yape-purple); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.7rem;">Yape</div>
                                <span class="yape-label">Yape</span>
                            </div>
                            <div class="wallet-item">
                                <div class="wallet-logo" style="background-color: var(--plin-cyan); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.7rem;">Plin</div>
                                <span class="plin-label">Plin</span>
                            </div>
                        </div>

                        <p style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 20px;">Al escanear y confirmar en tu celular, haz clic en el siguiente botón:</p>

                        <button class="pay-btn" onclick="procesarPago('qr')">
                            <div class="spinner" id="btn-spinner-qr"></div>
                            <span id="btn-text-qr">Confirmar Pago QR</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="mp-badge">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                <span>Pagos procesados de forma segura</span>
            </div>
        </div>

        <div class="test-info">
            <h4>🧪 Modo de Prueba Activo</h4>
            <div id="card-test-info">
                <p style="margin-bottom: 10px; color: var(--text-muted);">Prueba con números de tarjeta:</p>
                <div style="display: flex; flex-direction: column; gap: 5px;">
                    <code style="display: block; padding: 4px; background: #eee;">4500... -> Aprobado</code>
                    <code style="display: block; padding: 4px; background: #eee;">5000... -> Rechazado</code>
                    <code style="display: block; padding: 4px; background: #eee;">6000... -> Pendiente</code>
                </div>
            </div>
            <div id="qr-test-info" style="display: none;">
                <p style="color: var(--text-muted);">En modo QR, el pago se simulará como <strong>Aprobado</strong> tras una validación de 3 segundos.</p>
            </div>
        </div>
    </div>

    <!-- Overlay de Procesamiento -->
    <div class="overlay" id="loading-overlay">
        <div class="spinner" style="display: block; width: 50px; height: 50px; border-top-color: var(--mp-blue); margin-bottom: 20px;"></div>
        <h3 id="overlay-title">Procesando tu pago...</h3>
        <p id="overlay-msg">Estamos confirmando tu cita con el banco.</p>
    </div>

    <script>
        function switchTab(tabId) {
            // Activar Botones
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            event.currentTarget.classList.add('active');

            // Activar Contenidos
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
            document.getElementById(tabId + '-content').classList.add('active');

            // Activar Info de Prueba
            if (tabId === 'qr') {
                document.getElementById('card-test-info').style.display = 'none';
                document.getElementById('qr-test-info').style.display = 'block';
            } else {
                document.getElementById('card-test-info').style.display = 'block';
                document.getElementById('qr-test-info').style.display = 'none';
            }
        }

        function procesarPago(tipo) {
            const overlay = document.getElementById('loading-overlay');
            const overlayTitle = document.getElementById('overlay-title');
            const overlayMsg = document.getElementById('overlay-msg');
            
            overlay.style.display = 'flex';

            let status = 'approved';
            let targetRoute = "{{ route('reserva.payment_success', ['cita' => $cita->id]) }}";
            let delay = 2500;

            if (tipo === 'card') {
                const cardNumber = document.getElementById('card_number').value;
                if (cardNumber.startsWith('5')) {
                    status = 'rejected';
                    targetRoute = "{{ route('reserva.payment_failure', ['cita' => $cita->id]) }}";
                } else if (cardNumber.startsWith('6')) {
                    status = 'in_process';
                    targetRoute = "{{ route('reserva.payment_pending', ['cita' => $cita->id]) }}";
                }
            } else {
                // Modo QR
                overlayTitle.innerText = "Validando pago QR...";
                overlayMsg.innerText = "Confirmando recepción en Yape/Plin...";
                delay = 3500; // Un poco más largo para simular validación de red
            }

            // Simular retraso de red
            setTimeout(() => {
                const params = new URLSearchParams({
                    collection_id: 'SIM-' + Math.random().toString(36).substr(2, 9).toUpperCase(),
                    collection_status: (status === 'rejected') ? 'rejected' : (status === 'in_process' ? 'pending' : 'approved'),
                    external_reference: "{{ $cita->id }}"
                });

                window.location.href = targetRoute + '?' + params.toString();
            }, delay);
        }
    </script>
</body>
</html>
