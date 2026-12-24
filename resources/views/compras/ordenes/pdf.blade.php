<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Orden de Compra - {{ $orden->numero_orden }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .company-name {
            font-size: 28px;
            font-weight: bold;
            color: #2563eb;
            text-transform: uppercase;
        }
        .document-title {
            font-size: 20px;
            margin-top: 10px;
            color: #666;
            font-weight: bold;
        }
        .orden-number {
            font-size: 16px;
            margin-top: 5px;
            color: #999;
        }
        .info-section {
            width: 100%;
            margin-bottom: 30px;
        }
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .info-row {
            display: table-row;
        }
        .info-label {
            display: table-cell;
            font-weight: bold;
            width: 150px;
            padding: 8px 0;
            color: #555;
        }
        .info-value {
            display: table-cell;
            padding: 8px 0;
            color: #333;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .items-table th {
            background-color: #f3f4f6;
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: bold;
        }
        .items-table td {
            padding: 10px 12px;
            border: 1px solid #ddd;
            font-size: 13px;
        }
        .items-table tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .totals-section {
            float: right;
            width: 300px;
            margin-top: 20px;
        }
        .totals-table {
            width: 100%;
            border-collapse: collapse;
        }
        .totals-table td {
            padding: 8px;
            border-bottom: 1px solid #eee;
        }
        .totals-table .label {
            font-weight: bold;
            color: #555;
        }
        .totals-table .value {
            text-align: right;
            color: #333;
        }
        .totals-table .total-row {
            background-color: #f3f4f6;
            font-weight: bold;
            font-size: 16px;
        }
        .observations {
            clear: both;
            margin-top: 40px;
            padding: 15px;
            background-color: #f9fafb;
            border-left: 4px solid #2563eb;
        }
        .observations-title {
            font-weight: bold;
            margin-bottom: 8px;
            color: #2563eb;
        }
        .footer {
            position: fixed;
            bottom: 30px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #999;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pendiente {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-aprobada {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-anulada {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">SisClínica</div>
        <div class="document-title">Orden de Compra</div>
        <div class="orden-number">{{ $orden->numero_orden }}</div>
    </div>

    <div class="info-section">
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Proveedor:</div>
                <div class="info-value">{{ $orden->proveedor->nombre_completo }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">RUC/DNI:</div>
                <div class="info-value">{{ $orden->proveedor->documento_numero }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Sucursal:</div>
                <div class="info-value">{{ $orden->sucursal->nombre }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Fecha Emisión:</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($orden->fecha_emision)->format('d/m/Y') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Fecha Entrega:</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($orden->fecha_entrega_estimada)->format('d/m/Y') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Estado:</div>
                <div class="info-value">
                    <span class="status-badge status-{{ strtolower($orden->estado) }}">
                        {{ $orden->estado }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 10%;">#</th>
                <th style="width: 40%;">Artículo</th>
                <th style="width: 15%;" class="text-center">Cantidad</th>
                <th style="width: 15%;" class="text-right">Precio Unit.</th>
                <th style="width: 20%;" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orden->detalles as $index => $detalle)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $detalle->articulo->nombre }}</td>
                    <td class="text-center">{{ number_format($detalle->cantidad, 2) }}</td>
                    <td class="text-right">S/ {{ number_format($detalle->precio_unitario, 2) }}</td>
                    <td class="text-right">S/ {{ number_format($detalle->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals-section">
        <table class="totals-table">
            <tr>
                <td class="label">Subtotal:</td>
                <td class="value">S/ {{ number_format($orden->subtotal, 2) }}</td>
            </tr>
            <tr>
                <td class="label">IGV (18%):</td>
                <td class="value">S/ {{ number_format($orden->igv, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td class="label">TOTAL:</td>
                <td class="value">S/ {{ number_format($orden->total, 2) }}</td>
            </tr>
        </table>
    </div>

    @if($orden->observaciones)
    <div class="observations">
        <div class="observations-title">Observaciones:</div>
        <div>{{ $orden->observaciones }}</div>
    </div>
    @endif

    <div class="footer">
        Generado automáticamente por SisClínica - {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
