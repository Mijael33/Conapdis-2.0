@extends('layout.default')

@section('content')
<div class="container" role="main" aria-labelledby="ref-title">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 id="ref-title" class="mb-0">Referencias</h1>
    <a href="{{ route('admin.pcd_cv.references.create') }}" class="btn btn-primary" aria-label="Agregar referencia">
      <i class="fas fa-plus" aria-hidden="true"></i> Nueva referencia
    </a>
  </div>

  @if(session('success'))
    <div class="alert alert-success" role="status" aria-live="polite">{{ session('success') }}</div>
  @endif

  <div class="table-responsive" role="region" aria-label="Tabla de referencias">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Parentesco</th>
          <th>Teléfono</th>
          <th>Correo</th>
          <th class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $it)
          <tr>
            <td>{{ $it->name }}</td>
            <td>{{ $it->relationship }}</td>
            <td>{{ $it->phone }}</td>
            <td>{{ $it->email }}</td>
            <td class="text-end">
              <a class="btn btn-sm btn-light border" href="{{ route('admin.pcd_cv.references.edit', $it->id) }}" aria-label="Editar referencia"><i class="fas fa-pen"></i></a>
              <form action="{{ route('admin.pcd_cv.references.destroy', $it->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar referencia?');">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger" aria-label="Eliminar referencia"><i class="fas fa-trash"></i></button>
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
