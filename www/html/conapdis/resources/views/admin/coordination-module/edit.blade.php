@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ __($_title) }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill">
            <i class="fas fa-arrow-left"></i>
        </a>
    </div>
    <div class="card-body">
        <div class="form-group">
            @include($_module_route.'.form')
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
</script>
<script src="{{ asset('js/modules/coordination-module/coordination-module.js') }}"></script>
@endsection