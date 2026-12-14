@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        Editar Modúlo
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" id="formCRUD" action="{{ route("admin.modulos.update", [$modulo->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="title">Nombre:</label>
                <input class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $modulo->name) }}" required>
                @if($errors->has('title'))
                <div class="invalid-feedback">
                    {{ $errors->first('title') }}
                </div>
                @endif
               
            </div>
            <div class="form-group">
                <label class="required" for="title">Pertenece a la Gerencia: </label>
                <input class="form-control {{ $errors->has('gerencia') ? 'is-invalid' : '' }}" type="text" name="gerencia" id="gerencia" value="{{ old('gerencia', $modulo->gerencia) }}" required>
                @if($errors->has('title'))
                <div class="invalid-feedback">
                    {{ $errors->first('title') }}
                </div>
                @endif
                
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
<script src="{{ asset('js/modules/modulo/modulos.js') }}"></script>
@endsection