<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $venta->tipo_documento }} - {{ $venta->serie }}-{{ $venta->numero }}</title>
    <style>
        @page { 
            margin: 0; 
            size: 80mm 200mm; /* Ancho tiquetera, alto flexible */
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 72mm; /* Dejamos margen para la impresora */
            margin: 0;
            padding: 4mm;
            color: #000;
            font-size: 11px;
            line-height: 1.2;
        }
        .header {
            text-align: center;
            margin-bottom: 4mm;
        }
        .clinic-name {
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
        }
        .document-info {
            text-align: center;
            margin-bottom: 4mm;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 2mm 0;
        }
        .document-type {
            font-weight: bold;
            font-size: 12px;
            display: block;
        }
        .customer-info {
            margin-bottom: 4mm;
            font-size: 10px;
        }
        .customer-info div {
            margin-bottom: 1px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4mm;
        }
        th {
            text-align: left;
            border-bottom: 1px solid #000;
            padding-bottom: 1mm;
            font-size: 9px;
        }
        td {
            padding: 1.5mm 0;
            vertical-align: top;
        }
        .item-name {
            font-weight: bold;
            text-transform: uppercase;
            display: block;
        }
        .totals-section {
            border-top: 1px dashed #000;
            padding-top: 2mm;
            font-weight: bold;
        }
        .totals-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1mm;
        }
        .qr-section {
            text-align: center;
            margin: 4mm 0;
        }
        .qr-image {
            width: 35mm;
        }
        .footer {
            text-align: center;
            margin-top: 4mm;
            font-size: 9px;
        }
        .separator {
            border-bottom: 1px dashed #000;
            margin: 2mm 0;
        }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <div class="clinic-name">{{ \App\Models\Configuracion::get('empresa_nombre', 'Clínica Morconsul') }}</div>
        <div>RUC: {{ \App\Models\Configuracion::get('empresa_ruc', '12345678901') }}</div>
        <div>{{ \App\Models\Configuracion::get('empresa_direccion', 'Av. Principal 123') }}</div>
        <div>Telf: {{ \App\Models\Configuracion::get('empresa_telefono', '-') }}</div>
    </div>

    <div class="document-info">
        <span class="document-type">{{ $venta->tipo_documento == 'FACTURA' ? 'FACTURA ELECTRÓNICA' : 'BOLETA DE VENTA ELECTRÓNICA' }}</span>
        <span class="font-bold">{{ $venta->serie }}-{{ $venta->numero }}</span>
    </div>

    <div class="customer-info">
        <div><strong>CLIENTE:</strong> {{ $venta->cliente ? ($venta->cliente->nombre_completo ?? $venta->cliente->razon_social) : 'N/A' }}</div>
        <div><strong>{{ $venta->cliente->documento_tipo ?? 'DOCUMENTO' }}:</strong> {{ $venta->cliente->documento_numero ?? 'N/A' }}</div>
        <div><strong>FECHA:</strong> {{ \Carbon\Carbon::parse($venta->fecha_emision)->format('d/m/Y') }} {{ $venta->hora_emision }}</div>
        <div><strong>MONEDA:</strong> SOLES</div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="15%">CANT</th>
                <th width="60%">DESCRIPCIÓN</th>
                <th width="25%" class="text-right">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach($venta->detalles as $detalle)
                <tr>
                    <td>{{ number_format($detalle->cantidad, 0) }}</td>
                    <td>
                        <span class="item-name">{{ $detalle->articulo->nombre }}</span>
                    </td>
                    <td class="text-right">{{ number_format($detalle->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals-section">
        <table style="margin-bottom: 0;">
            <tr>
                <td class="text-right">OP. GRAVADA:</td>
                <td class="text-right">S/ {{ number_format($venta->subtotal, 2) }}</td>
            </tr>
            <tr>
                <td class="text-right">I.G.V. (18%):</td>
                <td class="text-right">S/ {{ number_format($venta->igv, 2) }}</td>
            </tr>
            <tr style="font-size: 13px;">
                <td class="text-right"><strong>TOTAL A PAGAR:</strong></td>
                <td class="text-right"><strong>S/ {{ number_format($venta->total, 2) }}</strong></td>
            </tr>
        </table>
    </div>

    <div class="separator"></div>
    
    <div>
        <strong>FORMA DE PAGO:</strong> {{ $venta->forma_pago }}<br>
        <strong>MÉTODO:</strong> {{ $venta->metodo_pago }}
    </div>

    <div class="qr-section">
        {{-- En una factura real SUNAT aquí iría el hash del XML, por ahora usamos el ID --}}
        @php
            $qrText = "RUC|".\App\Models\Configuracion::get('empresa_ruc')."|".$venta->tipo_documento."|".$venta->serie."|".$venta->numero."|".$venta->igv."|".$venta->total."|".$venta->fecha_emision."|";
            $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(120)->generate($qrText);
            $qrBase64 = 'data:image/svg+xml;base64,' . base64_encode($qrCode);
        @endphp
        <img src="{{ $qrBase64 }}" class="qr-image">
    </div>

    <div class="footer">
        Representación impresa de la {{ $venta->tipo_documento == 'FACTURA' ? 'Factura' : 'Boleta' }} Electrónica.<br>
        Consulte su documento en:<br>
        <strong>{{ url('/') }}</strong><br><br>
        ¡Gracias por su preferencia!
    </div>
</body>
</html>
