@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.orderingBallot.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.ordering-ballots.update", [$orderingBallot->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="num_boleta">{{ trans('cruds.orderingBallot.fields.num_boleta') }}</label>
                <input class="form-control {{ $errors->has('num_boleta') ? 'is-invalid' : '' }}" type="text" name="num_boleta" id="num_boleta" value="{{ old('num_boleta', $orderingBallot->num_boleta) }}">
                @if($errors->has('num_boleta'))
                    <div class="invalid-feedback">
                        {{ $errors->first('num_boleta') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.orderingBallot.fields.num_boleta_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="hour">{{ trans('cruds.orderingBallot.fields.hour') }}</label>
                <input class="form-control timepicker {{ $errors->has('hour') ? 'is-invalid' : '' }}" type="text" name="hour" id="hour" value="{{ old('hour', $orderingBallot->hour) }}">
                @if($errors->has('hour'))
                    <div class="invalid-feedback">
                        {{ $errors->first('hour') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.orderingBallot.fields.hour_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="date">{{ trans('cruds.orderingBallot.fields.date') }}</label>
                <input class="form-control date {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="date" id="date" value="{{ old('date', $orderingBallot->date) }}">
                @if($errors->has('date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('date') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.orderingBallot.fields.date_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="expedient_id">{{ trans('cruds.orderingBallot.fields.expedient') }}</label>
                <select class="form-control select2 {{ $errors->has('expedient') ? 'is-invalid' : '' }}" name="expedient_id" id="expedient_id">
                    @foreach($expedients as $id => $entry)
                        <option value="{{ $id }}" {{ (old('expedient_id') ? old('expedient_id') : $orderingBallot->expedient->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('expedient'))
                    <div class="invalid-feedback">
                        {{ $errors->first('expedient') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.orderingBallot.fields.expedient_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="guide_id">{{ trans('cruds.orderingBallot.fields.guide') }}</label>
                <select class="form-control select2 {{ $errors->has('guide') ? 'is-invalid' : '' }}" name="guide_id" id="guide_id">
                    @foreach($guides as $id => $entry)
                        <option value="{{ $id }}" {{ (old('guide_id') ? old('guide_id') : $orderingBallot->guide->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('guide'))
                    <div class="invalid-feedback">
                        {{ $errors->first('guide') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.orderingBallot.fields.guide_helper') }}</span>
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