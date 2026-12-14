@extends('layout.default')
@section('content')
<div class="card">
    <div class="card-header">
        <i class="fas fa-life-ring"></i> Reportar incidencia
    </div>

    <div class="card-body">
        @if(session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <div><strong>Revisa los datos del formulario:</strong></div>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('incidencias.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="required">Sección</label>
                <input type="text" name="seccion_nombre" class="form-control" value="{{ old('seccion_nombre', $prefill['seccion_nombre'] ?? '') }}" required>
                <small class="form-text text-muted">Ej: Registro PCD, Empresas, Reportes, etc.</small>
            </div>

            <div class="form-group">
                <label>URL (opcional)</label>
                <input type="text" name="url" class="form-control" value="{{ old('url', $prefill['url'] ?? '') }}">
                <small class="form-text text-muted">Si estás reportando desde una pantalla específica, pega aquí la URL.</small>
            </div>

            <div class="form-group">
                <label class="required">Tipo / Categoría</label>
                <select name="categoria_id" class="form-control" required>
                    <option value="">Seleccione</option>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat->id }}" {{ (string)old('categoria_id')===(string)$cat->id ? 'selected' : '' }}>
                            {{ $cat->nombre }}{{ $cat->es_error ? ' (Prioridad 1)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="required">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="5" required>{{ old('descripcion') }}</textarea>
                <small class="form-text text-muted">Incluye pasos para reproducir, qué esperabas, y qué ocurrió.</small>
            </div>

            <div class="form-group">
                <label>Foto del problema (opcional)</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
            </div>

            <div class="d-flex justify-content-between">
                <a class="btn btn-light" href="{{ route('incidencias.index') }}">Volver</a>
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-paper-plane"></i> Enviar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
