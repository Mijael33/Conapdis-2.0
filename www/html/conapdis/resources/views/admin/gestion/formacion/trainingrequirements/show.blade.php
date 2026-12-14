{{-- Extends layout --}}
@extends('layout.default')
@section('title',__($_title))

@section('content')
<div class="card">
    <div class="card-header _back">
        Ver Requerimiento
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form  enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="nombre">{{ trans('cruds.state.fields.name') }}</label>
                <input class="form-control {{ $errors->has('nombre') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ $obj->name }}">
                @if($errors->has('nombre'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nombre') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.state.fields.name_helper') }}</span>
            </div>
        </form>
    </div>
</div>

@endsection



{{-- Styles Section --}}
@section('styles')

@endsection

{{-- Scripts Section --}}
@section('scripts')
    <script>
        $("input,textarea,select").attr("readonly", "readonly");
        $(".form-check-input").attr("disabled", true);
        $("#inp-password").parents('.form-group').css("display", "none");
        
    </script>
@endsection
