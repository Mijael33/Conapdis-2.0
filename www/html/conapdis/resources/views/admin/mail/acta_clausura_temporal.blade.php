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
    </style>
</head>

<body>
    <div class="row" style="text-align:center; margin-top:0;">
        <img style="object-fit: cover;" src="{{ asset('images/cabecera.png') }}" width="700" alt="">
    </div>
    <div class="row notif">
        <h2 style="text-align:center;margin-top:15px;">ACTA DE CLAUSURA TEMPORAL</h2>
        <!--     <img src="https://nyqikc.stripocdn.email/content/guids/CABINET_db1444fba00d00e33902f29c637df731/images/logo_cuadrado.png" alt="" width="30"> -->
        <h5 style="text-align:center;margin-top:-10px;">EL CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD (CONAPDIS) ACTUANDO DE CONFORMIDAD CON LO ESTABLECIDO EN</h5>
        <p style="font-size:12px;text-align:center;margin-top:-10px;"> La Constitución de la República Bolivariana de Venezuela año 1999 – Artículo 81.
            Convención Sobre los Derechos de las Personas con Discapacidad año 2006 – Artículo 9.y
            Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad G.O. E, N° 6.817- 27/06/2024
        </p>
    </div>
    <span style="font-size:14px">ACTA N° : {{ $correlative }}</span><br>
    <table style="width:100%">
        <tr>
            <th style="font-size:14px" class="td-center" colspan="12"><span style="font-size:10px;">1. </span>REGISTRO DEL ACTA DE CIERRE TEMPORAL:</th>
        </tr>

        <tr>
            <td colspan="4" class=" bold"><span style="font-size:10px;">1.1 </span> Expediente: {{ $busine->expedient->num_expedient ?? '' }}</td>
            <td colspan="4" class=" bold"><span style="font-size:10px;">1.2 </span> Fecha: {{ $busine->created_at->format('d/m/Y') ?? '' }}</td>
            <td colspan="4" class=" bold"><span style="font-size:10px;">1.3 </span> Hora: {{ $busine->created_at->format('H:i') ?? '' }}</td>
        </tr>
        <tr>
            <th style="font-size:14px" class="td-center" colspan="12"><span style="font-size:10px;">2. </span>DATOS DEL SUJETO PASIVO O RAZON SOCIAL</th>
        </tr>
        <tr>
            <td colspan="8" class=" bold"><span style="font-size:10px;">2.1 </span>Razón Social: {{ $busine->nombre ?? '' }}</td>
            <td colspan="4" class=" bold"><span style="font-size:10px;">2.2 </span> R.I.F. {{ $busine->rif ?? '' }}</td>

        </tr>
        <tr>
            <td colspan="8" class=" bold"><span style="font-size:10px;">2.3 </span>Teléfonos: {{ $busine->telefono1 ?? '' }}</td>
            <td colspan="4" class=" bold"><span style="font-size:10px;">2.4 </span>E-mail {{ $busine->correo_electronico ?? '' }}</td>

        </tr>
        <tr>
            <th class="td-center" colspan="12"><span style="font-size:10px;">2.5 </span>Ubicación de la sede:</th>
        </tr>
        <tr>
            <td colspan="12" class="text-center">{{ $busine->direccion ?? '' }}</td>
        </tr>
    </table>
<!--     <div class="row">
        <p style="text-align:justify;padding:10px;line-height:1.1;font-size:12px">Hoy, ________________de ________del_______, verificada la Boleta de Ordenamiento N°________ de
            fecha:_______________ realizada por el Fiscal actuante _______________________________, adscrito
            a la Gerencia de Fiscalización del Consejo Nacional para las Personas con Discapacidad, dirigida al
            sujeto pasivo _________________________________________________________________inscrita
            ante el registro de información fiscal (RIF) N°:__________________, y transcurrido el plazo de _______
            días para cumplir con los requerimientos ordenados en la inspección, se procede a realizar el cierre
            temporal del acuerdo a lo establecido en el artículo 89 numeral 2 de la Ley Orgánica para la Inclusión,
            Igualdad y Desarrollo Integral de las Personas con Discapacidad y demas normativas vigentes.
            Se procede a la clausura temporal del sujeto pasivo, por setenta y dos (72) horas, iniciando desde fecha:
            __________________hora: _________________, hasta el _______________, hora: _______,
        </p>
    </div> -->

    <!-- <table style="width:100%">
        <tr>
            <th style="font-size:14px" class="td-center" colspan="8">DATOS DEL ADMINISTRADO(A)</th>
        </tr>
        <tr>
            <th colspan="2" class="text-center" style="text-align:center">Nombre (s):</th>
            <th colspan="4" class="text-center" style="text-align:center">Apellido (s):</th>
            <th colspan="2" class="text-center" style="text-align:center">C. I. N°:</th>
        </tr>
        <tr>
            <td colspan="2" class="text-center" style="text-align:center"></td>
            <td colspan="4" class="text-center" style="text-align:center"></td>
            <td colspan="2" class="text-center" style="text-align:center"></td>
        </tr>
        <tr>
            <td colspan="2" class=" bold" colspan="2" style="height: 50px;text-align:center">Cargo: </td>
            <td colspan="4" class=" bold text-center" style="text-align:center">Firma</td>
            <td colspan="2" class=" bold text-center" style="text-align:center">Impresión Dactilar:</td>
        </tr>
        <tr>
            <th style="font-size:14px" class="td-center" colspan="8">DATOS DEL FISCAL ACTUANTE:</th>
        </tr>
        <tr>
            <th colspan="2" class="text-center" style="text-align:center">Nombre (s):</th>
            <th colspan="4" class="text-center" style="text-align:center">Apellido (s):</th>
            <th colspan="2" class="text-center" style="text-align:center">C. I. N°:</th>
        </tr>
        <tr>
            <td colspan="2" class="text-center" style="text-align:center"></td>
            <td colspan="4" class="text-center" style="text-align:center"></td>
            <td colspan="2" class="text-center" style="text-align:center"></td>
        </tr>

        <tr>
            <td class=" bold" colspan="2" style="height: 50px;text-align:center">Cargo: </td>
            <td colspan="4" class=" bold text-center" style="text-align:center">Firma</td>
            <td colspan="2" class=" bold text-center" style="text-align:center">Sello Humedo</td>
        </tr>
        <tr>
            <td colspan="4" style="text-align:center">Providencia Administrativa N°: </td>
            <td colspan="4" style="text-align:center">Fecha y Hora : </td>
        </tr>
    </table> -->



    <div class="mt-2 parrafo">
        <p style="text-align: center;font-size: 12px; "><span style="text-decoration:underline;">Gerencia de Fiscalización: </span> Centro Financiero Latino Av. Urdaneta piso 25. Caracas
            CONAPDIS: Av. Casanova con Calle Villa Flor. Edificio Centro Profesional del Este. Piso Mezzanina 1. Oficina Edificio Anexo.
            Sector El Recreo, Caracas Distrito Capital. Zona Postal 1050.Números telefónicos: (0212) 762.00.39 / 762.96.45
            www.conapdis.gob.ve / fiscalizacionconapdis2023@gmail.com / @conapdis
        </p>
    </div>
</body>

</html>