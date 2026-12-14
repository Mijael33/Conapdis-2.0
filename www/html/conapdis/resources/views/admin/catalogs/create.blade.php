@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.create') }} Catalagos
        <a href="javascript:history.back()" class="btn btn-primary btn-sm"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" id="formCRUDacta" action="{{ route("admin.catalogs.store") }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="N° de Acta">Descripción</label>
                <input class="form-control {{ $errors->has('descripcion') ? 'is-invalid' : '' }}" type="text" name="descripcion" id="descripcion" value="{{ old('descripcion', '') }}"  required data-label="{{ trans('cruds.catalogs.fields.descripcion') }}">
                @if($errors->has('descripcion'))
                <div class="invalid-feedback">
                    {{ $errors->first('descripcion') }}
                </div>
                @endif
                
            </div>
            <div class="form-group">
                <label for="table">Table de BD</label>
                <input class="form-control table {{ $errors->has('table') ? 'is-invalid' : '' }}" type="table" name="table" id="table" value="{{ old('table') }}" required >
                @if($errors->has('table'))
                <div class="invalid-feedback">
                    {{ $errors->first('table') }}
                </div>
                @endif
                
            </div>
            
            <div class="form-group">
                <label for="status">Status</label>
                <select class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" name="status" id="status" required>
                    <option value="activo" >Activo</option>
                    <option value="inactivo" >Inactivo</option>
                </select>
                @if($errors->has('status'))
                <div class="invalid-feedback">
                    {{ $errors->first('status') }}
                </div>
                @endif
                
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
@section('scripts')
<script>
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
    
</script>

@endsection