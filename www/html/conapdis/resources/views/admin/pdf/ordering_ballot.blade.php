

<html>
<head>
    <style>
       
        table th,
        table tr,
        table td {
        border: solid 1px;
        }
        
        table td{
            text-align: justify;
        }

         @page {
            margin-top: 0 !important;
            padding: 0 !important;
        }
        
        html {
            margin-top: 0 !important;
            padding: 0 !important;
        }
        
        body {
            margin-top: 0 !important;
            padding: 0 !important;
        }

        table {
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
            
        }

        .page_break {
            page-break-before: always;
        }

        table th,
        table tr,
        table td {
        border: solid 1px;
        padding: 2px 4px;
        }
        
        .header-container {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            page-break-inside: avoid;
            border: none !important;
            position: relative;
            top: 0;
        }
        .bold {
            font-weight: bold;
        }
        .td-center {
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .text-left {
            text-align: left;
        }
        
        /* Alinear todos los th a la izquierda por defecto */
        table th {
            text-align: left;
        }
        
        /* Eliminar márgenes de h3 dentro de celdas para que no aumenten la altura */
        table td h3,
        table th h3 {
            margin: 0;
            padding: 0;
            line-height: 1.2;
        }
    </style>
</head>
<body>
    {{-- Encabezado/Cintillo desde settings --}}
    <div class="header-container" style="margin: 0 !important; padding: 0 !important; width: 100% !important; page-break-inside: avoid;">
        @include('admin.pdf._pdf_header')
    </div>
    <!-- <h4 style="text-align:center">CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD</h4> -->
    
    <table style="table-layout: fixed; width: 100%; font-size: 12px;">
        <tr>
            <td colspan="8" style="font-size: 12px;text-align:center"><h1 >1.	BOLETA DE ORDENAMIENTO</h1></td>
        </tr>
        <tr>
                <td colspan="3" style="font-size: 12px;">BOLETA N°: <strong>{{$orderingBallot->num_boleta}}</strong></td>
                <td colspan="3" style="font-size: 12px;">Fecha : <strong>{{$orderingBallot->date}}</strong></td>
                <td colspan="2" style="font-size: 12px;">Hora : <strong>{{$orderingBallot->hour}}</strong></td>
            </tr>
        <tr>
            <td style="font-size: 12px;text-align:justify;padding:10px" colspan="8">SE PRACTICA INSPECCIÓN EN VIRTUD DE LO ESTABLECIDO EN EL ARTÍCULO 81 DE LA CONSTITUCIÓN DE LA 
                REPÚBLICA BOLÍVARIANA DE VENEZUELA; ARTÍCULO 9 DE LA CONVENCIÓN SOBRE LOS DERECHOS DE LAS PERSONAS CON DISCAPACIDAD; Y, LOS ARTÍCULOS 28, 29, 30, 31, 32, 33, 36, 
                37, 38, 47, 48, 49, 50, 51, 52, 53,54,56,89,90,91,92,93,94,95,96,97,98,102,103,104,105,106 DE LA LEY ORGÀNICA PARA LA INCLUSIÒN, IGUALDAD Y DESARROLLO INTEGRAL DE 
                LAS PERSONAS CON DISCAPACIDAD G.O. EXT N°6.817 DE FECHA 27/06/2024 </td>
            </tr>
            <tr>
                <th class="td-center" colspan="8"><h5>2. DE LOS DATOS DE LA INSPECCIÓN PRACTICADA SEGÚN GUÍA DE INSPECCIÓN:</h5></th>
            </tr>
            <tr>
            <td  colspan="2"  style="font-size: 14px;font-weight:bold;">a.	Expediente N°:</td>
            <td  colspan="4"  style="font-size: 14px;font-weight:bold;">b.	Solicitud de Inspección N°: </td>
            <td  colspan="2"  style="font-size: 14px;font-weight:bold;">c.	Unidad de Fiscalización:</td>
            </tr>
            <tr>
                <td colspan="2">{{ $guide->expedient_id }}</td>
                <td colspan="4" class="text-center">{{ $guide->id }}</td>
                <td colspan="2" class="text-center"> {{ optional($guide->inspection_unit)->name }} </td>
            </tr>
            <tr>
                <th class="td-center" colspan="8"><h5>3. DE LOS DATOS DEL SUJETO PASIVO O RAZÓN SOCIAL Y DIRECCIÓN:</h5></th>
            </tr>
            <tr>
                <td colspan="2"  style="font-size: 14px;font-weight:bold;"> a.	Razón Social:</td>
                <td colspan="4"  style="font-size: 14px;font-weight:bold;"> b.	Registro de Información Fiscal R.I.F.:</td>
                <td colspan="2"  style="font-size: 14px;font-weight:bold;"> c.	Denominación Comercial:</td>
            </tr>
            <tr>
                <td style="font-size: 12px;" colspan="2">{{ optional($orderingBallot->bussines)->nombre }}</td>
                <td style="font-size: 12px;" colspan="4">{{ optional($orderingBallot->bussines)->rif }}</td>
                <td style="font-size: 12px;" colspan="2">{{ optional($orderingBallot->bussines)->objeto_empresa }}</td>
            </tr>
     
        
            <tr>
                <td  style="font-size: 14px;font-weight:bold;" colspan="2">d.Región</td>
                <td  style="font-size: 14px;font-weight:bold;" colspan="2" >e.Estado</td>
                <td  style="font-size: 14px;font-weight:bold;" colspan="2" >f.Municipio</td>
                <td  style="font-size: 14px;font-weight:bold;" colspan="2" >g.Parroquia</td>         
            </tr>
            <tr>
                <td colspan="2">Venezuela</td>
                <td colspan="2">{{ optional(optional($orderingBallot->bussines)->state)->nombre }}</td>
                <td colspan="2">{{ optional(optional($orderingBallot->bussines)->municipality)->nombre }}</td>
                <td colspan="2">{{ optional(optional($orderingBallot->bussines)->parishe)->nombre }}</td>        
            </tr>
            <tr>
                <th class="td-center" colspan="8"><h5>4. DEL REPRESENTANTE LEGAL DEL SUJETO PASIVO  O RAZÓN SOCIAL</h5></th>
            </tr>
            <tr>
                <td colspan="2"  style="font-size: 14px;font-weight:bold;">4.1 Nombre(s)</td>
                <td colspan="2"  style="font-size: 14px;font-weight:bold;">4.2 Apellido(s)</td>
                <td colspan="2"  style="font-size: 14px;font-weight:bold;">4.3 C.I.N°</td>
                <td colspan="2"  style="font-size: 14px;font-weight:bold;">4.4 Cargo</td>
            </tr>
            <tr>
                <td colspan="2">{{ $guide->name_admin_designe ?? '' }}</td>
                <td colspan="2">{{ $guide->last_name_admin_designe ?? '' }}</td>
                <td colspan="2">{{ $guide->identity_card_admin ?? '' }}</td>
                <td colspan="2">{{ optional(optional($guide->bussines)->position)->nombre }}</td>
            </tr>
    </table>
    <table style="table-layout: fixed; width: 100%; font-size: 12px;">
        <tr>
            <th class="td-center" colspan="8">5. DE LOS DATOS DEL ADMINISTRADO (A) DESIGNADO (A) PARA EL ACOMPAÑAMIENTO DURANTE LA PRACTICA DE LA INSPECCIÓN:</th>
        </tr>
        <tr>
            <td colspan="2" class="bold">5.1 Nombre(s):</td>
            <td colspan="2" class="bold">5.2 Apellido(s):</td>
            <td colspan="4" class="bold">5.3 C.I.N°:</td>
        </tr>
        <tr>
            <td colspan="2">{{ optional($guide->user_id_inspector)->first_name }}</td>
            <td colspan="2">{{ optional($guide->user_id_inspector)->last_name }}</td>
            <td colspan="4">{{ optional($guide->user_id_inspector)->cedula }}</td>
        </tr>
        <tr>
            <td colspan="2" class="bold">5.4 Cargo :</td>
            <td colspan="2" class="bold">5.5 Telefono:</td>
            <td colspan="4" class="bold">5.6 Email:</td>
        </tr>
        <tr>
            <td colspan="2">{{ optional(optional($guide->user_id_inspector)->position)->nombre }}</td>
            <td colspan="2"></td>
            <td colspan="4">{{ ($guide->user_id_inspector) ? $guide->user_id_inspector->email : '' }}</td>
        </tr>
        <tr>
            <th class="td-center" colspan="8">6. DE LA CLASIFICACIÓN DE LA EDIFICACIÓN SEGÚN EL TIPO DE OCUPACIÓN</th>
        </tr>
        <tr>
            <td colspan="2">
                a. Comercial
                <input type="checkbox" :disabled="disabled" @if($guide->occupation_type_id == 1) checked @endif>
            </td>
            <td colspan="2">
                b. Industrial
                <input type="checkbox" :disabled="disabled" @if($guide->occupation_type_id == 2) checked @endif>
            </td>
            <td colspan="4">
                c. Oficinas
                <input type="checkbox" :disabled="disabled" @if($guide->occupation_type_id == 3) checked @endif>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                d. Educacional
                <input type="checkbox" :disabled="disabled" @if($guide->occupation_type_id == 4) checked @endif>
            </td>
            <td colspan="2">
                e. Recreativo
                <input type="checkbox" :disabled="disabled" @if($guide->occupation_type_id == 5) checked @endif>
            </td>
            <td colspan="4">
                f. Asistencial
                <input type="checkbox" :disabled="disabled" @if($guide->occupation_type_id == 6) checked @endif>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                g. Aloj. Turistico
                <input type="checkbox" :disabled="disabled" @if($guide->occupation_type_id == 7) checked @endif>
            </td>
            <td colspan="2">
                h. Sitio de Reunión
                <input type="checkbox" :disabled="disabled" @if($guide->occupation_type_id == 8) checked @endif>
            </td>
            <td colspan="4">
                i. Transporte y Estac.
                <input type="checkbox" :disabled="disabled" @if($guide->occupation_type_id == 9) checked @endif>
            </td>
        </tr>
    </table>
    {{-- Pie de página antes del salto --}}
    @include('admin.pdf._pdf_footer')
    
    {{-- Salto de página --}}
    <div class="page_break" style="page-break-before: always; margin-top: 0; padding-top: 0;"></div>
    
    {{-- Encabezado/Cintillo repetido en nueva página --}}
    <div class="header-container" style="margin: 0 !important; padding: 0 !important; width: 100% !important; page-break-inside: avoid;">
        @include('admin.pdf._pdf_header')
    </div>
    <table style="table-layout: fixed; width: 100%; font-size: 12px;">
        <tr>
            <th class="td-center" colspan="8">7. DEL EMPLEO PARA LAS PERSONAS CON DISCAPACIDAD – INSERCIÓN LABORAL</th>
        </tr>
        <tr>
            <td colspan="8" class="text-center" style="font-size:10px">Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad - G.O. N° 6.817 Extraordinaria - 27/06/2024
                Artículos: 32,33 y 36
            </td>

        </tr>
        <tr>
            <th class="td-center" colspan="8">7.1. De la Nómina Total:</th>
        </tr>
        <tr>
            <td colspan="2" class=" bold">a. Ejecutivos o ejecutivas:</td>
            <td colspan="2" class=" bold">b. Empleados o empleadas:</td>
            <td colspan="2" class=" bold">c. Obreros u obreras:</td>
            <td colspan="2" class=" bold">d. TOTAL NÓMINA (T.N.):</td>
        </tr>
        <tr>
            <td colspan="2">{{ optional($orderingBallot->guidelaborInsertion)->ejecutivos }}</td>
            <td colspan="2">{{ optional($orderingBallot->guidelaborInsertion)->empleados }}</td>
            <td colspan="2">{{ optional($orderingBallot->guidelaborInsertion)->obreros }}</td>
            <td colspan="2">{{ optional($orderingBallot->guidelaborInsertion)->total_nomina }}</td>
        </tr>
        <tr>
            <th class="td-center" colspan="8"> 7.2. Del 5% de las Personas con Discapacidad Permanente Incorporadas al Plantel de Trabajo</th>
        </tr>

        <tr>
            <td colspan="2" class="bold">a. De 20 a 39 (T.N.)</td>
            <td colspan="1" class="bold">b. De 40 a 59 (T.N.)</td>
            <td colspan="2" class="bold">c. De 60 a 79 (T.N.)</td>
            <td colspan="1" class="bold">d. De 80 a 99 (T.N.)</td>
            <td colspan="2" class="bold">e. De100 a 119 (T.N.)</td>
        </tr>
        <tr>
            <td colspan="2" class="check">
                <label for="vehicle1">Si</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($orderingBallot->guidelaborInsertion)->de_20_a_39 == "si") checked @endif>&nbsp;&nbsp;&nbsp;
                <label for="vehicle1">No</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($orderingBallot->guidelaborInsertion)->de_20_a_39 == "no") checked @endif>
            </td>
            <td colspan="1" class="check">
                <label for="vehicle1">Si</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($orderingBallot->guidelaborInsertion)->de_40_a_59 == "si") checked @endif >&nbsp;&nbsp;&nbsp;
                <label for="vehicle1">No</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($orderingBallot->guidelaborInsertion)->de_40_a_59 == "no") checked @endif>
            </td>
            <td colspan="2" class="check">
                <label for="vehicle1">Si</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($orderingBallot->guidelaborInsertion)->de_60_a_79 == "si") checked @endif>&nbsp;&nbsp;&nbsp;
                <label for="vehicle1">No</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($orderingBallot->guidelaborInsertion)->de_60_a_79 == "no") checked @endif>
            </td>
            <td colspan="1" class="check">
                <label for="vehicle1">Si</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($orderingBallot->guidelaborInsertion)->de_80_a_99 == "si") checked @endif>&nbsp;&nbsp;&nbsp;
                <label for="vehicle1">No</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($orderingBallot->guidelaborInsertion)->de_80_a_99 == "no") checked @endif>
            </td>
            <td colspan="2" class="check">
                <label for="vehicle1">Si</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($orderingBallot->guidelaborInsertion)->de_100_a_119 == "si") checked @endif>&nbsp;&nbsp;&nbsp;
                <label for="vehicle1">No</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if ($orderingBallot->guidelaborInsertion->de_100_a_119 == "no") checked @endif>
            </td>
        </tr>
        <tr>
            <td colspan="4">f. Si supera el número 119 del Total Nómina (T.N.) Especificar Número de Personas con Discapacidad Permanente Incorporadas al Plantel de Trabajo:</td>
            <td colspan="4" class="text-center">{{ $orderingBallot->guidelaborInsertion->supera_num_119 }}</td>
        </tr>
    </table>
    <table style="table-layout: fixed; width: 100%; font-size: 12px;">
        <tr>
            <th class="td-center" colspan="8"> 8. ATENCION PREFERENCIAL</th>
        </tr>
        <tr>
            <th class="td-center" colspan="8" style="font-size:10px">Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad - G.O. N° 6.817 Extraordinaria - 27/06/2024
                Artículo: 48</th>
        </tr>
        <tr>
            <td colspan="2" class=" bold">a. Pleno Acceso</td>
            <td colspan="2" class=" bold">b. Buen Trato</td>
            <td colspan="2" class=" bold">c. Debida Información</td>
            <td colspan="2" class=" bold">d. Agilidad en los Tramites </td>
        </tr>
        <tr>
            <td colspan="2" class="text-center"><input type="checkbox" :disabled="disabled" @if (optional($orderingBallot->guidePreferentialAttention)->pleno_acceso == 1) checked @endif></td>
            <td colspan="2" class="text-center"><input type="checkbox" :disabled="disabled" @if (optional($orderingBallot->guidePreferentialAttention)->buen_trato == 1) checked @endif></td>
            <td colspan="2" class="text-center"><input type="checkbox" :disabled="disabled" @if (optional($orderingBallot->guidePreferentialAttention)->debida_informacion == 1) checked @endif></td>
            <td colspan="2" class="text-center"><input type="checkbox" :disabled="disabled" @if (optional($orderingBallot->guidePreferentialAttention)->agilidad_en_los_tramites == 1) checked @endif></td>
        </tr>
         <tr>
            <th class="td-center" colspan="8">9.DEL REGISTRO DE TRABAJADORES (AS) CON DISCAPACIDAD ANTE EL CONAPDIS:</th>
        </tr>
        <tr>
            <th class="td-center" colspan="8" style="font-size:10px">Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad - G.O. N° 6.817- Extraordinaria 27/06/2024   Artículo: 56</th>
        </tr>
        <tr>
            <th colspan="8" style="font-size:10px">De la Información Trimestral Emitida al CONAPDIS sobre el Número de Trabajadores (as) con Discapacidad Empleados (as), Su Identidad, Tipo de Discapacidad y Actividad que desempeña cada uno (a):  </th>
        </tr>
        @php
            $decT1 = optional($declaraciones)->firstWhere('trimestre', 1);
            $decT2 = optional($declaraciones)->firstWhere('trimestre', 2);
            $decT3 = optional($declaraciones)->firstWhere('trimestre', 3);
            $decT4 = optional($declaraciones)->firstWhere('trimestre', 4);
        @endphp
        <tr>
            <td colspan="4">a. ¿El sujeto pasivo ha informado al CONAPDIS?</td>
            <td colspan="2">b. ¿Si? ( {{ (optional($orderingBallot->guideWorkerRegistration)->ha_informado_conapdis === 'si') ? 'X' : '' }} )</td>
            <td colspan="2">c. ¿No? ( {{ (optional($orderingBallot->guideWorkerRegistration)->ha_informado_conapdis === 'no') ? 'X' : '' }} )</td>
        </tr>
        <tr>
            <td colspan="2">d. Último (s) Período (s) informado:</td>
            <td colspan="2">e. Constancia del Primer Trimestre: {{ $decT1 ? '(X)' : '_____' }}</td>
            <td colspan="2">f. De Fecha: {{ $decT1 && $decT1->fecha_registro ? \Carbon\Carbon::parse($decT1->fecha_registro)->format('d/m/Y') : '__/___/____' }}</td>
            <td colspan="2"></td>
        </tr>
        <tr>
            <td colspan="2"></td>
            <td colspan="2">g.Constancia del Segundo Trimestre: {{ $decT2 ? '(X)' : '_____' }}</td>
            <td colspan="2">h.De Fecha: {{ $decT2 && $decT2->fecha_registro ? \Carbon\Carbon::parse($decT2->fecha_registro)->format('d/m/Y') : '__/___/____' }}</td>
            <td colspan="2"></td>
        </tr>
        <tr>
            <td colspan="2"></td>
            <td colspan="2">i.Constancia del Tercer Trimestre: {{ $decT3 ? '(X)' : '_____' }}</td>
            <td colspan="2">j.De Fecha: {{ $decT3 && $decT3->fecha_registro ? \Carbon\Carbon::parse($decT3->fecha_registro)->format('d/m/Y') : '__/___/____' }}</td>
            <td colspan="2"></td>
        </tr>
        <tr>
            <td colspan="2"></td>
            <td colspan="2">k.Constancia del Cuarto Trimestre: {{ $decT4 ? '(X)' : '_____' }}</td>
            <td colspan="2">l.De Fecha: {{ $decT4 && $decT4->fecha_registro ? \Carbon\Carbon::parse($decT4->fecha_registro)->format('d/m/Y') : '__/___/____' }}</td>
            <td colspan="2"></td>
        </tr>
    
        <tr>
            <th class="td-center" colspan="8">10. DE LAS NORMAS Y REGLAMENTACIONES TÉCNICAS DE ACCESIBILIDAD</th>
        </tr>
        <tr>
            <td style="font-size:12px;text-align:justify" colspan="8">&nbsp;<strong> > </strong>&nbsp; Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad - G.O. N° 6.817 Extraordinaria- 27/06/2024
                Artículo: 49</td>
        </tr>
        <tr>
            <td style="font-size:12px;text-align:justify" colspan="8">&nbsp;<strong> > </strong>&nbsp;Normas Covenin 2733:2004 Principios Generales para el Diseño, Proyecto, Construcción, Remodelación y Adecuación de
                Edificaciones para evitar las Barreras Físicas y que dichos espacios sean completamente Accesible y Transitable con
                Autonomía, Comodidad y Seguridad por las Personas.</td>
        </tr>
        <tr>
            <td style="font-size:12px;text-align:justify" colspan="8">&nbsp;<strong> > </strong>&nbsp;Normas que contienen disposiciones que al ser citadas por la Norma Venezolana  2733:2004 constituyen requisitos de
                esta. Referencia normativa citadas: COVENIN: 187:2003 – 3296; 3297; 3298; 3330:1997 (ISO 7239); – 3655; 3656; 3657; 3658
                y 3660:2001.</td>
        </tr>
        <tr>
            <td style="font-size:12px;text-align:justify" colspan="8">&nbsp;<strong> > </strong>&nbsp;Normas Internacionales que contienen disposiciones que al ser citadas por la Norma Venezolana  2733:2004, constituyen
                requisitos de esta hasta tanto sea publicada la Norma Venezolana Correspondiente.</td>
        </tr>
        <tr>
            <td style="font-size:12px;text-align:justify" colspan="8">&nbsp;<strong> > </strong>&nbsp;Hasta tanto sea publicada la Norma Venezolana correspondiente, aplicarán Normas y Reglamentaciones del Instituto Uruguayo
                de Normas Técnicas (UNIT) en materia de Accesibilidad al Medio Físico y Accesibilidad de la Tecnología de la Información.</td>
        </tr>
        <tr>
            <td style="font-size:12px;text-align:justify" colspan="8">&nbsp;<strong> > </strong>&nbsp;Toda edificación privada de uso público, debe cumplir con los requisitos mínimos establecidos en la Norma Técnica 
                Covenin 2733:2004 y demás normas referenciadas.</td>
        </tr>
    </table>
      {{-- Pie de página antes del salto --}}
    @include('admin.pdf._pdf_footer')
    
    {{-- Salto de página --}}
    <div class="page_break" style="page-break-before: always; margin-top: 0; padding-top: 0;"></div>
        {{-- Encabezado/Cintillo repetido en nueva página --}}
    <div class="header-container" style="margin: 0 !important; padding: 0 !important; width: 100% !important; page-break-inside: avoid;">
        @include('admin.pdf._pdf_header')
    </div>
    <table style="table-layout: fixed; width: 100%; font-size: 12px;">
        <tr>
            <th class="td-center" colspan="8">11. DE LA ACCESIBILIDAD PARA PERSONAS EN EDIFICACIONES</th>
        </tr>
        <tr>
            <th colspan="8" style="font-size:12px;"><strong>11.1. DE LAS DEFINICIONES:</strong> Para el propósito de esta Guía de Inspección se aplican la siguientes definiciones:</th>
        </tr>
        <tr>
            <th colspan="8" style="font-size:12px;text-align:justify">a. Accesibilidad: Es la condición de las edificaciones y su entorno urbano que garantiza y/o facilita a las personas su ingreso,
                el recorrido, su utilización y el egreso de las mismas en forma segura, autónoma y cómoda.</th>
        </tr>
        <tr>
            <th colspan="8" style="font-size:12px;text-align:justify">b. Accesibilidad Arquitectónica: La condición de las edificaciones que garantiza el acceso a todos los ambientes a las personas,
                sin obstáculos ni barreras, con seguridad y de manera cómoda.</th>
        </tr>
        <tr>
            <th colspan="8" style="font-size:12px;text-align:justify">c. Accesibilidad Urbana: La condición de los ambientes y entornos urbanos que garantizan el desenvolvimiento seguro, autónomo y cómodo de las personas en ellos. </th>
        </tr>
        <tr>
            <th colspan="8" style="font-size:12px;text-align:justify">d. Adecuación Urbanística: Es aquella que establece los requisitos mínimos del diseño y la modificación de las obras urbanas existentes para que sean accesibles a las personas.</th>
        </tr>
        <tr>
            <th colspan="8" style="font-size:12px;text-align:justify">e. Barreras Físicas: Todos aquellos obstáculos físicos, infranqueables, que limiten o impidan el normal desenvolvimiento o uso de los bienes y servicios por las personas. </th>
        </tr>
        <tr>
            <th colspan="8" style="font-size:12px;text-align:justify">f. Barreras Arquitectónicas: Barreras físicas en las edificaciones que dificulten limiten o impidan el desenvolvimiento y uso seguro, autónomo, normal y cómodo de las personas en ellos.</th>
        </tr>
        <tr>
            <th colspan="8" style="font-size:12px;text-align:justify">g. Barreras Urbanísticas: Barreras físicas en los ambientes y entornos urbanos, que dificultan, limitan o impidan el desenvolvimiento y uso seguro, autónomo, normal y cómodo de las personas en ellos.</th>
        </tr>
        <tr>
            <th colspan="8" style="font-size:12px;text-align:justify">h. Transitabilidad: Características de las vías de circulación en las edificaciones y en los espacios urbanos, que permiten el libre transito de las personas con seguridad y comodidad. </th>
        </tr>
        <tr>
            <th colspan="8" style="font-size:12px;text-align:justify">i. Edificaciones Privadas de Uso Público: Son edificaciones de propiedad privada pero destinadas al uso público tal es el caso de comercios, oficinas, centros educativos y recreativos
                (teatros, cines y sala de espectáculos), clubes, asistenciales, entre otras.</th>
        </tr>
    </table>

    <table style=" width: 100%; font-size: 12px;">
        <tr>
            <td colspan="2" class="bold">11.2. DE LOS REQUISITOS GENERALES DE ACCESIBILIDAD</td>
            <td class=" bold text-center">SI:</td>
            <td class=" bold text-center">NO:</td>
            <td class=" bold text-center">N/A </td>
        </tr>
        <tr>
            <td colspan="2">11.2.1. De las Aceras en las Salientes de la Edificación:
                ¿Deberá adecuar las salientes de la edificación de manera que se encuentren libres y sin obstáculos,
                lo que pudiera determinar barreras urbanísticas hacia el ambiente o entorno urbano?</td>
            <td class=" bold text-center">
                <input type="radio" :disabled="disabled" {{optional($orderingballotdetail)->aceras_salientes == "si" ? 'checked' : ''}}>
            </td>
            <td class=" bold text-center">
                <input type="radio" :disabled="disabled" {{optional($orderingballotdetail)->aceras_salientes == "no" ? 'checked' : ''}}>
            </td>
            <td class=" bold text-center">
                <input type="radio" :disabled="disabled" {{ optional($orderingballotdetail)->aceras_salientes == "na" ? 'checked' : ''}}>
            </td>
        </tr>
        <tr>
            <td colspan="2">11.2.2. De las Rampas en Aceras: ¿Deberá construir rampas que estén a nivel de las aceras o en los cruces de una acera a otra, así como también contar con rampas en las esquinas conforme a la Referencias Normativas de la Norma Técnica  COVENIN 2733:2004 - Diseño Norma COVENIN 3656?</td>
            <td class="bold text-center"><input type="radio" name="rampas_en_aceras" value="si" {{ optional($orderingballotdetail)->rampas_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
            <td class="bold text-center"><input type="radio" name="rampas_en_aceras" value="no" {{ optional($orderingballotdetail)->rampas_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
            <td class="bold text-center"><input type="radio" name="rampas_en_aceras" value="na" {{ optional($orderingballotdetail)->rampas_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
        </tr>
        <tr>
            <td colspan="2">11.2.3. Del ancho en Aceras:  Deberá construir, adecuar o mantener las aceras con un ancho mínimo libre 
                de 1,60 mts. sin obstáculos, ni ningún elemento (publicitario, poster o tensores, cabinas telefónicas, 
                ni cestas o recolectores de basuras, entre otros) que interrumpan el paso libre indicado. Según Norma COVENIN 2733-2004</td>
            <td class="bold text-center"><input type="radio" name="ancho_en_aceras" value="si" {{ optional($orderingballotdetail)->ancho_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
            <td class="bold text-center"><input type="radio" name="ancho_en_aceras" value="no" {{ optional($orderingballotdetail)->ancho_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
            <td class="bold text-center"><input type="radio" name="ancho_en_aceras" value="na" {{ optional($orderingballotdetail)->ancho_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
        </tr>
        <tr>
            <td colspan="2">11.2.4.Deberá adecuar la pendiente de la acera transversal y longitudinal máxima hasta 2%, y no
            debe existir descarga de lluvias, ni drenaje directamente sobre las mismas, Según Norma
            COVENIN 2733-2004.</td>
            <td class="bold text-center"><input type="radio" name="pendiente_en_aceras" value="si" {{ optional($orderingballotdetail)->pendiente_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
            <td class="bold text-center"><input type="radio" name="pendiente_en_aceras" value="no" {{ optional($orderingballotdetail)->pendiente_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
            <td class="bold text-center"><input type="radio" name="pendiente_en_aceras" value="na" {{ optional($orderingballotdetail)->pendiente_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
        </tr>
        <tr>
            <td colspan="2">11.2.5.Deberá modificar el pavimento de las aceras de una manera uniforme, exenta de irregularidades y antirresbalante, si el pavimento no fuera continuo las juntas no deben ser mayores a 1 cm, ni debe tener una profundidad mayor a 5 mm. Según Norma COVENIN 2733-2004.</td>
            <td class="bold text-center"><input type="radio" name="modificacion_pavimento_aceras" value="si" {{ optional($orderingballotdetail)->modificacion_pavimento_aceras == 'si' ? 'checked' : '' }} disabled></td>
            <td class="bold text-center"><input type="radio" name="modificacion_pavimento_aceras" value="no" {{ optional($orderingballotdetail)->modificacion_pavimento_aceras == 'no' ? 'checked' : '' }} disabled></td>
            <td class="bold text-center"><input type="radio" name="modificacion_pavimento_aceras" value="na" {{ optional($orderingballotdetail)->modificacion_pavimento_aceras == 'na' ? 'checked' : '' }} disabled></td>
        </tr>
        <tr>
            <td colspan="2">11.2.6.Deberá colocar convenientemente una franja de paso continuo de 85 cm de ancho, si por razones de contexto urbano de casco Históricos, las aceras estuvieran recubiertas con piezas cuya junta supera 1 cm y colocar un código de Alerta indicando mediante un cambio de textura en el acabado de 1 metro de largo en los bordes de aceras y cruces en las esquinas, Según Norma COVENIN 2733-2004.</td>
            <td class="bold text-center"><input type="radio" name="franjas_de_paso_aceras" value="si" {{ optional($orderingballotdetail)->franjas_de_paso_aceras == 'si' ? 'checked' : '' }} disabled></td>
            <td class="bold text-center"><input type="radio" name="franjas_de_paso_aceras" value="no" {{ optional($orderingballotdetail)->franjas_de_paso_aceras == 'no' ? 'checked' : '' }} disabled></td>
            <td class="bold text-center"><input type="radio" name="franjas_de_paso_aceras" value="na" {{ optional($orderingballotdetail)->franjas_de_paso_aceras == 'na' ? 'checked' : '' }} disabled></td>
        </tr>
        <tr>
            <td colspan="2">11.2.7.Deberá nivelar las tapas metálicas, de cemento u otro material colocadas sobre las aceras para que queden al ras de la superficie del pavimento y a su vez las tapas de tanquillas no podrán tener separaciones superiores a 1 centímetro, según Norma COVENIN 2733-2004</td>
            <td class="bold text-center"><input type="radio" name="tapas_en_aceras" value="si" {{ optional($orderingballotdetail)->tapas_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
            <td class="bold text-center"><input type="radio" name="tapas_en_aceras" value="no" {{ optional($orderingballotdetail)->tapas_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
            <td class="bold text-center"><input type="radio" name="tapas_en_aceras" value="na" {{ optional($orderingballotdetail)->tapas_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
        </tr>
        <tr>
            <td colspan="2">11.2.8. Se deberá disponer de rampas y plataforma de descanso que facilite la circulación de personas en sillas de ruedas en las aceras y en los corredores de uso públicos, cuando se presenten desniveles considerables, Según Norma COVENIN 2733-2004.</td>
            <td class="bold text-center"><input type="radio" name="plataforma_de_descanso_en_aceras" value="si" {{ optional($orderingballotdetail)->plataforma_de_descanso_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
            <td class="bold text-center"><input type="radio" name="plataforma_de_descanso_en_aceras" value="no" {{ optional($orderingballotdetail)->plataforma_de_descanso_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
            <td class="bold text-center"><input type="radio" name="plataforma_de_descanso_en_aceras" value="na" {{ optional($orderingballotdetail)->plataforma_de_descanso_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
        </tr>
        <tr>
            <td colspan="2">Deberá en caso de modificaciones y/o remodelaciones se admitirá un ancho mínimo de 0,90 metros. Todo diseño de la rampa debe ser conforme a lo establecido en la Norma COVENIN 3656.</td>
            <td class="bold text-center"><input type="radio" name="modificaciones_en_aceras" value="si" {{ optional($orderingballotdetail)->modificaciones_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
            <td class="bold text-center"><input type="radio" name="modificaciones_en_aceras" value="no" {{ optional($orderingballotdetail)->modificaciones_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
            <td class="bold text-center"><input type="radio" name="modificaciones_en_aceras" value="na" {{ optional($orderingballotdetail)->modificaciones_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
        </tr>
        
    </table>
    
    <table style=" width: 100%; font-size: 12px;">
        <thead>
            <tr>
                <td colspan="2" class="bold">11.3. DE LA SEÑALIZACIÓN DE ACCESIBILIDAD</td>
                <td class=" bold text-center">SI:</td>
                <td class=" bold text-center">NO:</td>
                <td class=" bold text-center">N/A </td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="2">Deberá colocar  señales  que  orienten  y  faciliten  la  transitabilidad  conforme  a  la Referencias Normativas de la Norma Técnica  COVENIN 2733:2004 - COVENIN 187; 330; 3296; 3297 y 3298</td>
                <td><input type="radio" name="edificaciones_senales" value="si" {{ optional($orderingballotdetail)->edificaciones_senales == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="edificaciones_senales" value="no" {{ optional($orderingballotdetail)->edificaciones_senales == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="edificaciones_senales" value="na" {{ optional($orderingballotdetail)->edificaciones_senales == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td colspan="2">Deberá colocar en los sitios visibles de los accesos de la edificación,  el símbolo internacional de accesibilidad </td>
                <td><input type="radio" name="simbolo_internacional_senalizacion" value="si" {{ optional($orderingballotdetail)->simbolo_internacional_senalizacion == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="simbolo_internacional_senalizacion" value="no" {{ optional($orderingballotdetail)->simbolo_internacional_senalizacion == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="simbolo_internacional_senalizacion" value="na" {{ optional($orderingballotdetail)->simbolo_internacional_senalizacion == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
        </tbody>
    </table>
          {{-- Pie de página antes del salto --}}
    @include('admin.pdf._pdf_footer')
    
    {{-- Salto de página --}}
    <div class="page_break" style="page-break-before: always; margin-top: 0; padding-top: 0;"></div>
        {{-- Encabezado/Cintillo repetido en nueva página --}}
    <div class="header-container" style="margin: 0 !important; padding: 0 !important; width: 100% !important; page-break-inside: avoid;">
        @include('admin.pdf._pdf_header')
    </div>

    <table style=" width: 100%; font-size: 12px;">
        <thead>
            <tr>
                <th ><h3>11.4. DE LOS ESTACIONAMIENTOS</h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>11.4.1. Deberá adecuar puestos de estacionamientos  para estacionar  vehículos  conducidos  o  que  transporten  personas  con  movilidad  reducida, cumpliendo   con   las   debidas   especificaciones   tales   como   dimensiones,   ubicación   y señalización  de  puestos;  conforme  a  lo  dispuesto  en  las  normas  y  reglamentaciones técnicas COVENIN  2733 y la Referencia Normativa de esta - COVENIN 187</td>
                <td><input type="radio" name="estacionamientos" value="si" {{ optional($orderingballotdetail)->estacionamientos == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="estacionamientos" value="no" {{ optional($orderingballotdetail)->estacionamientos == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="estacionamientos" value="na" {{ optional($orderingballotdetail)->estacionamientos == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td>11.4.2 Deberá colocar un cartel frente a cada uno de los puestos a que se hace referencia, como se muestra en la figura 9 de esta Ley, cuyas medidas no deben ser menores a 30 x 45 cm y ubicado a una altura no mayor de 1,80 metros ni menor a 1 metro, esto entre el nivel del piso y la parte superior del cartel. Conforme a lo dispuesto a la Norma COVENIN 187.</td>
                <td><input type="radio" name="cartel_referencia_estacionamiento" value="si" {{ optional($orderingballotdetail)->cartel_referencia_estacionamiento == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="cartel_referencia_estacionamiento" value="no" {{ optional($orderingballotdetail)->cartel_referencia_estacionamiento == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="cartel_referencia_estacionamiento" value="na" {{ optional($orderingballotdetail)->cartel_referencia_estacionamiento == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
        </tbody>
    </table>
    <table style=" width: 100%; font-size: 12px;">
        <thead>
            <tr>
                <th ><h3>11.5. EN LAS EDIFICACIONES<br> 11.5.1.De los Accesos: </h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>11.5.1.1. Deberá construir rampas  conjuntamente  con  escaleras  en  los desniveles entre la acera y la edificación a nivel de planta baja</td>
                <td><input type="radio" name="acceso_planta_baja" value="si" {{ optional($orderingballotdetail)->acceso_planta_baja == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="acceso_planta_baja" value="no" {{ optional($orderingballotdetail)->acceso_planta_baja == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="acceso_planta_baja" value="na" {{ optional($orderingballotdetail)->acceso_planta_baja == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>

            <tr>
                <td>11.5.1.2.Deberá construir rampas en la parte interna de la edificación conjuntamente con escaleras en los desniveles en la planta baja hasta los medios de circulación vertical</td>
                <td><input type="radio" name="acceso_pb_vertical" value="si" {{ optional($orderingballotdetail)->acceso_pb_vertical == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="acceso_pb_vertical" value="no" {{ optional($orderingballotdetail)->acceso_pb_vertical == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="acceso_pb_vertical" value="na" {{ optional($orderingballotdetail)->acceso_pb_vertical == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>

            <tr>
                <td>11.5.2.De  los  Pasillos:Deberá adecuar los pasillos para que cumplan con  las  especificaciones  y dimensiones tales como iluminación natural o artificial, ancho y extremo que permita el giro de  una  persona  en  silla  de  rueda,  entre  otras  especificaciones  que  deben  verificarse conforme a lo dispuesto en las reglamentaciones técnicas COVENIN  2733?</td>
                <td><input type="radio" name="de_los_pasillos" value="si" {{ optional($orderingballotdetail)->de_los_pasillos == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="de_los_pasillos" value="no" {{ optional($orderingballotdetail)->de_los_pasillos == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="de_los_pasillos" value="na" {{ optional($orderingballotdetail)->de_los_pasillos == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
            <tr>
                <td>11.5.3.Del ancho en  los  Pasillos:Deberá adecuar los pasillos con un ancho mínimo de 1,50 metros y en los extremos puede girar una persona en silla de rueda, y los extremos del pasillo  disponen de un diámetro libre mínimo de 1,50 metros. Según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="del_ancho_en_pasillos" value="si" {{ optional($orderingballotdetail)->del_ancho_en_pasillos == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="del_ancho_en_pasillos" value="no" {{ optional($orderingballotdetail)->del_ancho_en_pasillos == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="del_ancho_en_pasillos" value="na" {{ optional($orderingballotdetail)->del_ancho_en_pasillos == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
            <tr>
                <td>11.5.4.De la superficie en  los  Pisos:Deberá adecuar los pisos para que cuenten con una superficie lisa y anti resbalante, y con textura y/o color como código de Alerta en los ingresos a espacios, inicio y
                terminación de rampa, de escalera bordes, balcones, etc. Y deberá evitar el uso de
                alfombra sueltas y de pelo largo, de ser necesaria su colocación estas deben ser de pelo
                corto y adherida al piso, principalmente los bordes, véase también en la Norma COVENIN
                3655..</td>
                <td><input type="radio" name="de_la_superficie_en_los_pisos" value="si" {{ optional($orderingballotdetail)->de_la_superficie_en_los_pisos == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="de_la_superficie_en_los_pisos" value="no" {{ optional($orderingballotdetail)->de_la_superficie_en_los_pisos == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="de_la_superficie_en_los_pisos" value="na" {{ optional($orderingballotdetail)->de_la_superficie_en_los_pisos == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td>11.5.5. De  las  Escaleras:Deberá adecuar las escaleras para que cumplan con  las  dimensiones  y especificaciones  conforme  a  lo  dispuesto  en  las  normas  y  reglamentaciones  técnicas COVENIN  2733 y las Referencias Normativas de esta - COVENIN 3657, 3658, 187 y 3298?</td>
                <td><input type="radio" name="de_las_escaleras" value="si" {{ optional($orderingballotdetail)->de_las_escaleras == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="de_las_escaleras" value="no" {{ optional($orderingballotdetail)->de_las_escaleras == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="de_las_escaleras" value="na" {{ optional($orderingballotdetail)->de_las_escaleras == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td>11.5.6. Del ancho en Escaleras:Deberá adecuar las escaleras para que cuenten con un ancho mínimo de 1,20 metros, su huella entre 28 y 32 centímetro y su contra huella entre 14 y 18 centímetro, sin salientes.?  Según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="del_ancho_en_escaleras" value="si" {{ optional($orderingballotdetail)->del_ancho_en_escaleras == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="del_ancho_en_escaleras" value="no" {{ optional($orderingballotdetail)->del_ancho_en_escaleras == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="del_ancho_en_escaleras" value="na" {{ optional($orderingballotdetail)->del_ancho_en_escaleras == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
          
        </tbody>
    </table>
    
    <table style=" width: 100%; font-size: 12px;">
        <tr>
            <td>11.5.7. De los pasamanos en Escaleras:Deberá colocar pasamanos en las escaleras en toda su longitud y ambos sentidos de circulación, a una altura entre 80 y 90 centímetros, medidos entre la superficie del piso y con una separación de la pared de 5 centímetros, Según Norma COVENIN 2733-2004.</td>
            <td><input type="radio" name="pasamanos_en_escaleras" value="si" {{ optional($orderingballotdetail)->pasamanos_en_escaleras == 'si' ? 'checked' : '' }} disabled></td>
            <td><input type="radio" name="pasamanos_en_escaleras" value="no" {{ optional($orderingballotdetail)->pasamanos_en_escaleras == 'no' ? 'checked' : '' }} disabled></td>
            <td><input type="radio" name="pasamanos_en_escaleras" value="na" {{ optional($orderingballotdetail)->pasamanos_en_escaleras == 'na' ? 'checked' : '' }} disabled></td>
        </tr>
        <thead>
            <tr>
                <th ><h3>11.5.8.De las Barandas en Rampas y Escaleras</h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>Deberá adecuar las rampas y escaleras con barandas firmes, pasamanos con la altura de 80 y 90 cm., capacidad de carga ≥ 150 Kg y distanciamiento entre barras ≤ 15 cm. al menos en un sentido?</td>
                <td><input type="radio" name="de_las_barandas" value="si" {{ optional($orderingballotdetail)->de_las_barandas == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="de_las_barandas" value="no" {{ optional($orderingballotdetail)->de_las_barandas == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="de_las_barandas" value="na" {{ optional($orderingballotdetail)->de_las_barandas == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>

        </tbody>
    </table>
    <table style=" width: 100%; font-size: 12px;">
        <thead>
            <tr>
                <th ><h3>11.5.9.De las Puertas</h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>Deberá adecuar las puertas para permitir  el  paso  a  personas  en  silla  de  ruedas  cumpliendo  con  las  dimensiones  y  especificaciones de  las  puertas  tales  como  sistemas  manuales  de  apertura  y  cierre  y  umbrales,  conforme  a  lo dispuesto en las normas y reglamentaciones técnicas COVENIN  2733.  </td>
                <td><input type="radio" name="de_las_puertas" value="si" {{ optional($orderingballotdetail)->de_las_puertas == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="de_las_puertas" value="no" {{ optional($orderingballotdetail)->de_las_puertas == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="de_las_puertas" value="na" {{ optional($orderingballotdetail)->de_las_puertas == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>

        </tbody>
    </table>
    <table style=" width: 100%; font-size: 12px;">
        <thead>
            <tr>
                <th ><h3>11.5.10.De los Puntos de control:</h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>Deberá disponer de al menos un punto de control  con  las  dimensiones  de  ancho  mínimo  de  90  cm., de manera que  no  obstaculice  el  paso  de  una persona  en  silla  de  rueda  conforme  a  lo  dispuesto  en  las  normas  y  reglamentaciones  técnicas COVENIN  2733?.</td>
                <td><input type="radio" name="de_los_puntos_de_control" value="si" {{ optional($orderingballotdetail)->de_los_puntos_de_control == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="de_los_puntos_de_control" value="no" {{ optional($orderingballotdetail)->de_los_puntos_de_control == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="de_los_puntos_de_control" value="na" {{ optional($orderingballotdetail)->de_los_puntos_de_control == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>

        </tbody>
    </table>
    <table style=" width: 100%; font-size: 12px;">
        <thead>
            <tr>
                <th ><h3>11.5.11.De los Ascensores:</h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>Deberá adecuar los ascensores de manera que cumplan  con  las  dimensiones  y  especificaciones  de  los dispositivos tales como plataforma de cabina, puertas del ascensor, botón del panel control, botón de emergencia y de parada, botón de llamada en cada nivel, pasamanos en los cerramientos fijos y  dispositivos  y  luminosos;  conforme  a  lo  dispuesto  en  las  normas  y  reglamentaciones  técnicas COVENIN  2733 y referencia normativa de esta - /3656? </td>
                <td><input type="radio" name="de_los_ascensores" value="si" {{ optional($orderingballotdetail)->de_los_ascensores == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="de_los_ascensores" value="no" {{ optional($orderingballotdetail)->de_los_ascensores == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="de_los_ascensores" value="na" {{ optional($orderingballotdetail)->de_los_ascensores == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>

        </tbody>
    </table>
          {{-- Pie de página antes del salto --}}
    @include('admin.pdf._pdf_footer')
    
    {{-- Salto de página --}}
    <div class="page_break" style="page-break-before: always; margin-top: 0; padding-top: 0;"></div>
        {{-- Encabezado/Cintillo repetido en nueva página --}}
    <div class="header-container" style="margin: 0 !important; padding: 0 !important; width: 100% !important; page-break-inside: avoid;">
        @include('admin.pdf._pdf_header')
    </div>
    <table style=" width: 100%; font-size: 12px;">
        <thead>
            <tr>
                <th ><h3>11.5.12.De los Servicios Sanitarios:</h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>Deberá adecuar las salas de baño de manera que sean accesibles a una persona en silla de rueda de manera que su ocupante entre en el recinto, cierre la puerta, se dirija desde una posición  frontal  o  lateral  a  las  piezas  sanitarias  y  pueda  mantenerse  en  privado  conforme  a  lo dispuesto en las normas y reglamentaciones técnicas COVENIN  2733? </td>
                <td><input type="radio" name="de_los_servicios_sanitarios" value="si" {{ optional($orderingballotdetail)->de_los_servicios_sanitarios == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="de_los_servicios_sanitarios" value="no" {{ optional($orderingballotdetail)->de_los_servicios_sanitarios == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="de_los_servicios_sanitarios" value="na" {{ optional($orderingballotdetail)->de_los_servicios_sanitarios == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
            <tr>
                <td>11.5.12.1. Señalización:Deberá adecuar las  entradas  de  los  servicios  sanitarios  de  uso  público  de  la  edificación (accesibles a una persona en silla de ruedas) debe contar con el símbolo internacional de accesibilidad? </td>
                <td><input type="radio" name="senalizacion" value="si" {{ optional($orderingballotdetail)->senalizacion == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="senalizacion" value="no" {{ optional($orderingballotdetail)->senalizacion == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="senalizacion" value="na" {{ optional($orderingballotdetail)->senalizacion == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
            <tr>
                <td>11.5.12.2. Lavamanos:Deberá adecuar los lavamoanos de manera que cumplan con   las   dimensiones   y   especificaciones   o accesorios, de tal manera que permita su uso a personas en sillas de ruedas, conforme a lo dispuesto en las normas y reglamentaciones técnicas COVENIN  2733?</td>
                <td><input type="radio" name="lavamanos" value="si" {{ optional($orderingballotdetail)->lavamanos == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="lavamanos" value="no" {{ optional($orderingballotdetail)->lavamanos == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="lavamanos" value="na" {{ optional($orderingballotdetail)->lavamanos == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
        </tbody>
    </table>
    <table style=" width: 100%; font-size: 12px;">
         <tr>
                <td>11.5.12.3. Barras de Sostén:Todo recinto privado, accesibles a una persona en silla de ruedas, deberá contar con  barreras  de  sostén  y  cumplir  con  las  dimensiones  y  especificaciones conforme a lo dispuesto en las normas y reglamentaciones técnicas COVENIN  2733? </td>
                <td><input type="radio" name="barra_de_sosten" value="si" {{ optional($orderingballotdetail)->barra_de_sosten == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="barra_de_sosten" value="no" {{ optional($orderingballotdetail)->barra_de_sosten == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="barra_de_sosten" value="na" {{ optional($orderingballotdetail)->barra_de_sosten == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
            <tr>
                <td>11.5.12.4. Accesorios  Sanitarios:Los  accesorios  sanitarios  tales  como  dispensador  de  jabón, secador  de  manos,  dispensador  de  toallas  u  otros, deberán  estar  ubicados  a  una  altura  máxima de 1,00 m sobre el nivel del piso?</td>
                <td><input type="radio" name="accesorios_sanitarios" value="si" {{ optional($orderingballotdetail)->accesorios_sanitarios == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="accesorios_sanitarios" value="no" {{ optional($orderingballotdetail)->accesorios_sanitarios == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="accesorios_sanitarios" value="na" {{ optional($orderingballotdetail)->accesorios_sanitarios == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
            <tr>
                <td>11.5.12.5. Escusados  en  baño  de  uso  público:Deberá cumplir con los siguientes puntos: El  recinto  utilizable  por  la  persona  en  silla  de ruedas,  se  ubica  lo  más  lejos  posible  de  la  entrada  principal  del  sanitarios  y  cumple  las dimensiones  y  demás  especificaciones  tales  como  dimensiones  mínimas  del  recinto, ancho mínimo de la puerta, espacio lateral para la transferencia desde la silla de rueda al WC  así  como  el  espacio  de  giro  de  maniobra;  conforme  a  lo  dispuesto  en  las  normas  y reglamentaciones técnicas COVENIN  2733</td>
                <td><input type="radio" name="excusado_bano_publico" value="si" {{ optional($orderingballotdetail)->excusado_bano_publico == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="excusado_bano_publico" value="no" {{ optional($orderingballotdetail)->excusado_bano_publico == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="excusado_bano_publico" value="na" {{ optional($orderingballotdetail)->excusado_bano_publico == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
            <tr>
                <td>11.5.12.6. Urinarios:Deberá haber en cada sala de servicios de uso público para varones, uno urinarios que debe cumplir las siguientes especificaciones; 
                la distancia entre el borde superior de los urinarios y el piso no debe exceder de 45 centímetros, en urinarios colgados a la pared se deben instalar barras de sostén a cada lado del 
                artefacto sanitario. Un extremo de cada barra se debe fijar al piso y el otro, a la pared, ¿en lo dispuesto en las Normas y reglamentaciones técnicas (-2733)</td>
                <td><input type="radio" name="urinarios" value="si" {{ optional($orderingballotdetail)->urinarios == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="urinarios" value="no" {{ optional($orderingballotdetail)->urinarios == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="urinarios" value="na" {{ optional($orderingballotdetail)->urinarios == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
            <tr>
                <td>11.5.12.7. Duchas:Deberá ser de grifos preferiblemente tipo palanca, se recomienda la instalación de regadera tipo teléfono, el espacio de la ducha debe 
                ser suficiente de modo que una persona sentada en una silla de rueda pueda practicar su higiene con comodidad, debe instalarse barra de sostén en las paredes adyacentes con las mismas 
                especificaciones dadas para la barra de sostén. En los sectores de duchas dispuestos para el uso de personas con discapacidad no deben existir brocales ni ningún otro obstáculo en el piso, 
                el acceso a las duchas debe ser sin desniveles con pendiente suave hacia el drenaje y piso anti resbalante. Según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="duchas" value="si" {{ optional($orderingballotdetail)->duchas == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="duchas" value="no" {{ optional($orderingballotdetail)->duchas == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="duchas" value="na" {{ optional($orderingballotdetail)->duchas == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
        <thead>
            <tr>
                <th ><h3>11.5.9.Ventanas controles y accesorios en general.</h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>11.5.9.1. La altura de las cerraduras de ventanas, controles y accesorios : Debe existir ventanas con controles, cerraduras y accesorios a una altura comprendida 
                entre 0.50 y 1.20 metros para que puedan ser manipulados por los usuarios.</td>
                <td><input type="radio" name="altura_cerradura_ventanas" value="si" {{ optional($orderingballotdetail)->altura_cerradura_ventanas == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="altura_cerradura_ventanas" value="no" {{ optional($orderingballotdetail)->altura_cerradura_ventanas == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="altura_cerradura_ventanas" value="na" {{ optional($orderingballotdetail)->altura_cerradura_ventanas == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>

            <tr>
                <td> 11.5.10 TOMA   DE   ELECTRICIDAD,   DE   COMUNICACIONES   E   INTERRUPTORES   DE CIRCUITOS DE ILUMINACIÓN</td>
               <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
                
            </tr>

            <tr>
                <td>11.5.10.1. Las  tomas  de  electricidad  y  de  comunicaciones,  así  como  los  interruptores  de  los circuitos de iluminación deberan cumplir con las especificaciones y dimensiones conforme con lo dispuesto en la norma técnica COVENIN  2733? </td>
                <td><input type="radio" name="tomas_electricidad" value="si" {{ optional($orderingballotdetail)->tomas_electricidad == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="tomas_electricidad" value="no" {{ optional($orderingballotdetail)->tomas_electricidad == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="tomas_electricidad" value="na" {{ optional($orderingballotdetail)->tomas_electricidad == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
             <tr>
                <td> 11.5.11 PLAZAS Y PARQUES</td>
               <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
                
            </tr>
            <tr>
                <td> 11.5.11.1. Deberán existir rampas para superar desniveles u obstáculos con proximidad no mayor a 2 metros en las zonas de cominerías de plazas y parques, como se prescriben en la Norma COVENINI 3656.
                Deberá existir en las rampas no continuas, juntas que no mayores de 1 centímetro.
                Deberán colocar barandas en aquellas rampas o escaleras en la cual existe potencial peligro de caída.
                Deberá tener en los bancos brazos firmes en los extremos, con agarraderas de ancho o diámetro no menor de 3.5 centímetro, según la Norma COVENIN 2733-2004. </td>
                <td><input type="radio" name="rampas_plazas_parques" value="si" {{ optional($orderingballotdetail)->rampas_plazas_parques == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="rampas_plazas_parques" value="no" {{ optional($orderingballotdetail)->rampas_plazas_parques == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="rampas_plazas_parques" value="na" {{ optional($orderingballotdetail)->rampas_plazas_parques == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            </table>
                {{-- Pie de página antes del salto --}}
                @include('admin.pdf._pdf_footer')
                
                {{-- Salto de página --}}
                <div class="page_break" style="page-break-before: always; margin-top: 0; padding-top: 0;"></div>
                    {{-- Encabezado/Cintillo repetido en nueva página --}}
                <div class="header-container" style="margin: 0 !important; padding: 0 !important; width: 100% !important; page-break-inside: avoid;">
                    @include('admin.pdf._pdf_header')
                </div>
            <table style="font-size: 12px;" class="table table-striped">
                <tr>
                    <td> 11.5.11.2.Deben existir juntas en las rampas no continuas no mayores de 1 centímetro, y barandas en aquellas rampas o escaleras que exista potencial peligro de caída.</td>
                    <td><input type="radio" name="juntas_rampas" value="si" {{ optional($orderingballotdetail)->juntas_rampas == 'si' ? 'checked' : '' }} disabled></td>
                    <td><input type="radio" name="juntas_rampas" value="no" {{ optional($orderingballotdetail)->juntas_rampas == 'no' ? 'checked' : '' }} disabled></td>
                    <td><input type="radio" name="juntas_rampas" value="na" {{ optional($orderingballotdetail)->juntas_rampas == 'na' ? 'checked' : '' }} disabled></td>
                </tr>
                <tr>
                    <td> 11.5.11.3.los bancos deberan contar con brazos firmes en los extremos, con agarraderas de ancho o diámetro no menor de 3.5 centímetro, según la Norma COVENIN 2733-2004.?</td>
                    <td><input type="radio" name="bancos_en_plaza" value="si" {{ optional($orderingballotdetail)->bancos_en_plaza == 'si' ? 'checked' : '' }} disabled></td>
                    <td><input type="radio" name="bancos_en_plaza" value="no" {{ optional($orderingballotdetail)->bancos_en_plaza == 'no' ? 'checked' : '' }} disabled></td>
                    <td><input type="radio" name="bancos_en_plaza" value="na" {{ optional($orderingballotdetail)->bancos_en_plaza == 'na' ? 'checked' : '' }} disabled></td>
                </tr>
                <tr>
                    <td>11.5.12.   CENTROS  CULTURALES,  DE  ENTRETENIMIENTO  Y  SALA  DE  ESPECTACULOS PÚBLICOS </td>
                    <th >SI</th>
                    <th >NO</th>
                    <th >N/A</th>
                    
                </tr>
                <tr>
                    <td> 11.5.12.1.De ser un lugar de esparcimiento y recreación cerrado, tales como   teatros, cines, auditórium, entre otros, deberan tener reservados y demarcados lugares para la ubicación de  personas  en  silla  de  ruedas,  conforme  con  lo  dispuesto  en  la  norma  técnica  -2733</td>
                    <td><input type="radio" name="lugar_de_esparcimiento" value="si" {{ optional($orderingballotdetail)->lugar_de_esparcimiento == 'si' ? 'checked' : '' }} disabled></td>
                    <td><input type="radio" name="lugar_de_esparcimiento" value="no" {{ optional($orderingballotdetail)->lugar_de_esparcimiento == 'no' ? 'checked' : '' }} disabled></td>
                    <td><input type="radio" name="lugar_de_esparcimiento" value="na" {{ optional($orderingballotdetail)->lugar_de_esparcimiento == 'na' ? 'checked' : '' }} disabled></td>
                </tr>
                <tr>
                    <td>11.5.12.2.los lugares  para  las  personas  en  sillas  de  rueda deberan estar  ubicados  sobre zonas  horizontales  de  tal  manera  que,  permita  una  buena  visión  hacia  el  área  donde  se presenta  el  evento,  cumpliendo  así  las  características  conforme  con  lo  dispuesto  en  la norma técnica -2733?   </td>
                    <td><input type="radio" name="lugares_silla_rueda_vision" value="si" {{ optional($orderingballotdetail)->lugares_silla_rueda_vision == 'si' ? 'checked' : '' }} disabled></td>
                    <td><input type="radio" name="lugares_silla_rueda_vision" value="no" {{ optional($orderingballotdetail)->lugares_silla_rueda_vision == 'no' ? 'checked' : '' }} disabled></td>
                    <td><input type="radio" name="lugares_silla_rueda_vision" value="na" {{ optional($orderingballotdetail)->lugares_silla_rueda_vision == 'na' ? 'checked' : '' }} disabled></td>
                </tr>
                <tr>
                    <td>11.5.12.3.Deberá promover la participación de las personas con discapacidad en las actividades deportivas generales en todos los niveles, así como la oportunidad de organizar y desarrollar las actividades deportivas y recreativas específicas entre otras</td>
                    <td><input type="radio" name="participacion_discapacidad_deporte" value="si" {{ optional($orderingballotdetail)->participacion_discapacidad_deporte == 'si' ? 'checked' : '' }} disabled></td>
                    <td><input type="radio" name="participacion_discapacidad_deporte" value="no" {{ optional($orderingballotdetail)->participacion_discapacidad_deporte == 'no' ? 'checked' : '' }} disabled></td>
                    <td><input type="radio" name="participacion_discapacidad_deporte" value="na" {{ optional($orderingballotdetail)->participacion_discapacidad_deporte == 'na' ? 'checked' : '' }} disabled></td>
                </tr>
                <tr>
                    <td>11.5.12.4.Deberá promover la participación e inclusión de las personas con discapacidad en las actividades culturales y artísticas generales en todos los niveles para su beneficio y enriquecimiento de la sociedad</td>
                    <td><input type="radio" name="participacion_discapacidad_cultural" value="si" {{ optional($orderingballotdetail)->participacion_discapacidad_cultural == 'si' ? 'checked' : '' }} disabled></td>
                    <td><input type="radio" name="participacion_discapacidad_cultural" value="no" {{ optional($orderingballotdetail)->participacion_discapacidad_cultural == 'no' ? 'checked' : '' }} disabled></td>
                    <td><input type="radio" name="participacion_discapacidad_cultural" value="na" {{ optional($orderingballotdetail)->participacion_discapacidad_cultural == 'na' ? 'checked' : '' }} disabled></td>
                </tr>
                <tr>
                    <td>11.5.12.5.Deberá promover el esparcimiento y recreación en cuanto a el turismo accesible con un enfoque diferenciado</td>
                    <td><input type="radio" name="turismo_accesible" value="si" {{ optional($orderingballotdetail)->turismo_accesible == 'si' ? 'checked' : '' }} disabled></td>
                    <td><input type="radio" name="turismo_accesible" value="no" {{ optional($orderingballotdetail)->turismo_accesible == 'no' ? 'checked' : '' }} disabled></td>
                    <td><input type="radio" name="turismo_accesible" value="na" {{ optional($orderingballotdetail)->turismo_accesible == 'na' ? 'checked' : '' }} disabled></td>
                </tr>
        </tbody>
    </table>
    <table style=" width: 100%; font-size: 12px;">
        <thead>
            <tr>
                <th ><h3>11.5.13 PICTOGRAMAS</h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>  
            <tr>
                <td>• Persona con discapacidad motora (símbolo internacional de accesibilidad).
                    • Persona con discapacidad auditiva.
                    • Persona con discapacidad intelectual.
                    • Persona con discapacidad Visual.</td>
                <td><input type="radio" name="pictogramas" value="si" {{ optional($orderingballotdetail)->pictogramas == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="pictogramas" value="no" {{ optional($orderingballotdetail)->pictogramas == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="pictogramas" value="na" {{ optional($orderingballotdetail)->pictogramas == 'na' ? 'checked' : '' }} disabled></td>   
            </tr>
        </tbody>
    </table>
    <table style=" width: 100%; font-size: 12px;">
        <thead>
            <tr>
                <th ><h3>11.5.14 TRANSPORTE PÚBLICO</h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>11.5.14.1 Deberá disponer de (2) puestos adaptados para las personas con discapacidad, con
                seguridad de sujeción inmovilizadora, identificados con el símbolo internacional de accesibilidad.</td>
                <td><input type="radio" name="puestos_adaptados_discapacidad" value="si" {{ optional($orderingballotdetail)->puestos_adaptados_discapacidad == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="puestos_adaptados_discapacidad" value="no" {{ optional($orderingballotdetail)->puestos_adaptados_discapacidad == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="puestos_adaptados_discapacidad" value="na" {{ optional($orderingballotdetail)->puestos_adaptados_discapacidad == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td>11.5.14.2 Deberá contar con entradas directas a nivel de piso plano o en rampa y sistemas de elevación para facilitar el acceso a las personas con discapacidad.</td>
                <td><input type="radio" name="entradas_directas_discapacidad" value="si" {{ optional($orderingballotdetail)->entradas_directas_discapacidad == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="entradas_directas_discapacidad" value="no" {{ optional($orderingballotdetail)->entradas_directas_discapacidad == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="entradas_directas_discapacidad" value="na" {{ optional($orderingballotdetail)->entradas_directas_discapacidad == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td>11.5.14.3 Deberá disponer de un espacio para el traslado de las ayudas humanas o de las herramientas y dispositivos técnicos, entre otros de las personas con discapacidad.</td>
                <td><input type="radio" name="traslado_ayudas" value="si" {{ optional($orderingballotdetail)->traslado_ayudas == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="traslado_ayudas" value="no" {{ optional($orderingballotdetail)->traslado_ayudas == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="traslado_ayudas" value="na" {{ optional($orderingballotdetail)->traslado_ayudas == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td>11.5.14.4 Deberá disponer y mostrar de forma visible del símbolo internacional y la placa especial expedida por las autoridades competente</td>
                <td><input type="radio" name="simbolo_internacional" value="si" {{ optional($orderingballotdetail)->simbolo_internacional == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="simbolo_internacional" value="no" {{ optional($orderingballotdetail)->simbolo_internacional == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="simbolo_internacional" value="na" {{ optional($orderingballotdetail)->simbolo_internacional == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
        </tbody>
    </table>
     
    <table style=" width: 100%; font-size: 12px;">
        <thead>
            <tr>
                <th ><h3>11.5.15 ACCESIBILIDAD A SERVICIOS DE INFORMACIÓN, COMUNICACIÓN Y TECNOLOGIAS DE LA COMUNICACIONES.</h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>11.5.15.1 Deberá garantizar como medio de comunicación social, público, privado, comunitario o alternativo,  de forma obligatoria en su programación mensajes la promoción del respeto a los derechos humanos de las personas con discapacidad</td>
                <td><input type="radio" name="mensajes_promueven_respeto" value="si" {{ optional($orderingballotdetail)->mensajes_promueven_respeto == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="mensajes_promueven_respeto" value="no" {{ optional($orderingballotdetail)->mensajes_promueven_respeto == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="mensajes_promueven_respeto" value="na" {{ optional($orderingballotdetail)->mensajes_promueven_respeto == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td>11:5.15.2 Deberá promover el acceso de servicios de información, comunicaciones y de otro tipo incluidos
                los servicios electrónicos como también presentar subtítulos, traducción a la lengua de señas
                venezolana u otras medidas necesarias que garanticen la inclusión de personas con discapacidad
                auditiva, así como su adaptación a las nuevas tecnologías a fin de garantizar la inclusión de todas
                las personas con discapacidad</td>
                <td><input type="radio" name="acceso_servicios_inclusion_auditiva" value="si" {{ optional($orderingballotdetail)->acceso_servicios_inclusion_auditiva == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="acceso_servicios_inclusion_auditiva" value="no" {{ optional($orderingballotdetail)->acceso_servicios_inclusion_auditiva == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="acceso_servicios_inclusion_auditiva" value="na" {{ optional($orderingballotdetail)->acceso_servicios_inclusion_auditiva == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
        
        </tbody>
    </table>
          {{-- Pie de página antes del salto --}}
    @include('admin.pdf._pdf_footer')
    
    {{-- Salto de página --}}
    <div class="page_break" style="page-break-before: always; margin-top: 0; padding-top: 0;"></div>
        {{-- Encabezado/Cintillo repetido en nueva página --}}
    <div class="header-container" style="margin: 0 !important; padding: 0 !important; width: 100% !important; page-break-inside: avoid;">
        @include('admin.pdf._pdf_header')
    </div>
    <table style=" width: 100%; font-size: 12px;">
            <tr>
                <td>11:5.15.3 Deberá cumplir con la programación de servicios de televisión abierta y canales de producción nacional audiovisual que difundan de forma obligatoria campañas y mensajes dirigidos a la formación y concientización en materia de discapacidad, diariamente en horario todo usuario</td>
                <td><input type="radio" name="programacion_tv" value="si" {{ optional($orderingballotdetail)->programacion_tv == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="programacion_tv" value="no" {{ optional($orderingballotdetail)->programacion_tv == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="programacion_tv" value="na" {{ optional($orderingballotdetail)->programacion_tv == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
        <thead>
            <tr>
                <th ><h3>11.5.16. ANIMALES DE ASISTENCIA</h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>11.5.16.1 Deberá facilitar el acceso a las personas con discapacidad, que tienen como acompañantes animales entrenados y certificados para sus necesidades de apoyo y servicios</td>
                <td><input type="radio" name="animales_asistencia" value="si" {{ optional($orderingballotdetail)->animales_asistencia == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="animales_asistencia" value="no" {{ optional($orderingballotdetail)->animales_asistencia == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="animales_asistencia" value="na" {{ optional($orderingballotdetail)->animales_asistencia == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
        </tbody>
    </table>
    <table style=" width: 100%; font-size: 12px;">
        <thead>
            <tr>
                <th ><h3>11.5.17. EDUCACIÓN</h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>11.5.17.1 Deberá garantizar el derecho a la educación en cualquiera de sus niveles y modalidades sin
                ningún tipo de discriminación con equidad e igualdad de oportunidades, realizando los ajustes
                razonables acordes a las necesidades individuales entre otros.</td>
                <td><input type="radio" name="garantia_derecho_educacion" value="si" {{ optional($orderingballotdetail)->garantia_derecho_educacion == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="garantia_derecho_educacion" value="no" {{ optional($orderingballotdetail)->garantia_derecho_educacion == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="garantia_derecho_educacion" value="na" {{ optional($orderingballotdetail)->garantia_derecho_educacion == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td>11.5.17.2 la institución educativa en cualquiera de sus niveles deberá contar con las modalidades de
                    formación permanente del personal docente, asimismo intérpretes de lengua de señas venezolana
                    donde se tenga población con discapacidad auditiva y con sordoceguera, a los fines de satisfacer
                    sus necesidades comunicativas y educativas entre otros.</td>
                <td><input type="radio" name="niveles_de_modalidad_formacion" value="si" {{ optional($orderingballotdetail)->niveles_de_modalidad_formacion == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="niveles_de_modalidad_formacion" value="no" {{ optional($orderingballotdetail)->niveles_de_modalidad_formacion == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="niveles_de_modalidad_formacion" value="na" {{ optional($orderingballotdetail)->niveles_de_modalidad_formacion == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td>11.5.17.3 Deberá garantizar el ingreso del tres por ciento (3%) de total de sus plazas de las personas con discapacidad en cada carrera o programa nacional de formación entre otros</td>
                <td><input type="radio" name="tres_por_ciento" value="si" {{ optional($orderingballotdetail)->tres_por_ciento == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="tres_por_ciento" value="no" {{ optional($orderingballotdetail)->tres_por_ciento == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="tres_por_ciento" value="na" {{ optional($orderingballotdetail)->tres_por_ciento == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td>11.5.17.4 Deberá cumplir con programas y servicios interdisciplinarios que respondan a sus
                potencialidades y necesidades según su edad mental, con la finalidad de garantizar la atención
                educativa integral, entre otros.</td>
                <td><input type="radio" name="cumple_programas_servicios" value="si" {{ optional($orderingballotdetail)->cumple_programas_servicios == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="cumple_programas_servicios" value="no" {{ optional($orderingballotdetail)->cumple_programas_servicios == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="cumple_programas_servicios" value="na" {{ optional($orderingballotdetail)->cumple_programas_servicios == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
             <tr>
                <td><strong>LAPSO ESTABLECIDO PARA ADECUACIONES : </strong></td>
                <td colspan="3" style="text-align:center"><strong>{{ $orderingBallot->time_lapses }} días</strong></td>
            </tr>
        </tbody>
    </table>
 
    <table style="table-layout: fixed; width: 100%; font-size: 12px;">
        <tr>
            <th class="td-center" colspan="8"><h5>11.6	DE LOS DATOS DEL ADMINISTRADO (A) DESIGNADO (A):</h5></th>
        </tr>
        <tr>
            <th style="font-size: 14px;font-weight:bold" colspan="2">Nombre(s):</th>
            <th style="font-size: 14px;font-weight:bold" colspan="4">Apellido(s):</th>
            <th style="font-size: 14px;font-weight:bold" colspan="2">C. I. N°:</th>
        </tr>
        <tr>
            <td style="font-size: 12px;text-align:center" colspan="2">{{ optional(optional($orderingBallot->bussines)->guideInspection)->name_admin_designe }}</td>
            <td style="font-size: 12px;text-align:center" colspan="4">{{ optional(optional($orderingBallot->bussines)->guideInspection)->last_name_admin_designe }}</td>
            <td style="font-size: 12px;text-align:center" colspan="2">{{ optional(optional($orderingBallot->bussines)->guideInspection)->identity_card_admin }}</td>
        </tr>
        <tr>
            <th class="td-center" colspan="8"><h5>11.6.1	DE LOS DATOS DEL FUNCIONARIO FISCAL ACTUANTE:</h5></th>
        </tr>
        <tr>
            <th style="font-size: 14px;font-weight:bold" colspan="2">Nombre(s):</th>
            <th style="font-size: 14px;font-weight:bold" colspan="4">Apellido(s):</th>
            <th style="font-size: 14px;font-weight:bold" colspan="2">C. I. N°:</th>
        </tr>
        <tr>
            <td style="font-size: 12px;text-align:center" colspan="2">{{ optional($orderingBallot->inspector)->first_name }}</td>
            <td style="font-size: 12px;text-align:center" colspan="4">{{ optional($orderingBallot->inspector)->last_name }}</td>
            <td style="font-size: 12px;text-align:center" colspan="2">{{ optional($orderingBallot->inspector)->cedula }}</td>
        </tr>
        <tr>
            <td style="font-size: 14px; font-weight:bold;text-align:center" class=" bold"  colspan="2" style="height: 100px;">Cargo:</td>
            <td style="font-size: 14px; font-weight:bold;text-align:center"  colspan="4"   class=" bold text-center">Firma</td>
            <td style="font-size: 14px; font-weight:bold;text-align:center"  colspan="2"  class=" bold text-center">Sello Humedo</td>
        </tr>
        <tr>
            <td style="font-size: 14px; font-weight:bold" colspan="4">Providencia Administrativa N°: {{ optional($orderingBallot->inspector)->providence_administrative }}</td>
            <td style="font-size: 14px; font-weight:bold" colspan="4">Fecha y Hora : {{ optional($orderingBallot->inspector)->providence_date }} </td>  
        </tr>
         <tr>
            <th class="text-left" colspan="9" style="font-size: 14px; font-weight: bold;">11.7 SUSPENSIÓN DEL PROCESO DE FISCALIZACIÓN</th>
        </tr>
        <tr>
            <td style="font-size: 12px; text-align: left;" colspan="4"><strong>Fecha:</strong> @if(isset($orderingBallot->guideObservation) && $orderingBallot->guideObservation && $orderingBallot->guideObservation->fecha_suspension){{ \Carbon\Carbon::parse($orderingBallot->guideObservation->fecha_suspension)->format('d/m/Y') }}@endif</td>
            <td style="font-size: 12px; text-align: left;" colspan="5"><strong>Hora:</strong> @if(isset($orderingBallot->guideObservation) && $orderingBallot->guideObservation && $orderingBallot->guideObservation->hora_suspension && $orderingBallot->guideObservation->hora_suspension !== '00:00'){{ $orderingBallot->guideObservation->hora_suspension }}@endif</td>
        </tr>
        <tr>
            <td style="font-size: 12px; font-weight: bold; text-align: left;" colspan="9"><strong>MOTIVOS:</strong></td>
        </tr>
        <tr>
            <td style="font-size: 12px; text-align: left; height: 50px; vertical-align: top; padding: 5px; min-height: 40px; border: 1px solid #000;" colspan="9">
                <div style="min-height: 40px; width: 100%;">@if(isset($orderingBallot->guideObservation) && $orderingBallot->guideObservation && $orderingBallot->guideObservation->motivos_suspension){{ $orderingBallot->guideObservation->motivos_suspension }}@else&nbsp;@endif</div>
            </td>
        </tr>
        <tr>
            <td style="font-size: 12px; font-weight: bold; text-align: left;" colspan="9"><strong>OBSERVACIONES:</strong></td>
        </tr>
        <tr>
            <td style="font-size: 12px; text-align: left; height: 60px; vertical-align: top; padding: 5px; min-height: 40px; border: 1px solid #000;" colspan="9">
                <div style="min-height: 50px; width: 100%;">@if(isset($orderingBallot->guideObservation) && $orderingBallot->guideObservation && $orderingBallot->guideObservation->observaciones_suspension){{ $orderingBallot->guideObservation->observaciones_suspension }}@else&nbsp;@endif</div>
            </td>
        </tr>
    </table>

    
    @include('admin.pdf._pdf_footer')
</body>
</html>