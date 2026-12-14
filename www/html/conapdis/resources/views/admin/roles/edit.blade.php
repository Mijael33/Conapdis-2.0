@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.role.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.roles.update", [$role->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="title">{{ trans('cruds.role.fields.title') }}</label>
                <input class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}" type="text" name="title" id="title" value="{{ old('title', $role->title) }}" required>
                @if($errors->has('title'))
                    <div class="invalid-feedback">
                        {{ $errors->first('title') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.role.fields.title_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="title">Modúlo</label>
                <select name="modulo_id" id="modulo_id" class="form-control">
                    <option >seleccione...</option>
                    <option value="registro" optional($role->modulo == 'registro')  ? 'selected' : '' }} >Registro</option>
                    <option value="gestion" optional($role->modulo == 'gestion')  ? 'selected' : '' }}>Gestión</option>
                    <option value="fiscalizacion" optional($role->modulo == 'fiscalizacion')  ? 'selected' : '' }}>Fiscalizacion</option>
                    <option value="familia" optional($role->modulo == 'familia')  ? 'selected' : '' }}>Familia</option>
                    <option value="senacoa" optional($role->modulo == 'senacoa')  ? 'selected' : '' }}>Senacoa</option>
                    <option value="ong" optional($role->modulo == 'ong')  ? 'selected' : '' }}>Ong</option>
                    <option value="interprete" optional($role->modulo == 'interprete')  ? 'selected' : '' }}>Interprete</option>
                    <option value="proveedores" {{ optional($role->modulo == 'proveedores')  ? 'selected' : '' }}>Proveedores</option>
                </select>
                
            </div>
            <div class="form-group">
                <label class="required" for="permissions">{{ trans('cruds.role.fields.permissions') }}</label>
                <div style="padding-bottom: 4px">
                    <span class="btn btn-info btn-xs select-all" style="border-radius: 0">{{ trans('global.select_all') }}</span>
                    <span class="btn btn-info btn-xs deselect-all" style="border-radius: 0">{{ trans('global.deselect_all') }}</span>
                </div>
                <select class="form-control select2 {{ $errors->has('permissions') ? 'is-invalid' : '' }}" name="permissions[]" id="permissions" multiple required>
                    @foreach($permissions as $id => $permission)
                        <option value="{{ $id }}" {{ (in_array($id, old('permissions', [])) || (optional($role)->permissions ? $role->permissions->contains($id) : false)) ? 'selected' : '' }}>{{ $permission }}</option>
                    @endforeach
                </select>
                @if($errors->has('permissions'))
                    <div class="invalid-feedback">
                        {{ $errors->first('permissions') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.role.fields.permissions_helper') }}</span>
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