@extends('layout.default')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-tools"></i> Control de incidencias</span>
        <a class="btn btn-light" href="{{ route('incidencias.create') }}"><i class="fas fa-plus"></i> Crear (como usuario)</a>
    </div>

    <div class="card-body">
        <form method="GET" class="form-inline mb-3" id="incidencias-filtros">
            <label class="mr-2">Estatus</label>
            <select name="estatus" class="form-control mr-2 js-auto-filter">
                <option value="">Todos</option>
                @foreach($estatuses as $st)
                    <option value="{{ $st->slug }}" {{ request('estatus')===$st->slug ? 'selected' : '' }}>{{ $st->nombre }}</option>
                @endforeach
            </select>

            <label class="mr-2">Categoría</label>
            <select name="categoria" class="form-control mr-2 js-auto-filter">
                <option value="">Todas</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->slug }}" {{ request('categoria')===$cat->slug ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                @endforeach
            </select>

            <label class="mr-2">Prioridad</label>
            <select name="prioridad" class="form-control mr-2 js-auto-filter">
                <option value="">Todas</option>
                <option value="1" {{ (string)request('prioridad')==='1' ? 'selected' : '' }}>1 - Crítica</option>
                <option value="2" {{ (string)request('prioridad')==='2' ? 'selected' : '' }}>2 - Alta</option>
                <option value="3" {{ (string)request('prioridad')==='3' ? 'selected' : '' }}>3 - Media</option>
                <option value="4" {{ (string)request('prioridad')==='4' ? 'selected' : '' }}>4 - Baja</option>
            </select>

            <button class="btn btn-secondary" type="submit">Filtrar</button>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Prioridad</th>
                        <th>Estatus</th>
                        <th>Categoría</th>
                        <th>Sección</th>
                        <th>Usuario</th>
                        <th>Gerencia</th>
                        <th>Últ. mensaje</th>
                        <th>Creada</th>
                        <th>&nbsp;</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incidencias as $inc)
                        <tr>
                            <td>#{{ $inc->id }}</td>
                            @php
                                $prioClass = match ((int) ($inc->prioridad ?? 0)) {
                                    1 => 'danger',
                                    2 => 'warning',
                                    3 => 'primary',
                                    4 => 'info',
                                    default => 'secondary',
                                };
                            @endphp
                            <td><span class="badge badge-{{ $prioClass }}">{{ $inc->prioridad }}</span></td>
                            @php
                                $statusSlug = optional($inc->estatus)->slug;
                                $statusClass = match ($statusSlug) {
                                    'abierta' => 'secondary',
                                    'en-revision' => 'success',
                                    'en-progreso' => 'info',
                                    'resuelta' => 'primary',
                                    'cerrada' => 'dark',
                                    default => 'light',
                                };
                            @endphp
                            <td>
                                <span class="badge badge-{{ $statusClass }}">{{ optional($inc->estatus)->nombre }}</span>
                            </td>
                            <td>{{ optional($inc->categoria)->nombre }}</td>
                            <td>{{ $inc->seccion_nombre }}</td>
                            <td>{{ optional($inc->reporter)->username }}</td>
                            <td>{{ $inc->reporter_gerencia ?? '—' }}</td>
                            <td style="max-width:200px;">
                                @php $last = $inc->comentarios->first(); @endphp
                                @if($last)
                                    <div class="text-muted small mb-1">{{ optional($last->user)->username }} · {{ $last->created_at?->format('d/m H:i') }}</div>
                                    <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $last->mensaje }}</div>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $inc->created_at?->format('d/m/Y H:i') }}</td>
                            <td>
                                <a class="btn btn-xs btn-primary" href="{{ route('admin.incidencias.show', array_merge(['incidencia' => $inc->id], request()->query())) }}">Ver / Gestionar</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="text-center">Sin incidencias</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $incidencias->links() }}
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('incidencias-filtros');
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
