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

@extends('admin.mail.layouts.card')

@section('page_title', 'Boleta Sancionatoria')

@section('content')
    <p style="text-align:justify; margin:0 0 12px 0;">Se notifica a la empresa empresa: <strong>{{ $data['empresa']->nombre }}</strong>, Rif: <strong>{{ $data['empresa']->rif }}</strong>, domiciliada en: <strong>{{ $data['empresa']->direccion }}</strong>, descargar el archivo adjunto a este correo electrónico, donde se encuentra la Boleta Sancionatoria.</p>
    <p style="text-align:justify; margin:0 0 12px 0;">De conformidad con lo establecido en el artículo 49 de la Ley Orgánica de Personas con Discapacidad, se le informa que la presente boleta sancionatoria ha sido emitida por la Comisión de Fiscalización del Consejo Nacional para las Personas con Discapacidad (CONAPDIS), en virtud de la verificación de incumplimiento a las disposiciones establecidas en la Ley Orgánica de Personas con Discapacidad y su Reglamento.</p>
    <p style="text-align:justify; margin:0;">Se hace un llamado a la empresa para que regularice su situación a la brevedad posible.</p>

    <div style="margin-top:16px; font-size:12px; text-align:center;">
        <strong>Sede de la Gerencia de Fiscalización:</strong> Av Urdaneta Centro Financiero Latino Piso 25 Oficina de Fiscalización. fiscalizacionconapdis2023@gmail.com. /
        <strong>Sede de Presidencia Conapdis:</strong> Av Casanova con Calle Villaflor. Edificio Centro Profesional del Este. Piso Mezzanina. Sector el Recreo, Caracas Distrito Capital. Zona Postal 1050. Números Telefónicos: (0212) 762.00.39 / 762.96.45 www.conapdis.gob.ve/ presidenciaconapdis@gmail.com  @conapdis
    </div>
@endsection