<!DOCTYPE html>
<html>

<head>
    @php
    $fondo = (count([$workshop]) > 0) ? $workshop->format : '';
    $fondo_reverse = (count([$workshop]) > 0) ? $workshop->format_reverse : '';
    @endphp
    <title>Certificados</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            height: 100%;
        }

        @page {
            size: letter landscape;
            /* Carta horizontal */
            margin: 0;
        }



        .container {
            background-image: url("{{ asset('storage/images/fondos/' . $fondo ) }}");
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center center;
            height: 100%;

        }

        .contenido-curso {
            background-image: url("{{ asset('storage/images/fondos/' . $fondo_reverse ) }}");
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center center;
            padding: 10px;
            min-height: 95%;

        }


        .correlativo {
            
            top: 10px;
            left: 10px;
        }
        .no-correlativo .correlativo {
            display: none !important;
        }

        .membrete {
            text-align: center;
            margin-bottom: 10px;
            margin-top: 20px;
        }

        .certificar {
            margin: 0 auto;
            margin-top: 5%;
        }

        .nombre {
            text-align: center;

            font-weight: bold;
            margin-bottom: 40px;
        }

        .firma {
            text-align: center;
            margin-top: 40px;
        }

        p {
            text-align: center;
        }

        h1 {
            text-transform: uppercase;
        }

        .ppal {
            line-height: 0.2;
        }

        .hr {
            margin: 0 auto;
        }

        .firma-contenido {
            display: inline-block;
            border-top: 2px solid #000;
            padding: 30px;
            width: 250px;
            margin-top: 50px;
        }

        .detallemembrete {
            text-align: center;
        }

        .table {
            border-collapse: collapse;
            width: 100%;
        }

        .table th {
            background-color: #f2f2f2;
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .page_break {
            page-break-before: always;
        }
    </style>
</head>

<body>
    @php
    $horas = 0;
    @endphp
    @foreach($data as  $d)

    {{-- Primera página: mostrar correlativo --}}
    <div class="container correlativo-pagina-1">
        <div style="margin-left:25px" class="correlativo">
            <h3><strong>{{ $d->attendancertificate->certificate_number ?? '' }}</strong></h3>
        </div>
        <div class="membrete">
            <img width="200" src="images/logo.png" alt="Logo de la institución">
        </div>
        <div class="detallemembrete">
            <p>Consejo Nacional para las Personas con Discapacidad (CONAPDIS)</p>
            <p>Otorgan el presente Certificado a :</p>
        </div>
        <div class="certificar">
            <div class="ppal">
                <h1 class="nombre">{{ $d->first_name }} {{$d->last_name}} | C.I : {{ $d->identity_card }}</h1>
            </div>
            <hr>
            <p style="font-size: 25px;">Por haber participado en el taller : </p>
            <p style="font-size: 40px;">{{ $d->workshop->coordinationWorkshop->description }}.</p>
        </div>
        <div class="firma">
            <div class="firma-contenido"> <span>Presidente(a)</span></div>
            @if($d->workshop->facilitator_signature == 1)
            <div class="firma-contenido"> <span>Facilitador</span></div>
            @endif
        </div>
    </div>

    <div class="page_break"></div>

    {{-- Segunda página: NO mostrar correlativo --}}
    <div class="contenido-curso no-correlativo">
        <h3 style="text-align: center;margin-top: 15%;">CONTENIDO PROGRAMÁTICO</h3>
        <table class="table" style="width: 100%;padding:10px;">
            <thead>
                <th style="width: 25%;text-align:center;">Módulo</th>
                <th style="width: 25%;text-align:center;">Objetivo</th>
                <th style="width: 50%;text-align:center;">Contenido</th>
                <!-- <th style="width: 25%;text-align:center;">Horas</th> -->
            </thead>
            <tbody>
                @if(count($contentCertificate) > 0 )
                    @foreach($contentCertificate as $content)
                    <tr>
                        <td style="text-align: center;">{{ $content->module }}</td>
                        <td style="text-align: center;">{{ $content->objetive }}</td>
                        <td style="text-align: center;">{!! $content->content !!}</td>
                        <!-- <td style="text-align: center;">{{ $content->hours }}</td> -->
                        @php
                        $horas = $horas + $content->hours;
                        @endphp
                    </tr>
                    @endforeach
                @endif
                <!-- <tr>
                    <td style="text-align: center;"></td>
                    <td style="text-align: center;"></td>
                    <td style="text-align: center;">Total de Horas Academicas</td>
                    <td style="text-align: center;">{{ $horas }}</td>
                </tr> -->
            </tbody>
        </table>
    </div>

    @endforeach
</body>

</html>