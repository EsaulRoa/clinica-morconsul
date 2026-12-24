<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; margin: 0; padding: 0; color: #333; }
        .container { max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .header { background-color: #009ee3; color: #ffffff; padding: 30px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; font-weight: 500; }
        .content { padding: 30px; line-height: 1.6; }
        .footer { background-color: #f9f9f9; padding: 20px; text-align: center; font-size: 12px; color: #888; }
        .appointment-info { background-color: #f0f7ff; border-left: 4px solid #009ee3; padding: 20px; margin: 20px 0; border-radius: 4px; }
        .info-row { margin-bottom: 10px; display: flex; }
        .info-label { font-weight: 600; width: 120px; color: #555; }
        .info-value { color: #333; }
        .btn { display: inline-block; padding: 12px 25px; background-color: #009ee3; color: #ffffff; text-decoration: none; border-radius: 25px; font-weight: 600; margin-top: 20px; }
        .important-note { color: #d32f2f; font-size: 0.9em; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Confirmación de Cita Médica</h1>
        </div>
        <div class="content">
            <p>Estimado/a <strong>{{ $cita->paciente->nombres }} {{ $cita->paciente->apellidos }}</strong>,</p>
            <p>Nos complace informarle que su cita médica ha sido confirmada con éxito. A continuación, le presentamos los detalles de su atención:</p>

            <div class="appointment-info">
                <div class="info-row">
                    <span class="info-label">Especialidad:</span>
                    <span class="info-value">{{ $cita->especialidad->nombre }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Médico:</span>
                    <span class="info-value">Dr/a. {{ $cita->medico->nombres }} {{ $cita->medico->apellidos }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Fecha:</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($cita->fecha_cita)->format('d/m/Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Hora:</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($cita->hora_inicio)->format('g:i A') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Ubicación:</span>
                    <span class="info-value">{{ $cita->sucursal->nombre }} - {{ $cita->sucursal->direccion }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Monto Pagado:</span>
                    <span class="info-value">S/ {{ number_format($cita->monto_total, 2) }}</span>
                </div>
            </div>

            <p>Por favor, recuerde llegar <strong>15 minutos antes</strong> de su hora programada para el proceso de triaje. Si tiene exámenes previos, no olvide traerlos.</p>

            <div style="text-align: center;">
                <a href="{{ route('login') }}" class="btn">Mi Portal del Paciente</a>
            </div>

            <p class="important-note">
                * Si necesita reprogramar o cancelar su cita, por favor hágalo con al menos 24 horas de anticipación a través de nuestro portal o llamándonos directamente.
            </p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Clínica Morconsul. Todos los derechos reservados.<br>
            Este es un correo automático, por favor no responda a este mensaje.
        </div>
    </div>
</body>
</html>
