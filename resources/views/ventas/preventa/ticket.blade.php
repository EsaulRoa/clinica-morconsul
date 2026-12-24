<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket de Pedido - {{ $preVenta->token_qr }}</title>
    <style>
        @page { margin: 0; }
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 80mm;
            margin: 0;
            padding: 5mm;
            color: #000;
            font-size: 12px;
            line-height: 1.2;
        }
        .header {
            text-align: center;
            margin-bottom: 5mm;
        }
        .clinic-name {
            font-weight: bold;
            font-size: 16px;
            text-transform: uppercase;
        }
        .ticket-info {
            text-align: center;
            margin-bottom: 5mm;
            border-bottom: 1px dashed #000;
            padding-bottom: 2mm;
        }
        .qr-section {
            text-align: center;
            margin: 5mm 0;
        }
        .qr-image {
            width: 40mm;
        }
        .token {
            font-weight: bold;
            font-size: 14px;
            display: block;
            margin-top: 2mm;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5mm;
        }
        th {
            text-align: left;
            border-bottom: 1px solid #000;
            padding-bottom: 1mm;
            font-size: 10px;
        }
        td {
            padding: 2mm 0;
            vertical-align: top;
        }
        .item-name {
            font-weight: bold;
            text-transform: uppercase;
            display: block;
        }
        .item-location {
            font-size: 9px;
            font-style: italic;
        }
        .total-section {
            border-top: 1px dashed #000;
            padding-top: 2mm;
            text-align: right;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 10mm;
            font-size: 10px;
        }
        .print-btn {
            background: #000;
            color: #fff;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            width: 100%;
            margin-bottom: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        @media print {
            .print-btn { display: none; }
        }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">Imprimir Ticket</button>

    <div class="header">
        <div class="clinic-name">{{ \App\Models\Configuracion::get('empresa_nombre', 'Clínica Morconsul') }}</div>
        <div>{{ \App\Models\Configuracion::get('empresa_ruc', 'RUC: 1234567890') }}</div>
        <div>{{ \App\Models\Configuracion::get('empresa_direccion', 'Av. Principal 123') }}</div>
    </div>

    <div class="ticket-info">
        <div>TICKET DE PEDIDO (PRE-VENTA)</div>
        <div>Fecha: {{ $preVenta->created_at->format('d/m/Y H:i') }}</div>
        <div>Atendido por: {{ $preVenta->vendedor->name ?? 'Sistema' }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">Cant</th>
                <th width="70%">Descripción / Ubicación</th>
                <th width="20%" style="text-align: right">P.Unit</th>
            </tr>
        </thead>
        <tbody>
            @foreach($preVenta->detalles as $det)
                <tr>
                    <td>{{ number_format($det->cantidad, 0) }}</td>
                    <td>
                        <span class="item-name">{{ $det->articulo->nombre }}</span>
                        <span class="item-location">Ubicación: {{ $det->articulo->anaquel->nombre ?? 'S/U' }}</span>
                    </td>
                    <td style="text-align: right">{{ number_format($det->precio_unitario, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-section">
        TOTAL ESTIMADO: S/ {{ number_format($preVenta->total, 2) }}
    </div>

    <div class="qr-section">
        <img src="{{ $qrBase64 }}" class="qr-image">
        <span class="token">{{ $preVenta->token_qr }}</span>
    </div>

    <div class="footer">
        *** PRESENTE ESTE TICKET EN CAJA ***<br>
        Este documento no es un comprobante de pago.
    </div>

    <script>
        // Auto-imprimir al cargar
        window.onload = function() {
            // window.print();
        }
    </script>
</body>
</html>
