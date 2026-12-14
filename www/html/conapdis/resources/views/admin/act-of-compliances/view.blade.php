@extends('layout.default')
@section('content')
<style>
    .form_contacto {
        background: white;
        padding: 5%;
        border-radius: 8px;

        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
        height: auto;
        width: auto;
    }

    .encabezado {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        line-height: 0.5;
        margin-left: 10%;
    }

    .titlenota {
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: space-around;
        flex-wrap: wrap;
        font-weight: bold;
    }

    .title_tramite {
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: space-around;
        flex-wrap: wrap;
        text-align: center;
        width: 80%;
        margin: auto;

    }

    .article {
        font-size: 12px;
    }

    .title_1 {
        font-weight: bold;
    }

    .title_section {
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: space-around;
        flex-wrap: wrap;
    }

    .sub-title {
        margin-left: 10%;
    }

    table {
        font-family: arial, sans-serif;
        border-collapse: collapse;
        width: 80%;
        margin: auto;
    }

    td,
    th {
        border: 1px solid #dddddd;
        text-align: left;
        padding: 8px;
    }

    .td-center {
        text-align: center;
    }

    .bold {
        font-weight: bold;
    }

    .parrafo {
        width: 80%;
        margin: auto;
        font-size: 16px;
    }

    .inspeccion {
        display: flex;
        flex-direction: row;
        justify-content: space-around;
    }

    .inter {
        font-size: 12px;
    }

    .logo {
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: space-around;
        flex-wrap: wrap;


    }
</style>
<section slot="pdf-content" class="form_contacto">
    <section class="pdf-item">
        <TitleSection v-show="btn_atras" :sectiontitle="sectiontitle" />
        <div class="logo">
            <img style="object-fit: cover;" src="{{ asset('images/logo.png') }}" width="400">
        </div>
        <div class="title_section">
            <h2 class="mt-4">CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD</h2>
        </div><br>
        <div class="text-center">
            <h3>1. <strong> ACTA DE CUMPLIMIENTO</strong></h3>
        </div>
        <div class="inspeccion">
            <div>a) ACTA N° : <strong>{{$actOfCompliance->num_acta }}</strong></div>
            <div>b) Fecha : <strong>{{$actOfCompliance->date}}</strong></div>
            <div>b) Hora : <strong>{{ $actOfCompliance->hour}}</strong></div>
        </div><br><br>
        <table>
            <tr>
                <th class="td-center" colspan="5">2. DE LOS DATOS DE LA IDENTIDAD DE TRABAJO O RAZÓN SOCIAL OBJETO DE INSPECCIÓN:</th>
            </tr>
            <tr>
                <td colspan="4" class=" bold">2.1. Razón Social: {{ ($actOfCompliance->busine) ? $actOfCompliance->busine->nombre : '' }}</td>
                <td colspan="2" class=" bold">2.2. R.I.F. N°: {{ ($actOfCompliance->busine) ? $actOfCompliance->busine->rif : '' }}</td>
            </tr>
            <tr>
                <td colspan="4"></td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <th class="td-center" colspan="5">2.3 Denominación Comercial:</th>
            </tr>
            <tr>
                <td colspan="2" class=" bold">2.4 Pais</td>
                <td class=" bold">2.5 Estado</td>
                <td class=" bold">2.6 Municipio</td>
                <td class=" bold">2.7 Parroquia</td>
            </tr>
            <tr>
                <td colspan="2">VENEZUELA</td>
                <td>{{ ($actOfCompliance->busine) ? ($actOfCompliance->busine->state) ?  $actOfCompliance->busine->state->nombre : '' : '' }}</td>
                <td>{{ ($actOfCompliance->busine) ? ($actOfCompliance->busine->municipality) ?  $actOfCompliance->busine->municipality->nombre : '' : '' }}</td>
                <td>{{ ($actOfCompliance->busine) ? ($actOfCompliance->busine->parishe) ?  $actOfCompliance->busine->parishe->nombre : '' : '' }}</td>
            </tr>
            <tr>
                <td colspan="5" class=" bold">2.8 Ubicación</td>
            </tr>
            <tr>
                <td colspan="5">{{ ($actOfCompliance->busine) ? ($actOfCompliance->busine->direccion) : '' }}</td>
            </tr>
            <tr>
                <td class=" bold" colspan="3">2.9 N° Teléfono</td>
                <td class=" bold" colspan="3">2.10 Email</td>
            </tr>
            <tr>
                <td colspan="3">{{ ($actOfCompliance->busine) ? ($actOfCompliance->busine->telefono1) : '' }}</td>
                <td colspan="3">{{ ($actOfCompliance->busine) ? ($actOfCompliance->busine->correo_electronico_responsable_aplicacion) : '' }}</td>
            </tr>
            <tr>
                <th class="td-center" colspan="5">3. DEL REGISTRO DE LA ENTIDAD DE TRABAJO O RAZÓN SOCIAL:</th>
            </tr>
            <tr>
                <td colspan="2" class="bold">3.1 Expediente N° :</td>
                <td colspan="2" class="bold">3.2 Solicitud de Inspección N°:</td>
                <td colspan="2" class="bold">3.3 Unidad de Fiscalización:</td>
            </tr>
            <tr>
                <td colspan="2">{{ ($actOfCompliance->expedient) ? ($actOfCompliance->expedient->num_expedient) : '' }}</td>
                <td colspan="2">{{ ($actOfCompliance->guide) ? ($actOfCompliance->guide->inspection_request) ? $actOfCompliance->guide->inspection_request->id : '' : '' }}</td>
                <td colspan="2">{{ ($actOfCompliance->guide) ? ($actOfCompliance->guide->inspection_unit) ? $actOfCompliance->guide->inspection_unit->name : '' : '' }}</td>
            </tr>
            <tr>
                <td colspan="2" class=" bold">3.4 Guía de Inspección Técnica N°:</td>
                <td class=" bold">3.5 Fecha de la Guía Inspección:</td>
                <td class=" bold">3.6 Boleta de Ordenamientos N°:</td>
                <td class=" bold">3.7 Fecha de la Boleta de ordenamientos:</td>
            </tr>
            <tr>
                <td colspan="2">{{ ($actOfCompliance->guide) ? $actOfCompliance->guide->num_guia  : '' }}</td>
                <td>{{ ($actOfCompliance->guide) ? $actOfCompliance->guide->date_inspection  : '' }}</td>
                <td>{{ ($actOfCompliance->boleta) ? $actOfCompliance->boleta->num_boleta  : '' }}</td>
                <td>{{ ($actOfCompliance->boleta) ? $actOfCompliance->boleta->date  : '' }}</td>
            </tr>
            <tr>
                <th class="td-center" colspan="5">4.DEL REPRESENTANTE LEGAL DE LA ENTIDAD DE TRABAJO O RAZÓN SOCIAL:</th>
            </tr>
            <tr>
                <td colspan="2" class=" bold">4.1 Nombre(s)</td>
                <td class=" bold">4.2 Apellido(s)</td>
                <td class=" bold">4.3 C.I.N°</td>
                <td class=" bold">4.4 Cargo</td>
            </tr>
            <tr>
                <td colspan="2">{{ ($actOfCompliance->busine) ? ($actOfCompliance->busine->nombres_representante_legal) : '' }}</td>
                <td>{{ ($actOfCompliance->busine) ? $actOfCompliance->busine->apellidos_representante_legal : '' }}</td>
                <td>{{ ($actOfCompliance->busine) ? $actOfCompliance->busine->cedula_representante_legal : '' }}</td>
                <td>{{ ($actOfCompliance->busine) ? ($actOfCompliance->busine->position) ? ($actOfCompliance->busine->position->nombre) : '' : '' }}</td>
            </tr>
            <tr>
                <th class="td-center" colspan="5">5. DE LOS DATOS DEL ADMINISTRADO (A) DESIGNADO (A) PARA PRACTICAR LA INSPECCIÓN:</th>
            </tr>
            <tr>
                <td colspan="2" class="bold">5.1 Nombre(s):</td>
                <td colspan="2" class="bold">5.2 Apellido(s)</td>
                <td colspan="2" class="bold">5.3 C.I.N°</td>
            </tr>
            <tr>
                <td colspan="2">{{ ($actOfCompliance->user_inspector) ? $actOfCompliance->user_inspector->first_name : '' }}</td>
                <td colspan="2">{{ ($actOfCompliance->user_inspector) ? $actOfCompliance->user_inspector->last_name : '' }}</td>
                <td colspan="2">{{ ($actOfCompliance->user_inspector) ? $actOfCompliance->user_inspector->cedula : '' }}</td>
            </tr>
            <tr>
                <td colspan="2" class="bold">5.4 Cargo :</td>
                <td colspan="2" class="bold">5.5 Telefono:</td>
                <td colspan="2" class="bold">5.6 Email:</td>
            </tr>
            <tr>
                <td colspan="2">{{ ($actOfCompliance->guide) ? ($actOfCompliance->guide->position) ? $actOfCompliance->guide->position->nombre : '' : '' }}</td>
                <td colspan="2">{{ ($actOfCompliance->guide) ? $actOfCompliance->guide->phone_admin : '' }}</td>
                <td colspan="2">{{ ($actOfCompliance->guide) ? $actOfCompliance->guide->email_admin : '' }}</td>
            </tr>
            <tr>
                <td class=" bold" colspan="2">a. Nombre (s): {{ ($actOfCompliance->user_inspector) ? $actOfCompliance->user_inspector->first_name : '' }}</td>
                <td colspan="2" class=" bold">b. Apellido (s): {{ ($actOfCompliance->user_inspector) ? $actOfCompliance->user_inspector->last_name : '' }}</td>
                <td colspan="2" class=" bold">c. C. I. N°: {{ ($actOfCompliance->user_inspector) ? $actOfCompliance->user_inspector->cedula : '' }}</td>
            </tr>
        </table>
    </section>
    <div class="html2pdf__page-break" />
    <section class="pdf-item mt-3">
        <table>

            <tr>
                <th class="td-center" colspan="5">6. DE LA CLASIFICACIÓN DE LA EDIFICACIÓN SEGÚN EL TIPO DE OCUPACIÓN</th>
            </tr>
            <tr>
                <td colspan="5" class="text-center">{{($actOfCompliance->occupation_type) ? $actOfCompliance->occupation_type->name : ''}} </td>
            </tr>
            <tr>
                <th class="td-center" colspan="5">7. DEL CUMPLIMIENTO DE LAS NORMAS Y REGLAMENTACIONES TÉCNICAS DE ACCESIBILIDAD:</th>
            </tr>
            <tr>
                <td colspan="5">En acatamiento a lo establecido en el artículo 81 de la Constitución de la República Bolivariana de Venezuela de 1999;
                    concatenado con los artículos 3 literales “b” y “f” artículo 4 literal “e” artículo 5 numeral 2 y el artículo 9 numeral
                    1 literal “a” y numeral 2 literales “a”, “b” y “d” de la Convención Sobre los Derechos de las Personas con Discapacidad
                    del 13/12/2006; y, con los artículos: 4, 31, 32 y 35 de la Ley para las Personas con Discapacidad del 05/01/2007; Se deja
                    constancia que fiscales adscritos a la Gerencia de Fiscalización del Consejo Nacional para las Personas con Discapacidad
                    (CONAPDIS), practicaron una inspección técnica especializada en la edificación privada de uso público, entidad de trabajo
                    o razón social más arriba identificada en renglón correspondiente N° 2; A los fines de verificar el cumplimiento de las
                    normas y reglamentaciones técnicas en materia de accesibilidad establecidas en la Norma Técnica FONDONORMA (NTF) 2733
                    “Principios Generales para el Diseño, Proyecto, Construcción, Remodelación y Adecuación de Edificaciones para evitar las
                    Barreras Físicas y que dichos espacios sean completamente Accesible y Transitable con Autonomía, Comodidad y Seguridad
                    por las Personas”; y, según consta en guía de inspección técnica referida más arriba en renglón correspondiente
                    N° 3: 2.4 y 2.5 y después de ordenarse la reparación según boleta de ordenamiento referida más arriba en renglón
                    correspondiente N° 3: 3.6 y 3.7 y, subsanadas las fallas que fueron identificadas durante el desarrollo de la inspección
                    técnica especializada; Se pudo comprobar, por parte entidad de trabajo o razón social más arriba identificada en renglón
                    correspondiente N° 2; el cumplimiento de las normas y reglamentaciones técnicas en materia de accesibilidad contenidas
                    en la norma venezolana NTF FONDONORMA 2733 y demás referencias normativas nacionales que contienen disposiciones que al
                    ser citadas constituyen requisitos de esta norma venezolana (NTF FONDONORMA 2733), así como de las referencias de normativas
                    y reglamentaciones técnicas del Instituto Uruguayo de Normas Técnicas (UNIT) en materia de Accesibilidad al Medio Físico,
                    que son objeto de consulta hasta tanto sea publicada la Norma Venezolana Correspondiente.<br><br>
                    La presente acta es válida única y exclusivamente ante esta Institución (CONAPDIS), por cuanto forma parte
                    del proceso de tramitación del “Certificado de Cumplimiento ABI”; No es válida para realizar trámites administrativos
                    ante otros Organismos o Entes del Estado; Para tales fines, el documento que se debe exigir es el “Certificado de Cumplimiento ABI”
                    que es el documento definitivo expedido por el CONAPDIS, válido por un año.
                </td>

            </tr>
            <tr>
                <th class="td-center" colspan="5">8. DE LAS FIRMAS DEL FISCAL ACTUANTE Y DE LA ENTIDAD DE TRABAJO O RAZÓN SOCIAL</th>
            </tr>
            <tr>
                <td class=" " colspan="2">a. Nombre (s): <strong>{{ ($actOfCompliance->user_inspector) ? $actOfCompliance->user_inspector->first_name : '' }} </strong></td>
                <td class=" ">b. Apellido (s): <strong>{{ ($actOfCompliance->user_inspector) ? $actOfCompliance->user_inspector->last_name : '' }} </strong></td>
                <td class=" ">c. C. I. N°: <strong>{{ ($actOfCompliance->user_inspector) ? $actOfCompliance->user_inspector->cedula : '' }} </strong></td>
                <td class=" ">8.4 Providencia: <strong>{{ ($actOfCompliance->user_inspector) ? $actOfCompliance->user_inspector->providence_administrative : '' }} </strong></td>
            </tr>
            <tr>
                <td colspan="2"> </td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td colspan="2" class="bold">8.5 Firma del Representate Legal:</td>
                <td colspan="2" class="bold">8.6 Firma del Fiscal</td>
                <td colspan="2" class="bold">8.7 Sello Troquelado</td>
            </tr>
            <tr>
                <td colspan="2" rowspan="4">________________________________</td>
                <td colspan="2" rowspan="4">________________________________</td>
                <td colspan="2" rowspan="4">________________________________</td>

            </tr>
        </table>
    </section>
    <row class="mt-5 parrafo">
        <p class="text-center inter">Av. Casanova con Calle Villa Flor. Edificio Centro Profesional del Este. Piso Mezzanina 1. Oficina Edificio Anexo. Sector El Recreo
            Caracas Distrito Capital. Zona Postal 1050. Números telefónicos: (0212) 762.00.39 / 762.96.45
            www.conapdis.gob.ve / fiscalizacion@conapdis.gob.ve / @conapdis

        </p>
    </row>

</section>

@endsection