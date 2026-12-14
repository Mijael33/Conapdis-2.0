@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.edit') }} {{ trans('cruds.actOfCompliance.title_singular') }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.act-of-compliances.update", [$actOfCompliance->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="num_acta">{{ trans('cruds.actOfCompliance.fields.num_acta') }}</label>
                <input class="form-control {{ $errors->has('num_acta') ? 'is-invalid' : '' }}" type="text" name="num_acta" id="num_acta" value="{{ old('num_acta', $actOfCompliance->num_acta) }}">
                @if($errors->has('num_acta'))
                <div class="invalid-feedback">
                    {{ $errors->first('num_acta') }}
                </div>
                @endif
                <span class="help-block">{{ trans('cruds.actOfCompliance.fields.num_acta_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="date">{{ trans('cruds.actOfCompliance.fields.date') }}</label>
                <input class="form-control date {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="date" id="date" value="{{ old('date', $actOfCompliance->date) }}">
                @if($errors->has('date'))
                <div class="invalid-feedback">
                    {{ $errors->first('date') }}
                </div>
                @endif
                <span class="help-block">{{ trans('cruds.actOfCompliance.fields.date_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="hour">{{ trans('cruds.actOfCompliance.fields.hour') }}</label>
                <input class="form-control timepicker {{ $errors->has('hour') ? 'is-invalid' : '' }}" type="text" name="hour" id="hour" value="{{ old('hour', $actOfCompliance->hour) }}">
                @if($errors->has('hour'))
                <div class="invalid-feedback">
                    {{ $errors->first('hour') }}
                </div>
                @endif
                <span class="help-block">{{ trans('cruds.actOfCompliance.fields.hour_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="expedient_id">{{ trans('cruds.actOfCompliance.fields.expedient') }}</label>
                <select class="form-control  {{ $errors->has('expedient') ? 'is-invalid' : '' }}" name="expedient_id" id="expedient_id">
                    @foreach($expedients as $id => $entry)
                    <option value="{{ $id }}" {{ (old('expedient_id') ? old('expedient_id') : $actOfCompliance->expedient->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('expedient'))
                <div class="invalid-feedback">
                    {{ $errors->first('expedient') }}
                </div>
                @endif
                <span class="help-block">{{ trans('cruds.actOfCompliance.fields.expedient_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="guide_id">{{ trans('cruds.actOfCompliance.fields.guide') }}</label>
                <select class="form-control  {{ $errors->has('guide') ? 'is-invalid' : '' }}" name="guide_id" id="guide_id">
                    @foreach($guides as $id => $entry)
                    <option value="{{ $id }}" {{ (old('guide_id') ? old('guide_id') : $actOfCompliance->guide->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('guide'))
                <div class="invalid-feedback">
                    {{ $errors->first('guide') }}
                </div>
                @endif
                <span class="help-block">{{ trans('cruds.actOfCompliance.fields.guide_helper') }}</span>
            </div>
            <div class="form-group">
                <button class="btn btn-success" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>



@endsection