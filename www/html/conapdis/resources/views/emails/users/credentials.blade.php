<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credenciales de acceso</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #222; }
        .btn { display:inline-block; padding:10px 16px; background:#1b6ec2; color:#fff !important; text-decoration:none; border-radius:4px; }
        .muted { color:#666; font-size: 12px; }
        .code { font-family: Consolas, monospace; background:#f6f8fa; padding:2px 6px; border-radius:4px; }
    </style>
    <!-- X-Email-Category: user_credentials -->
    <!-- X-Email-Template: emails.users.credentials -->
    <!-- X-Email-Description: Envío de credenciales al crear usuario -->
    <!--
        Este email será registrado por el sistema de Email Logs.
        Se recomienda cambiar la contraseña al primer ingreso.
    -->
</head>
<body>
    <p>Hola {{ $name }},</p>

    <p>Se ha creado una cuenta para usted en el sistema CONAPDIS.</p>

    <p>
        Usuario: <span class="code">{{ $username ?? $email }}</span><br>
        Password: <span class="code">{{ $password }}</span>
    </p>

    <p>
        Puede ingresar haciendo clic en el siguiente botón:
    </p>

    <p>
        <a class="btn" href="{{ $loginUrl }}" target="_blank" rel="noopener">Ir al inicio de sesión</a>
    </p>

    <p class="muted">
        Por su seguridad, cambie la contraseña una vez que acceda al sistema.
        Si usted no solicitó esta cuenta, ignore este mensaje o contacte al soporte.
    </p>

    <p>Saludos,<br>Equipo CONAPDIS</p>
</body>
</html>
