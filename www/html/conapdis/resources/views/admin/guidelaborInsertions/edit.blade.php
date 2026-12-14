@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.guidelaborInsertion.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.guidelabor-insertions.update", [$guidelaborInsertion->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="ejecutivos">{{ trans('cruds.guidelaborInsertion.fields.ejecutivos') }}</label>
                <input class="form-control {{ $errors->has('ejecutivos') ? 'is-invalid' : '' }}" type="text" name="ejecutivos" id="ejecutivos" value="{{ old('ejecutivos', $guidelaborInsertion->ejecutivos) }}">
                @if($errors->has('ejecutivos'))
                    <div class="invalid-feedback">
                        {{ $errors->first('ejecutivos') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guidelaborInsertion.fields.ejecutivos_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="empleados">{{ trans('cruds.guidelaborInsertion.fields.empleados') }}</label>
                <input class="form-control {{ $errors->has('empleados') ? 'is-invalid' : '' }}" type="number" name="empleados" id="empleados" value="{{ old('empleados', $guidelaborInsertion->empleados) }}" step="1">
                @if($errors->has('empleados'))
                    <div class="invalid-feedback">
                        {{ $errors->first('empleados') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guidelaborInsertion.fields.empleados_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="obreros">{{ trans('cruds.guidelaborInsertion.fields.obreros') }}</label>
                <input class="form-control {{ $errors->has('obreros') ? 'is-invalid' : '' }}" type="text" name="obreros" id="obreros" value="{{ old('obreros', $guidelaborInsertion->obreros) }}">
                @if($errors->has('obreros'))
                    <div class="invalid-feedback">
                        {{ $errors->first('obreros') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guidelaborInsertion.fields.obreros_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="total_nomina">{{ trans('cruds.guidelaborInsertion.fields.total_nomina') }}</label>
                <input class="form-control {{ $errors->has('total_nomina') ? 'is-invalid' : '' }}" type="text" name="total_nomina" id="total_nomina" value="{{ old('total_nomina', $guidelaborInsertion->total_nomina) }}">
                @if($errors->has('total_nomina'))
                    <div class="invalid-feedback">
                        {{ $errors->first('total_nomina') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guidelaborInsertion.fields.total_nomina_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="guide_inspection_id">{{ trans('cruds.guidelaborInsertion.fields.guide_inspection') }}</label>
                <select class="form-control select2 {{ $errors->has('guide_inspection') ? 'is-invalid' : '' }}" name="guide_inspection_id" id="guide_inspection_id">
                    @foreach($guide_inspections as $id => $entry)
                        <option value="{{ $id }}" {{ (old('guide_inspection_id') ? old('guide_inspection_id') : $guidelaborInsertion->guide_inspection->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('guide_inspection'))
                    <div class="invalid-feedback">
                        {{ $errors->first('guide_inspection') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guidelaborInsertion.fields.guide_inspection_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guidelaborInsertion.fields.de_20_a_39') }}</label>
                @foreach(App\Models\GuidelaborInsertion::DE_20_A_39_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('de_20_a_39') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="de_20_a_39_{{ $key }}" name="de_20_a_39" value="{{ $key }}" {{ old('de_20_a_39', $guidelaborInsertion->de_20_a_39) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="de_20_a_39_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('de_20_a_39'))
                    <div class="invalid-feedback">
                        {{ $errors->first('de_20_a_39') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guidelaborInsertion.fields.de_20_a_39_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guidelaborInsertion.fields.de_40_a_59') }}</label>
                @foreach(App\Models\GuidelaborInsertion::DE_40_A_59_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('de_40_a_59') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="de_40_a_59_{{ $key }}" name="de_40_a_59" value="{{ $key }}" {{ old('de_40_a_59', $guidelaborInsertion->de_40_a_59) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="de_40_a_59_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('de_40_a_59'))
                    <div class="invalid-feedback">
                        {{ $errors->first('de_40_a_59') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guidelaborInsertion.fields.de_40_a_59_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guidelaborInsertion.fields.de_60_a_79') }}</label>
                @foreach(App\Models\GuidelaborInsertion::DE_60_A_79_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('de_60_a_79') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="de_60_a_79_{{ $key }}" name="de_60_a_79" value="{{ $key }}" {{ old('de_60_a_79', $guidelaborInsertion->de_60_a_79) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="de_60_a_79_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('de_60_a_79'))
                    <div class="invalid-feedback">
                        {{ $errors->first('de_60_a_79') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guidelaborInsertion.fields.de_60_a_79_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guidelaborInsertion.fields.de_80_a_99') }}</label>
                @foreach(App\Models\GuidelaborInsertion::DE_80_A_99_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('de_80_a_99') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="de_80_a_99_{{ $key }}" name="de_80_a_99" value="{{ $key }}" {{ old('de_80_a_99', $guidelaborInsertion->de_80_a_99) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="de_80_a_99_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('de_80_a_99'))
                    <div class="invalid-feedback">
                        {{ $errors->first('de_80_a_99') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guidelaborInsertion.fields.de_80_a_99_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.guidelaborInsertion.fields.de_100_a_119') }}</label>
                @foreach(App\Models\GuidelaborInsertion::DE_100_A_119_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('de_100_a_119') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="de_100_a_119_{{ $key }}" name="de_100_a_119" value="{{ $key }}" {{ old('de_100_a_119', $guidelaborInsertion->de_100_a_119) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="de_100_a_119_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('de_100_a_119'))
                    <div class="invalid-feedback">
                        {{ $errors->first('de_100_a_119') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guidelaborInsertion.fields.de_100_a_119_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="supera_num_119">{{ trans('cruds.guidelaborInsertion.fields.supera_num_119') }}</label>
                <input class="form-control {{ $errors->has('supera_num_119') ? 'is-invalid' : '' }}" type="text" name="supera_num_119" id="supera_num_119" value="{{ old('supera_num_119', $guidelaborInsertion->supera_num_119) }}">
                @if($errors->has('supera_num_119'))
                    <div class="invalid-feedback">
                        {{ $errors->first('supera_num_119') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guidelaborInsertion.fields.supera_num_119_helper') }}</span>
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