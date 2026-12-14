<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Certificado ABI</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 20px;
            }
            .header {
                text-align: center;
                margin-bottom: 20px;
            }
            .logo {
                max-width: 200px;
                margin-bottom: 10px;
            }
            .title {
                font-size: 24px;
                font-weight: bold;
                margin-bottom: 10px;
            }
            .subtitle {
                font-size: 18px;
                margin-bottom: 20px;
            }
            .content {
                margin-bottom: 20px;
            }
            .footer {
                margin-top: 40px;
                text-align: center;
            }
            .signature {
                margin-top: 60px;
                text-align: center;
            }
            .signature-line {
                width: 200px;
                border-top: 1px solid black;
                margin: 0 auto;
                margin-bottom: 5px;
            }
            .signature-name {
                font-weight: bold;
            }
            .signature-title {
                font-style: italic;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
            }
            th, td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: left;
            }
            th {
                background-color: #f2f2f2;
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
        <div class="header">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">
            <div class="title">CERTIFICADO DE ACCESIBILIDAD</div>
            <div class="subtitle">CONAPDIS</div>
        </div>

        <div class="content">
            <p>Por medio del presente se certifica que la empresa:</p>
            
            <table>
                <tr>
                    <th>Razón Social</th>
                    <td>{{ optional($certAbi->busine)->nombre ?? 'No especificado' }}</td>
                </tr>
                <tr>
                    <th>RIF</th>
                    <td>{{ optional($certAbi->busine)->rif ?? 'No especificado' }}</td>
                </tr>
                <tr>
                    <th>Dirección</th>
                    <td>{{ optional($certAbi->busine)->address ?? 'No especificado' }}</td>
                </tr>
                <tr>
                    <th>Parroquia</th>
                    <td class="center">{{ optional($certAbi->busine)->parishe->name ?? 'No especificado' }}</td>
                </tr>
                <tr>
                    <th>Municipio</th>
                    <td class="center">{{ optional($certAbi->busine)->municipality->name ?? 'No especificado' }}</td>
                </tr>
                <tr>
                    <th>Estado</th>
                    <td class="center">{{ optional($certAbi->busine)->state->name ?? 'No especificado' }}</td>
                </tr>
                <tr>
                    <th>Teléfono</th>
                    <td>{{ optional($certAbi->busine)->phone ?? 'No especificado' }}</td>
                </tr>
                <tr>
                    <th>Correo Electrónico</th>
                    <td>{{ optional($certAbi->busine)->email ?? 'No especificado' }}</td>
                </tr>
            </table>

            <p>Ha sido inspeccionada por el Inspector: <strong>{{ optional($certAbi->user_id_inspector)->first_name ?? 'No especificado' }} {{ optional($certAbi->user_id_inspector)->last_name ?? '' }}</strong></p>
            
            <p>Fecha de Inspección: <strong>{{ $certAbi->date_certificate ?? 'No especificada' }}</strong></p>
            
            <p>Número de Certificado: <strong>{{ $certAbi->number_certificate ?? 'No especificado' }}</strong></p>
            
            <p>Fecha de Vencimiento: <strong>{{ $certAbi->due_date ?? 'No especificada' }}</strong></p>

            <div class="center espacio-superior">
                <table class="ancho-full">
                    <tr>
                        <td class="center" style="width: 70%; font-size:20px; text-align: center;">
                            <h4 style="color:red;"><b>CERTIFICADO ABI</b><br>
                                ACCESIBILIDAD – BUEN TRATO – INSERCIÓN LABORAL
                            </h4>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="espacio-superior izquierda">
                <table class="ancho-full">
                    <tr>
                        <td class="izquierda" style="width: 70%; font-size:20px; text-align: izquierda;">
                            <h6><b>Nº 0000{{ $certAbi->number_certificate }}</b></h6>
                        </td>
                    </tr>
                </table>
            </div>

            <p class="justify font"><b>El CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD</b>, en acatamiento a lo establecido en el artículo 81 de<br>
                la Constitución de la República Bolivariana de Venezuela; concatenado con los artículos 3 literales "b" y "f"; artículo 4 literal "e";<br>
                artículo 5 numeral 2; artículo 8 literal "c"; artículo 9 numeral 1 literal "a" y "b"; y, numeral 2 literales "a", "b" y "d" de la Convención<br> Sobre los Derechos de las Personas con Discapacidad; y, los artículos 4, 31, 32 y 35 de la Ley para las Personas con Discapacidad GO<br>
                Nº 38.598 de fecha 05/01/2007; CERTIFICA que, la entidad de trabajo o razón social denominada:<p>
            
            <div class="center espacio-superior">
                <h5><b>PRUEBA DEL CERTIFICADO ABI, C. A.<br>RIF: J-00000000-1</b></h5>
                <p style="font-size: 14px;">ENTIDAD UBICADA EN:</p>
               
                <table style="width:100%" class="ancho-full">
                    <thead>
                        <tr>
                            <th>PARROQUIA:</th>
                            <th>MUNICIPIO:</th>
                            <th>ESTADO:</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="center">{{ optional($certAbi->busine)->parishe->name ?? 'No especificado' }}</td>
                            <td class="center">{{ optional($certAbi->busine)->municipality->name ?? 'No especificado' }}</td>
                            <td class="center">{{ optional($certAbi->busine)->state->name ?? 'No especificado' }}</td>
                        </tr>
                    </tbody>
                </table>

                <p class="justify font">Cumple con lo dispuesto en la convención sobre los derechos de las personas con discapacidad; la ley para las personas con discapacidad; demás normas jurídicas; y, las normas y reglamentaciones técnicas COVENIN o FONDONORMA en materia de
                 accesibilidad. En consecuencia, en uso de las atribuciones conferidas por el artículo 58 numeral 1, 3 y 8 de la ley para las personas con discapacidad, la Presidencia del Consejo Para las Personas con Discapacidad, otorga el presente <b>"CERTIFICADO ABI"</b>
                   <b>(ACCESIBILIDAD, BUEN TRATO E INSERCIÓN LABORAL)", válido por un (1) año, por lo que deberá renovarse anualmente.</b></p>

                   <p class="justify font">Se advierte que cualquier modificación a la edificación donde funciona la entidad de trabajo o razón social o alteración efectuada a la condición de las edificaciones y su 
                    entorno urbano que garantiza o facilita a las personas su ingreso, el recorrido, su utilización y el egreso de las mismas en forma segura, autónoma y cómoda; sin la debida 
                     aprobación de esta Institución (CONAPDIS), invalidará el presente Certificado y dará lugar a las sanciones previstas en las leyes que rigen la materia.</p>

                     <br>

                     <table class="ancho-full"> 
                    <thead>
                        <tr>
                            <th>FISCAL ACTUANTE</th>
                            <th>PROVIDENCIA ADMINISTRATIVA N. º:</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="center">
                            <td>{{ optional($certAbi->user_id_inspector)->first_name ?? 'No especificado' }} {{ optional($certAbi->user_id_inspector)->last_name ?? '' }}</td>
                            <td>{{ optional($certAbi->user_id_inspector)->providence_administrative ?? 'No especificado' }}</td>
                        </tr>
                        <tr class="center">
                            <td><b>EXPEDIENTE Nº:</b></td>
                            <td><b>UNIDAD DE FISCALIZACIÓN:</b></td>
                        </tr>
                        <tr class="center">
                            <td>{{ optional($certAbi->busine)->expedient->num_expedient ?? 'No especificado' }}</td>
                            <td>{{ optional($guiaIns)->inspection_unit->name ?? 'No especificado' }}</td>
                        </tr>
                        <tr class="center">
                            <td><b>FECHA DE EXPEDICIÓN:</b></td>
                            <td><b>FECHA DE VENCIMIENTO:</b></td>
                        </tr>
                        <tr class="center">
                            <td><b>{{ $certAbi->date_certificate ?? 'No especificada' }}</b></td>
                            <td><b>{{ $certAbi->due_date ?? 'No especificada' }}</b></td>
                        </tr>
                    </tbody>
                </table>

                <div class="espacio-superior izquierda">
                <table class="ancho-full">
                    <tr>
                        <td class="izquierda top" style="width: 70%; font-size:20px; text-align: izquierda;" colspan="50">
                        <b><img src="data:image/png;base64,{!! base64_encode(QrCode::format('png')->size(230)->generate(URL::to('/admin/CertificadoAbi/'.$certAbi->id))) !!}" width="160px" height="145px"></b></td>
                        </tr>
                    </table>

                </div>
            </div>

            <div class="espacio-superior center">
                <table class="ancho-full">
                    <tr>
                        <td class="center" style="width: 70%; font-size:20px; text-align: center;">
                            <p class="font"><b>SOC. SORAIDA RAMÍREZ OSORIO</b><br>
                            Presidenta del Consejo Nacional para las Personas con Discapacidad<br>
                            Decreto Presidencial N. º 1551 de fecha 22/12/2014<br>
                            Gaceta Oficial N. º 40.567 de fecha 22/12/2014</p>
                        </td>
                    </tr>
                </table>
            </div>

            <p>Resultado de la Inspección:</p>
            
            <table>
                <tr>
                    <th>Área</th>
                    <th>Requisito</th>
                    <th>Cumple</th>
                    <th>Observación</th>
                </tr>
                @if(isset($guiaIns) && $guiaIns && optional($guiaIns)->guide_inspection_details)
                    @foreach(optional($guiaIns)->guide_inspection_details as $detail)
                        <tr>
                            <td>{{ optional($detail)->area ?? 'No especificado' }}</td>
                            <td>{{ optional($detail)->requirement ?? 'No especificado' }}</td>
                            <td class="center">{{ optional($detail)->complies ? 'Sí' : 'No' }}</td>
                            <td>{{ optional($detail)->observation ?? 'Sin observaciones' }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="4" class="center">No hay detalles de inspección disponibles</td>
                    </tr>
                @endif
            </table>
        </div>

        <div class="signature">
            <div class="signature-line"></div>
            <div class="signature-name">{{ optional($certAbi->user_id_inspector)->first_name ?? 'No especificado' }} {{ optional($certAbi->user_id_inspector)->last_name ?? '' }}</div>
            <div class="signature-title">Fiscal CONAPDIS</div>
        </div>

        <div class="footer">
            <p>Este certificado es válido por un año a partir de la fecha de emisión.</p>
            <p>Para verificar la autenticidad de este certificado, visite nuestro sitio web: www.conapdis.gob.ve</p>
        </div>
    </body>
</html>