@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.edit') }} {{ trans('cruds.documentRequirement.title_singular') }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.document-requirements.update", [$documentRequirement->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="title">{{ trans('cruds.documentRequirement.fields.title') }}</label>
                <input class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}" type="text" name="title" id="title" value="{{ old('title', $documentRequirement->title) }}">
                @if($errors->has('title'))
                <div class="invalid-feedback">
                    {{ $errors->first('title') }}
                </div>
                @endif
                <span class="help-block">{{ trans('cruds.documentRequirement.fields.title_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="description">{{ trans('cruds.documentRequirement.fields.description') }}</label>
                <input class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}" type="text" name="description" id="description" value="{{ old('description', $documentRequirement->description) }}">
                @if($errors->has('description'))
                <div class="invalid-feedback">
                    {{ $errors->first('description') }}
                </div>
                @endif
                <span class="help-block">{{ trans('cruds.documentRequirement.fields.description_helper') }}</span>
            </div>
            <div class="form-group">
                <div class="form-group">
                    <label class="form-check-label" for="max_size_upload">Peso Máximo de Archivo (MB)</label>
                    <select name="max_size_upload" id="max_size_upload" class="form-control">
                        <option value="">Seleccione : </option>
                        <option value="1" {{ ($documentRequirement->max_size_upload == 1) ? 'selected' : ''}}>1MB</option>
                        <option value="2" {{ ($documentRequirement->max_size_upload == 2) ? 'selected' : ''}}>2MB</option>
                        <option value="3" {{ ($documentRequirement->max_size_upload == 3) ? 'selected' : ''}}>3MB</option>
                        <option value="4" {{ ($documentRequirement->max_size_upload == 4) ? 'selected' : ''}}>4MB</option>
                        <option value="5" {{ ($documentRequirement->max_size_upload == 5) ? 'selected' : ''}}>5MB</option>
                        <option value="6" {{ ($documentRequirement->max_size_upload == 6) ? 'selected' : ''}}>6MB</option>
                        <option value="7" {{ ($documentRequirement->max_size_upload == 7) ? 'selected' : ''}}>7MB</option>
                        <option value="8" {{ ($documentRequirement->max_size_upload == 8) ? 'selected' : ''}}>8MB</option>
                        <option value="9" {{ ($documentRequirement->max_size_upload == 9) ? 'selected' : ''}}>9MB</option>
                        <option value="10" {{ ($documentRequirement->max_size_upload == 10) ? 'selected' : ''}}>10MB</option>
                    </select>
                    @if($errors->has('max_size_upload'))
                    <div class="invalid-feedback">
                        {{ $errors->first('max_size_upload') }}
                    </div>
                    @endif

                </div>

            </div>
            <div class="form-group">
                <label class="form-check-label" for="visibility_in">{{ trans('cruds.documentRequirement.fields.visibility_in') }}</label>
                <select class="form-control" name="visibility_in" id="visibility_in">
                    <option value="">Seleccione...</option>
                    <option value="1" {{ ($documentRequirement->visibility_in == 1) ? 'selected' : ''}}>Registro Unico Nacional</option>
                    <option value="2" {{ ($documentRequirement->visibility_in == 2) ? 'selected' : ''}}>Documentos Opcionales</option>
                </select>
            </div>
            <div class="form-group">
                <div class="form-check {{ $errors->has('is_required') ? 'is-invalid' : '' }}">
                    <input type="hidden" name="is_required" value="0">
                    <input class="form-check-input" type="checkbox" name="is_required" id="is_required" value="1" {{ $documentRequirement->is_required || old('is_required', 0) === 1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_required">{{ trans('cruds.documentRequirement.fields.is_required') }}</label>
                </div>
                @if($errors->has('is_required'))
                <div class="invalid-feedback">
                    {{ $errors->first('is_required') }}
                </div>
                @endif
                <span class="help-block">{{ trans('cruds.documentRequirement.fields.is_required_helper') }}</span>
            </div>

            <div class="form-group">
                <div class="form-check {{ $errors->has('is_active') ? 'is-invalid' : '' }}">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ $documentRequirement->is_active || old('is_active', 0) === 1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">{{ trans('cruds.documentRequirement.fields.is_active') }}</label>
                </div>
                @if($errors->has('is_active'))
                <div class="invalid-feedback">
                    {{ $errors->first('is_active') }}
                </div>
                @endif
                <span class="help-block">{{ trans('cruds.documentRequirement.fields.is_active_helper') }}</span>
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
<script src="{{ asset('js/modules/fiscalizacion/document-requirements.js') }}"></script>
@endsection