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
        @include('admin.pdf._pdf_header')
    </div>
    <div class="row" style="text-align:right; margin:0;">
      <!--   <img src="https://nyqikc.stripocdn.email/content/guids/CABINET_db1444fba00d00e33902f29c637df731/images/logo_cuadrado.png" alt="" width="30"><br> -->
        <span style="font-size: 10px; text-align:center">RIF: G200006838</span>
    </div>

    <div class="row notif">
    <h5 style="text-align:center">PROVIDENCIA ADMINISTRATIVA Nro. {{ $data['correlativo'] ?? '' }}</h5>
    <p style="font-size:14px;text-align:center;margin-top:-10px;"> CARACAS, {{ $data['fecha_actual'] ?? '' }} <br> 166º, 213º Y 26º</p>  
    </div>


    <div class="row" style="margin-top:-20px;">
        <p style="text-align:justify;padding:10px;line-height:1.1;font-size:13px"><strong> SOC. SORAIDA
                RAMÍREZ OSORIO,</strong> venezolana, mayor de edad, de este domicilio y titular de la Cédula de Identidad N°
            V-10.074.531, designada mediante Decreto Presidencial N° 1551 de fecha 22 de diciembre de 2014,
            publicado en la Gaceta Oficial de la República Bolivariana de Venezuela N° 40.567 de fecha 22 de
            diciembre de 2014, en ejercicio de las atribuciones que le confiere el artículo 72, numerales 3 y 9 de la
            Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad, y
            actuando en sujeción al artículo 81 de la Constitución de la República Bolivariana de Venezuela, Gaceta
            Oficial Extraordinaria N° 36.860 de fecha 30 de diciembre de 1.999, y en concordancia con los artículos
            3, 8 y 34 del Decreto con Rango, Valor y Fuerza de Ley Orgánica de la Administración Pública, Gaceta
            Oficial de la República Bolivariana de Venezuela N° 6.147 Extraordinario de fecha 17 de noviembre de
            2014,
        </p>
    </div>
    <h5 style="text-align:center;margin-top:-15px;">RESUELVE</h5>

    <div class="row" style="margin-top:-25px;">
        <p style="text-align:justify;padding:10px;line-height:1.1;font-size:13px">Autorizar al ciudadano: <strong>{{ optional($data['user'] ?? null)->first_name }} {{ optional($data['user'] ?? null)->last_name }}</strong>, titular de la Cédula de Identidad número: V-
            <strong>{{ optional($data['user'] ?? null)->cedula }}</strong>, para que en su carácter de Fiscal, adscrito a la Gerencia de Fiscalización e
            Inspección del Consejo Nacional para las Personas con Discapacidad (CONAPDIS), para que
            proceda a practicar in situ, inspección que permita la verificación del cumplimiento de las
            obligaciones por parte de la empresa: <strong>{{ optional($data['busine'] ?? null)->nombre }}</strong>, Rif: <strong>{{ optional($data['busine'] ?? null)->rif }}</strong>,
            domiciliada en: <strong>{{ optional($data['busine'] ?? null)->direccion }}</strong>, en relación con lo dispuesto
            en los artículos 28, 30, 31, 32, 33, 36, 37, 48, 49, 51, 54, 56, 89, 90, 91, 94, 95, 96, 97, 98, 101,
            102, 103, 104, 105, 106 de la Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de
            las Personas con Discapacidad; por lo que se insta a cumplir con el deber de proporcionar la
            mayor colaboración a dicho funcionario para el desarrollo de la Inspección, de acuerdo con lo
            establecido en el ordenamiento legal vigente.<br>
            La presente Providencia Administrativa inicia su vigencia a partir de la fecha de su
            otorgamiento, y faculta al fiscal según lo establecido en los artículos 77 y 78 de la Ley Orgánica
            para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad a exigir el
            cumplimiento de las disposiciones y garantías de las normas vigentes en materia de
            accesibilidad e inserción, así como imponer las sanciones administrativas que se deriven de
            transgresión a las disposiciones de la Ley ejusdem.<br>
            A los fines legales consiguientes, se emiten dos (2) ejemplares a un mismo tenor y a un solo
            efecto, los cuales deberán ser debidamente firmados y sellados por el representante legal del
            sujeto pasivo, quedando uno de estos ejemplares en poder del mismo como constancia de
            notificación.<br>
            Dada, firmada y sellada en la Presidencia del Consejo Nacional Para las Personas con
            Discapacidad (CONAPDIS), {{ optional($data['busine'] ?? null)->created_at?->locale('es')->isoFormat('D [día del mes de] MMMM [de] YYYY') }}.
        </p>
    </div><br>
    <div class="row notif">
        <p style="font-size:14px;text-align:center;margin-top:-10px;">SOC. SORAIDA RAMÍREZ OSORIO<br>
            Presidenta del Consejo Nacional para las Personas con Discapacidad<br>
            Decreto Presidencial N. º 1551 de fecha 22/12/2014<br>
            Gaceta Oficial N. º 40.567 de fecha 22/12/2014
        </p>
    </div>
    <div class="row">
        <p style="text-align:justify;padding:10px;line-height:1.1;font-size:12px">
            Sujeto Pasivo: {{ optional($data['busine'] ?? null)->nombre }}<br>
            Nombre y Apellido: {{ optional($data['busine'] ?? null)->nombres_representante_legal }} {{ optional($data['busine'] ?? null)->apellidos_representante_legal }}<br>
            C.I: {{ optional($data['busine'] ?? null)->cedula_representante_legal }}<br>
            Cargo: {{ optional(optional($data['busine'] ?? null)->position)->nombre }}<br>
            Teléfono: {{ optional($data['busine'] ?? null)->telefono1_representante_legal }}<br>
            Fecha: {{ optional($data['busine'] ?? null)->created_at }}<br>
            Firma: ____________________<br>
            Sello:
        </p>
    </div>
    <!-- <div class="mt-1 parrafo">
        @include('admin.pdf._pdf_footer')
    </div> -->
</body>

</html>