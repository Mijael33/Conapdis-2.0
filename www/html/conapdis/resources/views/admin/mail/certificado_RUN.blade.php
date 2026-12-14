<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empresa Registrada con Exito</title>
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
        <h2 style="text-align:center;">CONSTANCIA ELECTRÓNICA DE REGISTRO ÚNICO NACIONAL</h2>
    </div>


    <div class="row" style="margin-top:-20px;">
        <p style="text-align:justify;padding:10px;line-height:1.1;font-size:13px;padding:20px;">El Consejo Nacional para Personas con Discapacidad (CONAPDIS)
            certifica que esta entidad de trabajo: <span style="font-weight:bold;text-transform:uppercase;">{{ $data['busine']['nombre'] ?? '' }}</span> <span style="font-weight:bold;text-transform:uppercase;">({{ $data['busine']['rif'] ?? '' }})</span> se encuentra registrada en el SISTEMA CONAPDIS. Este registro se realiza en cumplimiento con el artículo 36 (Registro Único Nacional) y el artículo 56 (Organizaciones de Personas con Discapacidad) de la Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad.
        </p>
    </div>
    <h5 style="text-align:right;margin-top:-15px;">Número de Registro: {{$data['busine']['id'] ?? ''}}</h5><br>
    <table style="width:100%">
        <tr>
            <td colspan="6" class="bold"> Rif:</td>
            <td colspan="6">{{ $data['busine']['rif'] ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="6" class="bold"> Razón Social: </td>
            <td colspan="6">{{ $data['busine']['nombre'] ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="6" class="bold"> Tipo de Movimiento: </td>
            <td colspan="6">{{ $data['busine']['movement_type'] ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="6" class="bold">Objeto:</td>
            <td colspan="6">{{ $data['busine']['objeto_empresa'] ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="3" class="bold"> Fecha de Registro:</td>
            <td colspan="3">{{ $data['busine']['fecha_registro'] ?? '' }}</td>
            <td colspan="3" class="bold"> Estado: </td>
            <td colspan="3">{{ $data['busine']['estado']['nombre'] ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="3" class="bold"> Municipio:</td>
            <td colspan="3">{{ $data['busine']['municipio']['nombre'] ?? '' }}</td>
            <td colspan="3" class="bold"> Parroquia: </td>
            <td colspan="3">{{ $data['busine']['parroquia']['nombre'] ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="3" class="bold">Dirección:</td>
            <td colspan="9">{{ $data['busine']['direccion'] ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="3" class="bold"> Correo Electrónico:</td>
            <td colspan="9">{{ $data['busine']['correo_electronico_representante_legal'] ?? '' }}</td>
        </tr>
        <tr>
            <td colspan="3" class="bold"> Teléfono Celular (1):</td>
            <td colspan="3">{{ $data['busine']['telefono1'] ?? '' }}</td>
            <td colspan="3" class="bold"> Teléfono Celular (2): </td>
            <td colspan="3">{{ $data['busine']['telefono2'] ?? '' }}</td>
        </tr>
    </table><br>
    <div style="margin-top:20px; font-family: Arial, sans-serif; color: #333333; line-height: 1.4; text-align: center;">
        <div style="width: 48%; display: inline-block; vertical-align: bottom; text-align: center; padding-right: 1%; /* Espacio entre columnas */">
            <p style="font-size:14px; text-align:center; margin-bottom: 5px; margin-top: 0;">______________________________________</p>
            <p style="font-size:14px; text-align:center; margin-top:-10px; margin-bottom: 0;">
                SORAIDA RAMÍREZ OSORIO<br>
                Sociologa<br>
                Presidenta de CONAPDIS<br>
                Decreto Presidencial N. º 1551 de fecha 22/12/2014
                Gaceta Oficial N. º 40.567 de fecha 22/12/2014
            </p>
        </div>
        <div style="width: 48%; display: inline-block; vertical-align: bottom; text-align: center; padding-left: 1%; /* Espacio entre columnas */">
            <p style="text-align:center; margin-top: 0; margin-bottom: 0;">
                <img src="https://via.placeholder.com/120x120/000000/FFFFFF?text=QR+Code" alt="Código QR" width="120" height="120" style="display:block; border:0; outline:none; text-decoration:none; margin: 0 auto;">
            </p>
        </div>
    </div>
    <div class="mt-1 parrafo">
        <p style="text-align: center;font-size: 12px; "><strong>Sede de la Gerencia de Fiscalización:</strong> Av Urdaneta Centro Financiero Latino Piso 25 Oficina de Fiscalización. fiscalizacionconapdis2023@gmail.com. / 
<strong>Sede de Presidencia Conapdis:</strong> Av Casanova con Calle Villaflor. Edificio Centro Profesional del Este. Piso Mezzanina. Sector el Recreo, Caracas Distrito Capital. Zona Postal 1050. Números Telefónicos: (0212) 762.00.39 / 762.96.45 www.conapdis.gob.ve/ presidenciaconapdis@gmail.com  @conapdis
        </p>
    </div>
</body>

</html>