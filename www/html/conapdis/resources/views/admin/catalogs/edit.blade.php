@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.edit') }} {{ __($_title) }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill">
            <i class="fas fa-arrow-left"></i>
        </a>
    </div>

    <div class="card-body">
        <form method="POST" id="formCRUDacta" action="{{ route('admin.catalogs.update', [$catalog->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="N° de Acta">Descripción</label>
                <input class="form-control {{ $errors->has('descripcion') ? 'is-invalid' : '' }}" type="text" name="descripcion" id="descripcion" value="{{ old('descripcion',@$catalog->descripcion) }}"   required data-label="{{ trans('cruds.catalogs.fields.descripcion') }}">
                @if($errors->has('descripcion'))
                <div class="invalid-feedback">
                    {{ $errors->first('descripcion') }}
                </div>
                @endif
                
            </div>
            <div class="form-group">
                <label for="table">Table de BD</label>
                <input class="form-control table {{ $errors->has('table') ? 'is-invalid' : '' }}" type="table" name="table" id="table" value="{{ old('table',@$catalog->table) }}" required>
                @if($errors->has('table'))
                <div class="invalid-feedback">
                    {{ $errors->first('table') }}
                </div>
                @endif
                
            </div>
            
            <div class="form-group">
                <label for="status">Status</label>
                <select class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" name="status" id="status" value="{{ old('table',@$catalog->status) }}" required>
                    <option value="activo" {{ (old('status') == $catalog->status )? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ (old('status') == $catalog->status )? 'selected' : '' }}>Inactivo</option>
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