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
            <label for="user_id_fiscal">Usuario Fiscal</label>
            <input class="form-control" placeholder="Usuario Fiscal" name="user_id_fiscal" type="text" value="{{ $companyNotification->fosuser ? $companyNotification->fosuser->first_name : '' }}" id="user_id_fiscal" disabled>

            <label for="empresa_id">Empresa</label> 
            <input class="form-control" placeholder="Empresa" name="empresa_id" type="text"   type="text" value="{{ $companyNotification->empresa ? $companyNotification->empresa->nombre : '' }}" disabled>
            
            <label for="empresa_id">Fecha de Notificación</label> 
            <input class="form-control" placeholder="created_at" name="created_at" type="text" value="{{ $companyNotification->created_at ? \Carbon\Carbon::parse($companyNotification->created_at)->format('d/m/y') : '' }}" disabled>

        </div>
    </div>
</div>
@endsection


