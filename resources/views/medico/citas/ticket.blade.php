<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket de Cita - {{ $cita->qr_token }}</title>
    <style>
        @page { 
            margin: 0; 
            size: 80mm 150mm; 
        }
        * {
            font-family: 'Courier New', Courier, monospace !important;
            color: #000 !important;
        }
        body {
            width: 72mm;
            margin: 0;
            padding: 4mm;
            font-size: 11px;
            line-height: 1.2;
            background-color: #fff;
        }
        .header {
            text-align: center;
            margin-bottom: 4mm;
            text-transform: uppercase;
        }
        .clinic-name {
            font-weight: bold;
            font-size: 14px;
        }
        .ticket-info {
            text-align: center;
            margin-bottom: 4mm;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 2mm 0;
        }
        .turno-box {
            font-size: 28px;
            font-weight: bold;
            margin: 1mm 0;
            display: block;
        }
        .details {
            margin-bottom: 4mm;
        }
        .details div {
            margin-bottom: 2mm;
        }
        .label {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9px;
            display: block;
        }
        .value {
            font-size: 12px;
            display: block;
            font-weight: bold;
            text-transform: uppercase;
        }
        .qr-section {
            text-align: center;
            margin: 4mm 0;
        }
        .qr-image {
            width: 40mm;
        }
        .token-text {
            font-weight: bold;
            font-size: 12px;
            margin-top: 1mm;
            display: block;
        }
        .footer {
            text-align: center;
            margin-top: 4mm;
            font-size: 9px;
            border-top: 1px dashed #000;
            padding-top: 2mm;
        }
        .total-line {
            font-size: 16px;
            font-weight: bold;
            margin-top: 2mm;
            text-align: right;
            border-top: 1px solid #000;
            padding-top: 1mm;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="clinic-name">{{ $config['empresa'] }}</div>
        <div style="font-size: 9px;">RUC: {{ \App\Models\Configuracion::get('empresa_ruc', '---') }}</div>
        <div style="font-size: 9px;">{{ $config['direccion'] }}</div>
        <div style="font-size: 9px;">TELF: {{ $config['telefono'] }}</div>
    </div>

    <div class="ticket-info">
        <span style="font-size: 10px; font-weight: bold;">ORDEN DE ATENCIÓN</span>
        <span class="turno-box">#{{ str_pad($turno, 3, '0', STR_PAD_LEFT) }}</span>
        <span style="font-size: 9px;">FECHA: {{ $cita->fecha_cita->format('d/m/Y') }}</span><br>
        <span style="font-size: 9px;">HORA: {{ \Carbon\Carbon::parse($cita->hora_inicio)->format('g:i A') }}</span>
    </div>

    <div class="details">
        <div>
            <span class="label">PACIENTE:</span>
            <span class="value">{{ $cita->paciente->nombre_completo }}</span>
            <span style="font-size: 9px;">{{ $cita->paciente->documento_tipo }}: {{ $cita->paciente->documento_numero }}</span>
        </div>
        
        <div>
            <span class="label">MÉDICO:</span>
            <span class="value">DR. {{ $cita->medico->nombre_completo }}</span>
            <span style="font-size: 9px;">ESP: {{ $cita->especialidad->nombre }}</span>
        </div>

        @if($cita->servicio)
        <div>
            <span class="label">CONCEPTO A PAGAR:</span>
            <span class="value">{{ $cita->servicio->nombre }}</span>
            <div class="total-line">TOTAL: S/ {{ number_format($cita->monto_total, 2) }}</div>
        </div>
        @endif
    </div>

    <div class="qr-section">
        {{-- Forzamos el color negro en el QR desde la generación --}}
        @php
            $qrCodeBlack = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                ->size(150)
                ->color(0, 0, 0)
                ->generate($cita->qr_token);
            $qrBase64Black = 'data:image/svg+xml;base64,' . base64_encode($qrCodeBlack);
        @endphp
        <img src="{{ $qrBase64Black }}" class="qr-image">
        <span class="token-text">{{ $cita->qr_token }}</span>
    </div>

    <div class="footer">
        *** TICKET DE CONTROL INTERNO ***<br>
        PRESENTE ESTE TICKET EN CAJA PARA SU COBRO.<br>
        ¡GRACIAS POR SU PREFERENCIA!
    </div>
</body>
</html>
