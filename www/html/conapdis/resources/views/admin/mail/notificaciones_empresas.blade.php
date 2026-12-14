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
         
        }

        table {
            border-collapse: collapse;
            padding:30px;
            margin-top:-30px;
        }

        table,
        th,
        td {
            border: 1px solid black;
            font-size:13px;
        }

        th,
        td {
            padding: 5px;
        }
        .page_break {
            page-break-before: always;
        }
    </style>
</head>

<body>
    <div class="row" style="text-align:center; margin-top:0;">
         @include('admin.pdf._pdf_header')
    </div>
    <div class="row notif">
        <h2 style="text-align:center">NOTIFICACIÓN</h2>
        <h4 style="text-align:center;font-size:16px">TRAMITAR ANTE EL CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD
        (CONAPDIS), LA CERTIFICACIÓN DE CUMPLIMIENTO DE ACCESIBILIDAD, BUEN TRATO
        E INSERCIÓN LABORAL (ABI) DE PERSONAS CON DISCAPACIDAD PERMANENTE</h4>
        <p style="font-size:12px;text-align:center; padding:30px;margin-top:-35px;">
           Constitución de la República Bolivariana de Venezuela año 1999 – Artículo 81.
            Convención Sobre los Derechos de las Personas con Discapacidad año 2006 – Artículo 9.

            Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad - G.O. “Ext” N° 6.817- 27/06/2024

            Artículos:28,30,31,32,33,36,37,48,49,52,54,56,89,90,92,93,94,95,96,97,98,101,102,103,104,105,106.
        </p>
    </div>

    <table style="width:100%">
        <tr>
            <th style="font-size:14px" class="td-center" colspan="12"><span style="font-size:10px;">1. </span> DEL REGISTRO DE NOTIFICACIÓN:</th>
        </tr>

        <tr>
            <td colspan="6" class=" bold"><span style="font-size:10px;">1.1 </span> N° de Control:</td>
             <td colspan="6">{{ sprintf('%03d', (optional($notificationbusine ?? null)->id) ?? 0) }}</td>
        </tr>
    
        <tr>
            <th class="td-center" colspan="12"><span style="font-size:10px;">2. </span>DATOS DE LA SEDE DE LA UNIDAD DE FISCALIZACIÓN:</th>
        </tr>
        <tr>
            <td colspan="4" class=" bold"><span style="font-size:10px;">2.1 </span> Región:</td>
            <td colspan="4" class=" bold"><span style="font-size:10px;">2.2 </span> Estado: </td>
            <td colspan="4" class=" bold"><span style="font-size:10px;">2.3 </span> Municipio:</td>
        </tr>
        <tr>
            <td colspan="4">{{ optional(optional($data['busine'] ?? null)->state)->nombre }}</td>
            <td colspan="4" class="text-center">{{ optional(optional($data['busine'] ?? null)->state)->nombre }}</td>
            <td colspan="4" class="text-center">{{ optional(optional($data['busine'] ?? null)->municipality)->nombre }}</td>
        </tr>
        <tr>
            <td colspan="12">Ubicación de la sede: {{ optional($data['busine'] ?? null)->direccion }}</td>
        </tr>
        <tr>
            <th class="td-center" colspan="12"><span style="font-size:10px;">3. </span>DE LA DENOMINACIÓN DE LA ENTIDAD DE TRABAJO NOTIFICADA:</th>
        </tr>
        <tr>
            <td colspan="12">{{ optional($data['busine'] ?? null)->nombre }}</td>
        </tr>
        <tr>
            <td colspan="12"><span style="font-size:10px;">3.1 </span><strong>Rif:</strong> {{ optional($data['busine'] ?? null)->rif }}</td>
        </tr>
        <tr>
            <th class="td-center" colspan="12"><span style="font-size:10px;">4. </span>DEL FISCAL ACTUANTE:</th>
        </tr>
        <tr>
            <td colspan="3" class=" bold"><span style="font-size:10px;">4.1 </span> Nombre:</td>
            <td colspan="3" class=" bold"><span style="font-size:10px;">4.2 </span> Apellido: </td>
            <td colspan="3" class=" bold"><span style="font-size:10px;">4.3 </span> Cédula:</td>
             <td colspan="3" class=" bold"><span style="font-size:10px;">4.3 </span> Providencia N°:</td>
        </tr>
        <tr>
            <td colspan="3" class=" bold"><span style="font-size:10px;"></span>{{ optional($notificationbusine->fosUser)->first_name}}</td>
            <td colspan="3" class=" bold"><span style="font-size:10px;"></span>{{ optional($notificationbusine->fosUser)->last_name}}</td>
            <td colspan="3" class=" bold"><span style="font-size:10px;"></span>{{ optional($notificationbusine->fosUser)->cedula}}</td>
             <td colspan="3" class=" bold"><span style="font-size:10px;"></span>{{ optional($notificationbusine->fosUser)->providence_administrative}}</td>
        </tr>

    </table>
    <div class="row">
        <p style="text-align:justify;padding:40px;line-height:1.2;font-size:13px"><strong>SE INICIÓ EL PROCEDIMIENTO DE OFICIO QUEDANDO EL REFERIDO SUJETO PASIVO
            NOTIFICADO.</strong> A partir del día siguiente a la presente Notificación se contará un plazo de siete
            (07) días hábiles para que el Sujeto Pasivo Notificado consigne ante el Consejo Nacional para
            las Personas con Discapacidad (CONAPDIS), la documentación requerida, para dar inicio al
            proceso de tramitación relativo a la CERTIFICACIÓN ABI. Anexándose para tal fin, lista de requisitos.
        </p>
    </div>
    <div class="page_break"></div>
    <div class="row">
        <h4>Debe cargar estos documentos en su sesión de Empresa:</h4>
    </div>
    <ul>
        @foreach(($data["document_requeriments"] ?? []) as $doc)
        <li><strong>{{ optional($doc ?? null)->title }}</strong></li>
        @endforeach
    </ul>
    <div class="mt-2 parrafo">
   @include('admin.pdf._pdf_footer')
    </div>
</body>

</html>