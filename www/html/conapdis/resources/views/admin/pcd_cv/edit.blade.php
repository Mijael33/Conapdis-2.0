@extends('layout.default')

@section('content')
<div class="container" role="main" aria-labelledby="edit-title">
  <h1 id="edit-title" class="mb-4">Editar CV</h1>

  @if ($errors->any())
    <div class="alert alert-danger" role="alert">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('admin.pcd_cv.update') }}" enctype="multipart/form-data" aria-describedby="edit-help">
    @csrf
    @method('PUT')

    <p id="edit-help" class="text-muted">Los campos marcados con * son obligatorios.</p>

    <div id="about-section" class="card mb-4">
      <div class="card-header"><strong>Perfil</strong></div>
      <div class="card-body">
        <div class="mb-3">
          <label for="headline" class="form-label">Titular profesional *</label>
          <input type="text" id="headline" name="headline" class="form-control" value="{{ old('headline', optional($cv)->headline) }}" required>
        </div>
        <div class="mb-3">
          <label for="about" class="form-label">Resumen / Perfil</label>
          <textarea id="about" name="about" class="form-control" rows="4">{{ old('about', optional($cv)->about) }}</textarea>
        </div>
        <div class="mb-3">
          <label for="photo" class="form-label">Foto de perfil (opcional)</label>
          <input type="file" id="photo" name="photo" class="form-control" accept="image/*">
        </div>
        <div class="mb-3">
          <label for="attached_pdf" class="form-label">CV en PDF (opcional)</label>
          <input type="file" id="attached_pdf" name="attached_pdf" class="form-control" accept="application/pdf">
        </div>
      </div>
    </div>

    <div id="skills" class="card mb-4">
      <div class="card-header"><strong>Habilidades</strong></div>
      <div class="card-body">
        <p class="text-muted">Ingresa habilidades separadas por coma. Ej: Excel, Atención al cliente, Ventas</p>
        <input type="text" name="skills_input" class="form-control" value="{{ old('skills_input', optional($cv)->skills?->pluck('name')->implode(', ')) }}" placeholder="Habilidad 1, Habilidad 2">
      </div>
    </div>

    <div id="academic" class="card mb-4">
      <div class="card-header"><strong>Formación académica</strong></div>
      <div class="card-body">
        <p class="text-muted">Añade registros desde aquí si tu controlador soporta entradas dinámicas; de lo contrario, usaremos un formato rápido.</p>
        <textarea name="academic_json" class="form-control" rows="5" placeholder='[{"level":"Universitaria","institution":"","degree_title":"","start_date":"2020-01-01","end_date":"2024-01-01","in_progress":false}]'>{{ old('academic_json') }}</textarea>
      </div>
    </div>

    <div id="work" class="card mb-4">
      <div class="card-header"><strong>Experiencia</strong></div>
      <div class="card-body">
        <textarea name="work_json" class="form-control" rows="5" placeholder='[{"company":"","position":"","description":"","start_date":"2021-01-01","end_date":"2022-01-01","current":false}]'>{{ old('work_json') }}</textarea>
      </div>
    </div>

    <div id="courses" class="card mb-4">
      <div class="card-header"><strong>Cursos</strong></div>
      <div class="card-body">
        <textarea name="courses_json" class="form-control" rows="5" placeholder='[{"name":"","institution":"","year":2024,"hours":8,"has_certificate":true}]'>{{ old('courses_json') }}</textarea>
      </div>
    </div>

    <div id="references" class="card mb-4">
      <div class="card-header"><strong>Referencias</strong></div>
      <div class="card-body">
        <textarea name="references_json" class="form-control" rows="5" placeholder='[{"name":"","relationship":"","phone":"","email":""}]'>{{ old('references_json') }}</textarea>
      </div>
    </div>

    <div class="d-flex gap-2">
      <a href="{{ route('admin.pcd_cv.index') }}" class="btn btn-light border">Cancelar</a>
      <button type="submit" class="btn btn-primary">Guardar cambios</button>
    </div>
  </form>
</div>
@endsection
