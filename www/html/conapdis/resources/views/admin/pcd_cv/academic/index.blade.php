@extends('layout.default')

@section('content')
<div class="container" role="main" aria-labelledby="acad-title">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 id="acad-title" class="mb-0">Formación académica</h1>
    <a href="{{ route('admin.pcd_cv.academic.create') }}" class="btn btn-primary" aria-label="Agregar formación">
      <i class="fas fa-plus" aria-hidden="true"></i> Nueva formación
    </a>
  </div>

  @if(session('success'))
    <div class="alert alert-success" role="status" aria-live="polite">{{ session('success') }}</div>
  @endif

  <div class="table-responsive" role="region" aria-label="Tabla de formación">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>Nivel</th>
          <th>Institución</th>
          <th>Título</th>
          <th>Inicio</th>
          <th>Fin</th>
          <th class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $it)
          <tr>
            <td>{{ $it->level }}</td>
            <td>{{ $it->institution }}</td>
            <td>{{ $it->degree_title }}</td>
            <td>{{ optional($it->start_date)->format('d/m/Y') }}</td>
            <td>{{ $it->in_progress ? 'En curso' : optional($it->end_date)->format('d/m/Y') }}</td>
            <td class="text-end">
              <a class="btn btn-sm btn-light border" href="{{ route('admin.pcd_cv.academic.edit', $it->id) }}" aria-label="Editar formación"><i class="fas fa-pen"></i></a>
              <form action="{{ route('admin.pcd_cv.academic.destroy', $it->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar formación?');">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger" aria-label="Eliminar formación"><i class="fas fa-trash"></i></button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="6">Sin registros</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{ $items->links() }}
</div>
@endsection
