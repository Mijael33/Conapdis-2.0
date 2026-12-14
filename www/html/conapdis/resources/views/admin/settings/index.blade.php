@extends('layout.default')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title mb-0">Configuraciones</h3>
    <div class="d-flex gap-2">
      <form method="GET" class="d-flex align-items-center me-2">
        <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control form-control-sm me-2" placeholder="Buscar por clave o valor">
        <button class="btn btn-sm btn-light" type="submit">Buscar</button>
      </form>
      <a href="{{ route('admin.settings.pdf-config') }}" class="btn btn-sm btn-info">Configuraciones PDF</a>
      <a href="{{ route('admin.settings.create') }}" class="btn btn-sm btn-primary">Agregar</a>
    </div>
  </div>
  <div class="card-body">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="table-responsive">
      <table class="table table-striped table-bordered">
        <thead>
          <tr>
            <th style="width: 260px;">Clave</th>
            <th>Valor</th>
            <th style="width: 140px;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($settings as $s)
            <tr>
              <td class="font-monospace">{{ $s->setting_key }}</td>
              <td class="text-break">
                @php
                  $isSensitive = preg_match('/(^|\\.)secret($|\\.)|(^|\\.)token($|\\.)|(^|\\.)password($|\\.)|^app\\.key$/i', (string)$s->setting_key);
                @endphp
                @if($isSensitive)
                  <span class="text-muted">••••••</span>
                @else
                  {{ \Illuminate\Support\Str::limit((string)$s->setting_value, 180) }}
                @endif
              </td>
              <td>
                <a href="{{ route('admin.settings.edit', $s) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('admin.settings.destroy', $s) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('¿Eliminar configuración?');">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-danger">Eliminar</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="3" class="text-center text-muted">Sin registros</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div>
      {{ $settings->links() }}
    </div>
  </div>
</div>
@endsection
