@extends('layout.default')

@section('content')
<div class="container" role="main" aria-labelledby="exp-title">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 id="exp-title" class="mb-0">Experiencia laboral</h1>
    <a href="{{ route('admin.pcd_cv.experiences.create') }}" class="btn btn-primary" aria-label="Agregar experiencia">
      <i class="fas fa-plus" aria-hidden="true"></i> Nueva experiencia
    </a>
  </div>

  @if(session('success'))
    <div class="alert alert-success" role="status" aria-live="polite">{{ session('success') }}</div>
  @endif

  <div class="table-responsive" role="region" aria-label="Tabla de experiencias">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>Empresa</th>
          <th>Cargo</th>
          <th>Inicio</th>
          <th>Fin</th>
          <th class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $it)
          <tr>
            <td>{{ $it->company }}</td>
            <td>{{ $it->position }}</td>
            <td>{{ optional($it->start_date)->format('d/m/Y') }}</td>
            <td>{{ $it->current ? 'Actual' : optional($it->end_date)->format('d/m/Y') }}</td>
            <td class="text-end">
              <a class="btn btn-sm btn-light border" href="{{ route('admin.pcd_cv.experiences.edit', $it->id) }}" aria-label="Editar experiencia"><i class="fas fa-pen"></i></a>
              <form action="{{ route('admin.pcd_cv.experiences.destroy', $it->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar experiencia?');">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger" aria-label="Eliminar experiencia"><i class="fas fa-trash"></i></button>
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
