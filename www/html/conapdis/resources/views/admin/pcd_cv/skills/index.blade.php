        @extends('layout.default')

@section('content')
<div class="container" role="main" aria-labelledby="skills-title">
  <div class="d-flex justify-content-between align-items-center mb-3">
{{-- Página de habilidades eliminada. Usar el index principal del CV. --}}
  </div>

  @if(session('success'))
    <div class="alert alert-success" role="status" aria-live="polite">{{ session('success') }}</div>
  @endif

  <form class="card p-3 mb-3" method="POST" action="{{ route('admin.pcd_cv.skills.store') }}" aria-label="Agregar habilidad">
    @csrf
    <div class="row g-2 align-items-end">
      <div class="col-12 col-md-6">
        <label for="name" class="form-label">Habilidad *</label>
        <input type="text" id="name" name="name" class="form-control" required>
      </div>
      <div class="col-12 col-md-4">
        <label for="proficiency" class="form-label">Dominio (1-5)</label>
        <input type="number" id="proficiency" name="proficiency" class="form-control" min="1" max="5">
      </div>
      <div class="col-12 col-md-2">
        <button type="submit" class="btn btn-primary w-100">Agregar</button>
      </div>
    </div>
  </form>

  <div class="table-responsive" role="region" aria-label="Tabla de habilidades">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>Habilidad</th>
          <th>Dominio</th>
          <th class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $it)
          <tr>
            <td>{{ $it->name }}</td>
            <td>{{ $it->proficiency }}</td>
            <td class="text-end">
              <form class="d-inline" method="POST" action="{{ route('admin.pcd_cv.skills.update', $it->id) }}">
                @csrf @method('PUT')
                <input type="hidden" name="name" value="{{ $it->name }}">
                <input type="hidden" name="proficiency" value="{{ $it->proficiency }}">
                <button class="btn btn-sm btn-light border" aria-label="Guardar sin cambios" title="Editar desde formulario superior y envía aquí">Guardar</button>
              </form>
              <form action="{{ route('admin.pcd_cv.skills.destroy', $it->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar habilidad?');">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger" aria-label="Eliminar habilidad"><i class="fas fa-trash"></i></button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="3">Sin registros</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
