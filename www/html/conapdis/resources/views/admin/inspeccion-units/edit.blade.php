@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.edit') }} {{ trans('cruds.inspeccionUnit.title_singular') }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.inspeccion-units.update", [$inspeccionUnit->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="row">
                <div class="col-3">
                    <div class="form-group">
                        <label for="name">{{ trans('cruds.inspeccionUnit.fields.name') }}</label>
                        <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $inspeccionUnit->name) }}" required>
                        @if($errors->has('name'))
                        <div class="invalid-feedback">
                            {{ $errors->first('name') }}
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-group">
                        <label for="providence_administrative">{{ trans('cruds.inspeccionUnit.fields.providence_administrative') }}</label>
                        <input class="form-control {{ $errors->has('providence_administrative') ? 'is-invalid' : '' }}" type="text" name="providence_administrative" id="providence_administrative" value="{{ old('providence_administrative', $inspeccionUnit->providence_administrative) }}" required>
                        @if($errors->has('providence_administrative'))
                        <div class="invalid-feedback">
                            {{ $errors->first('providence_administrative') }}
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-group">
                        <label for="providence_date">{{ trans('cruds.inspeccionUnit.fields.providence_date') }}</label>
                        <input class="form-control  {{ $errors->has('providence_date') ? 'is-invalid' : '' }}" type="date" name="providence_date" id="providence_date" value="{{ old('providence_date', $inspeccionUnit->providence_date) }}" required>
                        @if($errors->has('providence_date'))
                        <div class="invalid-feedback">
                            {{ $errors->first('providence_date') }}
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-group">
                        <label for="coordinator_name">{{ trans('cruds.inspeccionUnit.fields.coordinator_name') }}</label>
                        <input class="form-control {{ $errors->has('coordinator_name') ? 'is-invalid' : '' }}" type="text" name="coordinator_name" id="coordinator_name" value="{{ old('coordinator_name', $inspeccionUnit->coordinator_name) }}" required>
                        @if($errors->has('coordinator_name'))
                        <div class="invalid-feedback">
                            {{ $errors->first('coordinator_name') }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-3">
                    <div class="form-group">
                        <label>{{ trans('cruds.inspeccionUnit.fields.type_unit') }}</label>
                        <select type="select" class="form-control {{ $errors->has('type_unit') ? 'is-invalid' : '' }}" name="type_unit" id="type_unit" required>
                            <option value disabled {{ old('type_unit', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                            @foreach(App\Models\InspeccionUnit::TYPE_UNIT_SELECT as $key => $label)
                            <option value="{{ $key }}" {{ old('type_unit', $inspeccionUnit->type_unit) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @if($errors->has('type_unit'))
                        <div class="invalid-feedback">
                            {{ $errors->first('type_unit') }}
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-group">
                        <label for="state_id">{{ trans('cruds.inspeccionUnit.fields.state') }}</label>
                        <select type="select" class="form-control  {{ $errors->has('state') ? 'is-invalid' : '' }}" name="state_id" id="state_id" required>
                            @foreach($states as $id => $entry)
                            <option value="{{ $id }}" {{ (old('state_id') ? old('state_id') : $inspeccionUnit->state->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                            @endforeach
                        </select>
                        @if($errors->has('state'))
                        <div class="invalid-feedback">
                            {{ $errors->first('state') }}
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-group">
                        <label for="municipality_id">{{ trans('cruds.inspeccionUnit.fields.municipality') }}</label>
                        <select type="select" class="form-control  {{ $errors->has('municipality') ? 'is-invalid' : '' }}" name="municipality_id" id="municipality_id" required>
                            @foreach($municipalities as $id => $entry)
                            <option value="{{ $id }}" {{ (old('municipality_id') ? old('municipality_id') : $inspeccionUnit->municipality->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                            @endforeach
                        </select>
                        @if($errors->has('municipality'))
                        <div class="invalid-feedback">
                            {{ $errors->first('municipality') }}
                        </div>
                        @endif
                    </div>
                </div>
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
    $('#state_id').on('change', function() {
        var state_id = $('#state_id').val();

        $.ajax({
            dataType: "json",
            url: "/admin/municipalities/" + state_id + "/for_state",
            success: function(datos) {

                if (datos == 0) {
                    showAlert("Municipios", "No hay municipios registrados para este estado!!!");
                }
                $('#municipality_id').empty();
                $("#municipality_id").append('<option value=" ">Seleccione...</option>');
                for (var i = 0; i < datos.length; i++) {
                    $("#municipality_id").append('<option value="' + datos[i].id + '">' + datos[i].name + '</option>');
                };
            } //fin de success
        });
    });
</script>
@endsection