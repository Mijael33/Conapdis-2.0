@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.edit') }} {{ trans('cruds.economicActivy.title_singular') }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.economic-activies.update", [$economicActivy->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="nombre">{{ trans('cruds.economicActivy.fields.name') }}</label>
                <input class="form-control {{ $errors->has('nombre') ? 'is-invalid' : '' }}" type="text" name="nombre" id="name" value="{{ old('nombre', $economicActivy->nombre) }}">
                @if($errors->has('nombre'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nombre') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.economicActivy.fields.name_helper') }}</span>
            </div>
            <div class="form-group">
                <button class="btn btn-light-success font-weight-bold mr-1 mb-1" type="submit">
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
<script src="{{ asset('js/modules/fiscalizacion/economic-activies.js') }}"></script>
@endsection