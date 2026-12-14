<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incidencia (Error) #{{ $inc->id }}</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Helvetica Neue', Arial, 'Noto Sans', sans-serif; color:#2b2b2b; margin:0; padding:0; }
        .wrapper { max-width: 680px; margin: 0 auto; padding: 24px; }
        .header { text-align:center; margin-bottom: 20px; }
        .logo { height: 48px; }
        .card { border:1px solid #e6e6e6; border-radius:8px; padding:16px; }
        .title { font-size:18px; font-weight:600; margin:0 0 8px; }
        .meta { color:#666; font-size:13px; margin:6px 0; }
        .desc { white-space: pre-wrap; border-top:1px solid #eee; margin-top:12px; padding-top:12px; }
        .btn { display:inline-block; background:#1b6ec2; color:#fff !important; text-decoration:none; padding:10px 14px; border-radius:6px; margin-top:12px; }
        .footer { color:#999; font-size:12px; text-align:center; margin-top:18px; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="header">
        <img class="logo" src="{{ asset('images/logo_actual.png') }}" alt="CONAPDIS" />
    </div>

    <div class="card">
        <p class="title">Nueva incidencia marcada como error del sistema</p>
        <p class="meta"><strong>ID:</strong> #{{ $inc->id }}</p>
        <p class="meta"><strong>Sección:</strong> {{ $inc->seccion_nombre }}</p>
        <p class="meta"><strong>URL:</strong> {{ $inc->url ?: 'N/D' }}</p>
        <p class="meta"><strong>Reporta:</strong> {{ optional($inc->reporter)->username }}</p>
        <p class="meta"><strong>Gerencia:</strong> {{ $inc->reporter_gerencia ?: 'N/D' }}</p>

        <a class="btn" href="{{ $adminUrl }}" target="_blank" rel="noopener">Ver incidencia</a>

        <div class="desc">
            <strong>Descripción:</strong>
            <div>{{ $inc->descripcion }}</div>
        </div>
    </div>

    <div class="footer">
        Este correo fue enviado automáticamente por el sistema de incidencias de CONAPDIS.
    </div>
</div>
</body>
</html>
