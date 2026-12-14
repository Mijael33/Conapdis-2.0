<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>ACTA</title>
        <style>
            @page {
                margin: 0 !important;
                padding: 0 !important;
            }
            html {
                margin: 0 !important;
                padding: 0 !important;
            }
            body {
                font-family: Arial, sans-serif;
                font-size: 14px;
                margin: 0 !important;
                padding: 0 !important;
            }
            .header-container {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                page-break-inside: avoid;
                border: none !important;
            }
            .html2pdf__page-break {
                page-break-before: always;
                margin-top: 0;
                padding-top: 0;
            }
            .center {
                text-align: center;
            }
            .font {
                font-size: 14px;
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
                font-size: 14px;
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
                font-size: 14px;
            }
            .text-11 {
                font-size: 14px;
            }
            .text-small {
                font-size: 14px;
            }
            .text-9 {
                font-size: 14px;
            }
            .text-8 {
                font-size: 14px;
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
            .ajustar-interlineado {
                line-height: 1.2;
            }
            table {
                font-family: arial, sans-serif;
                border-collapse: collapse;
                width: 100%;
                margin: auto;
                font-size: 14px;
            }
            table th, table tr, table td {
                border: solid 1px;
                font-size: 14px;
            }
            .bold {
                font-weight: bold;
            }
        </style>
    </head>
    <body style="margin: 0 !important; padding: 0 !important;">
        {{-- Encabezado/Cintillo desde settings --}}
        <div class="header-container">
            @include('admin.pdf._pdf_header')
        </div>
        
        
        <div style="margin-top: 5px; padding: 0 50px;">
            <!-- <h4 style="text-align:center; margin-top: 5px; margin-bottom: 5px;">CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD</h4> -->
            <h3 style="text-align:center; margin-top: 25px; margin-bottom: 5px; font-weight: bold; ">1.	ACTA DE CUMPLIMIENTO</h3>
            <h6 style="text-align:center; margin-top: 15px; margin-bottom: 5px; font-style: italic; font-weight: normal; font-size: 14px;">
            "CUMPLIMIENTO DE LAS NORMAS Y REGLAMENTACIONES TÉCNICAS EN MATERIA DE<br>
            ACCESIBILIDAD, BUEN TRATO E INSERCIÓN"
            </h6>
            @php
                $fechaDia = '';
                $fechaMes = '';
                $fechaAnio = '';
                if(isset($actOfCompliance->date) && $actOfCompliance->date) {
                    try {
                        $fecha = \Carbon\Carbon::parse($actOfCompliance->date);
                        $fechaDia = str_pad($fecha->day, 2, '0', STR_PAD_LEFT);
                        $fechaMes = str_pad($fecha->month, 2, '0', STR_PAD_LEFT);
                        $fechaAnio = $fecha->year;
                    } catch (\Exception $e) {
                        $fechaDia = '___';
                        $fechaMes = '___';
                        $fechaAnio = '____';
                    }
                } else {
                    $fechaDia = '___';
                    $fechaMes = '___';
                    $fechaAnio = '____';
                }
                
                $horaH = '';
                $horaM = '';
                $horaAMPM = '';
                if(isset($actOfCompliance->hour) && $actOfCompliance->hour) {
                    try {
                        $hora = \Carbon\Carbon::parse($actOfCompliance->hour);
                        $hora12 = $hora->format('g'); // Hora en formato 12 horas sin cero inicial
                        $horaH = str_pad($hora12, 2, '0', STR_PAD_LEFT);
                        $horaM = str_pad($hora->minute, 2, '0', STR_PAD_LEFT);
                        $horaAMPM = $hora->format('A'); // AM o PM
                    } catch (\Exception $e) {
                        $horaH = '__';
                        $horaM = '__';
                        $horaAMPM = '__';
                    }
                } else {
                    $horaH = '__';
                    $horaM = '__';
                    $horaAMPM = '__';
                }
            @endphp
            <table style="margin-top: 15px; width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 14px;">
                <tr>
                    <td style="width: 33.33%; padding-right: 8px; vertical-align: top; border: none; font-size: 14px;">
                        <span style="font-weight: bold; font-size: 14px;">1.1. ACTA N°:</span>
                        <span style="border-bottom: 1px solid #000; display: inline-block; min-width: 120px; margin-left: 3px; padding: 0 2px; font-size: 14px;">
                            {{$actOfCompliance->num_acta ?? '______'}}
                        </span>
                    </td>
                    <td style="width: 33.33%; padding-right: 8px; vertical-align: top; border: none; font-size: 14px;">
                        <span style="font-weight: bold; font-size: 14px;">1.2. FECHA:</span>
                        <span style="border-bottom: 1px solid #000; display: inline-block; min-width: 25px; margin-left: 3px; padding: 0 2px; font-size: 14px;">
                            {{$fechaDia}}
                        </span>
                        <span style="margin: 0 1px; font-size: 14px;">/</span>
                        <span style="border-bottom: 1px solid #000; display: inline-block; min-width: 25px; padding: 0 2px; font-size: 14px;">
                            {{$fechaMes}}
                        </span>
                        <span style="margin: 0 1px; font-size: 14px;">/</span>
                        <span style="border-bottom: 1px solid #000; display: inline-block; min-width: 35px; padding: 0 2px; font-size: 14px;">
                            {{$fechaAnio}}
                        </span>
                        <span style="font-size: 14px;">:</span>
                    </td>
                    <td style="width: 33.33%; vertical-align: top; border: none; font-size: 14px;">
                        <span style="font-weight: bold; font-size: 14px;">1.3. HORA:</span>
                        <span style="border-bottom: 1px solid #000; display: inline-block; min-width: 20px; margin-left: 3px; padding: 0 2px; font-size: 14px;">
                            {{$horaH}}
                        </span>
                        <span style="margin: 0 1px; font-size: 14px;">:</span>
                        <span style="border-bottom: 1px solid #000; display: inline-block; min-width: 20px; padding: 0 2px; font-size: 14px;">
                            {{$horaM}}
                        </span>
                        <span style="border-bottom: 1px solid #000; display: inline-block; min-width: 25px; margin-left: 2px; padding: 0 2px; font-size: 14px;">
                            {{$horaAMPM}}
                        </span>
                        <span style="margin-left: 2px; font-size: 14px;">-</span>
                    </td>
                </tr>
            </table>
            <table style="font-size: 14px;">
                <tr>
                    <th class="td-center" colspan="8" style="font-size: 14px;">2.	DE LOS DATOS DE LA IDENTIDAD DE TRABAJO O RAZÓN SOCIAL OBJETO DE INSPECCIÓN:</th>
                    </tr>
                    <tr>
                        <td  colspan="4"><span class="bold">2.1.	Razón Social:</span>  {{ ($actOfCompliance->busine) ? $actOfCompliance->busine->nombre : '' }}</td>
                        <td  colspan="4"><span class="bold">2.2.	R.I.F. N°:</span>  {{ ($actOfCompliance->busine) ? $actOfCompliance->busine->rif : '' }}</td>
                    </tr>
                    
                    <tr>
                        <th class="td-center" colspan="8">2.3 Denominación Comercial:</th>
                    </tr>
                    <tr>
                        <td colspan="2"  class=" bold">2.4 Región</td>
                        <td colspan="2"  class=" bold">2.5 Estado</td>
                        <td colspan="2"  class=" bold">2.6 Municipio</td>
                        <td colspan="2"  class=" bold">2.7 Parroquia</td>
                    </tr>
                    <tr>
                        <td colspan="2">VENEZUELA</td>
                        <td colspan="2" >{{ ($actOfCompliance->busine) ? ($actOfCompliance->busine->state) ?  $actOfCompliance->busine->state->nombre : '' : '' }}</td>
                        <td colspan="2" >{{ ($actOfCompliance->busine) ? ($actOfCompliance->busine->municipality) ?  $actOfCompliance->busine->municipality->nombre : '' : '' }}</td>
                        <td colspan="2" >{{ ($actOfCompliance->busine) ? ($actOfCompliance->busine->parishe) ?  $actOfCompliance->busine->parishe->nombre : '' : '' }}</td>
                    </tr>
                    <tr>
                        <td colspan="8"  class=" bold">2.8 Ubicación</td>
                    </tr>
                    <tr>
                        <td colspan="8">{{ ($actOfCompliance->busine) ? ($actOfCompliance->busine->direccion) : '' }}</td>
                    </tr>
                    <tr>
                        <td class=" bold" colspan="4">2.9 N° Teléfono</td>
                        <td class=" bold" colspan="4">2.10 Email</td>        
                    </tr>
                    
                    <tr>
                        <td colspan="4">{{ ($actOfCompliance->busine) ? ($actOfCompliance->busine->telefono1) : '' }}</td>
                        <td colspan="4">{{ ($actOfCompliance->busine) ? ($actOfCompliance->busine->correo_electronico_responsable_aplicacion) : '' }}</td>        
                    </tr>
                    <tr>
                        <td class=" bold" colspan="4"> &nbsp;</td>
                        <td class=" bold" colspan="4"> &nbsp;</td>        
                    </tr>
                    <tr>
                        <th class="td-center" colspan="8">3. DEL REGISTRO DE LA ENTIDAD DE TRABAJO O RAZÓN SOCIAL:</th>
                    </tr>
                    <tr>
                        <td colspan="2" class="bold">3.1 Expediente N° :</td>
                        <td colspan="4" class="bold">3.2 Solicitud de Inspección N°:</td>
                        <td colspan="2" class="bold">3.3 Unidad de Fiscalización:</td>
                    </tr>
                    <tr>
                        <td colspan="2">{{ ($actOfCompliance->expedient) ? ($actOfCompliance->expedient->num_expedient) : '' }}</td>
                        <td colspan="4">{{ ($actOfCompliance->guide) ? ($actOfCompliance->guide->inspection_request) ? $actOfCompliance->guide->inspection_request->id : '' : '' }}</td>
                        <td colspan="2">{{ ($actOfCompliance->guide) ? ($actOfCompliance->guide->inspection_unit) ? $actOfCompliance->guide->inspection_unit->name : '' : '' }}</td>
                    </tr>
                    <tr>
                        <td colspan="2"  class=" bold">3.4 Guía de Inspección Técnica N°:</td>
                        <td colspan="2"  class=" bold">3.5 Fecha de la Guía Inspección:</td>
                        <td colspan="2"  class=" bold">3.6 Boleta de Ordenamientos N°:</td>
                        <td colspan="2"  class=" bold">3.7 Fecha de la Boleta de ordenamientos:</td>
                    </tr>
                    <tr>
                        <td colspan="2">{{ ($actOfCompliance->guide) ? $actOfCompliance->guide->num_guia  : '' }}</td>
                        <td colspan="2">{{ ($actOfCompliance->guide) ? $actOfCompliance->guide->date_inspection  : '' }}</td>
                        <td colspan="2">{{ ($actOfCompliance->boleta) ? $actOfCompliance->boleta->num_boleta  : '' }}</td>
                        <td colspan="2">{{ ($actOfCompliance->boleta) ? $actOfCompliance->boleta->date  : '' }}</td>
                    </tr>
                    <tr >
                    <th class="td-center" colspan="8">4.DEL REPRESENTANTE LEGAL DE LA ENTIDAD DE TRABAJO O RAZÓN SOCIAL:</th>
                </tr>
                <tr>
                    <td colspan="2"  class=" bold">4.1 Nombre(s)</td>
                    <td colspan="2"  class=" bold">4.2 Apellido(s)</td>
                    <td colspan="2"  class=" bold">4.3 C.I.N°</td>
                    <td colspan="2"  class=" bold">4.4 Cargo</td>
                </tr>
                <tr>
                    <td colspan="2">{{ ($actOfCompliance->busine) ? ($actOfCompliance->busine->nombres_representante_legal) : '' }}</td>
                    <td colspan="2">{{ ($actOfCompliance->busine) ? $actOfCompliance->busine->apellidos_representante_legal : '' }}</td>
                    <td colspan="2">{{ ($actOfCompliance->busine) ? $actOfCompliance->busine->cedula_representante_legal : '' }}</td>
                    <td colspan="2">{{ ($actOfCompliance->busine) ? ($actOfCompliance->busine->position) ? ($actOfCompliance->busine->position->nombre) : '' : '' }}</td>
                </tr>
                <tr>
                    <th class="td-center" colspan="8">5. DE LOS DATOS DEL ADMINISTRADO (A) DESIGNADO (A) PARA PRACTICAR LA INSPECCIÓN:</th>
                </tr>
                <tr>
                    <td colspan="2" class="bold">5.1 Nombre(s):</td>
                    <td colspan="4" class="bold">5.2 Apellido(s)</td>
                    <td colspan="2" class="bold">5.3 C.I.N°</td>
                </tr>
                <tr>
                    <td colspan="2">{{ ($actOfCompliance->user_inspector) ? $actOfCompliance->user_inspector->first_name : '' }}</td>
                    <td colspan="4">{{ ($actOfCompliance->user_inspector) ? $actOfCompliance->user_inspector->last_name : '' }}</td>
                    <td colspan="2">{{ ($actOfCompliance->user_inspector) ? $actOfCompliance->user_inspector->cedula : '' }}</td>
                </tr>
                <tr>
                    <td colspan="2" class="bold">5.4 Cargo :</td>
                    <td colspan="4" class="bold">5.5 Telefono:</td>
                    <td colspan="2" class="bold">5.6 Email:</td>
                </tr>
                <tr>
                    <td colspan="2">{{ ($actOfCompliance->guide) ? ($actOfCompliance->guide->position) ? $actOfCompliance->guide->position->nombre : '' : '' }}</td>
                    <td colspan="4">{{ ($actOfCompliance->guide) ? $actOfCompliance->guide->phone_admin : '' }}</td>
                    <td colspan="2">{{ ($actOfCompliance->guide) ? $actOfCompliance->guide->email_admin : '' }}</td>
                </tr>
                <tr>
                    <th class="td-center" colspan="8" style="font-size: 14px;">6. DE LA CLASIFICACIÓN DE LA EDIFICACIÓN SEGÚN EL TIPO DE OCUPACIÓN</th>
                </tr>
                @php
                    $selectedType = ($actOfCompliance->guide && $actOfCompliance->guide->occupation_type) ? $actOfCompliance->guide->occupation_type->name : '';
                    $selectedTypeLower = mb_strtolower(trim($selectedType));
                @endphp
                <tr>
                    <td colspan="2" style="font-size: 14px;">
                        <span class="bold">6.1. Comercial:</span>
                        @php
                            $isSelected = (stripos($selectedTypeLower, 'comercial') !== false);
                        @endphp
                        <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; margin-left: 5px; text-align: center; line-height: 15px; vertical-align: middle; font-size: 11px;">{{ $isSelected ? 'X' : '' }}</span>
                    </td>
                    <td colspan="2" style="font-size: 14px;">
                        <span class="bold">6.2. Industrial:</span>
                        @php
                            $isSelected = (stripos($selectedTypeLower, 'industrial') !== false);
                        @endphp
                        <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; margin-left: 5px; text-align: center; line-height: 15px; vertical-align: middle; font-size: 11px;">{{ $isSelected ? 'X' : '' }}</span>
                    </td>
                    <td colspan="2" style="font-size: 14px;">
                        <span class="bold">6.3. Oficinas:</span>
                        @php
                            $isSelected = (stripos($selectedTypeLower, 'oficinas') !== false || stripos($selectedTypeLower, 'oficina') !== false);
                        @endphp
                        <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; margin-left: 5px; text-align: center; line-height: 15px; vertical-align: middle; font-size: 11px;">{{ $isSelected ? 'X' : '' }}</span>
                    </td>
                    <td colspan="2" style="font-size: 14px;">
                        <span class="bold">6.4. Educacional:</span>
                        @php
                            $isSelected = (stripos($selectedTypeLower, 'educacional') !== false || stripos($selectedTypeLower, 'educativo') !== false || stripos($selectedTypeLower, 'educacion') !== false);
                        @endphp
                        <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; margin-left: 5px; text-align: center; line-height: 15px; vertical-align: middle; font-size: 11px;">{{ $isSelected ? 'X' : '' }}</span>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="font-size: 14px;">
                        <span class="bold">6.5. Recreativo:</span>
                        @php
                            $isSelected = (stripos($selectedTypeLower, 'recreativo') !== false || stripos($selectedTypeLower, 'recreacion') !== false);
                        @endphp
                        <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; margin-left: 5px; text-align: center; line-height: 15px; vertical-align: middle; font-size: 11px;">{{ $isSelected ? 'X' : '' }}</span>
                    </td>
                    <td colspan="2" style="font-size: 14px;">
                        <span class="bold">6.6. Asistencial:</span>
                        @php
                            $isSelected = (stripos($selectedTypeLower, 'asistencial') !== false || stripos($selectedTypeLower, 'asistencia') !== false);
                        @endphp
                        <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; margin-left: 5px; text-align: center; line-height: 15px; vertical-align: middle; font-size: 11px;">{{ $isSelected ? 'X' : '' }}</span>
                    </td>
                    <td colspan="2" style="font-size: 14px;">
                        <span class="bold">6.7. Alojamiento Turístico:</span>
                        @php
                            $isSelected = (stripos($selectedTypeLower, 'alojamiento') !== false || stripos($selectedTypeLower, 'turístico') !== false || stripos($selectedTypeLower, 'turistico') !== false || stripos($selectedTypeLower, 'hotel') !== false);
                        @endphp
                        <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; margin-left: 5px; text-align: center; line-height: 15px; vertical-align: middle; font-size: 11px;">{{ $isSelected ? 'X' : '' }}</span>
                    </td>
                    <td colspan="2" style="font-size: 14px;">
                        <span class="bold">6.8. Sitio de Reunión:</span>
                        @php
                            $isSelected = (stripos($selectedTypeLower, 'reunión') !== false || stripos($selectedTypeLower, 'reunion') !== false || stripos($selectedTypeLower, 'reuniones') !== false);
                        @endphp
                        <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; margin-left: 5px; text-align: center; line-height: 15px; vertical-align: middle; font-size: 11px;">{{ $isSelected ? 'X' : '' }}</span>
                    </td>
                </tr>
                <tr>
                    <td colspan="3" style="font-size: 14px;">
                        <span class="bold">6.9. Transporte y Estacionamiento para vehículos:</span>
                        @php
                            $isSelected = (stripos($selectedTypeLower, 'transporte') !== false || stripos($selectedTypeLower, 'estacionamiento') !== false || stripos($selectedTypeLower, 'estacion') !== false || stripos($selectedTypeLower, 'vehículo') !== false || stripos($selectedTypeLower, 'vehiculo') !== false);
                        @endphp
                        <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; margin-left: 5px; text-align: center; line-height: 15px; vertical-align: middle; font-size: 11px;">{{ $isSelected ? 'X' : '' }}</span>
                    </td>
                    <td colspan="2" style="font-size: 14px;">
                        <span class="bold">6.10. Otros:</span>
                        @php
                            $isSelected = (stripos($selectedTypeLower, 'otros') !== false || stripos($selectedTypeLower, 'otro') !== false);
                        @endphp
                        <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; margin-left: 5px; text-align: center; line-height: 15px; vertical-align: middle; font-size: 11px;">{{ $isSelected ? 'X' : '' }}</span>
                    </td>
                    <td colspan="3" style="font-size: 14px;">
                        <span class="bold">6.11. Especificar:</span>
                        <span style="margin-left: 5px;">
                            {{ ($actOfCompliance->guide && $actOfCompliance->guide->occupation_type && (stripos($selectedTypeLower, 'otros') !== false || stripos($selectedTypeLower, 'otro') !== false)) ? $selectedType : '' }}
                        </span>
                    </td>
                </tr>
            </table>
            {{-- Pie de página desde settings --}}
            @include('admin.pdf._pdf_footer')
            <div class="html2pdf__page-break" style="page-break-before: always; margin-top: 0; padding-top: 0;"></div>
            {{-- Encabezado/Cintillo repetido en nueva página --}}
            <div class="header-container">
                @include('admin.pdf._pdf_header')
            </div>
            <div style="margin-top: 5px; padding: 0 20px;">
            <table style="font-size: 14px;">
                <tr>
                    <th class="td-center" colspan="8">7. DEL CUMPLIMIENTO DE LAS NORMAS Y REGLAMENTACIONES TÉCNICAS DE ACCESIBILIDAD:</th>
                </tr>
                <tr>
                    <td colspan="8" style="text-align: justify; font-size: 14px; padding: 10px;">
                        <p style="font-size: 14px; text-align: justify; text-justify: inter-word; margin: 0; padding: 10px;"> En acatamiento a lo establecido en el artículo 81 de la Constitución de la República Bolivariana de Venezuela de 1999; concatenado con los artículos 3 literales "b" y "f" artículo 4 literal "e" artículo 5 numeral 2 y el artículo 9 numeral 1 literal "a" y numeral 2 literales "a", "b" y "d" de la Convención Sobre los Derechos de las Personas con Discapacidad del 13/12/2006; y, con los artículos: 3,32,33,36,37,48,49,54 de la Ley Orgánica para la Inclusión, Igualdad y Desarrollo integral de las Personas con Discapacidad del 27/06/2024; Se deja constancia que inspectores adscritos a la Gerencia de Fiscalización del Consejo Nacional para las Personas con Discapacidad (CONAPDIS), practicaron una inspección técnica especializada en la edificación privada de uso público, entidad de trabajo o razón social más arriba identificada en renglón correspondiente N° 2; A los fines de verificar el cumplimiento de las normas y reglamentaciones técnicas en materia de accesibilidad establecidas en las Normas Referidas por SENCAMER 2733 <em>"Principios Generales para el Diseño, Proyecto, Construcción, Remodelación y Adecuación de Edificaciones para evitar las Barreras Físicas y que dichos espacios sean completamente Accesible y Transitable con Autonomía, Comodidad y Seguridad por las Personas"</em>; y, según consta en guía de inspección técnica referida más arriba en renglón correspondiente N° 3: 2.4 y 2.5 y después de ordenarse la reparación según boleta de ordenamiento referida más arriba en renglón correspondiente N° 3: 3.6 y 3.7 y, subsanadas las fallas que fueron identificadas durante el desarrollo de la inspección técnica especializada; Se pudo comprobar, por parte entidad de trabajo o razón social más arriba identificada en renglón correspondiente N° 2; el cumplimiento de las normas y reglamentaciones técnicas en materia de accesibilidad contenidas en la norma referidas por SENCAMER 2733 y demás referencias normativas nacionales que contienen disposiciones que al ser citadas constituyen requisitos de esta norma venezolana (SENCAMER 2733), así como de las referencias de normativas y reglamentaciones técnicas del Instituto Uruguayo de Normas Técnicas (UNIT) en materia de Accesibilidad al Medio Físico, que son objeto de consulta hasta tanto sea publicada la Norma Venezolana Correspondiente..<br><br>
                        <em>La presente acta es válida única y exclusivamente ante esta Institución (CONAPDIS), por cuanto forma parte 
                        del proceso de tramitación del "Certificado de Cumplimiento ABI"; No es válida para realizar trámites administrativos 
                        ante otros Organismos o Entes del Estado; Para tales fines, el documento que se debe exigir es el "Certificado de Cumplimiento ABI" 
                        que es el documento definitivo expedido por el CONAPDIS, válido por un año.</em></p>
                    </td>
                </tr>
            </table>
            <table style="font-size: 14px; border-collapse: collapse;">
                <tr>
                    <th class="td-center" colspan="8" style="font-size: 14px; border: 1px solid #000;">8. DE LAS FIRMAS DEL FISCAL ACTUANTE Y DE LA  ENTIDAD DE TRABAJO O RAZÓN SOCIAL</th>
                </tr>
                <tr>
                    <td colspan="2" style="border: 1px solid #000; font-size: 14px;"><strong>Nombre (s):</strong></td>
                    <td colspan="2" style="border: 1px solid #000; font-size: 14px;"><strong>Apellido (s):</strong></td>
                    <td colspan="2" style="border: 1px solid #000; font-size: 14px;"><strong>C. I. N°:</strong></td>
                    <td colspan="2" style="border: 1px solid #000; font-size: 14px;"><strong>8.4 Providencia:</strong></td>
                </tr>
                <tr>
                    <td colspan="2" style="border: 1px solid #000; height: 20px;">{{ ($actOfCompliance->user_inspector) ? $actOfCompliance->user_inspector->first_name : '' }}</td>
                    <td colspan="2" style="border: 1px solid #000; height: 20px;">{{ ($actOfCompliance->user_inspector) ? $actOfCompliance->user_inspector->last_name : '' }}</td>
                    <td colspan="2" style="border: 1px solid #000; height: 20px;">{{ ($actOfCompliance->user_inspector) ? $actOfCompliance->user_inspector->cedula : '' }}</td>
                    <td colspan="2" style="border: 1px solid #000; height: 20px;">{{ ($actOfCompliance->user_inspector) ? $actOfCompliance->user_inspector->providence_administrative : '' }}</td>
                </tr>
                <tr>
                    <td colspan="2" class="bold" style="border: 1px solid #000; font-size: 14px;">8.5	Firma del Representate Legal:</td>
                    <td colspan="4" class="bold" style="border: 1px solid #000; font-size: 14px;">8.6 Firma del Fiscal</td>
                    <td colspan="2" class="bold" style="border: 1px solid #000; font-size: 14px;">8.7 Sello Troquelado</td>
                </tr>
                <tr>
                    <td colspan="2" style="border: 1px solid #000; height: 50px; vertical-align: top;">&nbsp;</td>
                    <td colspan="4" style="border: 1px solid #000; height: 50px; vertical-align: top;">&nbsp;</td>
                    <td colspan="2" style="border: 1px solid #000; height: 50px; vertical-align: top;">&nbsp;</td>
                </tr>
                
            </table>
                
            </div>
        </div>
        
        {{-- Pie de página desde settings --}}
        @include('admin.pdf._pdf_footer')
    </body>
</html>

