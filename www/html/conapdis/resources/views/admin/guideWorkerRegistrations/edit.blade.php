@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.guideWorkerRegistration.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.guide-worker-registrations.update", [$guideWorkerRegistration->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label>{{ trans('cruds.guideWorkerRegistration.fields.ha_informado_conapdis') }}</label>
                @foreach(App\Models\GuideWorkerRegistration::HA_INFORMADO_CONAPDIS_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('ha_informado_conapdis') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="ha_informado_conapdis_{{ $key }}" name="ha_informado_conapdis" value="{{ $key }}" {{ old('ha_informado_conapdis', $guideWorkerRegistration->ha_informado_conapdis) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="ha_informado_conapdis_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('ha_informado_conapdis'))
                    <div class="invalid-feedback">
                        {{ $errors->first('ha_informado_conapdis') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideWorkerRegistration.fields.ha_informado_conapdis_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="ultimo_periodo_inf">{{ trans('cruds.guideWorkerRegistration.fields.ultimo_periodo_inf') }}</label>
                <input class="form-control {{ $errors->has('ultimo_periodo_inf') ? 'is-invalid' : '' }}" type="text" name="ultimo_periodo_inf" id="ultimo_periodo_inf" value="{{ old('ultimo_periodo_inf', $guideWorkerRegistration->ultimo_periodo_inf) }}">
                @if($errors->has('ultimo_periodo_inf'))
                    <div class="invalid-feedback">
                        {{ $errors->first('ultimo_periodo_inf') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideWorkerRegistration.fields.ultimo_periodo_inf_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guideWorkerRegistration.fields.constancia_primer_sem') }}</label>
                @foreach(App\Models\GuideWorkerRegistration::CONSTANCIA_PRIMER_SEM_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('constancia_primer_sem') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="constancia_primer_sem_{{ $key }}" name="constancia_primer_sem" value="{{ $key }}" {{ old('constancia_primer_sem', $guideWorkerRegistration->constancia_primer_sem) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="constancia_primer_sem_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('constancia_primer_sem'))
                    <div class="invalid-feedback">
                        {{ $errors->first('constancia_primer_sem') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideWorkerRegistration.fields.constancia_primer_sem_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="date_primer_sem">{{ trans('cruds.guideWorkerRegistration.fields.date_primer_sem') }}</label>
                <input class="form-control date {{ $errors->has('date_primer_sem') ? 'is-invalid' : '' }}" type="text" name="date_primer_sem" id="date_primer_sem" value="{{ old('date_primer_sem', $guideWorkerRegistration->date_primer_sem) }}">
                @if($errors->has('date_primer_sem'))
                    <div class="invalid-feedback">
                        {{ $errors->first('date_primer_sem') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideWorkerRegistration.fields.date_primer_sem_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="constancia_segundo_sem">{{ trans('cruds.guideWorkerRegistration.fields.constancia_segundo_sem') }}</label>
                <input class="form-control {{ $errors->has('constancia_segundo_sem') ? 'is-invalid' : '' }}" type="text" name="constancia_segundo_sem" id="constancia_segundo_sem" value="{{ old('constancia_segundo_sem', $guideWorkerRegistration->constancia_segundo_sem) }}">
                @if($errors->has('constancia_segundo_sem'))
                    <div class="invalid-feedback">
                        {{ $errors->first('constancia_segundo_sem') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideWorkerRegistration.fields.constancia_segundo_sem_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="date_segundo_sem">{{ trans('cruds.guideWorkerRegistration.fields.date_segundo_sem') }}</label>
                <input class="form-control date {{ $errors->has('date_segundo_sem') ? 'is-invalid' : '' }}" type="text" name="date_segundo_sem" id="date_segundo_sem" value="{{ old('date_segundo_sem', $guideWorkerRegistration->date_segundo_sem) }}">
                @if($errors->has('date_segundo_sem'))
                    <div class="invalid-feedback">
                        {{ $errors->first('date_segundo_sem') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideWorkerRegistration.fields.date_segundo_sem_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="guide_inspection_id">{{ trans('cruds.guideWorkerRegistration.fields.guide_inspection') }}</label>
                <select class="form-control select2 {{ $errors->has('guide_inspection') ? 'is-invalid' : '' }}" name="guide_inspection_id" id="guide_inspection_id">
                    @foreach($guide_inspections as $id => $entry)
                        <option value="{{ $id }}" {{ (old('guide_inspection_id') ? old('guide_inspection_id') : $guideWorkerRegistration->guide_inspection->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('guide_inspection'))
                    <div class="invalid-feedback">
                        {{ $errors->first('guide_inspection') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guideWorkerRegistration.fields.guide_inspection_helper') }}</span>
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