@extends('layout.default')
@section('content')
<div class="card">
    <div class="card-header _back">
        {{ trans('global.create') }} {{ __($_title) }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" id="formCRUD" name="form-tipos-organizaciones-sociales" id="form-tipos-organizaciones-sociales" action="{{ url($_module_route) }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                @include($_module_route.'.form')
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
<script src="{{ asset('js/modules/fiscalizacion/permissions.js') }}"></script>
@endsection


