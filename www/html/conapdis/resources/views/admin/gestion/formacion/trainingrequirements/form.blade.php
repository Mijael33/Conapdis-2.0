<form method="POST" action="{{ route("admin.gestion.formacion.trainingrequirements.store") }}" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label for="nombre">{{ trans('cruds.state.fields.name') }}</label>
        <input class="form-control {{ $errors->has('nombre') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('nombre', '') }}">
        @if($errors->has('nombre'))
            <div class="invalid-feedback">
                {{ $errors->first('nombre') }}
            </div>
        @endif
        <span class="help-block">{{ trans('cruds.state.fields.name_helper') }}</span>
    </div>
</form>