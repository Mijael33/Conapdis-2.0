@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.edit') }} {{ trans('cruds.expedient.title_singular') }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.expedients.update", [$expedient->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="num_expedient">{{ trans('cruds.expedient.fields.num_expedient') }}</label>
                <input class="form-control {{ $errors->has('num_expedient') ? 'is-invalid' : '' }}" type="text" name="num_expedient" id="num_expedient" value="{{ old('num_expedient', $expedient->num_expedient) }}">
                @if($errors->has('num_expedient'))
                    <div class="invalid-feedback">
                        {{ $errors->first('num_expedient') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.expedient.fields.num_expedient_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="busine_id">{{ trans('cruds.expedient.fields.busine') }}</label>
                <select class="form-control select2 {{ $errors->has('busine') ? 'is-invalid' : '' }}" name="busine_id" id="busine_id">
                    @foreach($busines as $id => $entry)
                        <option value="{{ $id }}" {{ (old('busine_id') ? old('busine_id') : $expedient->busine->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('busine'))
                    <div class="invalid-feedback">
                        {{ $errors->first('busine') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.expedient.fields.busine_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="state_id">{{ trans('cruds.expedient.fields.state') }}</label>
                <select class="form-control select2 {{ $errors->has('state') ? 'is-invalid' : '' }}" name="state_id" id="state_id">
                    @foreach($states as $id => $entry)
                        <option value="{{ $id }}" {{ (old('state_id') ? old('state_id') : $expedient->state->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('state'))
                    <div class="invalid-feedback">
                        {{ $errors->first('state') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.expedient.fields.state_helper') }}</span>
            </div>
            <div class="form-group">
                <button class="btn btn-light-success font-weight-bold mr-1 mb-1r" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
@section('scripts')
<script>
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
</script>
<script src="{{ asset('js/modules/fiscalizacion/expedients.js') }}"></script>
@endsection