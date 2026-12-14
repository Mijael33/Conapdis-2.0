<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .center {
            text-align: center;
        }

        .font {
            font-size: 13px;
        }

        .justify {
            text-align: justify;
            text-justify: inter-word;
        }

        .titulo {

            font-weight: bold;
        }

        .nro-correlativo {
            color: red;
            font-size: 16px;
        }

        .derecha {
            text-align: left;

        }

        .izquierda {
            text-align: right;

        }

        .text-normal {
            font-size: 14px;
        }

        .text-medio {
            font-size: 12px;
        }

        .text-11 {
            font-size: 11px;
        }

        .text-small {
            font-size: 10px;
        }

        .text-9 {
            font-size: 9px;
        }

        .text-8 {
            font-size: 8px;
        }

        .espacio-superior {
            margin-top: -12px;
        }

        .espacio-superior-small {
            margin-top: 5px;
        }

        .ancho-medio {
            width: 50%;
        }

        .ancho-full {
            width: 100%;
        }

        .ancho-medio-alto {
            width: 75%;
        }

        .ancho-90 {
            width: 90%;
        }

        .table {
            border-collapse: collapse;
        }

        .borde {
            border: 1px solid #000;
        }

        .sin-borde {
            border: none;
        }

        .top {
            vertical-align: top;
        }

        .under-dotted {
            border-bottom: 1px dotted #000;
            text-decoration: none;
        }

        .content-1 {
            width: 5%;
        }

        .content-9 {
            width: 20%;
        }

        .sangria-1 {
            margin-left: 28px;
        }

        .sangria-2 {
            margin-left: 36px;
        }

        .sangria-3 {
            margin-left: 54px;
        }

        .sangria-sub {
            margin-left: 14px;

        }


        .page-break {
            page-break-before: always;
        }

        .table-center {
            margin: 0 auto;
        }

        .justify {
            text-align: justify;
        }

        td.justify {
            padding-left: 8px;
            padding-right: 8px;
        }

        .lineal {}

        .lineal>div {
            max-width: 91%;

        }

        .lineal>* {
            display: inline-block;
            vertical-align: top;
        }

        .sangria-lista {
            list-style-type: none;
            margin: 0;
            padding: 0;
            margin-bottom: 4px;
        }

        .sangria-lista>li {
            margin-top: 5px;
            padding-left: 10px;
            padding-right: 10px;
        }

        #seccion-justificada {
            text-align: justify;
        }

        .ajustar-interlineado {
            line-height: 1.2;
            /* Valor predeterminado, se puede ajustar */
        }

        .footer-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            /* Divide el contenedor en dos columnas iguales */
            gap: 10px;
            /* Espacio entre las columnas */
        }

        .footer-text {
            border: 1px solid #eeeeee;
            padding: 10px;
            text-align: center;
        }
    </style>
</head>

<body>
    {{-- Encabezado/Cintillo desde settings --}}
   @include('admin.pdf._pdf_header')

     <h2 style="text-align:center;color:black;font-size:20px;line-height:0;">CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD</h2>
    <h5 style="text-align:center;color:black;font-size:14px;line-height:0">BOLETA SANCIONATORIA Nº 2</h5>
       @php
        use Carbon\Carbon;
        setlocale(LC_TIME, 'es_ES.UTF-8');
        $fecha = optional($data)->current_date;
        $fechaFormateada = '';
        if ($fecha) {
        $fechaFormateada = Carbon::parse($fecha)->translatedFormat('d \d\e F \d\e Y');
        }
        // Declaración global de la variable $sancion
       
        @endphp

    <div style="text-align: justify;font-size:13px;padding:30px;margin-top:-40px" class="document">
        <p>Expediente N. <strong>{{ optional($data->empresa)->expedient_id }}</strong></p>
        <p>Hoy, 19 de Mayo de 2025, dando cumplimiento a lo establecido
            en los artículos 68 (numerales 1, 10, 11 y 12); 71 (numerales 7 y 8) y 72 (numerales 9 y 10) de la Ley
            Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad, posterior a
            la revisión de la Boleta de Ordenamiento que conforma el expediente administrativo, signado bajo el <strong>Nº {{ optional($data->empresa)->expedient_id }}</strong>, instruido por el o la Inspector (a), 
            actuante:  <strong>{{ optional($data->fosUser)->first_name }} {{ optional($data->fosUser)->last_name }}</strong> adscrito (a) a la Gerencia 
            de Fiscalización del Consejo Nacional para las Personas con Discapacidad (CONAPDIS), cédula de identidad N.º <strong>{{ optional($data->fosUser)->cedula }}</strong>, 
            Providencia N.º <strong>{{ optional($data->fosUser)->providence_administrative }}</strong>, actuando en contra del sujeto pasivo : <strong>{{ optional($data->empresa)->nombre }}</strong>,inscrita ante el Registro de Información Fiscal, (R.I.F.) N.º<strong>{{ optional($data->empresa)->rif }}</strong> domiciliada en <strong>{{ optional($data->empresa)->direccion }}</strong>,correo :<strong>{{ optional($data->empresa)->correo_electronico }}</strong> teléfono: {{ optional($data->empresa)->telefono1 }}</strong>, considerando los hechos investigados y los supuestos jurídicos establecidos en la Ley Orgánica para la
            Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad, se pasa a concluir las siguientes
            infracciones y sanciones correspondientes por la vulneración de los siguientes artículos
            28,29,30,31,38,47,48,49,50,51,52,53,54</p><br>

            <div style="margin: 10px 0;">
                <strong>Artículos Infringidos:</strong>
                <ul style="text-align:left; font-size:13px; margin-top:5px;">
                    @foreach($datadetail as $detalle)
                        <li>
                            <b style="font-size: 14px;">{{ $detalle['nombre_articulo'] ?? '' }}</b>
                            @if(isset($detalle['monto']))
                                - <span class="text-danger">{{ number_format($detalle['monto'], 2) }} (M.M.V.BCV)</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
       
        <p>Quedando establecido en la siguiente notificación sancionatoria que, por las razones y basamentos expuestos en el artículo 90, resulta en consecuencia procedente las siguientes sanciones:</p>
        <p>Sanción por la cantidad de <strong>{{ $data->total_fine_amount }} (M.M.V.BCV)</strong>, por incumplimiento de los Artículos antes mencionados.</p>
         <p class="ajustar-interlineado">La razón social denominada <strong>{{ optional($data->empresa)->nombre }}</strong> R.I.F. Nº <strong>{{ optional($data->empresa)->rif }}</strong>, deberá pagar la Cantidad de <strong>{{ optional($data)->total_fine_amount }}  (MMV-BCV)</strong> que  serán destinados al financiamiento de los programas, proyectos y propuestas que se realicen en la materia, según los artículos 87, 88 de la Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad.</p>

        <p class="ajustar-interlineado">Así mismo, para el pago de la multa el infractor tendrá un plazo de 5 días hábiles contados a partir de la presente notificación, el comprobante de pago debe ser consignado ante la Gerencia de Fiscalización o enviarlo al siguiente correo: sancionesconapdis@gmail.com. </p>

        <p class="ajustar-interlineado">Dado Firmado y sellado en el Despacho del Consejo Nacional para Personas con Discapacidad, en Caracas el dia {{ $fechaFormateada }}. Notifíquese a las partes y déjese copia del presente Instrumento.</p>
    
    <div class="table">
            <p style="text-align:center;font-size:13px;" class="ajustar-interlineado" >Lic. Aurelix Johana Salcedo Medina <br> Presidenta del Consejo Nacional para las Personas con Discapacidad <br> Gaceta oficial N° 43.314 de fecha 10 de febrero de 2026 <br> Sello Troquelado</p>
        <div class="table-row">
            <div class="table-cell">POR LA EMPRESA:</div>
        </div>
        <div class="table-row">
            <div class="table-cell"><strong>Nombre y Apellido:</strong> {{ optional($data->empresa)->nombres_representante_legal }} {{ optional($data->empresa)->apellidos_representante_legal }}</div>
        </div>
        <div class="table-row">
            <div class="table-cell"><strong>C.I:</strong> {{ optional($data->empresa)->cedula_representante_legal }}</div>
        </div>
        <div class="table-row">
            <div class="table-cell">
                <strong>Cargo que Ocupa: </strong> 
                {{ collect($cargos)->firstWhere('id', $data['empresa']->cargo_representante_legal)->name ?? 'No definido' }}
            </div>
        </div>
    </div>
    </div>
    </div>
    {{-- Pie de página desde settings --}}
    @include('admin.pdf._pdf_footer')
</body>

</html>