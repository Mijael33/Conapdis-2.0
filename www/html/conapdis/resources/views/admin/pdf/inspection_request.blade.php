<html>
<head>
    <style>
        table {
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
            font-size: 14px;
        }

        .inter{
            font-size: 12px;
        }
 
        table th,
        table tr,
        table td {
        border: solid 1px;
        }
    </style>
</head>
<body>
    {{-- Encabezado/Cintillo desde settings --}}
    <div class="header-container" style="margin: 0 !important; padding: 0 !important; width: 100% !important; page-break-inside: avoid;">
        @include('admin.pdf._pdf_header')
    </div>
    <h4 style="text-align:center">CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD</h4>
    <h5 style="text-align:center">1.	PLANILLA DE SOLICITUD DE INSPECCIÓN</h5>

    <table width="100%" >
        <tr>
            <td colspan="3">a) Planilla N° : <strong> {{ $inspectionRequest->id }} </strong></td>
            <td colspan="3">b) Fecha : <strong> {{ $inspectionRequest->date?->format('Y-m-d') ?? '' }}</strong></td>
        </tr>
    </table>
            
            <br><br>
            
            <row class="table">
                <table>
                    <tr>
                    <th class="td-center" colspan="6">2.	DEL REGISTRO DE LA SOLICITUD:</th>
                    </tr>
                    <tr>
                        <td  colspan="2" class="bodertd">a. Expediente N°: <strong>{{ $inspectionRequest->expedient->num_expedient ?? '' }}</strong> </td>
                        <td  colspan="2"  class="bodertd">b. Solicitud N°: <strong>{{ $inspectionRequest->id }}</strong></td>
                        <td  colspan="2"  class="bodertd">c. Unidad de Fiscalización: <strong>{{ $inspectionRequest->inspection_unit->name ?? '' }}</strong></td>
                    </tr>
                    <tr>
                        <th class="td-center" colspan="6">3.	DE LOS DATOS DE LA ENTIDAD DE TRABAJO O RAZÓN SOCIAL:</th>
                    </tr>
                    <tr class="bodertd">
                        <td  colspan="2" class="bodertd"  style="border-right:none">a. Razón Social : <strong>{{ $inspectionRequest->bussine->nombre ?? '' }}</strong> </td>
                        <td style="border:none"></td>
                        <td style="border:none"></td>
                        <td  colspan="2" class="bodertd">b. R.I.F: <strong>{{ $inspectionRequest->bussine->rif ?? '' }}</strong> </td>
                    </tr>
                    <tr class="bodertd">
                        <td colspan="6" class="bodertd">c.	Denominación Comercial: <strong>{{ $inspectionRequest->bussine->objeto_empresa ?? '' }}</strong> </td>
                
                    </tr>
                    <tr class="bodertd">
                        <td colspan="6" class="bodertd">d.	Región: <strong>{{ $inspectionRequest->country->nombre ?? '' }}</strong> </td>
                
                    </tr>
                    <tr>
                        <td class="bodertd" colspan="2">e.	Estado: <strong>{{ $inspectionRequest->state->nombre ?? '' }}</strong></td>
                        <td class="bodertd" colspan="2">f.	Municipio: <strong>{{ $inspectionRequest->municipality->nombre ?? '' }}</strong></td>
                        <td class="bodertd" colspan="2" >g.	Parroquia: <strong>{{ $inspectionRequest->parishe->nombre ?? '' }}</strong> </td>
                    </tr>
                    <tr>
                        <td colspan="6" class="bodertd">h.	Dirección: <strong>{{ $inspectionRequest->bussine->direccion ?? '' }}</strong> </td>
                
                    </tr>
                    <tr>
                        <th class="td-center" colspan="6">4.	DE LOS DATOS DEL ADMINISTRADO O SOLICITANTE:</th>
                    </tr>
                    <tr>
                        <td colspan="2" class="bodertd">a.	Nombre (s): <strong>{{ $inspectionRequest->bussine->nombres_representante_legal ?? '' }}</strong></td>
                        <td colspan="2" class="bodertd">b.	Apellido (s): <strong>{{ $inspectionRequest->bussine->apellidos_representante_legal ?? '' }}</strong></td>
                        <td colspan="2" class="bodertd">c.	C. I. N°: <strong>{{ $inspectionRequest->bussine->cedula_representante_legal ?? '' }}</strong></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="bodertd">d.	Cargo: <strong>{{ $inspectionRequest->bussine->position->nombre ?? '' }}</strong></td>
                        <td colspan="2" class="bodertd" rowspan="3"></td>
                        <td colspan="2" rowspan="3" class="bodertd"></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="bodertd">e.	Telefono N°: <strong>{{ $inspectionRequest->bussine->telefono1 ?? '' }}</strong></td>
                    
                    </tr>
                    <tr>
                        <td colspan="2" class="bodertd">f.	E-mail: <strong>{{ $inspectionRequest->bussine->correo_electronico_responsable_aplicacion ?? '' }}</strong></td>
                        
                    </tr>
                </table>
            </row>
            <!-- <row class="mt-5 parrafo">
                <p style="text-align:center" class="inter">Sede de la Gerencia de Fiscalización:</strong> Av Urdaneta Centro Financiero Latino Piso 25 Oficina de Fiscalización. fiscalizacionconapdis2023@gmail.com. / 
<strong>Sede de Presidencia Conapdis:</strong> Av Casanova con Calle Villaflor. Edificio Centro Profesional del Este. Piso Mezzanina. Sector el Recreo, Caracas Distrito Capital. Zona Postal 1050. Números Telefónicos: (0212) 762.00.39 / 762.96.45 www.conapdis.gob.ve/ presidenciaconapdis@gmail.com  @conapdis
                    
                </p>
            </row> -->

        

            
        
    {{-- Pie de página desde settings --}}
    @include('admin.pdf._pdf_footer')
</body>
</html>
