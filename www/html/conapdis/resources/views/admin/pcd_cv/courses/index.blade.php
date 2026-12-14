@extends('layout.default')

@section('content')
<div class="container" role="main" aria-labelledby="course-title">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 id="course-title" class="mb-0">Cursos</h1>
    <a href="{{ route('admin.pcd_cv.courses.create') }}" class="btn btn-primary" aria-label="Agregar curso">
      <i class="fas fa-plus" aria-hidden="true"></i> Nuevo curso
    </a>
  </div>

  @if(session('success'))
    <div class="alert alert-success" role="status" aria-live="polite">{{ session('success') }}</div>
  @endif

  <div class="table-responsive" role="region" aria-label="Tabla de cursos">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Institución</th>
          <th>Duración</th>
          <th>Certificado</th>
          <th class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $it)
          <tr>
            <td>{{ $it->name }}</td>
            <td>{{ $it->institution }}</td>
            <td>{{ $it->duration }}</td>
            <td>{{ $it->has_certificate ? 'Sí' : 'No' }}</td>
            <td class="text-end">
              <a class="btn btn-sm btn-light border" href="{{ route('admin.pcd_cv.courses.edit', $it->id) }}" aria-label="Editar curso"><i class="fas fa-pen"></i></a>
              <form action="{{ route('admin.pcd_cv.courses.destroy', $it->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar curso?');">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger" aria-label="Eliminar curso"><i class="fas fa-trash"></i></button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="5">Sin registros</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{ $items->links() }}
</div>
@endsection
