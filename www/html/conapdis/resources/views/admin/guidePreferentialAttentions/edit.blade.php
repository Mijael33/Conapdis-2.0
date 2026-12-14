@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.guidePreferentialAttention.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.guide-preferential-attentions.update", [$guidePreferentialAttention->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <div class="form-check {{ $errors->has('pleno_acceso') ? 'is-invalid' : '' }}">
                    <input type="hidden" name="pleno_acceso" value="0">
                    <input class="form-check-input" type="checkbox" name="pleno_acceso" id="pleno_acceso" value="1" {{ $guidePreferentialAttention->pleno_acceso || old('pleno_acceso', 0) === 1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="pleno_acceso">{{ trans('cruds.guidePreferentialAttention.fields.pleno_acceso') }}</label>
                </div>
                @if($errors->has('pleno_acceso'))
                    <div class="invalid-feedback">
                        {{ $errors->first('pleno_acceso') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guidePreferentialAttention.fields.pleno_acceso_helper') }}</span>
            </div>
            <div class="form-group">
                <div class="form-check {{ $errors->has('buen_trato') ? 'is-invalid' : '' }}">
                    <input type="hidden" name="buen_trato" value="0">
                    <input class="form-check-input" type="checkbox" name="buen_trato" id="buen_trato" value="1" {{ $guidePreferentialAttention->buen_trato || old('buen_trato', 0) === 1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="buen_trato">{{ trans('cruds.guidePreferentialAttention.fields.buen_trato') }}</label>
                </div>
                @if($errors->has('buen_trato'))
                    <div class="invalid-feedback">
                        {{ $errors->first('buen_trato') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guidePreferentialAttention.fields.buen_trato_helper') }}</span>
            </div>
            <div class="form-group">
                <div class="form-check {{ $errors->has('debida_informacion') ? 'is-invalid' : '' }}">
                    <input type="hidden" name="debida_informacion" value="0">
                    <input class="form-check-input" type="checkbox" name="debida_informacion" id="debida_informacion" value="1" {{ $guidePreferentialAttention->debida_informacion || old('debida_informacion', 0) === 1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="debida_informacion">{{ trans('cruds.guidePreferentialAttention.fields.debida_informacion') }}</label>
                </div>
                @if($errors->has('debida_informacion'))
                    <div class="invalid-feedback">
                        {{ $errors->first('debida_informacion') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guidePreferentialAttention.fields.debida_informacion_helper') }}</span>
            </div>
            <div class="form-group">
                <div class="form-check {{ $errors->has('agilidad_en_los_tramites') ? 'is-invalid' : '' }}">
                    <input type="hidden" name="agilidad_en_los_tramites" value="0">
                    <input class="form-check-input" type="checkbox" name="agilidad_en_los_tramites" id="agilidad_en_los_tramites" value="1" {{ $guidePreferentialAttention->agilidad_en_los_tramites || old('agilidad_en_los_tramites', 0) === 1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="agilidad_en_los_tramites">{{ trans('cruds.guidePreferentialAttention.fields.agilidad_en_los_tramites') }}</label>
                </div>
                @if($errors->has('agilidad_en_los_tramites'))
                    <div class="invalid-feedback">
                        {{ $errors->first('agilidad_en_los_tramites') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guidePreferentialAttention.fields.agilidad_en_los_tramites_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="guide_inspection_id">{{ trans('cruds.guidePreferentialAttention.fields.guide_inspection') }}</label>
                <select class="form-control select2 {{ $errors->has('guide_inspection') ? 'is-invalid' : '' }}" name="guide_inspection_id" id="guide_inspection_id">
                    @foreach($guide_inspections as $id => $entry)
                        <option value="{{ $id }}" {{ (old('guide_inspection_id') ? old('guide_inspection_id') : $guidePreferentialAttention->guide_inspection->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('guide_inspection'))
                    <div class="invalid-feedback">
                        {{ $errors->first('guide_inspection') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.guidePreferentialAttention.fields.guide_inspection_helper') }}</span>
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