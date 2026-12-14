@extends('layout.default')
@section('content')
<style>
    .form_contacto{
     background: white;
     padding: 5%;
     border-radius: 8px;

     background-repeat: no-repeat;
     background-size: cover;
     background-position: center;
     height: auto;
     width: auto;
 }

 .encabezado{
     display: flex;
     flex-direction: column;
     align-items: flex-start;
     line-height: 0.5;
     margin-left: 10%;
 }
 .titlenota{
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-around;
    flex-wrap: wrap;
    font-weight: bold;
 }
 .title_tramite{
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-around;
    flex-wrap: wrap;
    text-align: center;
    width: 80%;
    margin: auto;

 }
 .article{
    font-size: 12px;
 }
 .title_1{
    font-weight: bold;
 }
 .logo{
     display: flex;
     flex-direction: row;
     align-items: center;
     justify-content: space-around;
     flex-wrap: wrap;
  
   
 }
 .title_section{
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-around;
    flex-wrap: wrap;
 }
 .sub-title{
     margin-left: 10%;
 }
 img{
    object-fit: cover;
    width:82%;
    height:100%;
  }
  table {
    font-family: arial, sans-serif;
    border-collapse: collapse;
    width: 80%;
    margin: auto;
  }
  
  td, th {
    border: 1px solid #dddddd;
    text-align: left;
    padding: 8px;
  }
  .td-center{
    text-align: center;
  }
  .bold{
    font-weight: bold;
  }
  .parrafo{
    width: 80%;
    margin: auto;
    font-size: 16px;
  }
  .inspeccion{
    display: flex;
    flex-direction: row;
    justify-content: space-around;
  }
.inter{
    font-size: 12px;
}
img {
    object-fit: cover;
    width: 15%;
    height: 100%;
}
</style>
<div class="card">
    <div class="card-header _back">
        {{ trans('global.show') }} {{ trans('cruds.inspectionRequest.title') }}
        <a href="{{ route('admin.inspection-requests.index') }}" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>
    <div class="card-body">
        <div class="form-group">
            <section slot="pdf-content"  >
                <div class="form_contacto">
                    <TitleSection />
                    <div class="logo">
                        <img style="object-fit: cover;" src="{{ asset('images/logo.png') }}" width="50" >
                    </div>
                    <div class="title_section">
                        <h1 class="text-center">Consejo Nacional para las personas con discapacidad</h1>
                    </div><br>
                    <div class="text-center"><h4>1.	PLANILLA DE SOLICITUD DE INSPECCIÓN</h4></div>
                    <div class="inspeccion">
                        <div>a) Planilla N° : <strong> {{ $inspectionRequest->payroll_number ?? ''}} </strong></div>
                        <div>b) Fecha : <strong> {{ $inspectionRequest->date?->format('Y-m-d') ?? '' }} </strong></div>
                    </div><br><br>
                    
                    <row class="table">
                        <table>
                            <tr>
                              <th class="td-center" colspan="5">2.	DEL REGISTRO DE LA SOLICITUD:</th>
                            </tr>
                            <tr>
                              <td  colspan="2">a. Expediente N°: <strong>{{ $inspectionRequest->expedient->num_expedient ?? '' }}</strong> </td>
                              <td  colspan="2"  >b. Solicitud N°: <strong>{{ $inspectionRequest->id }}</strong></td>
                              <td  colspan="2"  >c. Unidad de Fiscalización: <strong>{{ $inspectionRequest->inspection_unit->name ?? '' }}</strong></td>
                            </tr>
                            <tr>
                                <th class="td-center" colspan="5">3.	DE LOS DATOS DE LA ENTIDAD DE TRABAJO O RAZÓN SOCIAL:</th>
                            </tr>
                            <tr>
                                <td  colspan="2"  style="border-right:none">a. Razón Social : <strong>{{ $inspectionRequest->bussine->nombre ?? '' }}</strong> </td>
                                <td style="border:none"></td>
                                <td style="border:none"></td>
                                <td  colspan="2">b. R.I.F: <strong>{{ $inspectionRequest->bussine->rif ?? '' }}</strong> </td>
                            </tr>
                            <tr>
                                <td colspan="5">c.	Denominación Comercial: <strong>{{ $inspectionRequest->bussine->objeto_empresa ?? '' }}</strong> </td>
                        
                            </tr>
                            <tr>
                                <!-- <td colspan="2" >d.	Región: <strong></strong> </td> -->
                                <td>e.	Estado: <strong>{{ $inspectionRequest->state->nombre ?? '' }}</strong></td>
                                <td>f.	Municipio: <strong>{{ $inspectionRequest->municipality->nombre ?? '' }}</strong></td>
                                <td >g.	Parroquia: <strong>{{ $inspectionRequest->parishe->nombre ?? '' }}</strong> </td>
                            </tr>
                            <tr>
                                <td colspan="5">h.	Dirección: <strong>{{ $inspectionRequest->bussine->location ?? '' }}</strong> </td>
                        
                            </tr>
                            <tr>
                                <th class="td-center" colspan="5">4.	DE LOS DATOS DEL ADMINISTRADO O SOLICITANTE:</th>
                            </tr>
                            <tr>
                                <td colspan="2">a.	Nombre (s): <strong>{{ $inspectionRequest->bussine->nombres_representante_legal ?? '' }}</strong></td>
                                <td colspan="2">b.	Apellido (s): <strong>{{ $inspectionRequest->bussine->apellidos_representante_legal ?? '' }}</strong></td>
                                <td colspan="2">c.	C. I. N°: <strong>{{ $inspectionRequest->bussine->cedula_representante_legal ?? '' }}</strong></td>
                              </tr>
                            <tr>
                                <td colspan="2">d.	Cargo: <strong>{{ $inspectionRequest->bussine->position->nombre ?? '' }}</strong></td>
                                <td colspan="2" rowspan="3"></td>
                                <td  rowspan="3"></td>
                            </tr>
                            <tr>
                                <td colspan="2">e.	Telefono N°: <strong>{{ $inspectionRequest->bussine->telefono1 ?? '' }}</strong></td>
                              
                            </tr>
                            <tr>
                                <td colspan="2">f.	E-mail: <strong>{{ $inspectionRequest->bussine->correo_electronico_responsable_aplicacion ?? '' }}</strong></td>
                            
                            </tr>
                        </table>
                    </row>
                    <row class="mt-5 parrafo">
                        <p class="text-center inter">Av. Casanova con Calle Villa Flor. Edificio Centro Profesional del Este. Piso Mezzanina 1. Oficina Edificio Anexo. Sector El Recreo
                            Caracas Distrito Capital. Zona Postal 1050. Números telefónicos: (0212) 762.00.39 / 762.96.45
                            www.conapdis.gob.ve  /  fiscalizacion@conapdis.gob.ve  /  @conapdis
                            
                        </p>
                    </row>
         
                </div>
            </section>
        </div>
    </div>
</div>



@endsection