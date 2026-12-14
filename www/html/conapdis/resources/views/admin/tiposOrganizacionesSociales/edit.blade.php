@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.edit') }} {{ __($_title) }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill">
            <i class="fas fa-arrow-left"></i>
        </a>
    </div>
    <div class="card-body">
        <form method="POST" id="formCRUD" action="{{ route('admin.tipos-organizaciones-sociales.update', $tiposOrganizacionesSociale->id) }}" enctype="multipart/form-data">
                                                  
            @method('PUT')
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
<script src="{{ asset('js/modules/tiposOrganizacionesSociale/tiposOrganizacionesSociale.js') }}"></script>
@endsection