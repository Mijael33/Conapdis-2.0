@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.guideAccessibilityReq.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.guide-accessibility-reqs.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.id') }}
                        </th>
                        <td>
                            {{ $guideAccessibilityReq->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.aceras_salientes') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::ACERAS_SALIENTES_RADIO[$guideAccessibilityReq->aceras_salientes] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.rampas_en_aceras') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::RAMPAS_EN_ACERAS_RADIO[$guideAccessibilityReq->rampas_en_aceras] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.edificaciones_senales') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::EDIFICACIONES_SENALES_RADIO[$guideAccessibilityReq->edificaciones_senales] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.simbolo_internacional_senalizacion') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::SIMBOLO_INTERNACIONAL_SENALIZACION_RADIO[$guideAccessibilityReq->simbolo_internacional_senalizacion] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.estacionamientos') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::ESTACIONAMIENTOS_RADIO[$guideAccessibilityReq->estacionamientos] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.acceso_planta_baja') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::ACCESO_PLANTA_BAJA_RADIO[$guideAccessibilityReq->acceso_planta_baja] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.acceso_pb_vertical') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::ACCESO_PB_VERTICAL_RADIO[$guideAccessibilityReq->acceso_pb_vertical] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.de_los_pasillos') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::DE_LOS_PASILLOS_RADIO[$guideAccessibilityReq->de_los_pasillos] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.de_las_escaleras') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::DE_LAS_ESCALERAS_RADIO[$guideAccessibilityReq->de_las_escaleras] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.de_las_barandas') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::DE_LAS_BARANDAS_RADIO[$guideAccessibilityReq->de_las_barandas] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.de_las_puertas') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::DE_LAS_PUERTAS_RADIO[$guideAccessibilityReq->de_las_puertas] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.de_los_puntos_de_control') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::DE_LOS_PUNTOS_DE_CONTROL_RADIO[$guideAccessibilityReq->de_los_puntos_de_control] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.de_los_ascensores') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::DE_LOS_ASCENSORES_RADIO[$guideAccessibilityReq->de_los_ascensores] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.de_los_servicios_sanitarios') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::DE_LOS_SERVICIOS_SANITARIOS_RADIO[$guideAccessibilityReq->de_los_servicios_sanitarios] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.senalizacion') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::SENALIZACION_RADIO[$guideAccessibilityReq->senalizacion] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.lavamanos') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::LAVAMANOS_RADIO[$guideAccessibilityReq->lavamanos] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.barra_de_sosten') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::BARRA_DE_SOSTEN_RADIO[$guideAccessibilityReq->barra_de_sosten] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.accesorios_sanitarios') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::ACCESORIOS_SANITARIOS_RADIO[$guideAccessibilityReq->accesorios_sanitarios] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.excusado_bano_publico') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::EXCUSADO_BANO_PUBLICO_RADIO[$guideAccessibilityReq->excusado_bano_publico] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.urinarios') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::URINARIOS_RADIO[$guideAccessibilityReq->urinarios] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.duchas') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::DUCHAS_RADIO[$guideAccessibilityReq->duchas] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.altura_cerradura_ventanas') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::ALTURA_CERRADURA_VENTANAS_RADIO[$guideAccessibilityReq->altura_cerradura_ventanas] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.tomas_electricidad') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::TOMAS_ELECTRICIDAD_RADIO[$guideAccessibilityReq->tomas_electricidad] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.lugar_de_esparcimiento') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::LUGAR_DE_ESPARCIMIENTO_RADIO[$guideAccessibilityReq->lugar_de_esparcimiento] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideAccessibilityReq.fields.lugares_psr') }}
                        </th>
                        <td>
                            {{ App\Models\GuideAccessibilityReq::LUGARES_PSR_RADIO[$guideAccessibilityReq->lugares_psr] ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.guide-accessibility-reqs.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection