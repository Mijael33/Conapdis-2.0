<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title></title>
        <style>
            .center {
                text-align: center;
            }
            .font {
                font-size: 12px;
            }
            .justify {
                text-align: justify;
                text-justify: inter-word;
            }
        .titulo{
            
            font-weight: bold;
        }

        .nro-correlativo{
            color: red;
            font-size: 16px;
        }

        .derecha{
            text-align: left;

        }

        .izquierda{
            text-align: right;

        }

        .text-normal{
            font-size: 14px;
        }

        .text-medio{
            font-size: 12px;
        }
        .text-11{
            font-size: 11px;
        }
        .text-small{
            font-size: 10px;
        }

        .text-9{
            font-size: 9px;
        }

        .text-8{
            font-size: 8px;
        }

        .espacio-superior{
            margin-top: -12px;
        }

        .espacio-superior-small{
            margin-top: 5px;
        }

        .ancho-medio{
            width: 50%;
        }

        .ancho-full{
            width: 100%;
        }

        .ancho-medio-alto{
            width: 75%;
        }

        .ancho-90{
            width: 90%;
        }

        .table{
            border-collapse: collapse;
        }
        
        .borde{
            border: 1px solid #000;
        }

        .sin-borde{
            border: none;
        }

        .top{
            vertical-align: top;
        }

        .under-dotted{    
            border-bottom: 1px dotted #000;
            text-decoration: none;
        }

        .content-1{
            width: 5%;
        }

        .content-9{
            width: 20%;
        }

        .sangria-1{
            margin-left: 28px;
        }

        .sangria-2{
            margin-left: 36px;
        }

        .sangria-3{
            margin-left: 54px;
        }

        .sangria-sub{
            margin-left: 14px;
            
        }

        
        .page-break { page-break-before: always; }

        .table-center{
            margin: 0 auto; 
        }

        .justify{
            text-align: justify;
        }

        td.justify {
            padding-left: 8px;
            padding-right: 8px; 
        }
        .lineal{
            
        }
        .lineal>div{
            max-width:91%;

        }
        .lineal>*{
           display: inline-block;
           vertical-align:top;
        }

        .sangria-lista{
            list-style-type: none;
            margin: 0;
            padding: 0;
            margin-bottom: 4px;
        }

        .sangria-lista>li{
            margin-top: 5px;
            padding-left: 10px;
            padding-right: 10px;
        }
    </style>
    </head>
    <body>
        {{-- Encabezado/Cintillo desde settings --}}
        <div class="logo">
              @include('admin.pdf._pdf_header')
            <h2 style="text-align:center;color:red;font-size:30px;line-height:0">CERTIFICADO ABI</h2>
            <h5 style="text-align:center;color:red;font-size:20px;line-height:0"> ACCESIBILIDAD – BUEN TRATO – INSERCIÓN LABORAL</h5>
        </div>
        <div style="margin-top:-25px" class="espacio-superior izquierda">
            <h6><b>Nº 0000{{ $certAbi->number_certificate }}</b></h6>
        </div>

        <p class="justify font">El CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD, en acatamiento a lo establecido en el artículo 81
        de la Constitución de la República Bolivariana de Venezuela; y con lo dispuesto la Convención sobre los Derechos Humanos de
        las Personas con Discapacidad, en los artículos 3 literales “b” y “f”; artículo 4 literal “e”; artículo 5 numeral 2; artículo 8 literal
        “c”; artículo 9 numeral 1 literales “a” y “b”; y, numeral 2, literales “a”, “b” y “d” ; así como en la Ley Orgánica para la
        Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad, en los artículos 3, 32, 33, 48, 49 y 54, Ley publicada en
        la Gaceta Oficial de la República Bolivariana de Venezuela N.º 6.817 Extraordinaria de fecha 27/06/2024; CERTIFICA que el
        Sujeto Pasivo o razón social.<p>
        
        <div class="center espacio-superior">

                <h4><b>{{ $certAbi->busine->nombre }}<br>RIF: {{ $certAbi->busine->rif }}</b></h4>
                <p style="font-size: 14px;">ENTIDAD UBICADA EN:</p>
               
            <table style="width:100%" class="ancho-full">
                <thead>
                    <tr>
                        <th style="font-size:14px">PARROQUIA:</th>
                        <th style="font-size:14px">MUNICIPIO:</th>
                        <th style="font-size:14px">ESTADO:</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="center">{{ $certAbi->busine->parishe->nombre }}</td>
                        <td class="center">{{ $certAbi->busine->municipality->nombre }}</td>
                        <td class="center">{{ $certAbi->busine->state->nombre }}</td>
                    </tr>
                </tbody>
            </table>

            <p class="justify font">Cumple con lo dispuesto en la<b> Convención sobre los Derechos de las Personas con Discapacidad; la Ley Orgánica para la
            Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad; las normas jurídicas vigentes aplicables; y
            las normas y reglamentaciones técnicas Normas COVENIN y demás Normas referenciales por SENCAMER</b> en materia
            de accesibilidad. En consecuencia, en uso de las atribuciones conferidas por la Ley Orgánica para la Inclusión, Igualdad y
            Desarrollo Integral de las Personas con Discapacidad, artículo 68, numeral 11, y el artículo 72 numerales 1, 3 y 9, la
            Presidencia del Consejo para las Personas con Discapacidad, otorga el presente “CERTIFICADO ABI” (ACCESIBILIDAD,
            BUEN TRATO E INSERCIÓN)”, válido por un (1) año, contados a partir de la fecha de emisión, y sujeto a renovación anual,
            previa verificación del mantenimiento de las condiciones que dieron lugar a su otorgamiento</p>

               <p class="justify font">Se advierte que cualquier modificación a la edificación donde funciona el sujeto pasivo o razón social o alteración efectuada a
                la condición de las edificaciones y su entorno urbano que garantiza o facilita a las personas su ingreso, el recorrido, su
                utilización y el egreso de las mismas en forma segura, autónoma y cómoda; sin la debida aprobación de esta Institución
                (CONAPDIS), invalidará el presente Certificado y dará lugar a las sanciones previstas en las leyes que rigen la materia.</p>

                 <br>

                 <table class="ancho-full"> 
                <thead>
                    <tr>
                        <th style="font-size:14px">FISCAL ACTUANTE</th>
                        <th style="font-size:14px">PROVIDENCIA ADMINISTRATIVA N. º:</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="center">
                        <td>{{ $certAbi->inspector->first_name }} {{ $certAbi->inspector->last_name }}</td>
                        <td>{{ $certAbi->inspector->providence_administrative }}</td>
                    </tr>
                    <tr class="center">
                        <td style="font-size:14px"><b>EXPEDIENTE Nº:</b></td>
                        <td style="font-size:14px"><b>UNIDAD DE FISCALIZACIÓN:</b></td>
                    </tr>
                    <tr class="center">
                        <td>{{ $certAbi->busine->expedient->num_expedient }}</td>
                        <td>{{ ($certAbi->guiaIns) ? $certAbi->guiaIns->inspection_unit->name : '' }}</td>
                    </tr>
                    <tr class="center">
                        <td style="font-size:14px"><b>FECHA DE EXPEDICIÓN:</b></td>
                        <td style="font-size:14px"><b>FECHA DE VENCIMIENTO:</b></td>
                    </tr>
                    <tr class="center">
                        <td>{{ $certAbi->date_certificate }}</td>
                        <td>{{ $certAbi->due_date }}</td>
                    </tr>
                </tbody>
            </table>
                <div class="espacio-superior center" >
            <table class="ancho-full">
                <tr>
                    <td class="center" style="width: 70%; font-size:20px; text-align: center;margin-top:75px;">
                        <p class="font"><b>Msc. Aurelix Johana Salcedo Medina</b><br>
                        Presidenta del Consejo Nacional para las Personas con Discapacidad<br>
                        Gaceta Oficial N° 43.314 de fecha 10 de febrero de 2026</p>
                    </td>
                </tr>
            </table>
        </div>

         <!--    <div class="espacio-superior izquierda">
                <table class="ancho-full">
                    <tr>
                        <td class="izquierda top" style="width: 70%; font-size:20px; text-align: izquierda;" colspan="50">
                        <b><img src="data:image/png;base64,{!! base64_encode(QrCode::format('png')->size(230)->generate(URL::to('/admin/CertificadoAbi/'.$certAbi->id))) !!}" width="150px" height="135px"></b></td>
                        </tr>
                </table>
            </div> -->
        </div>

    
        {{-- Pie de página desde settings --}}
        @include('admin.pdf._pdf_footer')
    </body>
</html>