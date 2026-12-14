@extends('layout.default')

@section('content')

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Reportes Dinámicos</h4>
            <a href="{{ route('admin.reportes.create') }}" class="btn btn-success"><i class="bi bi-plus-circle"></i> Nuevo Reporte</a>
        </div>
        @if($reportes->count())
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Módulo/Gerencia</th>
                        <th>Tabla principal</th>
                        <th>Campos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportes as $reporte)
                    <tr>
                        <td>{{ $reporte->name }}</td>
                        <td>{{ $reporte->modulo->name ?? '-' }} @if($reporte->modulo && $reporte->modulo->gerencia) ({{ $reporte->modulo->gerencia }}) @endif</td>
                        <td>{{ $reporte->main_table }}</td>
                        <td>
                            @php
                                $cols = is_array($reporte->selected_columns) ? $reporte->selected_columns : json_decode($reporte->selected_columns, true);
                            @endphp
                            @if($cols)
                                <ul class="mb-0 ps-3">
                                @foreach($cols as $col)
                                    @if(is_array($col) && array_key_exists('column', $col))
                                        <li>{{ $col['column'] }} @if(!empty($col['alias'])) <span class="text-muted">as</span> <strong>{{ $col['alias'] }}</strong>@endif</li>
                                    @endif
                                @endforeach
                                </ul>
                                @if(!collect($cols)->filter(fn($col) => is_array($col) && array_key_exists('column', $col))->count())
                                    <span class="text-muted">-</span>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.reportes.edit', $reporte->id) }}" class="btn btn-sm btn-primary me-1" title="Editar"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.reportes.destroy', $reporte->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('¿Seguro que deseas eliminar este reporte?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <div class="alert alert-info">No hay reportes configurados aún.</div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<!-- Bootstrap Icons CDN (solo para los íconos de la tabla) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endsection