<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Providencia Administrativa</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            padding: 100px;
        }

        .notif {
            margin-top: -20px;
        }

        table {
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 5px;
        }

        @media print {
            @page {
                size: A4;
                margin: 2cm;
            }
        }
    </style>
</head>

<body>
    <div class="row" style="text-align:center; margin-top:0;">
        @include('admin.mail.partials.embed_image', [
            'candidates' => ['logo.png', 'logo_actual.png', 'cabecera.png'],
            'alt' => 'Logo CONAPDIS',
            'width' => 200,
            'style' => 'object-fit: cover;'
        ])
    </div>
    <div class="row" style="text-align:right; margin:0;">
        @include('admin.mail.partials.embed_image', [
            'candidates' => ['logo_cuadrado.png', 'logo.png'],
            'alt' => 'Logo CONAPDIS',
            'width' => 30
        ])<br>
        <span style="font-size: 10px; text-align:center">RIF: G200006838</span>
    </div>

    <div class="row notif">
        <h4 style="text-align:center;">CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD</h4>
    </div>


    <div class="row" style="margin-top:-25px;">
        <p style="text-align:justify;padding:10px;line-height:1.5;font-size:13px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Se notifica a la empresa empresa: <strong>{{ $busine->nombre }}</strong>, Rif: <strong>{{ $busine->rif }}</strong>,
            domiciliada en: <strong>{{ $busine->direccion }}</strong>, descargar el archivo adjunto a este correo electrónico, donde se encuentra el acta de cierre temporal Nro. 0XX-2025</p>
        
    </div><br>
    <div class="mt-1 parrafo">
        <p style="text-align: center;font-size: 12px; "><strong>Sede de la Gerencia de Fiscalización:</strong> Av Urdaneta Centro Financiero Latino Piso 25 Oficina de Fiscalización. fiscalizacionconapdis2023@gmail.com. / 
<strong>Sede de Presidencia Conapdis:</strong> Av Casanova con Calle Villaflor. Edificio Centro Profesional del Este. Piso Mezzanina. Sector el Recreo, Caracas Distrito Capital. Zona Postal 1050. Números Telefónicos: (0212) 762.00.39 / 762.96.45 www.conapdis.gob.ve/ presidenciaconapdis@gmail.com  @conapdis
        </p>
    </div>
</body>
@extends('admin.mail.layouts.card')

@section('page_title', 'Acta de Cierre Temporal')

@section('content')
    <p style="text-align:justify; margin:0 0 12px 0;">Se notifica a la empresa empresa: <strong>{{ $busine->nombre }}</strong>, Rif: <strong>{{ $busine->rif }}</strong>, domiciliada en: <strong>{{ $busine->direccion }}</strong>, descargar el archivo adjunto a este correo electrónico, donde se encuentra el acta de cierre temporal Nro. 0XX-2025.</p>

    <div style="margin-top:16px; font-size:12px; text-align:center;">
        <strong>Sede de la Gerencia de Fiscalización:</strong> Av Urdaneta Centro Financiero Latino Piso 25 Oficina de Fiscalización. fiscalizacionconapdis2023@gmail.com. /
        <strong>Sede de Presidencia Conapdis:</strong> Av Casanova con Calle Villaflor. Edificio Centro Profesional del Este. Piso Mezzanina. Sector el Recreo, Caracas Distrito Capital. Zona Postal 1050. Números Telefónicos: (0212) 762.00.39 / 762.96.45 www.conapdis.gob.ve/ presidenciaconapdis@gmail.com  @conapdis
    </div>
@endsection