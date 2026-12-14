@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.guideAccessibilityReq.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.guide-accessibility-reqs.update", [$guideAccessibilityReq->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.aceras_salientes') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::ACERAS_SALIENTES_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('aceras_salientes') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="aceras_salientes_{{ $key }}" name="aceras_salientes" value="{{ $key }}" {{ old('aceras_salientes', $guideAccessibilityReq->aceras_salientes) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="aceras_salientes_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('aceras_salientes'))
                    <div class="invalid-feedback">
                        {{ $errors->first('aceras_salientes') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.aceras_salientes_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.rampas_en_aceras') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::RAMPAS_EN_ACERAS_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('rampas_en_aceras') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="rampas_en_aceras_{{ $key }}" name="rampas_en_aceras" value="{{ $key }}" {{ old('rampas_en_aceras', $guideAccessibilityReq->rampas_en_aceras) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="rampas_en_aceras_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('rampas_en_aceras'))
                    <div class="invalid-feedback">
                        {{ $errors->first('rampas_en_aceras') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.rampas_en_aceras_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.edificaciones_senales') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::EDIFICACIONES_SENALES_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('edificaciones_senales') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="edificaciones_senales_{{ $key }}" name="edificaciones_senales" value="{{ $key }}" {{ old('edificaciones_senales', $guideAccessibilityReq->edificaciones_senales) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="edificaciones_senales_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('edificaciones_senales'))
                    <div class="invalid-feedback">
                        {{ $errors->first('edificaciones_senales') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.edificaciones_senales_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.simbolo_internacional_senalizacion') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::SIMBOLO_INTERNACIONAL_SENALIZACION_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('simbolo_internacional_senalizacion') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="simbolo_internacional_senalizacion_{{ $key }}" name="simbolo_internacional_senalizacion" value="{{ $key }}" {{ old('simbolo_internacional_senalizacion', $guideAccessibilityReq->simbolo_internacional_senalizacion) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="simbolo_internacional_senalizacion_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('simbolo_internacional_senalizacion'))
                    <div class="invalid-feedback">
                        {{ $errors->first('simbolo_internacional_senalizacion') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.simbolo_internacional_senalizacion_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.estacionamientos') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::ESTACIONAMIENTOS_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('estacionamientos') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="estacionamientos_{{ $key }}" name="estacionamientos" value="{{ $key }}" {{ old('estacionamientos', $guideAccessibilityReq->estacionamientos) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="estacionamientos_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('estacionamientos'))
                    <div class="invalid-feedback">
                        {{ $errors->first('estacionamientos') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.estacionamientos_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.acceso_planta_baja') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::ACCESO_PLANTA_BAJA_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('acceso_planta_baja') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="acceso_planta_baja_{{ $key }}" name="acceso_planta_baja" value="{{ $key }}" {{ old('acceso_planta_baja', $guideAccessibilityReq->acceso_planta_baja) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="acceso_planta_baja_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('acceso_planta_baja'))
                    <div class="invalid-feedback">
                        {{ $errors->first('acceso_planta_baja') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.acceso_planta_baja_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.acceso_pb_vertical') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::ACCESO_PB_VERTICAL_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('acceso_pb_vertical') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="acceso_pb_vertical_{{ $key }}" name="acceso_pb_vertical" value="{{ $key }}" {{ old('acceso_pb_vertical', $guideAccessibilityReq->acceso_pb_vertical) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="acceso_pb_vertical_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('acceso_pb_vertical'))
                    <div class="invalid-feedback">
                        {{ $errors->first('acceso_pb_vertical') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.acceso_pb_vertical_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.de_los_pasillos') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::DE_LOS_PASILLOS_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('de_los_pasillos') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="de_los_pasillos_{{ $key }}" name="de_los_pasillos" value="{{ $key }}" {{ old('de_los_pasillos', $guideAccessibilityReq->de_los_pasillos) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="de_los_pasillos_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('de_los_pasillos'))
                    <div class="invalid-feedback">
                        {{ $errors->first('de_los_pasillos') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.de_los_pasillos_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.de_las_escaleras') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::DE_LAS_ESCALERAS_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('de_las_escaleras') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="de_las_escaleras_{{ $key }}" name="de_las_escaleras" value="{{ $key }}" {{ old('de_las_escaleras', $guideAccessibilityReq->de_las_escaleras) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="de_las_escaleras_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('de_las_escaleras'))
                    <div class="invalid-feedback">
                        {{ $errors->first('de_las_escaleras') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.de_las_escaleras_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.de_las_barandas') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::DE_LAS_BARANDAS_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('de_las_barandas') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="de_las_barandas_{{ $key }}" name="de_las_barandas" value="{{ $key }}" {{ old('de_las_barandas', $guideAccessibilityReq->de_las_barandas) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="de_las_barandas_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('de_las_barandas'))
                    <div class="invalid-feedback">
                        {{ $errors->first('de_las_barandas') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.de_las_barandas_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.de_las_puertas') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::DE_LAS_PUERTAS_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('de_las_puertas') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="de_las_puertas_{{ $key }}" name="de_las_puertas" value="{{ $key }}" {{ old('de_las_puertas', $guideAccessibilityReq->de_las_puertas) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="de_las_puertas_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('de_las_puertas'))
                    <div class="invalid-feedback">
                        {{ $errors->first('de_las_puertas') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.de_las_puertas_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.de_los_puntos_de_control') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::DE_LOS_PUNTOS_DE_CONTROL_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('de_los_puntos_de_control') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="de_los_puntos_de_control_{{ $key }}" name="de_los_puntos_de_control" value="{{ $key }}" {{ old('de_los_puntos_de_control', $guideAccessibilityReq->de_los_puntos_de_control) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="de_los_puntos_de_control_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('de_los_puntos_de_control'))
                    <div class="invalid-feedback">
                        {{ $errors->first('de_los_puntos_de_control') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.de_los_puntos_de_control_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.de_los_ascensores') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::DE_LOS_ASCENSORES_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('de_los_ascensores') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="de_los_ascensores_{{ $key }}" name="de_los_ascensores" value="{{ $key }}" {{ old('de_los_ascensores', $guideAccessibilityReq->de_los_ascensores) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="de_los_ascensores_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('de_los_ascensores'))
                    <div class="invalid-feedback">
                        {{ $errors->first('de_los_ascensores') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.de_los_ascensores_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.de_los_servicios_sanitarios') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::DE_LOS_SERVICIOS_SANITARIOS_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('de_los_servicios_sanitarios') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="de_los_servicios_sanitarios_{{ $key }}" name="de_los_servicios_sanitarios" value="{{ $key }}" {{ old('de_los_servicios_sanitarios', $guideAccessibilityReq->de_los_servicios_sanitarios) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="de_los_servicios_sanitarios_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('de_los_servicios_sanitarios'))
                    <div class="invalid-feedback">
                        {{ $errors->first('de_los_servicios_sanitarios') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.de_los_servicios_sanitarios_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.senalizacion') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::SENALIZACION_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('senalizacion') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="senalizacion_{{ $key }}" name="senalizacion" value="{{ $key }}" {{ old('senalizacion', $guideAccessibilityReq->senalizacion) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="senalizacion_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('senalizacion'))
                    <div class="invalid-feedback">
                        {{ $errors->first('senalizacion') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.senalizacion_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.lavamanos') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::LAVAMANOS_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('lavamanos') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="lavamanos_{{ $key }}" name="lavamanos" value="{{ $key }}" {{ old('lavamanos', $guideAccessibilityReq->lavamanos) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="lavamanos_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('lavamanos'))
                    <div class="invalid-feedback">
                        {{ $errors->first('lavamanos') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.lavamanos_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.barra_de_sosten') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::BARRA_DE_SOSTEN_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('barra_de_sosten') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="barra_de_sosten_{{ $key }}" name="barra_de_sosten" value="{{ $key }}" {{ old('barra_de_sosten', $guideAccessibilityReq->barra_de_sosten) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="barra_de_sosten_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('barra_de_sosten'))
                    <div class="invalid-feedback">
                        {{ $errors->first('barra_de_sosten') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.barra_de_sosten_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.accesorios_sanitarios') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::ACCESORIOS_SANITARIOS_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('accesorios_sanitarios') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="accesorios_sanitarios_{{ $key }}" name="accesorios_sanitarios" value="{{ $key }}" {{ old('accesorios_sanitarios', $guideAccessibilityReq->accesorios_sanitarios) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="accesorios_sanitarios_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('accesorios_sanitarios'))
                    <div class="invalid-feedback">
                        {{ $errors->first('accesorios_sanitarios') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.accesorios_sanitarios_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.excusado_bano_publico') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::EXCUSADO_BANO_PUBLICO_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('excusado_bano_publico') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="excusado_bano_publico_{{ $key }}" name="excusado_bano_publico" value="{{ $key }}" {{ old('excusado_bano_publico', $guideAccessibilityReq->excusado_bano_publico) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="excusado_bano_publico_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('excusado_bano_publico'))
                    <div class="invalid-feedback">
                        {{ $errors->first('excusado_bano_publico') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.excusado_bano_publico_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.urinarios') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::URINARIOS_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('urinarios') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="urinarios_{{ $key }}" name="urinarios" value="{{ $key }}" {{ old('urinarios', $guideAccessibilityReq->urinarios) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="urinarios_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('urinarios'))
                    <div class="invalid-feedback">
                        {{ $errors->first('urinarios') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.urinarios_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.duchas') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::DUCHAS_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('duchas') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="duchas_{{ $key }}" name="duchas" value="{{ $key }}" {{ old('duchas', $guideAccessibilityReq->duchas) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="duchas_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('duchas'))
                    <div class="invalid-feedback">
                        {{ $errors->first('duchas') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.duchas_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.altura_cerradura_ventanas') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::ALTURA_CERRADURA_VENTANAS_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('altura_cerradura_ventanas') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="altura_cerradura_ventanas_{{ $key }}" name="altura_cerradura_ventanas" value="{{ $key }}" {{ old('altura_cerradura_ventanas', $guideAccessibilityReq->altura_cerradura_ventanas) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="altura_cerradura_ventanas_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('altura_cerradura_ventanas'))
                    <div class="invalid-feedback">
                        {{ $errors->first('altura_cerradura_ventanas') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.altura_cerradura_ventanas_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.tomas_electricidad') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::TOMAS_ELECTRICIDAD_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('tomas_electricidad') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="tomas_electricidad_{{ $key }}" name="tomas_electricidad" value="{{ $key }}" {{ old('tomas_electricidad', $guideAccessibilityReq->tomas_electricidad) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="tomas_electricidad_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('tomas_electricidad'))
                    <div class="invalid-feedback">
                        {{ $errors->first('tomas_electricidad') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.tomas_electricidad_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.lugar_de_esparcimiento') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::LUGAR_DE_ESPARCIMIENTO_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('lugar_de_esparcimiento') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="lugar_de_esparcimiento_{{ $key }}" name="lugar_de_esparcimiento" value="{{ $key }}" {{ old('lugar_de_esparcimiento', $guideAccessibilityReq->lugar_de_esparcimiento) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="lugar_de_esparcimiento_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('lugar_de_esparcimiento'))
                    <div class="invalid-feedback">
                        {{ $errors->first('lugar_de_esparcimiento') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.lugar_de_esparcimiento_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideAccessibilityReq.fields.lugares_psr') }}</label>
                @foreach(App\Models\GuideAccessibilityReq::LUGARES_PSR_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('lugares_psr') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="lugares_psr_{{ $key }}" name="lugares_psr" value="{{ $key }}" {{ old('lugares_psr', $guideAccessibilityReq->lugares_psr) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="lugares_psr_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('lugares_psr'))
                    <div class="invalid-feedback">
                        {{ $errors->first('lugares_psr') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideAccessibilityReq.fields.lugares_psr_helper') }}</span>
            </div>
            <div class="form-group">
                <button class="btn btn-danger" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>



@endsection