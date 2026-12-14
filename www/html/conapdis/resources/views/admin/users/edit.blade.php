@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.edit') }} {{ trans('cruds.user.title_singular') }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" id="formCRUDUsers" action="{{ route("admin.users.update", [$user->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="row">
                <div class="form-group col-3">
                    <label for="name">{{ trans('cruds.user.fields.name') }}</label>
                    <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="first_name" id="name" value="{{ old('name', $user->first_name) }}" required>
                    @if($errors->has('name'))
                    <div class="invalid-feedback">
                        {{ $errors->first('name') }}
                    </div>
                    @endif
                </div>
                <div class="form-group col-3">
                    <label for="last_name">{{ trans('cruds.user.fields.last_name') }}</label>
                    <input class="form-control {{ $errors->has('last_name') ? 'is-invalid' : '' }}" type="text" name="last_name" id="last_name" value="{{ old('last_name', $user->last_name) }}" required>
                    @if($errors->has('last_name'))
                    <div class="invalid-feedback">
                        {{ $errors->first('last_name') }}
                    </div>
                    @endif
                </div>
                <div class="form-group col-3">
                    <label for="email">{{ trans('cruds.user.fields.email') }}</label>
                    <input class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required>
                    @if($errors->has('email'))
                    <div class="invalid-feedback">
                        {{ $errors->first('email') }}
                    </div>
                    @endif
                </div>
                <div class="form-group col-3">
                    <label for="password">{{ trans('cruds.user.fields.password') }}</label>
                    <input class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" type="password" name="password" id="password">
                    @if($errors->has('password'))
                    <div class="invalid-feedback">
                        {{ $errors->first('password') }}
                    </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.user.fields.password_helper') }}</span>
                </div>
            </div>

            <div class="row">
                <div class="form-group col-3">
                    <label for="number_document_identity">{{ trans('cruds.user.fields.number_document_identity') }}</label>
                    <input class="form-control {{ $errors->has('number_document_identity') ? 'is-invalid' : '' }}" type="number" min="1" name="cedula" id="number_document_identity" value="{{ old('number_document_identity', $user->cedula) }}" step="1" required>
                    @if($errors->has('number_document_identity'))
                    <div class="invalid-feedback">
                        {{ $errors->first('number_document_identity') }}
                    </div>
                    @endif
                </div>
                <div class="form-group col-3">
                    <label for="roles">{{ trans('cruds.user.fields.roles') }}</label>
                    <select type="select" class="form-control" name="roles" id="roles" required>
                        @foreach($roles as $id => $role)
                        <option value="{{ $id }}" {{ (old('roles') ? old('roles') : $user->role_id) == $id ? 'selected' : '' }}>{{ $role }}</option>
                        @endforeach
                    </select>
                    @if($errors->has('roles'))
                    <div class="invalid-feedback">
                        {{ $errors->first('roles') }}
                    </div>
                    @endif
                </div>
                @if($currentRole->slug === 'super_admin')
                <div class="form-group col-3">
                    <label for="modulo_id">Módulo</label>
                    <select type="select" class="form-control" name="modulo_id" id="modulo_id" required>
                        <option value="">Seleccione un módulo</option>
                        @foreach($modules as $id => $module)
                        <option value="{{ $id }}" {{ (old('modulo_id') ? old('modulo_id') : $user->modulo_id ?? '') == $id ? 'selected' : '' }}>{{ $module }}</option>
                        @endforeach
                    </select>
                    @if($errors->has('modulo_id'))
                    <div class="invalid-feedback">
                        {{ $errors->first('modulo_id') }}
                    </div>
                    @endif
                </div>
                @endif
                <div class="form-group col-3">
                    <label for="position_id">{{ trans('cruds.user.fields.position') }}</label>
                    <select type="select" class="form-control {{ $errors->has('position') ? 'is-invalid' : '' }}" name="position_id" id="position_id" required>
                        @foreach($positions as $id => $entry)
                        <option value="{{ $id }}" {{ (old('position_id') ? old('position_id') : $user->position->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                        @endforeach
                    </select>
                    @if($errors->has('position'))
                    <div class="invalid-feedback">
                        {{ $errors->first('position') }}
                    </div>
                    @endif
                </div>
            </div>

            <div class="row">
                <div class="form-group col-3">
                    <label for="state_id">{{ trans('cruds.user.fields.state') }}</label>
                    <select type="select" class="form-control {{ $errors->has('state') ? 'is-invalid' : '' }}" name="id_estado" id="state_id" required>
                        <option value="">Seleccione un Estado</option>
                        @foreach($states as $id => $entry)
                        <option value="{{ $id }}" {{ (old('state_id') ? old('state_id') : $user->state->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                        @endforeach
                    </select>
                    @if($errors->has('state'))
                    <div class="invalid-feedback">
                        {{ $errors->first('state') }}
                    </div>
                    @endif
                </div>
                <div class="form-group col-3">
                    <label for="municipality_id">{{ trans('cruds.user.fields.municipality') }}</label>
                    <select type="select" class="form-control {{ $errors->has('municipality') ? 'is-invalid' : '' }}" name="municipality_id" id="municipality_id" required>
                        @foreach($municipalities as $id => $entry)
                        <option value="{{ $id }}" {{ (old('municipality_id') ? old('municipality_id') : $user->municipality->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                        @endforeach
                    </select>
                    @if($errors->has('municipality'))
                    <div class="invalid-feedback">
                        {{ $errors->first('municipality') }}
                    </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.user.fields.municipality_helper') }}</span>
                </div>
                <div class="form-group col-3">
                    <label for="parishe_id">{{ trans('cruds.user.fields.parishe') }}</label>
                    <select type="select" class="form-control {{ $errors->has('parishe') ? 'is-invalid' : '' }}" name="parishe_id" id="parishe_id" required>
                        @foreach($parishes as $id => $entry)
                        <option value="{{ $id }}" {{ (old('parishe_id') ? old('parishe_id') : $user->parishe->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                        @endforeach
                    </select>
                    @if($errors->has('parishe'))
                    <div class="invalid-feedback">
                        {{ $errors->first('parishe') }}
                    </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.user.fields.parishe_helper') }}</span>
                </div>
                <div class="form-group col-3">
                    <label for="colour">{{ trans('cruds.user.fields.colour') }}</label>
                    <input class="form-control {{ $errors->has('colour') ? 'is-invalid' : '' }}" type="color" name="colour" id="colour" value="{{ old('colour', $user->colour) }}" required>
                    @if($errors->has('colour'))
                    <div class="invalid-feedback">
                        {{ $errors->first('colour') }}
                    </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.user.fields.parishe_helper') }}</span>
                </div>
            </div>

            <div class="row">
                <div class="form-group col-3">
                    <label for="providence_administrative">{{ trans('cruds.user.fields.providencia') }}</label>
                    <input class="form-control {{ $errors->has('providence_administrative') ? 'is-invalid' : '' }}" type="text" name="providence_administrative" id="providence_administrative" value="{{ old('providence_administrative', $user->providence_administrative) }}">
                    @if($errors->has('providence_administrative'))
                    <div class="invalid-feedback">
                        {{ $errors->first('providence_administrative') }}
                    </div>
                    @endif
                </div>
                <div class="form-group col-3">
                    <label for="providence_date">{{ trans('cruds.user.fields.providencia_date') }}</label>
                    <input class="form-control  {{ $errors->has('providence_date') ? 'is-invalid' : '' }}" type="date" name="providence_date" id="providence_date" value="{{ old('providence_date', $user->providence_date) }}">
                    @if($errors->has('providence_date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('providence_date') }}
                    </div>
                    @endif
                </div>
                <div class="form-group col-3">
                    <label for="telefono">Teléfono</label>
                    <input class="form-control {{ $errors->has('telefono') ? 'is-invalid' : '' }}" type="text" name="telefono" id="telefono" value="{{ old('telefono', $user->telefono) }}">
                    @if($errors->has('telefono'))
                    <div class="invalid-feedback">
                        {{ $errors->first('telefono') }}
                    </div>
                    @endif
                </div>
            </div>

            <div class="row">
                @if($isFiscalizacion)
                <div class="form-group col-3">
                    <label for="inspeccion_unit">{{ trans('cruds.user.fields.inspeccion_unit') }}</label>
                    <select type="select" class="form-control" name="inspection_unit_id" id="inspeccion_unit_id" required>
                        @foreach($inspectionUnit as $id => $entry)
                        <option value="{{ $id }}" {{ (string) old('inspection_unit_id', $user->inspection_unit_id ?? '') === (string) $id ? 'selected' : '' }}>{{ $entry }}</option>
                        @endforeach
                    </select>
                    @if($errors->has('municipality'))
                    <div class="invalid-feedback">
                        {{ $errors->first('municipality') }}
                    </div>
                    @endif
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
<script>
    $('#roles').on('change', function() {
        var rol_id = $(this).val();
        if (rol_id == 1 || rol_id == 10) {
            $('#datosextras').hide()
        } else {
            $('#datosextras').show()
        }
    });
    $('#state_id').on('change', function() {
        var state_id = $('#state_id').val();

        $.ajax({
            dataType: "json",
            url: "/admin/municipalities/" + state_id + '/for_state',
            success: function(datos) {
                if (datos == 0) {
                    showAlert("Municipios", "No hay municipios registrados para este estado!!!");
                }
                $('#municipality_id').empty();
                $("#municipality_id").append('<option value=" ">Seleccione...</option>');
                for (var i = 0; i < datos.length; i++) {
                    $("#municipality_id").append('<option value="' + datos[i].id + '">' + datos[i].name + '</option>');
                };
            }
        });
    });
    $('#municipality_id').on('change', function() {
        var municipality_id = $('#municipality_id').val();

        $.ajax({
            dataType: "json",
            url: "/admin/parishes/" + municipality_id + '/for_municipio',
            success: function(datos) {
                if (datos == 0) {
                    showAlert("Parroquias", "No hay Parroquias registrados para este municipio!!!");
                }
                $('#parishe_id').empty();
                $("#parishe_id").append('<option value=" ">Seleccione...</option>');
                for (var i = 0; i < datos.length; i++) {
                    $("#parishe_id").append('<option value="' + datos[i].id + '">' + datos[i].name + '</option>');
                };
            }
        });
    });
</script>
<script src="{{ asset('js/modules/fiscalizacion/users.js') }}"></script>
@endsection