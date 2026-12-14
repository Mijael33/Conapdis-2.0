@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.create') }} {{ trans('cruds.documentRequirement.title_singular') }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.document-requirements.store") }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="title">{{ trans('cruds.documentRequirement.fields.title') }}</label>
                <input class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}" type="text" name="title" id="title" value="{{ old('title', '') }}">
                @if($errors->has('title'))
                <div class="invalid-feedback">
                    {{ $errors->first('title') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label for="description">{{ trans('cruds.documentRequirement.fields.description') }}</label>
                <input class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}" type="text" name="description" id="description" value="{{ old('description', '') }}">
                @if($errors->has('description'))
                <div class="invalid-feedback">
                    {{ $errors->first('description') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label class="form-check-label" for="max_size_upload">Peso Máximo de Archivo (MB)</label>
                <select name="max_size_upload" id="max_size_upload" class="form-control">
                    <option value="">Seleccione : </option>
                    <option value="1">1MB</option>
                    <option value="2">2MB</option>
                    <option value="3">3MB</option>
                    <option value="4">4MB</option>
                    <option value="5">5MB</option>
                    <option value="6">6MB</option>
                    <option value="7">7MB</option>
                    <option value="8">8MB</option>
                    <option value="9">9MB</option>
                    <option value="10">10MB</option>
                </select>
                @if($errors->has('max_size_upload'))
                <div class="invalid-feedback">
                    {{ $errors->first('max_size_upload') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <label class="form-check-label" for="visibility_in">Visible en:</label>
                <select class="form-control" name="visibility_in" id="visibility_in">
                    <option value="">Seleccione...</option>
                    <option value="1">Registro Unico Nacional</option>
                    <option value="2">Documentos Fiscalización</option>
                </select>
            </div>
            <div class="form-group">
                <div class="form-check {{ $errors->has('is_required') ? 'is-invalid' : '' }}">
                    <input type="hidden" name="is_required" value="0">
                    <input class="form-check-input" type="checkbox" name="is_required" id="is_required" value="1" {{ old('is_required', 0) == 1 || old('is_required') === null ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_required">{{ trans('cruds.documentRequirement.fields.is_required') }}</label>
                </div>
                @if($errors->has('is_required'))
                <div class="invalid-feedback">
                    {{ $errors->first('is_required') }}
                </div>
                @endif

            </div>
            <div class="form-group">
                <div class="form-check {{ $errors->has('is_active') ? 'is-invalid' : '' }}">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', 0) == 1 || old('is_active') === null ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">{{ trans('cruds.documentRequirement.fields.is_active') }}</label>
                </div>
                @if($errors->has('is_active'))
                <div class="invalid-feedback">
                    {{ $errors->first('is_active') }}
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
<script src="{{ asset('js/modules/fiscalizacion/document-requirements.js') }}"></script>
@endsection