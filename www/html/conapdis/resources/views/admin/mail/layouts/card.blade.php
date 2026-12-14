<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page_title', 'Notificación')</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; margin:0; padding:0; background:#f7f7f9; }
        .container { max-width: 720px; margin: 0 auto; padding: 24px; }
        .card { background: #ffffff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); overflow: hidden; }
        .header { background: #00365e; color: #fff; padding: 18px 24px; }
        .brand { text-align:center; background: #0c4474; padding: 8px 0; }
        .content { padding: 24px; color:#2a2a2a; line-height:1.55; font-size: 14px; }
        .title { margin: 0; font-size: 18px; }
        .footer { padding: 18px 24px; background:#f1f5f9; color:#4b5563; font-size:12px; }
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
                    'style' => 'width:90%; object-fit:contain; box-shadow:0 3px 10px rgba(0,0,0,0.25); opacity:0.90;border-radius:5px;'
                ])
            </div>
            <div class="header">
                <h1 class="title center">@yield('header_title', 'CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD')</h1>
            </div>
            <div class="content">
                @yield('content')
            </div>
            <div class="footer">
                <div class="center">
                    @include('admin.mail.partials.embed_image', [
                        'candidates' => ['logo_cuadrado.png', 'logo.png'],
                        'alt' => 'Logo CONAPDIS',
                        'width' => 36
                    ])
                </div>
                 <div style="margin-top:16px; font-size:12px; text-align:center;">
                    <strong>Sede de la Gerencia de Fiscalización:</strong> Av Urdaneta Centro Financiero Latino Piso 25 Oficina de Fiscalización. fiscalizacionconapdis2023@gmail.com. /
                    <strong>Sede de Presidencia Conapdis:</strong> Av Casanova con Calle Villaflor. Edificio Centro Profesional del Este. Piso Mezzanina. Sector el Recreo, Caracas Distrito Capital. Zona Postal 1050. Números Telefónicos: (0212) 762.00.39 / 762.96.45 www.conapdis.gob.ve/ presidenciaconapdis@gmail.com  @conapdis
                </div>
              
            </div>
        </div>
    </div>
</body>
</html>
