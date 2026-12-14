

<html>
<head>
    <style>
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
<body style="margin: 0 !important; padding: 0 !important;">
    <div class="header-container">
        @include('admin.pdf._pdf_header')
    </div>
    
        <!-- <h4 style="text-align:center">CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD</h4> -->    
    
    <table style="border-collapse: collapse; width: 100%; border: 1px solid #000;">
        <tr>
            <th style="font-size: 16px; font-weight: bold; text-align: center; padding: 5px; border: 1px solid #000;" colspan="2">1. GUIA DE INSPECCIÓN</th>
        </tr>
        <tr>
            <td style="font-size: 14px; text-align: center; padding: 8px; width: 50%; border: 1px solid #000;">a. GUÍA N°: <strong>{{ $guide->num_guia }}</strong></td>
            <td style="font-size: 14px; text-align: center; padding: 8px; width: 50%; border: 1px solid #000;">b. Fecha de Inspección: <strong>{{ $guide->date_inspection }}</strong></td>
        </tr>
        <tr>
            <td style="border: none; padding: 0; height: 10px;" colspan="2">&nbsp;</td>
        </tr>
    </table>
    <table style="table-layout: fixed; width: 100%;">
        <tr>
            <th style="font-size:14px; text-align: justify; text-justify: inter-word; padding: 5px;" colspan="8">SE PRACTICA INSPECCIÓN EN VIRTUD DE LO ESTABLECIDO EN EL ARTÍCULO 81 DE LA CONSTITUCIÓN DE LA REPÚBLICA BOLÍVARIANA DE VENEZUELA; ARTÍCULO 9 DE LA CONVENCIÓN SOBRE LOS DERECHOS DE LAS PERSONAS CON DISCAPACIDAD; Y, LOS ARTÍCULOS 28, 29, 30, 31, 32, 33, 36, 37, 38, 47, 48, 49, 50, 51, 52, 53,54,56,89,90,91,92,93,94,95,96,97,98,102,103,104,105,106 DE LA LEY ORGÀNICA PARA LA INCLUSIÒN, IGUALDAD Y DESARROLLO INTEGRAL DE LAS PERSONAS CON DISCAPACIDAD G.O. EXT N°6.817 DE FECHA 27/06/2024  </th>
        </tr>
        <tr>
            <th class="text-left" colspan="8">2.DEL REGISTRO:</th>
        </tr>
        <tr>
            <td colspan="2" class=" bold td-center">a. Expediente N°:</td>
            <td colspan="3" class=" bold td-center">b. Solicitud de Inspección N°: </td>
            <td colspan="3" class=" bold td-center">c. Unidad de Fiscalización:</td>
        </tr>
        <tr>
            <td colspan="2">{{ ($guide->expedient) ? $guide->expedient->num_expedient : '' }}</td>
            <td colspan="3" class="text-center">{{ $guide->id }}</td>
            <td colspan="3" class="text-center"> {{ ($guide->inspection_unit) ? $guide->inspection_unit->name : ''}} </td>
        </tr>
        <tr>
            <th class="text-left" colspan="8">3. 3.	DE LOS DATOS DEL SUJETO PASIVO O RAZÓN SOCIAL Y DIRECCIÓN:</th>
        </tr>
        <tr>
            <td colspan="4" class="td-center bold"> a. Razón Social:</td>
            <td colspan="4" class="td-center bold"> b. Registro de Información Fiscal R.I.F.:</td>
        </tr>
        <tr>
            <td colspan="4">{{ $guide->bussines->nombre }}</td>
            <td colspan="4">{{ $guide->bussines->rif }}</td>
        </tr>
        <tr>
            <td colspan="8" class="td-center bold">c. Denominación Comercial:</td>
        </tr>
        <tr>
            <td colspan="8">{{ $guide->bussines->objeto_empresa }}</td>
        </tr>
        <tr>
            <td class="td-center bold" colspan="2">d.Región</td>
            <td class="td-center bold" colspan="2">e.Estado</td>
            <td class="td-center bold" colspan="2">f.Municipio</td>
            <td class="td-center bold" colspan="2">g.Parroquia</td>
        </tr>
        <tr>
            <td colspan="2">Venezuela</td>
            <td colspan="2">{{ ($guide->bussines->state) ? $guide->bussines->state->nombre : ''  }}</td>
            <td colspan="2">{{ ($guide->bussines->municipality) ? $guide->bussines->municipality->nombre : ''}}</td>
            <td colspan="2">{{ ($guide->bussines->parishe) ? $guide->bussines->parishe->nombre : '' }}</td>
        </tr>
        <tr>
            <td colspan="8" class="td-center bold">h. Dirección: </td>
        </tr>
        <tr>
            <td colspan="8" class=""> {{ $guide->bussines->direccion }}</td>
        </tr>
        <tr>
            <td colspan="4" class="td-center bold"> i. Número (s) Telefónico (s):</td>
            <td colspan="4" class="td-center bold"> j. Email:</td>
        </tr>
        <tr>
            <td colspan="4">{{ implode(', ', array_filter([$guide->bussines->telefono1, $guide->bussines->telefono2, $guide->bussines->telefono3])) }}</td>
            <td colspan="4">{{ $guide->bussines->correo_electronico }}</td>
        </tr>
    </table>
    <table style="table-layout: fixed; width: 100%;">
        <tr>
            <th class="text-left" colspan="8">4.	DEL REPRESENTANTE LEGAL DEL SUJETO PASIVO  O RAZÓN SOCIAL:</th>
        </tr>
        <tr>
            <td colspan="2" class="td-center bold" style="width: 25%;">a. Nombre(s)</td>
            <td colspan="2" class="td-center bold" style="width: 25%;">b. Apellido(s)</td>
            <td colspan="2" class="td-center bold" style="width: 25%;">c. C.I.N°</td>
            <td colspan="2" class="td-center bold" style="width: 25%;">d. Cargo</td>
        </tr>
        <tr>
            <td colspan="2" style="width: 25%;">{{ $guide->name_admin_designe}}</td>
            <td colspan="2" style="width: 25%;">{{ $guide->last_name_admin_designe}}</td>
            <td colspan="2" style="width: 25%;">{{ $guide->identity_card_admin}}</td>
            <td colspan="2" style="width: 25%;">{{ ($guide->bussines->position) ? $guide->bussines->position->nombre : '' }}</td>
        </tr>
        <tr>
            <th class="text-left" colspan="8">5. 5.	DE LOS DATOS DEL ADMINISTRADO (A) DESIGNADO (A) PARA EL ACOMPAÑAMIENTO DURANTE LA PRACTICA DE LA INSPECCIÓN:</th>
        </tr>
        <tr>
            <td colspan="2" class="td-center bold">a. Nombre(s):</td>
            <td colspan="2" class="td-center bold">b. Apellido(s)</td>
            <td colspan="4" class="td-center bold">c. C.I.N°</td>
        </tr>
        <tr>
            <td colspan="2">{{ ($guide->user_id_inspector) ? $guide->user_id_inspector->first_name : '' }}</td>
            <td colspan="2">{{ ($guide->user_id_inspector) ? $guide->user_id_inspector->last_name : '' }}</td>
            <td colspan="4">{{ ($guide->user_id_inspector) ? $guide->user_id_inspector->cedula : '' }}</td>
        </tr>
        <tr>
            <td colspan="2" class="td-center bold">d. Cargo :</td>
            <td colspan="2" class="td-center bold">e. Telefono:</td>
            <td colspan="4" class="td-center bold">f. Email:</td>
        </tr>
        <tr>
            <td colspan="2">{{ ($guide->user_id_inspector) ? ($guide->user_id_inspector->position)  ? $guide->user_id_inspector->position->nombre : '' : '' }}</td>
            <td colspan="2"> {{ ($guide->user_id_inspector) ? $guide->user_id_inspector->telefono : '' }}</td>
            <td colspan="4">{{ ($guide->user_id_inspector) ? $guide->user_id_inspector->email : '' }}</td>
        </tr>
        <tr>
            <th class="text-left" colspan="8">6. DE LA CLASIFICACIÓN DE LA EDIFICACIÓN SEGÚN EL TIPO DE OCUPACIÓN</th>
        </tr>
        <tr>
            <td colspan="2" style="font-size: 9px;">
                a. Comercial
                <input type="checkbox" :disabled="disabled" @if($guide->occupation_type_id == 1) checked @endif>
            </td>
            <td colspan="2" style="font-size: 9px;">
                b. Industrial
                <input type="checkbox" :disabled="disabled" @if($guide->occupation_type_id == 2) checked @endif>
            </td>
            <td colspan="4" style="font-size: 9px;">
                c. Oficinas
                <input type="checkbox" :disabled="disabled" @if($guide->occupation_type_id == 3) checked @endif>
            </td>
        
        </tr>
        <tr>
            <td colspan="2" style="font-size: 9px;">    
                d. Educacional
                <input type="checkbox" :disabled="disabled" @if($guide->occupation_type_id == 4) checked @endif>
            </td>
            <td colspan="2" style="font-size: 9px;">
                e. Recreativo
                <input type="checkbox" :disabled="disabled" @if($guide->occupation_type_id == 5) checked @endif>
            </td>
            <td colspan="4" style="font-size: 9px;">
                f. Asistencial
                <input type="checkbox" :disabled="disabled" @if($guide->occupation_type_id == 6) checked @endif>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="font-size: 9px;">
                g. Alojamiento Turistico
                <input type="checkbox" :disabled="disabled" @if($guide->occupation_type_id == 7) checked @endif>
            </td>
            <td colspan="2" style="font-size: 9px;">
                h. Sitio de Reunión
                <input type="checkbox" :disabled="disabled" @if($guide->occupation_type_id == 8) checked @endif>
            </td>
            <td colspan="4" style="font-size: 9px;">
                i. Transporte y Estacionamiento de Vehiculo.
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
            <th class="text-left" colspan="8">7. DEL EMPLEO PARA LAS PERSONAS CON DISCAPACIDAD – INSERCIÓN LABORAL</th>
        </tr>
        <tr>
            <td colspan="8" class="text-center" style="text-align: center;  font-size:9px !important">Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad - G.O. N° 6.817 Extraordinaria - 27/06/2024  Artículos: 32,33 y 36
            </td>

        </tr>
        <tr>
            <th class="text-left" colspan="8">7.1. De la Nómina Total:</th>
        </tr>
        <tr>
            <td colspan="2" class=" bold">a. Ejecutivos o ejecutivas:</td>
            <td colspan="2" class=" bold">b. Empleados o empleadas:</td>
            <td colspan="2" class=" bold">c. Obreros u obreras:</td>
            <td colspan="2" class=" bold">d. TOTAL NÓMINA (T.N.):</td>
        </tr>
        <tr>
            <td colspan="2">{{ optional($guide->guidelaborInsertion)->ejecutivos ?? '' }}</td>
            <td colspan="2">{{ optional($guide->guidelaborInsertion)->empleados ?? '' }}</td>
            <td colspan="2">{{ optional($guide->guidelaborInsertion)->obreros ?? '' }}</td>
            <td colspan="2">{{ optional($guide->guidelaborInsertion)->total_nomina ?? '' }}</td>
        </tr>
        <tr>
            <th class="text-left" colspan="8"> 7.2. Del 5% de las Personas con Discapacidad Permanente Incorporadas al Plantel de Trabajo</th>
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
                <input type="checkbox" :disabled="disabled" @if (optional($guide->guidelaborInsertion)->de_20_a_39 == "si") checked @endif>&nbsp;&nbsp;&nbsp;
                <label for="vehicle1">No</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($guide->guidelaborInsertion)->de_20_a_39 == "no") checked @endif>
            </td>
            <td colspan="1" class="check">
                <label for="vehicle1">Si</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($guide->guidelaborInsertion)->de_40_a_59 == "si") checked @endif >&nbsp;&nbsp;&nbsp;
                <label for="vehicle1">No</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($guide->guidelaborInsertion)->de_40_a_59 == "no") checked @endif>
            </td>
            <td colspan="2" class="check">
                <label for="vehicle1">Si</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($guide->guidelaborInsertion)->de_60_a_79 == "si") checked @endif>&nbsp;&nbsp;&nbsp;
                <label for="vehicle1">No</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($guide->guidelaborInsertion)->de_60_a_79 == "no") checked @endif>
            </td>
            <td colspan="1" class="check">
                <label for="vehicle1">Si</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($guide->guidelaborInsertion)->de_80_a_99 == "si") checked @endif>&nbsp;&nbsp;&nbsp;
                <label for="vehicle1">No</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($guide->guidelaborInsertion)->de_80_a_99 == "no") checked @endif>
            </td>
            <td colspan="2" class="check">
                <label for="vehicle1">Si</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($guide->guidelaborInsertion)->de_100_a_119 == "si") checked @endif>&nbsp;&nbsp;&nbsp;
                <label for="vehicle1">No</label>&nbsp;
                <input type="checkbox" :disabled="disabled" @if (optional($guide->guidelaborInsertion)->de_100_a_119 == "no") checked @endif>
            </td>
        </tr>
        <tr>
            <td colspan="5" style="width: 70%;">f.	Si supera el número 100 del Total Nómina (T.N.) Especificar Número de Personas con Discapacidad Permanente Incorporadas al Plantel de Trabajo:
            <br>g.	Ley especial de Trabajadores y trabajadoras Articulo 11: </td>
            <td colspan="3" class="text-center" style="width: 30%;">
               Nª:  {{ optional($guide->guidelaborInsertion)->supera_num_119 ?? '' }} <br>  
               Aplica: Si &nbsp;&nbsp;<input type="checkbox" :disabled="disabled" @if (optional($guide->guidelaborInsertion)->ley_trabajadores == "si") checked @endif>  
               No &nbsp;&nbsp;<input type="checkbox" :disabled="disabled" @if (optional($guide->guidelaborInsertion)->ley_trabajadores == "no") checked @endif>
            </td>
        </tr>
    </table>

    <table style="table-layout: fixed; width: 100%; font-size: 11px;">
        <tr>
            <th class="text-left" colspan="8">8.ATENCION PREFERENCIAL</th>
        </tr>
        <tr>
            <td colspan="8" style="font-style: italic; font-size:11px;">Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad - G.O. N° 6.817 Extraordinaria - 27/06/2024   Artículo: 48</td>
        </tr>
        <tr>
            <td colspan="2" class=" bold" style="font-size: 11px;">a. Pleno Acceso
                 <input type="checkbox" :disabled="disabled" @if(optional($guide->guidePreferentialAttention)->pleno_acceso == 1) ? checked : '' @endif>
            </td>
            <td colspan="2" class=" bold" style="font-size: 11px;">b. Buen Trato
                 <input type="checkbox" :disabled="disabled" @if(optional($guide->guidePreferentialAttention)->buen_trato == 1) ? checked : '' @endif>
            </td>
            <td colspan="2" class=" bold" style="font-size: 11px;">c. Debida Información
                 <input type="checkbox" :disabled="disabled" @if(optional($guide->guidePreferentialAttention)->debida_informacion == 1) ? checked : '' @endif>
            </td>
            <td colspan="2" class=" bold" style="font-size: 11px;">c. Agilidad en los tramites
                 <input type="checkbox" :disabled="disabled" @if(optional($guide->guidePreferentialAttention)->agilidad_en_los_tramites == 1) ? checked : '' @endif>
            </td>
        <tr>
            <th class="text-left" colspan="8">9.DEL REGISTRO DE TRABAJADORES (AS) CON DISCAPACIDAD ANTE EL CONAPDIS:</th>
        </tr>
         <tr>
            <td colspan="8" style="font-style: italic; font-size:11px;">
            Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad - G.O. N° 6.817- Extraordinaria 27/06/2024   Artículo: 56
            </td>
        </tr>
        <tr>
            <td colspan="8" style="font-size: 15px; font-weight: bold;">De la Información Trimestral Emitida al CONAPDIS sobre el Número de Trabajadores (as)
                 con Discapacidad Empleados (as), Su Identidad, Tipo de Discapacidad y Actividad que desempeña 
                 cada uno (a):  </td>
        </tr>
        @php
            $decT1 = optional($declaraciones)->firstWhere('trimestre', 1);
            $decT2 = optional($declaraciones)->firstWhere('trimestre', 2);
            $decT3 = optional($declaraciones)->firstWhere('trimestre', 3);
            $decT4 = optional($declaraciones)->firstWhere('trimestre', 4);
        @endphp
        <tr>
            <td colspan="4">a.- ¿El sujeto pasivo ha informado al CONAPDIS?</td>
            <td colspan="2">b.- ¿Si? ( {{ (optional($guide->guideWorkerRegistration)->ha_informado_conapdis === 'si') ? 'X' : '' }} )</td>
            <td colspan="2">c.- ¿No? ( {{ (optional($guide->guideWorkerRegistration)->ha_informado_conapdis === 'no') ? 'X' : '' }} )</td>
        </tr>
        <tr>
            <td colspan="2">d.- Último (s) Período (s) informado:</td>
            <td colspan="3">e.- Constancia del Primer Trimestre: {{ $decT1 ? '(X)' : ' ' }}</td>
            <td colspan="3">f.- De Fecha: {{ $decT1 && $decT1->fecha_registro ? \Carbon\Carbon::parse($decT1->fecha_registro)->format('d/m/Y') : '__/___/____' }}</td>
            
        </tr>
        <tr>
            <td colspan="2"></td>
            <td colspan="3">g.- Constancia del Segundo Trimestre: {{ $decT2 ? '(X)' : ' ' }}</td>
            <td colspan="3">h.- De Fecha: {{ $decT2 && $decT2->fecha_registro ? \Carbon\Carbon::parse($decT2->fecha_registro)->format('d/m/Y') : '__/___/____' }}</td>
            
        </tr>
        <tr>
            <td colspan="2"></td>
            <td colspan="3">i.- Constancia del Tercer Trimestre: {{ $decT3 ? '(X)' : ' ' }}</td>
            <td colspan="3">j.- De Fecha: {{ $decT3 && $decT3->fecha_registro ? \Carbon\Carbon::parse($decT3->fecha_registro)->format('d/m/Y') : '__/___/____' }}</td>
            
        </tr>
        <tr>
            <td colspan="2"></td>
            <td colspan="3">k.- Constancia del Cuarto Trimestre: {{ $decT4 ? '(X)' : ' ' }}</td>
            <td colspan="3">l.- De Fecha: {{ $decT4 && $decT4->fecha_registro ? \Carbon\Carbon::parse($decT4->fecha_registro)->format('d/m/Y') : '__/___/____' }}</td>
            
        </tr>

    </table>
    <table>
        <tr>
            <th class="text-left" colspan="8">10. DE LAS NORMAS Y REGLAMENTACIONES TÉCNICAS DE ACCESIBILIDAD</th>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px;text-align:justify"><span style="font-size: 14px; font-weight: bold; ">&gt;</span> Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad - G.O. N° 6.817 Extraordinaria- 27/06/2024 Artículo: 49</td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px;text-align:justify"><span style="font-size: 14px; font-weight: bold; ">&gt;</span> Normas Covenin 2733:2004 Principios Generales para el Diseño, Proyecto, Construcción, Remodelación y Adecuación de Edificaciones para evitar las Barreras 
                Físicas y que dichos espacios sean completamente Accesible y Transitable con Autonomía, Comodidad y Seguridad por las Personas.</td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px;text-align:justify"><span style="font-size: 14px; font-weight: bold; ">&gt;</span> Normas que contienen disposiciones que al ser citadas por la Norma Venezolana NTF 2733:2004 constituyen requisitos de esta. Referencia normativa citadas: COVENIN: 187:2003
                 – 3296; 3297; 3298; 3330:1997 (ISO 7239); – 3655; 3656; 3657; 3658 y 3660:2001.</td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px;text-align:justify"><span style="font-size: 14px; font-weight: bold; ">&gt;</span> Normas Internacionales que contienen disposiciones que al ser citadas por la Norma Venezolana NTF 2733:2004, constituyen
                requisitos de esta hasta tanto sea publicada la Norma Venezolana Correspondiente.</td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px;text-align:justify"><span style="font-size: 14px; font-weight: bold; ">&gt;</span> Hasta tanto sea publicada la Norma Venezolana correspondiente, aplicarán Normas y Reglamentaciones del Instituto Uruguayo
                de Normas Técnicas (UNIT) en materia de Accesibilidad al Medio Físico y Accesibilidad de la Tecnología de la Información.</td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px;text-align:justify"><span style="font-size: 14px; font-weight: bold; ">&gt;</span> Toda edificación privada de uso público, debe cumplir con los requisitos mínimos establecidos en la Norma Técnica 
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
    
    <table>
        <tr>
            <td class="td-center" colspan="8"><strong>11. DE LA ACCESIBILIDAD PARA PERSONAS EN EDIFICACIONES</strong></td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px;"><strong>11.1. DE LAS DEFINICIONES:</strong> Para el propósito de esta Guía de Inspección se aplican la siguientes definiciones:</td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px; padding: 0 5px; text-align: justify;">
                <span style="display:inline-block;width:25px;">a.</span> <strong>Accesibilidad:</strong> Es la condición de las edificaciones y su entorno urbano que garantiza y/o facilita a las personas su ingreso,
                el recorrido, su utilización y el egreso de las mismas en forma segura, autónoma y cómoda.
            </td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px; text-align: justify; padding: 0 5px;">
                <span style="display:inline-block;width:25px;">b.</span> <strong>Accesibilidad Arquitectónica:</strong> La condición de las edificaciones que garantiza el acceso a todos los ambientes a las personas, 
                sin obstáculos ni barreras, con seguridad y de manera cómoda.
            </td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px; text-align: justify; padding: 0 5px;">
                <span style="display:inline-block;width:25px;">c.</span> <strong>Accesibilidad Urbana:</strong> La condición de los ambientes y entornos urbanos que garantizan el desenvolvimiento seguro, autónomo y cómodo de las personas en ellos.
            </td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px; text-align: justify; padding: 0 5px;">
                <span style="display:inline-block;width:25px;">d.</span> <strong>Adecuación Urbanística:</strong> Es aquella que establece los requisitos mínimos del diseño y la modificación de las obras urbanas existentes para que sean accesibles a las personas.
            </td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px; text-align: justify; padding: 0 5px;">
                <span style="display:inline-block;width:25px;">e.</span> <strong>Barreras Físicas:</strong> Todos aquellos obstáculos físicos, infranqueables, que limiten o impidan el normal desenvolvimiento o uso de los bienes y servicios por las personas.
            </td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px; text-align: justify; padding: 0 5px;">
                <span style="display:inline-block;width:25px;">f.</span> <strong>Barreras Arquitectónicas:</strong> Barreras físicas en las edificaciones que dificulten limiten o impidan el desenvolvimiento y uso seguro, autónomo, normal y cómodo de las personas en ellos.
            </td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px; text-align: justify; padding: 0 5px;">
                <span style="display:inline-block;width:25px;">g.</span> <strong>Barreras Urbanísticas:</strong> Barreras físicas en los ambientes y entornos urbanos, que dificultan, limitan o impidan el desenvolvimiento y uso seguro, autónomo, normal y cómodo de las personas en ellos.
            </td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px; text-align: justify; padding: 0 5px;">
                <span style="display:inline-block;width:25px;">h.</span> <strong>Transitabilidad:</strong> Características de las vías de circulación en las edificaciones y en los espacios urbanos, que permiten el libre transito de las personas con seguridad y comodidad.
            </td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px; text-align: justify; padding: 0 5px;">
                <span style="display:inline-block;width:25px;">i.</span> <strong>Edificaciones Privadas de Uso Público:</strong> Son edificaciones de propiedad privada pero destinadas al uso público tal es el caso de comercios, oficinas, centros educativos y recreativos 
                (teatros, cines y sala de espectáculos), clubes, asistenciales, entre otras.
            </td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px; text-align: justify; padding: 0 5px;">
                <span style="display:inline-block;width:25px;">j.</span> <strong>Asistencia:</strong> Facilitar el acceso a las personas con discapacidad a formas de asistencia humana o animal e intermediarios, como también dispositivos técnicos para una movilidad de calidad, 
                con la finalidad de lograr la inclusión en igualdad de condiciones.
            </td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px; text-align: justify; padding: 0 5px;">
                <span style="display:inline-block;width:25px;">k.</span> <strong>Servicio de Transporte:</strong> Todos aquellos colectivos de pasajeros deben destinar en cada unidad, dos puestos adaptados para las personas con discapacidad y las adecuaciones requeridas por Ley.
            </td>
        </tr>
        <tr>
            <td colspan="8" style="font-size:12px; text-align: justify; padding: 0 5px;">
                <span style="display:inline-block;width:25px;">l.</span> <strong>Instituciones Educativas:</strong> Garantizar la accesibilidad física, arquitectónica, mobiliario, tecnología inclusiva, para brindar la posibilidad para el desarrollo e igualdad de condiciones en la educación.
            </td>
        </tr>
    </table>
    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify; ">
        <tr>
            <td colspan="6" class="bold">11.2. DE LOS REQUISITOS GENERALES DE ACCESIBILIDAD</td>
            <td colspan="1" style="width: 8%;" class="bold text-center">SI:</td>
            <td colspan="1" style="width: 8%;" class="bold text-center">NO:</td>
            <td colspan="1" style="width: 8%;" class="bold text-center">N/A</td>
        </tr>
        <tr>
            <td colspan="6" style="">11.2.1. De las Aceras en las Salientes de la Edificación:
                ¿Las aceras ubicadas en las salientes de la edificación se encuentran libres y sin obstáculos,
                lo que pudiera determinar barreras urbanísticas hacia el ambiente o entorno urbano?</td>
            <td colspan="1" style="width: 8%;" class="bold text-center">
                <input type="radio" class="radio-si" :disabled="disabled" {{optional($guide->guideAccessibilityReq)->aceras_salientes == "si" ? 'checked' : ''}}>
            </td>
            <td colspan="1" style="width: 8%;" class="bold text-center">
                <input type="radio" class="radio-no" :disabled="disabled" {{optional($guide->guideAccessibilityReq)->aceras_salientes == "no" ? 'checked' : ''}}>
            </td>
            <td colspan="1" style="width: 8%;" class="bold text-center">
                <input type="radio" class="radio-na" :disabled="disabled" {{ optional($guide->guideAccessibilityReq)->aceras_salientes == "na" ? 'checked' : ''}}>
            </td>
        </tr>
        <tr>
            <td colspan="6"><b>11.2.2. De las Rampas en Aceras:</b> ¿Los accesos de la edificación que no están a nivel de las aceras o en los cruces de una acera a otra, cuentan con rampas en las esquinas conforme a la Referencias Normativas de la Norma Técnica  COVENIN 2733:2004 - Diseño Norma COVENIN 3656?</td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-si" name="rampas_en_aceras" value="si" {{ optional($guide->guideAccessibilityReq)->rampas_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-no" name="rampas_en_aceras" value="no" {{ optional($guide->guideAccessibilityReq)->rampas_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-na" name="rampas_en_aceras" value="na" {{ optional($guide->guideAccessibilityReq)->rampas_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
        </tr>
        <tr>
            <td colspan="6">11.2.3.	Debe construir, adecuar o mantener las aceras con un ancho mínimo libre de 1,60 mts. sin obstáculos, ni ningún elemento (publicitario, poster o tensores, cabinas telefónicas, ni cestas o recolectores de basuras, entre otros) que interrumpan el paso libre indicado. Según Norma COVENIN 2733-2004.</td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-si" name="ancho_en_aceras" value="si" {{ optional($guide->guideAccessibilityReq)->ancho_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-no" name="ancho_en_aceras" value="no" {{ optional($guide->guideAccessibilityReq)->ancho_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-na" name="ancho_en_aceras" value="na" {{ optional($guide->guideAccessibilityReq)->ancho_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
        </tr>
        <tr>
            <td colspan="6">11.2.4.	Debe adecuar la pendiente de la acera transversal y longitudinal máxima hasta 2%, y no debe existir descarga de lluvias, ni drenaje directamente sobre las mismas, Según Norma COVENIN 2733-2004</td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-si" name="pendiente_en_aceras" value="si" {{ optional($guide->guideAccessibilityReq)->pendiente_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-no" name="pendiente_en_aceras" value="no" {{ optional($guide->guideAccessibilityReq)->pendiente_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-na" name="pendiente_en_aceras" value="na" {{ optional($guide->guideAccessibilityReq)->pendiente_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
        </tr>
        <tr>
            <td colspan="6">11.2.5.	Debe modificar el pavimento de las aceras de una manera uniforme, exenta de irregularidades y antirresbalante, si el pavimento no fuera continuo las juntas no deben ser mayores a 1 cm, ni debe tener una profundidad mayor a 5 mm. Según Norma COVENIN 2733-2004.</td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-si" name="modificacion_pavimento_aceras" value="si" {{ optional($guide->guideAccessibilityReq)->modificacion_pavimento_aceras == 'si' ? 'checked' : '' }} disabled></td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-no" name="modificacion_pavimento_aceras" value="no" {{ optional($guide->guideAccessibilityReq)->modificacion_pavimento_aceras == 'no' ? 'checked' : '' }} disabled></td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-na" name="modificacion_pavimento_aceras" value="na" {{ optional($guide->guideAccessibilityReq)->modificacion_pavimento_aceras == 'na' ? 'checked' : '' }} disabled></td>
        </tr>
        <tr>
            <td colspan="6">11.2.6.	Debe colocar convenientemente una franja de paso continuo de 85 cm de ancho, si por razones de contexto urbano de casco Históricos, las aceras estuvieran recubiertas con piezas cuya junta supera 1 cm y colocar un código de Alerta indicando mediante un cambio de textura en el acabado de 1 metro de largo en los bordes de aceras y cruces en las esquinas, Según Norma COVENIN 2733-2004.</td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-si" name="franjas_de_paso_aceras" value="si" {{ optional($guide->guideAccessibilityReq)->franjas_de_paso_aceras == 'si' ? 'checked' : '' }} disabled></td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-no" name="franjas_de_paso_aceras" value="no" {{ optional($guide->guideAccessibilityReq)->franjas_de_paso_aceras == 'no' ? 'checked' : '' }} disabled></td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-na" name="franjas_de_paso_aceras" value="na" {{ optional($guide->guideAccessibilityReq)->franjas_de_paso_aceras == 'na' ? 'checked' : '' }} disabled></td>
        </tr>
        <tr>
            <td colspan="6">11.2.7.	Debe nivelar las tapas metálicas, de cemento u otro material colocadas sobre las aceras para que queden al ras de la superficie del pavimento y a su vez las tapas de tanquillas no podrán tener separaciones superiores a 1 centímetro, según Norma COVENIN 2733-2004</td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-si" name="tapas_en_aceras" value="si" {{ optional($guide->guideAccessibilityReq)->tapas_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-no" name="tapas_en_aceras" value="no" {{ optional($guide->guideAccessibilityReq)->tapas_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-na" name="tapas_en_aceras" value="na" {{ optional($guide->guideAccessibilityReq)->tapas_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
        </tr>
        <tr>
            <td colspan="6">11.2.8.	Debe colocarse rampas sobre las aceras en los accesos a las edificaciones que no estén a nivel de las mismas, así como en los cruces de una acera a otra y en las esquinas, Según Norma COVENIN 3656.</td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-si" name="plataforma_de_descanso_en_aceras" value="si" {{ optional($guide->guideAccessibilityReq)->plataforma_de_descanso_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-no" name="plataforma_de_descanso_en_aceras" value="no" {{ optional($guide->guideAccessibilityReq)->plataforma_de_descanso_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-na" name="plataforma_de_descanso_en_aceras" value="na" {{ optional($guide->guideAccessibilityReq)->plataforma_de_descanso_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
        </tr>
    </table>
        {{-- Pie de página antes del salto --}}
        <div style="margin-top: 2px !important; margin-bottom: 0 !important;">
            @include('admin.pdf._pdf_footer')
        </div>
        
        {{-- Salto de página --}}
        <div class="page_break" style="page-break-before: always; margin-top: 0; padding-top: 0;"></div>
        
        {{-- Encabezado/Cintillo repetido en nueva página --}}
        <div class="header-container" style="margin: 0 !important; padding: 0 !important; width: 100% !important; page-break-inside: avoid;">
            @include('admin.pdf._pdf_header')
        </div>
    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify; ">
        <tr>
            <td colspan="6">11.2.9.	Debe colocarse rampas sobre las aceras en los accesos a las edificaciones que no estén a nivel de las mismas, así como en los cruces de una acera a otra y en las esquinas, Según Norma COVENIN 3656.</td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-si" name="modificaciones_en_aceras" value="si" {{ optional($guide->guideAccessibilityReq)->modificaciones_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-no" name="modificaciones_en_aceras" value="no" {{ optional($guide->guideAccessibilityReq)->modificaciones_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
            <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" class="radio-na" name="modificaciones_en_aceras" value="na" {{ optional($guide->guideAccessibilityReq)->modificaciones_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
        </tr>
        
    </table>

    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify;">
        <thead>
            <tr>
                <th colspan="6" class="bold"><h3><b>11.3. DE LA SEÑALIZACIÓN DE ACCESIBILIDAD</b></h3></th>
                <th colspan="1" style="width: 8%;" class="bold text-left">SI</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">NO</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="6">¿La  edificación  cuenta  con  señales  que  orienten  y  faciliten  la  transitabilidad  conforme  a  la Referencias Normativas de la Norma Técnica  COVENIN 2733:2004 - COVENIN 187; 330; 3296; 3297 y 3298?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="edificaciones_senales" value="si" {{ optional($guide->guideAccessibilityReq)->edificaciones_senales == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="edificaciones_senales" value="no" {{ optional($guide->guideAccessibilityReq)->edificaciones_senales == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="edificaciones_senales" value="na" {{ optional($guide->guideAccessibilityReq)->edificaciones_senales == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td colspan="6">¿En  los  sitios  visibles  de  los  accesos  de  la  edificación,  cuentan  con  el  símbolo  internacional  de accesibilidad? </td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="simbolo_internacional_senalizacion" value="si" {{ optional($guide->guideAccessibilityReq)->simbolo_internacional_senalizacion == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="simbolo_internacional_senalizacion" value="no" {{ optional($guide->guideAccessibilityReq)->simbolo_internacional_senalizacion == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="simbolo_internacional_senalizacion" value="na" {{ optional($guide->guideAccessibilityReq)->simbolo_internacional_senalizacion == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
        </tbody>
    </table>
    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify;">
        <thead>
            <tr>
                <th colspan="6" class="bold"><h3><b>11.4. DE LOS ESTACIONAMIENTOS</b></h3></th>
                <th colspan="1" style="width: 8%;" class="bold text-left">SI</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">NO</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="6"><b>11.4.1.</b> Debe disponer o adecuar puestos para estacionar vehículos conducidos o que transporten personas con movilidad reducida cumpliendo con las debidas especificaciones tales como dimensiones, ubicación y señalización de puestos; conforme a lo dispuesto en las normas COVENIN 2733, y la Referencia Normativa - COVENIN 187, 3330.</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="estacionamientos" value="si" {{ optional($guide->guideAccessibilityReq)->estacionamientos == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="estacionamientos" value="no" {{ optional($guide->guideAccessibilityReq)->estacionamientos == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="estacionamientos" value="na" {{ optional($guide->guideAccessibilityReq)->estacionamientos == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
             <tr>
                <td colspan="6"><b>11.4.2.</b> Debe colocar un cartel frente a cada uno de los puestos a que se hace referencia, cuyas medidas no deben ser menores a 30 x 45 cm y ubicado a una altura no mayor de 1,80 metros ni menor a 1 metro, esto entre el nivel del piso y la parte superior del cartel. Conforme a lo dispuesto a la Norma COVENIN 187.</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="cartel_referencia_estacionamiento" value="si" {{ optional($guide->guideAccessibilityReq)->cartel_referencia_estacionamiento == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="cartel_referencia_estacionamiento" value="no" {{ optional($guide->guideAccessibilityReq)->cartel_referencia_estacionamiento == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="cartel_referencia_estacionamiento" value="na" {{ optional($guide->guideAccessibilityReq)->cartel_referencia_estacionamiento == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
        </tbody>
    </table>
    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify;">
        <thead>
            <tr>
                <th colspan="6" class="bold"><h3><b>11.5. EN LAS EDIFICACIONES<br> 11.5.1.De los Accesos: </b></h3></th>
                <th colspan="1" style="width: 8%;" class="bold text-left">SI</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">NO</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="6"><b>11.5.1.1.</b> ¿Los  accesos  a  la  edificación  disponen  de  rampas  conjuntamente  con  escaleras  en  los desniveles entre la acera y la edificación a nivel de planta baja?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="acceso_planta_baja" value="si" {{ optional($guide->guideAccessibilityReq)->acceso_planta_baja == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="acceso_planta_baja" value="no" {{ optional($guide->guideAccessibilityReq)->acceso_planta_baja == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="acceso_planta_baja" value="na" {{ optional($guide->guideAccessibilityReq)->acceso_planta_baja == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>

            <tr>
                <td colspan="6"><b>11.5.1.2.</b> ¿Internamente  la  edificación  dispone  de  rampas  conjuntamente  con  escaleras  en  los desniveles en la planta baja hasta los medios de circulación vertical?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="acceso_pb_vertical" value="si" {{ optional($guide->guideAccessibilityReq)->acceso_pb_vertical == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="acceso_pb_vertical" value="no" {{ optional($guide->guideAccessibilityReq)->acceso_pb_vertical == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="acceso_pb_vertical" value="na" {{ optional($guide->guideAccessibilityReq)->acceso_pb_vertical == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>

            <tr>
                <td colspan="6"><b>11.5.2.De  los  Pasillos:</b>  Deberá existir en los pasillos iluminación natural o artificial, según Norma COVENIN 2733-2004.</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_los_pasillos" value="si" {{ optional($guide->guideAccessibilityReq)->de_los_pasillos == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_los_pasillos" value="no" {{ optional($guide->guideAccessibilityReq)->de_los_pasillos == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_los_pasillos" value="na" {{ optional($guide->guideAccessibilityReq)->de_los_pasillos == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
            <tr>
                <td colspan="6">11.5.3	Los pasillos deberán tener un ancho mínimo de 1,50 metros y en los extremos de los pasillos debe preverse el giro de una persona en silla de rueda, por lo cual en cada extremo del pasillo debe disponer de un diámetro libre mínimo de 1,50 metros. Según Norma COVENIN 2733-2004.</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="del_ancho_en_pasillos" value="si" {{ optional($guide->guideAccessibilityReq)->del_ancho_en_pasillos == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="del_ancho_en_pasillos" value="no" {{ optional($guide->guideAccessibilityReq)->del_ancho_en_pasillos == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="del_ancho_en_pasillos" value="na" {{ optional($guide->guideAccessibilityReq)->del_ancho_en_pasillos == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
            <tr>
                <td colspan="6">11.5.4	 Debe garantizar una superficie de los pisos lisa y anti resbalante, y se debe colocar cambio de textura y/o color como código de Alerta en los ingresos 
                    a espacios, inicio y terminación de rampa, de escalera bordes, balcones, etc. Y deberá evitar el uso de alfombra sueltas y de pelo 
                    largo, de ser necesaria su colocación estas deben ser de pelo corto y adherida al piso, principalmente los bordes, véase también en la Norma COVENIN 3655.</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_la_superficie_en_los_pisos" value="si" {{ optional($guide->guideAccessibilityReq)->de_la_superficie_en_los_pisos == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_la_superficie_en_los_pisos" value="no" {{ optional($guide->guideAccessibilityReq)->de_la_superficie_en_los_pisos == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_la_superficie_en_los_pisos" value="na" {{ optional($guide->guideAccessibilityReq)->de_la_superficie_en_los_pisos == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td colspan="6"><b>11.5.5. De  las  Escaleras:</b>  Las  escaleras  de  la  edificación  cumplen  con  las  dimensiones  y especificaciones  conforme  a  lo  dispuesto  en  las  normas  y  reglamentaciones  técnicas COVENIN NTF 2733 y las Referencias Normativas de esta - COVENIN 3657, 3658, 187 y 3298?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_las_escaleras" value="si" {{ optional($guide->guideAccessibilityReq)->de_las_escaleras == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_las_escaleras" value="no" {{ optional($guide->guideAccessibilityReq)->de_las_escaleras == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_las_escaleras" value="na" {{ optional($guide->guideAccessibilityReq)->de_las_escaleras == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td colspan="6">11.5.6	Toda escalera de uso público deberá tener un ancho mínimo de 1,20 metros, su huella entre 28 y 32 centímetro y su contra huella entre 14 y 18 centímetro, sin salientes. La contra huella debe ser llena (no vacía) con tope para el pie del usuario. Según Norma COVENIN 2733-2004.</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="del_ancho_en_escaleras" value="si" {{ optional($guide->guideAccessibilityReq)->del_ancho_en_escaleras == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="del_ancho_en_escaleras" value="no" {{ optional($guide->guideAccessibilityReq)->del_ancho_en_escaleras == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="del_ancho_en_escaleras" value="na" {{ optional($guide->guideAccessibilityReq)->del_ancho_en_escaleras == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td colspan="6">11.5.7	Toda escalera deberá disponer de pasamanos en toda su longitud y ambos sentidos de circulación, a una altura entre 80 y 90 centímetros, medidos entre la superficie del piso y con una separación de la pared de 5 centímetros, Según Norma COVENIN 2733-2004.</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="pasamanos_en_escaleras" value="si" {{ optional($guide->guideAccessibilityReq)->pasamanos_en_escaleras == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="pasamanos_en_escaleras" value="no" {{ optional($guide->guideAccessibilityReq)->pasamanos_en_escaleras == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="pasamanos_en_escaleras" value="na" {{ optional($guide->guideAccessibilityReq)->pasamanos_en_escaleras == 'na' ? 'checked' : '' }} disabled></td>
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
    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify;">
        <thead>
            <tr>
                <th colspan="6" class="bold"><h3><b>11.5.8.De las Barandas en Rampas y Escaleras</b></h3></th>
                <th colspan="1" style="width: 8%;" class="bold text-left">SI</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">NO</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td colspan="6">En  caso  de  ausencia  de  paredes  laterales  que  representa  un  peligro  de  caída:  ¿Las  rampas  y escaleras   disponen de barandas firmes, pasamanos con la altura de 80 y 90 cm., capacidad de carga ≥ 150 Kg y distanciamiento entre barras ≤ 15 cm. al menos en un sentido?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_las_barandas" value="si" {{ optional($guide->guideAccessibilityReq)->de_las_barandas == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_las_barandas" value="no" {{ optional($guide->guideAccessibilityReq)->de_las_barandas == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_las_barandas" value="na" {{ optional($guide->guideAccessibilityReq)->de_las_barandas == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>

        </tbody>
    </table>
    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify;">
        <thead>
            <tr>
                <th colspan="6" class="bold"><h3><b>11.5.9.De las Puertas</b></h3></th>
                <th colspan="1" style="width: 8%;" class="bold text-left">SI</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">NO</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td colspan="6">¿Los ambientes de la edificación separados mediante puertas, en cualquier tipo de modalidad, se prevé  el  paso  a  personas  en  silla  de  ruedas  cumpliendo  con  las  dimensiones  y  especificaciones de  las  puertas  tales  como  sistemas  manuales  de  apertura  y  cierre  y  umbrales,  conforme  a  lo dispuesto en las normas y reglamentaciones técnicas COVENIN NTF 2733.  </td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_las_puertas" value="si" {{ optional($guide->guideAccessibilityReq)->de_las_puertas == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_las_puertas" value="no" {{ optional($guide->guideAccessibilityReq)->de_las_puertas == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_las_puertas" value="na" {{ optional($guide->guideAccessibilityReq)->de_las_puertas == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>

        </tbody>
    </table>
    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify;">
        <thead>
            <tr>
                <th colspan="6" class="bold"><h3><b>11.5.10.De los Puntos de control:</b></h3></th>
                <th colspan="1" style="width: 8%;" class="bold text-left">SI</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">NO</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td colspan="6">Si  la  edificación  tiene  establecido  puntos  de  control,  ¿al  menos  uno  de  los  puntos  de  control cumple  con  las  dimensiones  de  ancho  mínimo  de  90  cm.,  que  no  obstaculice  el  paso  de  una persona  en  silla  de  rueda  conforme  a  lo  dispuesto  en  las  normas  y  reglamentaciones  técnicas COVENIN NTF 2733?.</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_los_puntos_de_control" value="si" {{ optional($guide->guideAccessibilityReq)->de_los_puntos_de_control == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_los_puntos_de_control" value="no" {{ optional($guide->guideAccessibilityReq)->de_los_puntos_de_control == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_los_puntos_de_control" value="na" {{ optional($guide->guideAccessibilityReq)->de_los_puntos_de_control == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>

        </tbody>
    </table>
    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify;">
        <thead>
            <tr>
                <th colspan="6" class="bold"><h3><b>11.5.11.De los Ascensores:</b></h3></th>
                <th colspan="1" style="width: 8%;" class="bold text-left">SI</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">NO</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td colspan="6">Los  ascensores  de  la  edificación  cumplen  con  las  dimensiones  y  especificaciones  de  los dispositivos tales como plataforma de cabina, puertas del ascensor, botón del panel control, botón de emergencia y de parada, botón de llamada en cada nivel, pasamanos en los cerramientos fijos y  dispositivos  y  luminosos;  conforme  a  lo  dispuesto  en  las  normas  y  reglamentaciones  técnicas COVENIN NTF 2733 y referencia normativa de esta - NTF/3656? </td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_los_ascensores" value="si" {{ optional($guide->guideAccessibilityReq)->de_los_ascensores == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_los_ascensores" value="no" {{ optional($guide->guideAccessibilityReq)->de_los_ascensores == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_los_ascensores" value="na" {{ optional($guide->guideAccessibilityReq)->de_los_ascensores == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>

        </tbody>
    </table>
    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify;">
        <thead>
            <tr>
                <td colspan="6" class=""><h3><b>11.5.12.De los Servicios Sanitarios:</b></h3></td>
                <td colspan="1" style="width: 8%;" class="bold text-center">SI</td>
                <td colspan="1" style="width: 8%;" class="bold text-center">NO</td>
                <td colspan="1" style="width: 8%;" class="bold text-center">N/A</td>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td colspan="6">Las salas de servicio sanitario de uso público de la edificación, son accesibles a una persona en silla de rueda de manera que su ocupante entre en el recinto, cierre la puerta, se dirija desde una posición  frontal  o  lateral  a  las  piezas  sanitarias  y  pueda  mantenerse  en  privado  conforme  a  lo dispuesto en las normas y reglamentaciones técnicas COVENIN NTF 2733? </td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_los_servicios_sanitarios" value="si" {{ optional($guide->guideAccessibilityReq)->de_los_servicios_sanitarios == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_los_servicios_sanitarios" value="no" {{ optional($guide->guideAccessibilityReq)->de_los_servicios_sanitarios == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="de_los_servicios_sanitarios" value="na" {{ optional($guide->guideAccessibilityReq)->de_los_servicios_sanitarios == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
            <tr>
                <td colspan="6"><b>11.5.12.1. Señalización:</b>  ¿Las  entradas  de  los  servicios  sanitarios  de  uso  público  de  la  edificación (accesibles a una persona en silla de ruedas) tienen colocados el símbolo internacional de accesibilidad? </td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="senalizacion" value="si" {{ optional($guide->guideAccessibilityReq)->senalizacion == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="senalizacion" value="no" {{ optional($guide->guideAccessibilityReq)->senalizacion == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="senalizacion" value="na" {{ optional($guide->guideAccessibilityReq)->senalizacion == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
            <tr>
                <td colspan="6"><b>11.5.12.2. Lavamanos:</b>   ¿Los   lavamanos   cumplen   con   las   dimensiones   y   especificaciones   o accesorios, de tal manera que permita su uso a personas en sillas de ruedas, conforme a lo dispuesto en las normas y reglamentaciones técnicas COVENIN NTF 2733?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="lavamanos" value="si" {{ optional($guide->guideAccessibilityReq)->lavamanos == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="lavamanos" value="no" {{ optional($guide->guideAccessibilityReq)->lavamanos == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="lavamanos" value="na" {{ optional($guide->guideAccessibilityReq)->lavamanos == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
            <tr>
                <td colspan="6"><b>11.5.12.3. Barras de Sostén:</b> ¿Los recintos privados, accesibles a una persona en silla de ruedas, tienen  colocados  barreras  de  sostén  y  cumplen  con  las  dimensiones  y  especificaciones conforme a lo dispuesto en las normas y reglamentaciones técnicas COVENIN NTF 2733? </td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="barra_de_sosten" value="si" {{ optional($guide->guideAccessibilityReq)->barra_de_sosten == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="barra_de_sosten" value="no" {{ optional($guide->guideAccessibilityReq)->barra_de_sosten == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="barra_de_sosten" value="na" {{ optional($guide->guideAccessibilityReq)->barra_de_sosten == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
            <tr>
                <td colspan="6"><b>11.5.12.4. Accesorios  Sanitarios:</b>  ¿Los  accesorios  sanitarios  tales  como  dispensador  de  jabón, secador  de  manos,  dispensador  de  toallas  u  otros,  están  ubicados  a  una  altura  máxima de 1,00 m sobre el nivel del piso?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="accesorios_sanitarios" value="si" {{ optional($guide->guideAccessibilityReq)->accesorios_sanitarios == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="accesorios_sanitarios" value="no" {{ optional($guide->guideAccessibilityReq)->accesorios_sanitarios == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="accesorios_sanitarios" value="na" {{ optional($guide->guideAccessibilityReq)->accesorios_sanitarios == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
            <tr>
                <td colspan="6"><b>11.5.12.5. Escusados  en  baño  de  uso  público:</b>  ¿El  recinto  utilizable  por  la  persona  en  silla  de ruedas,  se  ubica  lo  más  lejos  posible  de  la  entrada  principal  del  sanitarios  y  cumple  las dimensiones  y  demás  especificaciones  tales  como  dimensiones  mínimas  del  recinto, ancho mínimo de la puerta, espacio lateral para la transferencia desde la silla de rueda al WC  así  como  el  espacio  de  giro  de  maniobra;  conforme  a  lo  dispuesto  en  las  normas  y reglamentaciones técnicas COVENIN NTF 2733?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="excusado_bano_publico" value="si" {{ optional($guide->guideAccessibilityReq)->excusado_bano_publico == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="excusado_bano_publico" value="no" {{ optional($guide->guideAccessibilityReq)->excusado_bano_publico == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="excusado_bano_publico" value="na" {{ optional($guide->guideAccessibilityReq)->excusado_bano_publico == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
            <tr>
                <td colspan="6"><b>11.5.12.6. Urinarios:</b> ¿Las salas de servicios sanitarios de uso público para varones, al menos uno de los urinarios, cumplen las dimensiones y especificaciones conforme a lo dispuesto en las normas y reglamentaciones técnicas? (NTF-2733)</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="urinarios" value="si" {{ optional($guide->guideAccessibilityReq)->urinarios == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="urinarios" value="no" {{ optional($guide->guideAccessibilityReq)->urinarios == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="urinarios" value="na" {{ optional($guide->guideAccessibilityReq)->urinarios == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
            <tr>
                <td colspan="6"><b>11.5.12.7. Duchas:</b> Las duchas cumplen las especificaciones conforme a lo dispuesto en las normas y reglamentaciones técnicas COVENIN NTF 2733?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="duchas" value="si" {{ optional($guide->guideAccessibilityReq)->duchas == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="duchas" value="no" {{ optional($guide->guideAccessibilityReq)->duchas == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="duchas" value="na" {{ optional($guide->guideAccessibilityReq)->duchas == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>

        </tbody>
    </table>
    
    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify;">
        <thead>
            <tr>
                <td colspan="6" class="bold"><h3><b>11.5.13.VENTANAS, CONTROLES Y ACCESORIOS EN GENERAL</b></h3></td>
                <td colspan="1" style="width: 8%;" class="bold text-center">SI</td>
                <td colspan="1" style="width: 8%;" class="bold text-center">NO</td>
                <td colspan="1" style="width: 8%;" class="bold text-center">N/A</td>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td colspan="6"><b>11.5.13.1. La  altura  de  las  cerraduras  de  ventanas,  controles  y  accesorios</b>  que  puedan  ser manipulados  por  los  usuarios,  así  como  <b>el  borde  inferior  de  las  ventanas</b>  en  los ambientes  de  permanencia  prolongadas  por  personas  ¿cumplen  las  especificaciones  o dimensiones conforme con lo dispuesto en la norma técnica COVENIN NTF 2733? </td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="altura_cerradura_ventanas" value="si" {{ optional($guide->guideAccessibilityReq)->altura_cerradura_ventanas == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="altura_cerradura_ventanas" value="no" {{ optional($guide->guideAccessibilityReq)->altura_cerradura_ventanas == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="altura_cerradura_ventanas" value="na" {{ optional($guide->guideAccessibilityReq)->altura_cerradura_ventanas == 'na' ? 'checked' : '' }} disabled></td>
                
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
    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify;">
        <tbody>
            <tr>
                <td colspan="6"><b> 11.5.14 TOMA   DE   ELECTRICIDAD,   DE   COMUNICACIONES   E   INTERRUPTORES   DE CIRCUITOS DE ILUMINACIÓN</b></td>
               <th colspan="1" style="width: 8%;">SI</th>
                <th colspan="1" style="width: 8%;">NO</th>
                <th colspan="1" style="width: 8%;">N/A</th>
                
            </tr>

            <tr>
                <td colspan="6">11.5.14.1. Las  tomas  de  electricidad  y  de  comunicaciones,  así  como  los  interruptores  de  los circuitos de iluminación ¿cumplen las especificaciones o dimensiones conforme con lo dispuesto en la norma técnica COVENIN NTF 2733? </b></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="tomas_electricidad" value="si" {{ optional($guide->guideAccessibilityReq)->tomas_electricidad == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="tomas_electricidad" value="no" {{ optional($guide->guideAccessibilityReq)->tomas_electricidad == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="tomas_electricidad" value="na" {{ optional($guide->guideAccessibilityReq)->tomas_electricidad == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
             <tr>
                <td colspan="6"><b> 11.5.15 PLAZAS Y PARQUES</b></td>
               <th colspan="1" style="width: 8%;">SI</th>
                <th colspan="1" style="width: 8%;">NO</th>
                <th colspan="1" style="width: 8%;">N/A</th>
                
            </tr>
            <tr>
                <td colspan="6">11.5.15.1 Deberán existir rampas para superar desniveles u obstáculos con proximidad no mayor a 2 metros en las zonas de caminerías de plazas y parques, como se prescriben en la Norma COVENINI 3656.</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="rampas_plazas_parques" value="si" {{ optional($guide->guideAccessibilityReq)->rampas_plazas_parques == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="rampas_plazas_parques" value="no" {{ optional($guide->guideAccessibilityReq)->rampas_plazas_parques == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="rampas_plazas_parques" value="na" {{ optional($guide->guideAccessibilityReq)->rampas_plazas_parques == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td colspan="6">11.5.11.2 Debe existir en las rampas no continuas, juntas que no mayores de 1 centímetro, deberán colocar barandas en aquellas rampas o escaleras en la cual existe potencial peligro de caída.</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="juntas_rampas" value="si" {{ optional($guide->guideAccessibilityReq)->juntas_rampas == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="juntas_rampas" value="no" {{ optional($guide->guideAccessibilityReq)->juntas_rampas == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="juntas_rampas" value="na" {{ optional($guide->guideAccessibilityReq)->juntas_rampas == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td colspan="6"> 11.5.11.3 Debe tener en los bancos, brazos firmes en los extremos, con agarraderas de ancho o diámetro no menor de 3.5 centímetro, según la Norma COVENIN 2733-2004. </td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="bancos_en_plaza" value="si" {{ optional($guide->guideAccessibilityReq)->bancos_en_plaza == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="bancos_en_plaza" value="no" {{ optional($guide->guideAccessibilityReq)->bancos_en_plaza == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="bancos_en_plaza" value="na" {{ optional($guide->guideAccessibilityReq)->bancos_en_plaza == 'na' ? 'checked' : '' }} disabled></td>
            </tr>

            <tr>
                <td colspan="6"><b>11.5.16. CENTROS  CULTURALES,  DE  ENTRETENIMIENTO  Y  SALA  DE  ESPECTACULOS PÚBLICOS</b> </td>
                <th colspan="1" style="width: 8%;">SI</th>
                <th colspan="1" style="width: 8%;">NO</th>
                <th colspan="1" style="width: 8%;">N/A</th>
                
            </tr>
            <tr>
                <td colspan="6"> 11.5.12.1.De ser un lugar de esparcimiento y recreación cerrado, tales como   teatros, cines, auditórium, entre otros, ¿tienen reservados y demarcados lugares para la ubicación de  personas  en  silla  de  ruedas,  conforme  con  lo  dispuesto  en  la  norma  técnica  NTF-2733?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="lugar_de_esparcimiento" value="si" {{ optional($guide->guideAccessibilityReq)->lugar_de_esparcimiento == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="lugar_de_esparcimiento" value="no" {{ optional($guide->guideAccessibilityReq)->lugar_de_esparcimiento == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="lugar_de_esparcimiento" value="na" {{ optional($guide->guideAccessibilityReq)->lugar_de_esparcimiento == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td colspan="6"><b>11.5.12.2.</b>¿Los  <b>lugares  para  las  personas  en  sillas  de  rueda</b>  están  ubicados  sobre zonas  horizontales  de  tal  manera  que,  permita  una  buena  visión  hacia  el  área  donde  se presenta  el  evento,  cumpliendo  así  las  características  conforme  con  lo  dispuesto  en  la norma técnica NTF-2733?   </td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="lugares_silla_rueda_vision" value="si" {{ optional($guide->guideAccessibilityReq)->lugares_silla_rueda_vision == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="lugares_silla_rueda_vision" value="no" {{ optional($guide->guideAccessibilityReq)->lugares_silla_rueda_vision == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="lugares_silla_rueda_vision" value="na" {{ optional($guide->guideAccessibilityReq)->lugares_silla_rueda_vision == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td colspan="6"><b>11.5.12.3.</b>¿Promueve la participación de las personas con discapacidad en las actividades deportivas generales en todos los niveles, así como la oportunidad de organizar y desarrollar las actividades deportivas y recreativas específicas entre otras?   </td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="participacion_discapacidad_deporte" value="si" {{ optional($guide->guideAccessibilityReq)->participacion_discapacidad_deporte == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="participacion_discapacidad_deporte" value="no" {{ optional($guide->guideAccessibilityReq)->participacion_discapacidad_deporte == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="participacion_discapacidad_deporte" value="na" {{ optional($guide->guideAccessibilityReq)->participacion_discapacidad_deporte == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td colspan="6"><b>11.5.12.4.</b>¿Promueve la participación e inclusión de las personas con discapacidad en las actividades culturales y artísticas generales en todos los niveles para su beneficio y enriquecimiento de la sociedad?  </td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="participacion_discapacidad_cultural" value="si" {{ optional($guide->guideAccessibilityReq)->participacion_discapacidad_cultural == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="participacion_discapacidad_cultural" value="no" {{ optional($guide->guideAccessibilityReq)->participacion_discapacidad_cultural == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="participacion_discapacidad_cultural" value="na" {{ optional($guide->guideAccessibilityReq)->participacion_discapacidad_cultural == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td colspan="6"><b>11.5.12.5.</b>¿Promueve el esparcimiento y recreación en cuanto a el turismo accesible con un enfoque diferenciado? </td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="turismo_accesible" value="si" {{ optional($guide->guideAccessibilityReq)->turismo_accesible == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="turismo_accesible" value="no" {{ optional($guide->guideAccessibilityReq)->turismo_accesible == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="turismo_accesible" value="na" {{ optional($guide->guideAccessibilityReq)->turismo_accesible == 'na' ? 'checked' : '' }} disabled></td>
            </tr>


        </tbody>
    </table>
    
    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify;">
        <thead>
            <tr>
                <th colspan="6" class="bold"><h3><b>11.5.17 PICTOGRAMAS</b></h3></th>
                <th colspan="1" style="width: 8%;" class="bold text-left">SI</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">NO</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">N/A</th>
            </tr>
        </thead>
        <tbody>  
            <tr>
                <td colspan="6">• Persona con discapacidad motora (símbolo internacional de accesibilidad).
                    • Persona con discapacidad auditiva.
                    • Persona con discapacidad intelectual.
                    • Persona con discapacidad Visual.</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="pictogramas" value="si" {{ optional($guide->guideAccessibilityReq)->pictogramas == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="pictogramas" value="no" {{ optional($guide->guideAccessibilityReq)->pictogramas == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="pictogramas" value="na" {{ optional($guide->guideAccessibilityReq)->pictogramas == 'na' ? 'checked' : '' }} disabled></td>   
            </tr>
        </tbody>
    </table>
  
    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify;">
        <thead>
            <tr>
                <th colspan="6" class="bold"><h3><b>11.5.18 TRANSPORTE PÚBLICO</b></h3></th>
                <th colspan="1" style="width: 8%;" class="bold text-left">SI</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">NO</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="6">11.5.18.1 Dispone de dos (2) puestos adaptados para las personas con discapacidad, con
                seguridad de sujeción inmovilizadora, identificados con el símbolo internacional de accesibilidad.</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="puestos_adaptados_discapacidad" value="si" {{ optional($guide->guideAccessibilityReq)->puestos_adaptados_discapacidad == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="puestos_adaptados_discapacidad" value="no" {{ optional($guide->guideAccessibilityReq)->puestos_adaptados_discapacidad == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="puestos_adaptados_discapacidad" value="na" {{ optional($guide->guideAccessibilityReq)->puestos_adaptados_discapacidad == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td colspan="6">11.5.18.2 Cuenta con entradas directas a nivel de piso plano o en rampa y sistemas de elevación para facilitar el acceso a las personas con discapacidad.</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="entradas_directas_discapacidad" value="si" {{ optional($guide->guideAccessibilityReq)->entradas_directas_discapacidad == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="entradas_directas_discapacidad" value="no" {{ optional($guide->guideAccessibilityReq)->entradas_directas_discapacidad == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="entradas_directas_discapacidad" value="na" {{ optional($guide->guideAccessibilityReq)->entradas_directas_discapacidad == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td colspan="6">11.5.18.3 Dispone de un espacio para el traslado de las ayudas humanas o de las herramientas y dispositivos técnicos, entre otros de las personas con discapacidad.</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="traslado_ayudas" value="si" {{ optional($guide->guideAccessibilityReq)->traslado_ayudas == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="traslado_ayudas" value="no" {{ optional($guide->guideAccessibilityReq)->traslado_ayudas == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="traslado_ayudas" value="na" {{ optional($guide->guideAccessibilityReq)->traslado_ayudas == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td colspan="6">11.5.18.4 ¿Posee el símbolo internacional y la placa especial expedida por las autoridades competente?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="simbolo_internacional" value="si" {{ optional($guide->guideAccessibilityReq)->simbolo_internacional == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="simbolo_internacional" value="no" {{ optional($guide->guideAccessibilityReq)->simbolo_internacional == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="simbolo_internacional" value="na" {{ optional($guide->guideAccessibilityReq)->simbolo_internacional == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
        </tbody>
    </table>
    
    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify;">
        <thead>
            <tr>
                <th colspan="6" class="bold"><h3><b>11.5.19 ACCESIBILIDAD A SERVICIOS DE INFORMACIÓN, COMUNICACIÓN Y TECNOLOGIAS DE LA COMUNICACIONES.</b></h3></th>
                <th colspan="1" style="width: 8%;" class="bold text-left">SI</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">NO</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="6">11.5.19.1 ¿Garantiza como medio de comunicación social, público, privado, comunitario o alternativo, incluye de forma obligatoria en su programación mensajes que promuevan el respeto a los derechos humanos de las personas con discapacidad?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="mensajes_promueven_respeto" value="si" {{ optional($guide->guideAccessibilityReq)->mensajes_promueven_respeto == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="mensajes_promueven_respeto" value="no" {{ optional($guide->guideAccessibilityReq)->mensajes_promueven_respeto == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="mensajes_promueven_respeto" value="na" {{ optional($guide->guideAccessibilityReq)->mensajes_promueven_respeto == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
        
    
    
            <tr>
                <td colspan="6">11:5.19.2 ¿Promueve el acceso de servicios de información, comunicaciones y de otro tipo incluidos
                los servicios electrónicos como también presentar subtítulos, traducción a la lengua de señas
                venezolana u otras medidas necesarias que garanticen la inclusión de personas con discapacidad
                auditiva, así como su adaptación a las nuevas tecnologías a fin de garantizar la inclusión de todas
                las personas con discapacidad?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="acceso_servicios_inclusion_auditiva" value="si" {{ optional($guide->guideAccessibilityReq)->acceso_servicios_inclusion_auditiva == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="acceso_servicios_inclusion_auditiva" value="no" {{ optional($guide->guideAccessibilityReq)->acceso_servicios_inclusion_auditiva == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="acceso_servicios_inclusion_auditiva" value="na" {{ optional($guide->guideAccessibilityReq)->acceso_servicios_inclusion_auditiva == 'na' ? 'checked' : '' }} disabled></td>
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
    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify;">
        <tbody>

            <tr>
                <td colspan="6">11:5.19.3 ¿El prestador de servicio cumple con la programación de servicios de televisión abierta y canales de producción nacional audiovisual que difundan de forma obligatoria campañas y mensajes dirigidos a la formación y concientización en materia de discapacidad, diariamente en horario todo usuario?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="programacion_tv" value="si" {{ optional($guide->guideAccessibilityReq)->programacion_tv == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="programacion_tv" value="no" {{ optional($guide->guideAccessibilityReq)->programacion_tv == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="programacion_tv" value="na" {{ optional($guide->guideAccessibilityReq)->programacion_tv == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
        </tbody>
    </table>
    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify;">
        <thead>
            <tr>
                <th colspan="6" class="bold"><h3><b>11.5.20 ANIMALES DE ASISTENCIA</b></h3></th>
                <th colspan="1" style="width: 8%;" class="bold text-left">SI</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">NO</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="6">11.5.20.1 ¿Facilita el acceso a las personas con discapacidad, que tienen como acompañantes animales entrenados y certificados para sus necesidades de apoyo y servicios?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="animales_asistencia" value="si" {{ optional($guide->guideAccessibilityReq)->animales_asistencia == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="animales_asistencia" value="no" {{ optional($guide->guideAccessibilityReq)->animales_asistencia == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="animales_asistencia" value="na" {{ optional($guide->guideAccessibilityReq)->animales_asistencia == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
        </tbody>
    </table>

    
    <table style="table-layout: fixed; width: 100%; font-size: 12px; text-align: justify;">
        <thead>
            <tr>
                <th colspan="6" class="bold"><h3><b>11.5.21. EDUCACIÓN</b></h3></th>
                <th colspan="1" style="width: 8%;" class="bold text-left">SI</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">NO</th>
                <th colspan="1" style="width: 8%;" class="bold text-left">N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="6">11.5.21.1 ¿Garantiza el derecho a la educación en cualquiera de sus niveles y modalidades sin
                ningún tipo de discriminación con equidad e igualdad de oportunidades, realizando los ajustes
                razonables acordes a las necesidades individuales entre otros.?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="garantia_derecho_educacion" value="si" {{ optional($guide->guideAccessibilityReq)->garantia_derecho_educacion == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="garantia_derecho_educacion" value="no" {{ optional($guide->guideAccessibilityReq)->garantia_derecho_educacion == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="garantia_derecho_educacion" value="na" {{ optional($guide->guideAccessibilityReq)->garantia_derecho_educacion == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td colspan="6">11.5.21.2 ¿Tiene la institución educativa en cualquiera de sus niveles las modalidades de
                    formación permanente del personal docente, asimismo intérpretes de lengua de señas venezolana
                    donde se tenga población con discapacidad auditiva y con sordoceguera, a los fines de satisfacer
                    sus necesidades comunicativas y educativas entre otros.?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="niveles_de_modalidad_formacion" value="si" {{ optional($guide->guideAccessibilityReq)->niveles_de_modalidad_formacion == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="niveles_de_modalidad_formacion" value="no" {{ optional($guide->guideAccessibilityReq)->niveles_de_modalidad_formacion == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="niveles_de_modalidad_formacion" value="na" {{ optional($guide->guideAccessibilityReq)->niveles_de_modalidad_formacion == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td colspan="6">11.5.21.3 ¿Garantiza el ingreso del tres por ciento (3%) de total de sus plazas de las personas con discapacidad en cada carrera o programa nacional de formación entre otros?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="tres_por_ciento" value="si" {{ optional($guide->guideAccessibilityReq)->tres_por_ciento == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="tres_por_ciento" value="no" {{ optional($guide->guideAccessibilityReq)->tres_por_ciento == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="tres_por_ciento" value="na" {{ optional($guide->guideAccessibilityReq)->tres_por_ciento == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td colspan="6">11.5.21.4 ¿Cumple con programas y servicios interdisciplinarios que respondan a sus
                potencialidades y necesidades según su edad mental, con la finalidad de garantizar la atención
                educativa integral, entre otros?</td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="cumple_programas_servicios" value="si" {{ optional($guide->guideAccessibilityReq)->cumple_programas_servicios == 'si' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="cumple_programas_servicios" value="no" {{ optional($guide->guideAccessibilityReq)->cumple_programas_servicios == 'no' ? 'checked' : '' }} disabled></td>
                <td colspan="1" style="width: 8%;" class="bold text-center"><input type="radio" name="cumple_programas_servicios" value="na" {{ optional($guide->guideAccessibilityReq)->cumple_programas_servicios == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
        </tbody>
    </table>
    
    
    <table style="table-layout: fixed; width: 100%; font-size: 12px;">
        <tr>
            <th class="text-left" colspan="9" style="font-size: 14px; font-weight: bold;">11.6 DE LOS DATOS DEL ADMINISTRADO (A) DESIGNADO (A) PARA EL ACOMPAÑAMIENTO DURANTE LA PRACTICA DE LA INSPECCIÓN:</th>
        </tr>
        <tr>
            <th style="font-size: 12px; font-weight: bold; text-align: left;" colspan="3">Nombre(s):</th>
            <th style="font-size: 12px; font-weight: bold; text-align: left;" colspan="3">Apellido(s):</th>
            <th style="font-size: 12px; font-weight: bold; text-align: left;" colspan="3">C. I. N°:</th>
        </tr>
        <tr>
            <td style="font-size: 12px; text-align: left;" colspan="3">{{ optional(optional($guide->bussines)->guideInspection)->name_admin_designe }}</td>
            <td style="font-size: 12px; text-align: left;" colspan="3">{{ optional(optional($guide->bussines)->guideInspection)->last_name_admin_designe }}</td>
            <td style="font-size: 12px; text-align: left;" colspan="3">{{ optional(optional($guide->bussines)->guideInspection)->identity_card_admin }}</td>
        </tr>
        <tr>
            <td style="font-size: 12px; text-align: left;" colspan="3"><strong>Cargo:</strong> {{ ($guide->bussines && $guide->bussines->position) ? $guide->bussines->position->nombre : '' }}</td>
            <td style="font-size: 12px; font-weight: bold; text-align: center; height: 60px; vertical-align: top; padding-top: 5px;" colspan="3">Firma:</td>
            <td style="font-size: 12px; font-weight: bold; text-align: center; height: 60px; vertical-align: top; padding-top: 5px;" colspan="3">Impresión Dactilar:</td>
        </tr>
        <tr>
            <th class="text-left" colspan="9" style="font-size: 14px; font-weight: bold;">11.7 DE LOS DATOS DEL FUNCIONARIO INSPECTOR ACTUANTE:</th>
        </tr>
        <tr>
            <th style="font-size: 12px; font-weight: bold; text-align: left;" colspan="3">Nombre(s):</th>
            <th style="font-size: 12px; font-weight: bold; text-align: left;" colspan="3">Apellido(s):</th>
            <th style="font-size: 12px; font-weight: bold; text-align: left;" colspan="3">C. I. N°:</th>
        </tr>
        <tr>
            <td style="font-size: 12px; text-align: left;" colspan="3">{{ optional($guide->user_id_inspector)->first_name }}</td>
            <td style="font-size: 12px; text-align: left;" colspan="3">{{ optional($guide->user_id_inspector)->last_name }}</td>
            <td style="font-size: 12px; text-align: left;" colspan="3">{{ optional($guide->user_id_inspector)->cedula }}</td>
        </tr>
        <tr>
            <td style="font-size: 12px; text-align: left;" colspan="3"><strong>Providencia Administrativa N°:</strong> {{ optional($guide->user_id_inspector)->providence_administrative }}</td>
            <td style="font-size: 12px; font-weight: bold; text-align: center; height: 60px; vertical-align: top; padding-top: 5px;" colspan="3">Firma:</td>
            <td style="font-size: 12px; font-weight: bold; text-align: center; height: 60px; vertical-align: top; padding-top: 5px;" colspan="3">Sello húmedo:</td>
        </tr>
        <tr>
            <td style="font-size: 12px; text-align: left;" colspan="4"><strong>De fecha:</strong> {{ optional($guide->user_id_inspector)->providence_date ? \Carbon\Carbon::parse(optional($guide->user_id_inspector)->providence_date)->format('d/m/Y') : '__/__/____' }}</td>
            <td style="font-size: 12px; text-align: left;" colspan="5"><strong>Hora:</strong> @if(optional($guide->user_id_inspector)->providence_date && \Carbon\Carbon::parse(optional($guide->user_id_inspector)->providence_date)->format('H:i') !== '00:00'){{ \Carbon\Carbon::parse(optional($guide->user_id_inspector)->providence_date)->format('H:i') }}@endif</td>
        </tr>
        <tr>
            <th class="text-left" colspan="9" style="font-size: 14px; font-weight: bold;">11.8 SUSPENSIÓN DEL PROCESO DE FISCALIZACIÓN</th>
        </tr>
        <tr>
            <td style="font-size: 12px; text-align: left;" colspan="4"><strong>Fecha:</strong> @if(isset($guide->guideObservation) && $guide->guideObservation && $guide->guideObservation->fecha_suspension){{ \Carbon\Carbon::parse($guide->guideObservation->fecha_suspension)->format('d/m/Y') }}@endif</td>
            <td style="font-size: 12px; text-align: left;" colspan="5"><strong>Hora:</strong> @if(isset($guide->guideObservation) && $guide->guideObservation && $guide->guideObservation->hora_suspension && $guide->guideObservation->hora_suspension !== '00:00'){{ $guide->guideObservation->hora_suspension }}@endif</td>
        </tr>
        <tr>
            <td style="font-size: 12px; font-weight: bold; text-align: left;" colspan="9"><strong>MOTIVOS:</strong></td>
        </tr>
        <tr>
            <td style="font-size: 12px; text-align: left; height: 50px; vertical-align: top; padding: 5px; min-height: 40px; border: 1px solid #000;" colspan="9">
                <div style="min-height: 40px; width: 100%;">@if(isset($guide->guideObservation) && $guide->guideObservation && $guide->guideObservation->motivos_suspension){{ $guide->guideObservation->motivos_suspension }}@else&nbsp;@endif</div>
            </td>
        </tr>
        <tr>
            <td style="font-size: 12px; font-weight: bold; text-align: left;" colspan="9"><strong>OBSERVACIONES:</strong></td>
        </tr>
        <tr>
            <td style="font-size: 12px; text-align: left; height: 60px; vertical-align: top; padding: 5px; min-height: 40px; border: 1px solid #000;" colspan="9">
                <div style="min-height: 50px; width: 100%;">@if(isset($guide->guideObservation) && $guide->guideObservation && $guide->guideObservation->observaciones_suspension){{ $guide->guideObservation->observaciones_suspension }}@else&nbsp;@endif</div>
            </td>
        </tr>
    </table>
    {{-- Pie de página desde settings --}}
    @include('admin.pdf._pdf_footer')

</body>
</html>