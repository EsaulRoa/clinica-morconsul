<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receta Médica - {{ $receta->id }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .clinic-name {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
            text-transform: uppercase;
        }
        .document-title {
            font-size: 18px;
            margin-top: 5px;
            color: #666;
        }
        .info-section {
            width: 100%;
            margin-bottom: 30px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 5px 0;
            vertical-align: top;
        }
        .label {
            font-weight: bold;
            width: 120px;
            color: #555;
        }
        .content-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .content-table th {
            background-color: #f3f4f6;
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            font-size: 12px;
            text-transform: uppercase;
        }
        .content-table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }
        .indications {
            margin-top: 40px;
            padding: 20px;
            background-color: #f9fafb;
            border-radius: 8px;
        }
        .indications-title {
            font-weight: bold;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .footer {
            position: fixed;
            bottom: 50px;
            left: 0;
            right: 0;
            text-align: center;
        }
        .signature {
            margin-top: 100px;
            text-align: center;
        }
        .signature-line {
            width: 250px;
            border-top: 1px solid #333;
            margin: 0 auto;
            padding-top: 5px;
        }
        .doctor-name {
            font-weight: bold;
            font-size: 14px;
        }
        .doctor-specialty {
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    @php
        $nombreEmpresa = App\Models\Configuracion::get('empresa_nombre', 'SisClínica');
        $ruc = App\Models\Configuracion::get('empresa_ruc');
        $direccion = App\Models\Configuracion::get('empresa_direccion');
        $telefono = App\Models\Configuracion::get('empresa_telefono');
        $email = App\Models\Configuracion::get('empresa_email');
        $logoPath = App\Models\Configuracion::get('logo_path');
        $logoUrl = $logoPath ? storage_path('app/public/' . $logoPath) : null;
    @endphp

    <div class="header" style="text-align: left; display: table; width: 100%;">
        <div style="display: table-cell; width: 60%; vertical-align: top;">
            @if($logoUrl && file_exists($logoUrl))
                <img src="{{ $logoUrl }}" style="height: 60px; max-width: 250px; margin-bottom: 10px;">
            @endif
            <div class="clinic-name" style="margin-top: 0;">{{ $nombreEmpresa }}</div>
            @if($ruc)
                <div style="font-size: 11px; color: #666;">RUC: {{ $ruc }}</div>
            @endif
            <div style="font-size: 11px; color: #666; width: 80%;">
                {{ $direccion }}<br>
                @if($telefono) Tel: {{ $telefono }} @endif
                @if($email) | {{ $email }} @endif
            </div>
        </div>
        <div style="display: table-cell; width: 40%; vertical-align: middle; text-align: right;">
            <div class="document-title" style="font-size: 22px; color: #2563eb; border: 1px solid #2563eb; padding: 10px; border-radius: 5px;">
                RECETA MÉDICA<br>
                <span style="font-size: 14px; font-weight: bold; color: #000;">N° {{ str_pad($receta->id, 8, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>
    </div>

    <div class="info-section">
        <table class="info-table">
            <tr>
                <td class="label">Paciente:</td>
                <td>{{ $receta->paciente->nombre_completo }}</td>
                <td class="label">Fecha:</td>
                <td>{{ $receta->fecha_emision->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="label">Documento:</td>
                <td>{{ $receta->paciente->documento_numero }}</td>
                <td class="label">Receta #:</td>
                <td>{{ str_pad($receta->id, 6, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
                <td class="label">Médico:</td>
                <td colspan="3">{{ $receta->medico->nombre_completo }}</td>
            </tr>
        </table>
    </div>

    <table class="content-table">
        <thead>
            <tr>
                <th>Medicamento / Artículo</th>
                <th style="text-align: center;">Cant.</th>
                <th>Dosis</th>
                <th>Frecuencia</th>
                <th>Duración</th>
                <th>Indicaciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($receta->detalles as $detalle)
                <tr>
                    <td style="font-weight: bold;">{{ $detalle->articulo->nombre }}</td>
                    <td style="text-align: center;">{{ $detalle->cantidad }}</td>
                    <td>{{ $detalle->dosis ?: '-' }}</td>
                    <td>{{ $detalle->frecuencia ?: '-' }}</td>
                    <td>{{ $detalle->duracion ?: '-' }}</td>
                    <td>{{ $detalle->indicaciones ?: '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="indications">
        <div class="indications-title">Indicaciones Generales</div>
        <div style="font-size: 13px;">
            {{ $receta->indicaciones_generales ?? 'No se registraron indicaciones adicionales.' }}
        </div>
    </div>

    <div class="signature">
        <div class="signature-line"></div>
        <div class="doctor-name">{{ $receta->medico->nombre_completo }}</div>
        <div class="doctor-specialty">Firma Médica Autorizada</div>
    </div>

    <div class="footer">
        <div style="font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 5px;">
            {{ $nombreEmpresa }} | {{ $direccion }} @if($telefono)- Tel: {{ $telefono }}@endif<br>
            Generado por SisClínica - {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>
</body>
</html>
