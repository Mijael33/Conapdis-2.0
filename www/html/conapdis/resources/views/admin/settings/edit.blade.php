@extends('layout.default')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title mb-0">Editar configuración</h3>
    <a href="{{ route('admin.settings.index') }}" class="btn btn-sm btn-light">Volver</a>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('admin.settings.update', $setting) }}">
      @method('PUT')
      @include('admin.settings._form')
    </form>
  </div>
</div>
@endsection
