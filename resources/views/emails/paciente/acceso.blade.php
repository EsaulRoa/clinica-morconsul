<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Portal del Paciente</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header { background-color: #2563eb; color: #ffffff; text-align: center; padding: 40px 20px; }
        .header h1 { margin: 0; font-size: 24px; font-weight: bold; }
        .content { padding: 40px 30px; line-height: 1.6; color: #374151; }
        .content p { margin-bottom: 20px; }
        .credentials { background-color: #eff6ff; border: 1px dashed #2563eb; border-radius: 8px; padding: 20px; margin: 30px 0; }
        .credentials div { margin-bottom: 10px; }
        .credentials strong { color: #1e40af; }
        .btn-container { text-align: center; margin-top: 30px; }
        .btn { background-color: #2563eb; color: #ffffff; padding: 14px 28px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block; }
        .footer { background-color: #f9fafb; padding: 20px; text-align: center; color: #6b7280; font-size: 14px; border-top: 1px solid #e5e7eb; }
        .notice { font-size: 13px; color: #9ca3af; margin-top: 20px; font-style: italic; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Bienvenido/a a Clínica Morconsul</h1>
        </div>
        <div class="content">
            <p>Hola <strong>{{ $persona->nombres }}</strong>,</p>
            <p>Tu cuenta ha sido creada exitosamente. Ahora puedes acceder a nuestro portal para ver tus citas, recetas médicas y resultados de laboratorio de forma rápida y segura.</p>
            
            <div class="credentials">
                <div><strong>Usuario (Email):</strong> {{ $user->email }}</div>
                <div><strong>Contraseña:</strong> {{ $password }}</div>
            </div>

            <p>Te recomendamos cambiar tu contraseña una vez que hayas iniciado sesión por primera vez.</p>

            <div class="btn-container">
                <a href="{{ url('/login') }}" class="btn">Acceder al Portal</a>
            </div>

            <p class="notice">* Si no has solicitado este registro, por favor ignora este correo o contáctanos.</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Clínica Morconsul. Todos los derechos reservados.</p>
            <p>Si tienes dudas, escríbenos a soporte@morconsul.com</p>
        </div>
    </div>
</body>
</html>
