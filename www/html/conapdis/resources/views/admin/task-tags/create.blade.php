@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.create') }} TIPO DE ACTIVIDAD
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.task-tags.store") }}" enctype="multipart/form-data">
            @csrf
            <div class="for-control">
                <input type="hidden" name="slug" id="slug">
            </div>
            <div class="form-group">
                <label class="required" for="name">{{ trans('cruds.taskTag.fields.name') }}</label>
                
                <select class="form-control select2 {{ $errors->has('tags') ? 'is-invalid' : '' }}" name="name" id="name">
                    @foreach($slugs as $slug)
                        <option value="{{ $slug['value'] }}" {{ in_array($slug['value'], old('slugs', [])) ? 'selected' : '' }}>{{ $slug['text'] }}</option>
                    @endforeach
                </select>
                @if($errors->has('name'))
                    <div class="invalid-feedback">
                        {{ $errors->first('name') }}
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
    $('#name').on('change', function(){
        
        $('#slug').val($(this).val());
        
    });
</script>
@endsection