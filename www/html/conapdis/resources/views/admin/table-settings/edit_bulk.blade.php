@extends('layout.default')

@section('content')
<div class="container" style="max-width: 1100px;">
    <div class="card card-flush shadow-sm border border-primary mb-10">
        <div class="card-header bg-primary text-white text-center py-4">
            <h3 class="mb-0 fw-bold">
                <i class="fas fa-edit me-2"></i>
                Editar Tablas
            </h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.table-settings.bulk-update') }}">
                @csrf
                <div class="mb-4">
                    <label for="filtro_tipo" class="form-label fw-bold">Filtrar por tipo de tabla:</label>
                    <select id="filtro_tipo" class="form-select w-auto d-inline-block form-control" onchange="location.href='?tipo='+this.value;">
                        <option value="todas" {{ $filter=='todas' ? 'selected' : '' }}>Todas</option>
                        <option value="principal" {{ $filter=='principal' ? 'selected' : '' }}>Tablas principales</option>
                        <option value="secundaria" {{ $filter=='secundaria' ? 'selected' : '' }}>Tablas secundarias</option>
                    </select>
                </div>
                <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Tabla</th>
                            <th>¿Es Principal?</th>
                            <th>Descripción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tableSettings as $setting)
                        <tr>
                            <td>{{ $setting->nombre_tabla }}</td>
                            <td>
                                <span class="switch switch-outline switch-icon switch-info">
                                    <label for="principal_{{ $setting->id }}">
                                        <input type="checkbox" name="settings[{{ $setting->id }}][es_principal]" value="1" id="principal_{{ $setting->id }}" {{ $setting->es_principal ? 'checked' : '' }} />
                                        <span></span>
                                    </label>
                                </span>
                            </td>
                            <td>
                                <input type="text" name="settings[{{ $setting->id }}][descripcion]" class="form-control" value="{{ $setting->descripcion }}" placeholder="Descripción opcional">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
                <button class="btn btn-primary">Guardar Cambios</button>
                <a href="{{ route('admin.table-settings.index') }}" class="btn btn-secondary">Volver</a>
            </form>
        </div>
    </div>
</div>
@endsection
