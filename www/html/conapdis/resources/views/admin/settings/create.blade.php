@extends('layout.default')

@section('content')
<div class="card">
  <div class="card-header">
    <h3 class="card-title mb-0">Nueva configuración</h3>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('admin.settings.store') }}">
      @include('admin.settings._form')
    </form>
  </div>
</div>
@endsection
