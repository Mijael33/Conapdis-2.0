@extends('layout.default')
@section('styles')
<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/43.1.0/ckeditor5.css" />
@endsection
@section('content')

<div class="card">
    <div class="card-header _back">
        <a href="javascript:history.back()" class="btn btn-primary btn-sm"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <div class="form-group">
            <form method="POST" id="formContent" action="#" enctype="multipart/form-data">
                @csrf
                <div class="">
                    <input type="hidden" name="id">
                    <input type="hidden" name="workshop_id" value="{{$obj->id}}">
                </div>
                <div class="row">
                    <div class="form-group col-4">
                        <label for="module">Módulo</label>
                        <input class="form-control {{ $errors->has('module') ? 'is-invalid' : '' }}" type="text" name="module" id="module" required>
                    </div>
                    <div class="form-group col-4">
                        <label for="objetive">Objetivo</label>
                        <input class="form-control {{ $errors->has('objetive') ? 'is-invalid' : '' }}" type="text" name="objetive" id="objetive" required>
                    </div>
                    <div class="form-group col-4">
                        <label for="hours">Horas</label>
                        <input class="form-control {{ $errors->has('hours') ? 'is-invalid' : '' }}" type="number" min="1" name="hours" id="hours" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="content">Contenido</label>
                    <textarea name="content" id="kt-ckeditor-1" class=" form-control"></textarea>
                </div>
                <div class="form-group">
                    <button class="btn btn-success" type="submit" id="btnSaveContent">
                        {{ trans('global.save') }}
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <table class="display table-striped table-bordered" id="table-content" style="width:100%">

                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script src="{{ asset('plugins/ckeditor-classic.bundle.js') }}"></script>
<script>
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
    const obj_id = '{{$obj->id}}'
</script>
<script src="{{ asset('js/modules/gestion/workshop.js') }}"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#kt-ckeditor-1'))
        .then(editor => {
            editor.model.document.on('change:data', () => {
                    document.querySelector('#kt-ckeditor-1').value = editor.getData()
                }),
                window.editor_content = editor;
        })
        .catch(error => {
            console.error(error);
        });
</script>
@endsection