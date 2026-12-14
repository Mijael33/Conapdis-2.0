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
            padding:30px;
            margin-top:-50px;
            font-size:13px;
        }
        .espacio-superior {
       
            padding-left:30px;
        }

        .ajustar-interlineado {
            line-height: 1.2;
            /* Valor predeterminado, se puede ajustar */
        }
        .table-cell{
            font-size:13px;
        }
    </style>
</head>

<body>
    {{-- Encabezado/Cintillo desde settings --}}
    @include('admin.pdf._pdf_header')

     <h2 style="text-align:center;color:black;font-size:20px;line-height:0;margin-top:5%">CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD</h2>
    <h5 style="text-align:center;color:black;font-size:14px;line-height:0">BOLETA SANCIONATORIA Nº 1</h5>
      <h6 class="espacio-superior"><b>Expediente N. º  {{ str_pad(optional($data)->id, max(3, strlen((string)optional($data)->id)), '0', STR_PAD_LEFT) }}</b></h6>

    <div id="seccion-justificada">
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
        <p class="ajustar-interlineado">Hoy, {{ $fechaFormateada }}, dando cumplimiento a lo establecido a lo establecido en los artículos 68 (numerales 1,10,11,12); 71 (numerales 7, 8) y 72 (numerales 9, 10)
        de la Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad , posterior a
        la revisión de la Boleta de Ordenamiento que conforma el expediente administrativo, signado bajo el N° : <strong>{{ optional($data->empresa)->expedient_id }}</strong>, instruido por él o la fiscal actuante: <strong>{{ optional($data->fosUser)->first_name }}</strong> adscrito (a) a la Gerencia de Fiscalización del Consejo Nacional para las Personas con Discapacidad (CONAPDIS),
        cédula de identidad N.º <strong>{{ optional($data->fosUser)->cedula }}</strong> , Providencia N.º {{ optional($data->fosUser)->providence_administrative }} , actuando en contra del sujeto pasivo: <strong>{{ optional($data->empresa)->nombre }}</strong>, inscrita ante el Registro de Información Fiscal, (R.I.F.) N.º <strong>{{ optional($data->empresa)->rif }}</strong> domiciliada en <strong>{{ optional($data->empresa)->direccion }}</strong> ,correo : <strong>{{ optional($data->empresa)->correo_electronico }}</strong> , teléfono: <strong>{{ optional($data->empresa)->telefono1 }}</strong> considerando los hechos investigados y los supuestos jurídicos establecidos en la Ley Orgánica para la
        Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad, se pasa a concluir las siguientes
        infracciones y sanciones correspondientes por la vulneración de los siguientes artículos 32,33,36,56 </p>

        <p class="ajustar-interlineado">Art. 32 Derecho al Trabajo. <strong>( X )</strong> / Art. 33 Ley Regulatoria. <strong>( X )</strong> / Art. 36 Inclusión. <strong>( X )</strong></p>

        <p class="ajustar-interlineado">Quedando establecido que, por las razones y basamentos expuestos resulta en consecuencia, procedente las siguientes sanciones: </p>

       
        <ul>
            <li>
                <p class="ajustar-interlineado">
                    Sanción por la cantidad de <strong>{{ optional($data)->total_fine_amount }}  (MMV-BCV)</strong> , por incumplimiento de los artículos <strong>32,33 y 36</strong> de la Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad
                </p>
            </li>
        </ul>

        <p class="ajustar-interlineado">La razón social denominada <strong>{{ optional($data->empresa)->nombre }}</strong> R.I.F. Nº <strong>{{ optional($data->empresa)->rif }}</strong>, deberá pagar la Cantidad de <strong>{{ optional($data)->total_fine_amount }}  (MMV-BCV)</strong> que  serán destinados al financiamiento de los programas, proyectos y propuestas que se realicen en la materia, según los artículos 87, 88 de la Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad.</p>

        <p class="ajustar-interlineado">Así mismo, para el pago de la multa el infractor tendrá un plazo de 5 días hábiles contados a partir de la presente notificación, el comprobante de pago debe ser consignado ante la Gerencia de Fiscalización o enviarlo al siguiente correo: sancionesconapdis@gmail.com. </p>

        <p class="ajustar-interlineado">Dado Firmado y sellado en el Despacho del Consejo Nacional para Personas con Discapacidad, en Caracas el dia {{ $fechaFormateada }}. Notifíquese a las partes y déjese copia del presente Instrumento.</p>

    
    </div>
      
    <div class="table">
            <p style="text-align:center;font-size:13px;" class="ajustar-interlineado" >Msc. Aurelix Johana Salcedo Medina <br> Presidenta del Consejo Nacional para las Personas con Discapacidad <br> Gaceta oficial N° 43.314 de fecha 10 de febrero de 2026 <br> Sello Troquelado</p>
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
            @php
                $cargoId = $data['empresa']->cargo_representante_legal ?? null;
                $cargoNombre = 'No definido';
                if (isset($cargos) && is_iterable($cargos)) {
                    $cargo = collect($cargos)->firstWhere('id', $cargoId);
                    if ($cargo && isset($cargo->name)) {
                        $cargoNombre = $cargo->name;
                    }
                }
            @endphp

            <div class="table-cell">
                <strong>Cargo que Ocupa: </strong> {{ $cargoNombre }}
            </div>
        </div>
    </div>
    </div>
    
    {{-- Pie de página desde settings --}}
    @include('admin.pdf._pdf_footer')
</body>

</html>