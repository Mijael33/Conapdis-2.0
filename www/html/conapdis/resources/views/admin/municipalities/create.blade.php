@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.create') }} {{ trans('cruds.municipality.title_singular') }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.municipalities.store") }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="nombre">{{ trans('cruds.municipality.fields.name') }}</label>
                <input class="form-control {{ $errors->has('nombre') ? 'is-invalid' : '' }}" type="text" name="nombre" id="name" value="{{ old('nombre', '') }}">
                @if($errors->has('nombre'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nombre') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.municipality.fields.name_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="estado_id">{{ trans('cruds.municipality.fields.state') }}</label>
                <select class="form-control select2 {{ $errors->has('estado') ? 'is-invalid' : '' }}" name="estado_id" id="state_id">
                    @foreach($states as $id => $entry)
                        <option value="{{ $id }}" {{ old('estado_id') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('state'))
                    <div class="invalid-feedback">
                        {{ $errors->first('estado') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.municipality.fields.state_helper') }}</span>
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
<script src="{{ asset('js/modules/fiscalizacion/municipalities.js') }}"></script>
@endsection