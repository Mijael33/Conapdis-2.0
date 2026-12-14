<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificación de Cita</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; margin:0; padding:0; background:#f7f7f9; }
        .container { max-width: 720px; margin: 0 auto; padding: 24px; }
        .card { background: #ffffff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); overflow: hidden; }
        .header { background: #00365e; color: #fff; padding: 18px 24px; }
        .brand { text-align:center; background: #0c4474; padding: 8px 0; }
        .content { padding: 24px; color:#2a2a2a; line-height:1.55; font-size: 14px; }
        .title { margin: 0 0 8px 0; font-size: 18px; }
        .subtitle { margin: 0 0 16px 0; color:#d9e6f2; font-size: 12px; letter-spacing: .4px; text-transform: uppercase; }
        .details { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .details th, .details td { text-align: left; padding: 10px 12px; font-size: 14px; }
        .details tr:nth-child(odd) { background: #f4f8fb; }
        .footer { padding: 18px 24px; background:#f1f5f9; color:#4b5563; font-size:12px; }
        .muted { color:#6b7280; }
        .center { text-align:center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="brand">
                @include('admin.mail.partials.embed_image', [
                    'candidates' => ['cabecera.png', 'logo.png', 'logo_actual.png'],
                    'alt' => 'CONAPDIS',
                    'style' => 'width:90%; object-fit:contain; box-shadow:0 3px 10px rgba(0,0,0,0.18); opacity:0.98;'
                ])
            </div>
            <div class="header">
                <div class="subtitle">Notificación de entrevista</div>
                <h1 class="title">Has sido aprobado(a) y citado(a) para una entrevista</h1>
            </div>
            <div class="content">
                <p>Hola,</p>
                <p>
                    Te informamos que has sido aprobado(a) para continuar en el proceso de selección
                    y cuentas con una <strong>cita programada</strong> con la empresa <strong>{{ $data['empresa'] ?? 'Empresa' }}</strong>
                    para el cargo <strong>{{ $data['cargo'] ?? 'Cargo' }}</strong>.
                </p>

                <table class="details">
                    <tr>
                        <th>Fecha</th>
                        <td>{{ $data['fecha'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>Hora</th>
                        <td>{{ $data['hora'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>Modalidad</th>
                        <td>{{ $data['modalidad'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>Persona de contacto</th>
                        <td>{{ $data['contacto'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>Teléfono</th>
                        <td>{{ $data['telefono'] ?? '' }}</td>
                    </tr>
                </table>

                @if(!empty($data['observaciones']))
                    <p style="margin-top:16px;">
                        <strong>Observaciones:</strong> {{ $data['observaciones'] }}
                    </p>
                @endif

                <p class="muted" style="margin-top:16px;">
                    Si no puedes asistir o necesitas reprogramar, por favor comunica a la empresa con antelación.
                </p>
            </div>
            <div class="footer">
                <div class="center">
                    @include('admin.mail.partials.embed_image', [
                        'candidates' => ['logo_cuadrado.png', 'logo.png'],
                        'alt' => 'Logo CONAPDIS',
                        'width' => 36
                    ])
                </div>
                <p class="center" style="margin:8px 0 0;">
                    Consejo Nacional para las Personas con Discapacidad (CONAPDIS)
                </p>
                <p class="center muted" style="margin:4px 0 0;">RIF: G200006838 • www.conapdis.gob.ve • @conapdis</p>
            </div>
        </div>
    </div>
</body>
</html>
