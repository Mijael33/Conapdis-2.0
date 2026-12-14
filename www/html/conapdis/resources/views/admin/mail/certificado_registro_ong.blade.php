<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ONG Registrada con Exito</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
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

        .parrafo {
            position: fixed;
            /* Esto lo fija con respecto a la ventana del navegador */
            bottom: 0;
        }

        .qr-container {
            position: fixed;
            right: 30px;
            bottom: 110px; /* por encima del pie de página */
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="row" style="text-align:center; margin-top:0;">
        <img style="object-fit: cover;" src="{{ asset('images/cabecera.png') }}" width="700" alt="">
    </div>
    <div class="row" style="text-align:right; margin-top:-25px">
        <h4 style="text-align:center;color:#CCCCCC">CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD</h4>
        <h5 style="text-align:center;font-size:10px;margin-top:-25px;color:#CCCCCC">101 años de la Guerra de la Federación - 213 años de la Declaración de Independencia - 25 años de la Revolución Bolivariana</h5>
    </div><br>

    <div class="row notif">
        <h2 style="text-align:center;">CONSTANCIA ELECTRÓNICA DE REGISTRO ONG/ENTE/FUNDACIONES</h2>
    </div>
    <div style="text-align:center;margin-top:5px;">
        <p style="font-size:13px;margin:0;background-color:#f5f5f5;padding:8px;border-radius:4px;display:inline-block;max-width:92%;font-style:italic;">NOTA: "Este documento digital cuenta con plena validez de verificación mediante su código Qr. No obstante, se aclara que esta constancia no es un instrumento para tramitar ayudas económicas o aportes financieros en nombre del Consejo Nacional para las Personas con Discapacidad (CONAPDIS)."</p>
    </div>
   
    <div class="row" style="margin-top:-20px;">
        <p style="text-align:justify;padding:10px;line-height:1.1;font-size:13px;padding:20px;">El Consejo Nacional para Personas con Discapacidad (CONAPDIS)
            certifica que esta organización: <span style="font-weight:bold;text-transform:uppercase;">{{ $data['name'] ?? '' }}</span> <span style="font-weight:bold;text-transform:uppercase;">({{ $data['rif'] ?? '' }})</span> se encuentra registrada en el SISTEMA CONAPDIS. Este registro se realiza en cumplimiento con el artículo 36 (Registro Único Nacional) y el artículo 84 (Organizaciones de Personas con Discapacidad) de la Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad.
        </p>
    </div>
    <h5 style="text-align:right;margin-top:-15px;">Número de Registro: {{$data['id'] ?? ''}}</h5><br>
    <table style="width:100%">
        <tr>
            <td colspan="6" class="bold"> Rif:</td>
            <td colspan="6">{{ $data['rif'] ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="6" class="bold"> Razón Social: </td>
            <td colspan="6">{{ $data['name'] ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="6">Tipo de Organización Social:</td>
            <td colspan="6">{{ $data['tipo_organizacion_social'] ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="3" class="bold">Objeto:</td>
            <td colspan="9">{{ $data['object'] ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="3" class="bold"> Fecha de Registro:</td>
            <td colspan="3">{{  $data['fecha_registro'] ?? '' }}</td>
            <td colspan="3" class="bold"> Estado: </td>
            <td colspan="3">{{ $data['state'] ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="3" class="bold"> Municipio:</td>
            <td colspan="3">{{ $data['municipality'] ?? '' }}</td>
            <td colspan="3" class="bold"> Parroquia: </td>
            <td colspan="3">{{ $data['parishe'] ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="3" class="bold">Dirección:</td>
            <td colspan="9">{{ $data['address'] ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="3" class="bold"> Correo Electrónico:</td>
            <td colspan="9">{{ $data["email"] ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="3" class="bold"> Teléfono Celular (1):</td>
            <td colspan="3">{{ $data['phone_1'] ?? '' }}</td>
            <td colspan="3" class="bold"> Teléfono Celular (2): </td>
            <td colspan="3">{{ $data['phone_2'] ?? '' }}</td>
        </tr>
    </table><br>
    <div style="margin-top:20px; font-family: Arial, sans-serif; color: #333333; line-height: 1.4; text-align: center;">
        <div style="position: relative; width: 48%; display: inline-block; vertical-align: bottom; text-align: center; padding-right: 1%; /* Espacio entre columnas */">
            @if(!empty($data['presidenta_signature']))
                <div style="position:absolute; left:0; right:0; top:-1cm; text-align:center;">
                    <img src="{{ $data['presidenta_signature'] }}" alt="Firma Presidenta" style="height:60px; opacity:0.95;">
                </div>
            @endif
            <p style="font-size:14px; text-align:center; margin-bottom: 5px; margin-top: 0;">______________________________________</p>
            <p style="font-size:14px; text-align:center; margin-top:-10px; margin-bottom: 0;">
                {{ $data['presidenta_nombre'] ?? 'Presidenta' }}<br>
                {{ $data['presidenta_profesion'] ?? '' }}<br>
                Presidenta de CONAPDIS<br>
                {{ $data['presidenta_decreto'] ?? '' }}<br>
                {{ $data['presidenta_gaceta'] ?? '' }}
            </p>
        </div>
        <div style="width: 48%; display: inline-block; vertical-align: bottom; text-align: center; padding-left: 1%; /* Espacio entre columnas */"></div>
    </div>

    @if(!empty($data['qr_base64']))
        <div class="qr-container">
            <img src="{{ $data['qr_base64'] }}" alt="Código QR" width="140" height="140" style="display:block; border:0; outline:none; text-decoration:none;">
        </div>
    @endif
    <div class="mt-1 parrafo">
        <p style="text-align: center;font-size: 12px; "><strong>Sede de la Gerencia de Fiscalización:</strong> Av Urdaneta Centro Financiero Latino Piso 25 Oficina de Fiscalización. fiscalizacionconapdis2023@gmail.com. / 
<strong>Sede de Presidencia Conapdis:</strong> Av Casanova con Calle Villaflor. Edificio Centro Profesional del Este. Piso Mezzanina. Sector el Recreo, Caracas Distrito Capital. Zona Postal 1050. Números Telefónicos: (0212) 762.00.39 / 762.96.45 www.conapdis.gob.ve/ presidenciaconapdis@gmail.com  @conapdis
        </p>
    </div>
</body>

</html>