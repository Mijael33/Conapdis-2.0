@extends('layout.default')

@section('content')
<div class="card">
  <div class="card-header">Log ejecución: {{ $runId }}</div>
  <div class="card-body">
    <pre style="white-space: pre-wrap;">{{ $content }}</pre>
    <a href="{{ url()->current() }}" class="btn btn-secondary">Actualizar</a>
    <a href="{{ route('admin.commands.index') }}" class="btn btn-link">Volver</a>
  </div>
</div>
@endsection
