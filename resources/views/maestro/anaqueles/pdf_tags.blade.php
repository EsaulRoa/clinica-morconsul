<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Etiquetas de Anaqueles</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fff;
        }
        .tag-container {
            width: 100%;
            page-break-after: always;
        }
        .tag {
            width: 45%;
            float: left;
            border: 1px dashed #ccc;
            margin: 2%;
            padding: 15px;
            text-align: center;
            height: 250px;
        }
        .tag-header {
            font-size: 14px;
            font-weight: bold;
            color: #0aa4ba;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        .tag-title {
            font-size: 18px;
            font-weight: 900;
            margin-bottom: 10px;
            text-transform: uppercase;
            color: #333;
        }
        .qr-code {
            margin: 10px auto;
        }
        .tag-footer {
            font-size: 10px;
            color: #777;
            margin-top: 10px;
            border-top: 1px solid #eee;
            padding-top: 5px;
        }
        .sucursal {
            font-size: 11px;
            font-weight: bold;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="tag-container">
        @foreach($anaqueles as $anaquel)
            <div class="tag">
                <div class="tag-header">CONTROL DE INVENTARIO</div>
                <div class="tag-title">{{ $anaquel->nombre }}</div>
                <div class="sucursal">{{ $anaquel->sucursal->nombre ?? 'SEDE PRINCIPAL' }}</div>
                
                <div class="qr-code">
                    <img src="data:image/svg+xml;base64,{{ base64_encode(QrCode::size(150)->generate($anaquel->qr_token)) }}">
                </div>
                
                <div class="tag-footer">
                    TOKEN: {{ $anaquel->qr_token }} <br>
                    SisClínica - Gestión de Almacén
                </div>
            </div>
            @if(($loop->iteration % 4) == 0)
                <div style="clear: both;"></div>
                <div style="page-break-after: always;"></div>
            @endif
        @endforeach
    </div>
</body>
</html>
