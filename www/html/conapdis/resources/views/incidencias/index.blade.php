@extends('layout.default')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-life-ring"></i> Mis incidencias</span>
        <a class="btn btn-primary" href="{{ route('incidencias.create', request()->only(['seccion','url'])) }}">
            <i class="fas fa-plus"></i> Reportar incidencia
        </a>
    </div>

    <div class="card-body">
        <form method="GET" class="form-inline mb-3" id="mis-incidencias-filtros">
            <label class="mr-2">Estatus</label>
            <select name="estatus" class="form-control mr-2 js-auto-filter">
                <option value="">Todos</option>
                @foreach($estatuses as $st)
                    <option value="{{ $st->slug }}" {{ request('estatus')===$st->slug ? 'selected' : '' }}>{{ $st->nombre }}</option>
                @endforeach
            </select>
            <button class="btn btn-secondary" type="submit">Filtrar</button>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Prioridad</th>
                        <th>Categoría</th>
                        <th>Estatus</th>
                        <th>Sección</th>
                        <th>Creada</th>
                        <th>&nbsp;</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incidencias as $inc)
                        <tr>
                            <td>#{{ $inc->id }}</td>
                            <td>
                                <span class="badge badge-{{ $inc->prioridad == 1 ? 'danger' : 'info' }}">{{ $inc->prioridad }}</span>
                            </td>
                            <td>{{ optional($inc->categoria)->nombre }}</td>
                            @php
                                $statusSlug = optional($inc->estatus)->slug;
                                $statusClass = $statusSlug === 'en-revision' ? 'success' : 'secondary';
                            @endphp
                            <td>
                                <span class="badge badge-{{ $statusClass }}">{{ optional($inc->estatus)->nombre }}</span>
                            </td>
                            <td>{{ $inc->seccion_nombre }}</td>
                            <td>{{ $inc->created_at?->format('d/m/Y H:i') }}</td>
                            <td>
                                <a class="btn btn-xs btn-primary" href="{{ route('incidencias.show', array_merge(['incidencia' => $inc->id], request()->query())) }}">
                                    Ver
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">Sin incidencias</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $incidencias->links() }}
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('mis-incidencias-filtros');
        if (!form) {
            return;
        }
        var selects = form.querySelectorAll('.js-auto-filter');
        selects.forEach(function (select) {
            select.addEventListener('change', function () {
                form.submit();
            });
        });
    });
</script>
@endsection
