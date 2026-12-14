@extends('layout.default')
@section('content')
<div class="card">
    <div class="card-header _back">
        {{ trans('global.show') }} {{ __($_title) }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill">
            <i class="fas fa-arrow-left"></i>
        </a>
    </div>
    <div class="card-body">
        <div class="form-group">
            @include($_module_route.'.view')
        </div>
    </div>
</div>
@endsection


