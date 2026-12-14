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
           {!! Form::open()->get()->url("logo")->fill($tiposOrganizacionesSociale) !!}
                @include($_module_route.'.form')
            {!! Form::close() !!}
        </div>
    </div>
</div>
@endsection


