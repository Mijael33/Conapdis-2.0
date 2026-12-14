
@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.create') }} {{ trans('cruds.documentBussine.title_singular') }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.document-bussines.store") }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Status</label>
                <select class="form-control {{ $errors->has('approved') ? 'is-invalid' : '' }}" name="status" id="status">
                    <option value disabled {{ old('approved', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\DocumentBussine::APPROVED_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('approved', 'pending') === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('approved'))
                    <div class="invalid-feedback">
                        {{ $errors->first('approved') }}
                    </div>
                @endif

            </div>
            <div class="form-group">
                <label for="registration_date" class="required">{{ trans('cruds.documentBussine.fields.registration_date') }}</label>
                <input class="form-control date {{ $errors->has('registration_date') ? 'is-invalid' : '' }}" type="text" name="registration_date" id="registration_date" value="{{ old('registration_date') }}" required>
                @if($errors->has('registration_date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('registration_date') }}
                    </div>
                @endif

            </div>
            <div class="form-group">
                <label for="document_requirement_id" class="required">{{ trans('cruds.documentBussine.fields.document_requirement') }}</label>
                <select class="form-control select2 {{ $errors->has('document_requirement') ? 'is-invalid' : '' }}" name="document_requirement_id" id="document_requirement_id" required>
                    @foreach($document_requirements as $id => $entry)
                        <option value="{{ $id }}" {{ old('document_requirement_id') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('document_requirement'))
                    <div class="invalid-feedback">
                        {{ $errors->first('document_requirement') }}
                    </div>
                @endif

            </div>
            <div class="form-group">
                <label for="bussine_id" class="required">{{ trans('cruds.documentBussine.fields.busine') }}</label>
                <select class="form-control select2 {{ $errors->has('busine') ? 'is-invalid' : '' }}" name="bussine_id" id="bussine_id" required>
                    @foreach($busines as $id => $entry)
                        <option value="{{ $id }}" {{ old('bussine_id') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('busine'))
                    <div class="invalid-feedback">
                        {{ $errors->first('busine') }}
                    </div>
                @endif

            </div>
            <div class="form-group">
                <label class="required" for="file">Archivo</label>
                <div class="needsclick dropzone {{ $errors->has('file') ? 'is-invalid' : '' }}" id="file-dropzone">
                </div>
                @if($errors->has('file'))
                    <div class="invalid-feedback">
                        {{ $errors->first('file') }}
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
    Dropzone.options.fileDropzone = {
    url: '{{ route('admin.document-bussines.storeMedia') }}',
    maxFilesize: 2, // MB
    maxFiles: 1,
    addRemoveLinks: true,
    headers: {
      'X-CSRF-TOKEN': "{{ csrf_token() }}"
    },
    params: {
      size: 2
    },
    success: function (file, response) {
      $('form').find('input[name="file"]').remove()
      $('form').append('<input type="hidden" name="file" value="' + response.name + '">')
    },
    removedfile: function (file) {
      file.previewElement.remove()
      if (file.status !== 'error') {
        $('form').find('input[name="file"]').remove()
        this.options.maxFiles = this.options.maxFiles + 1
      }
    },
    init: function () {
@if(isset($documentBussine) && $documentBussine->file)
      var file = {!! json_encode($documentBussine->file) !!}
          this.options.addedfile.call(this, file)
      file.previewElement.classList.add('dz-complete')
      $('form').append('<input type="hidden" name="file" value="' + file.file_name + '">')
      this.options.maxFiles = this.options.maxFiles - 1
@endif
    },
     error: function (file, response) {
         if ($.type(response) === 'string') {
             var message = response //dropzone sends it's own error messages in string
         } else {
             var message = response.errors.file
         }
         file.previewElement.classList.add('dz-error')
         _ref = file.previewElement.querySelectorAll('[data-dz-errormessage]')
         _results = []
         for (_i = 0, _len = _ref.length; _i < _len; _i++) {
             node = _ref[_i]
             _results.push(node.textContent = message)
         }

         return _results
     }
}
</script>
@endsection