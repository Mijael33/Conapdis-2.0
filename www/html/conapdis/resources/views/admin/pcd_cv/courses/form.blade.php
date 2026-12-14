@extends('layout.default')

@section('content')
<div class="container" role="main" aria-labelledby="course-form-title">
  <h1 id="course-form-title" class="mb-4">{{ $model->id ? 'Editar' : 'Nuevo' }} curso</h1>

  <form method="POST" action="{{ $model->id ? route('admin.pcd_cv.courses.update', $model->id) : route('admin.pcd_cv.courses.store') }}">
    @csrf
    @if($model->id) @method('PUT') @endif

    <div class="row g-3">
      <div class="col-12 col-md-6">
        <label for="name" class="form-label">Nombre *</label>
        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $model->name) }}" required>
      </div>
      <div class="col-12 col-md-6">
        <label for="institution" class="form-label">Institución</label>
        <input type="text" id="institution" name="institution" class="form-control" value="{{ old('institution', $model->institution) }}">
      </div>
      <div class="col-12 col-md-4">
        <label for="duration" class="form-label">Duración</label>
        <input type="text" id="duration" name="duration" class="form-control" value="{{ old('duration', $model->duration) }}" placeholder="Ej: 16 horas">
      </div>
      <div class="col-12 col-md-4 d-flex align-items-end">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="1" id="has_certificate" name="has_certificate" {{ old('has_certificate', $model->has_certificate) ? 'checked' : '' }}>
          <label class="form-check-label" for="has_certificate">Con certificado</label>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <label for="certificate_url" class="form-label">URL certificado</label>
        <input type="url" id="certificate_url" name="certificate_url" class="form-control" value="{{ old('certificate_url', $model->certificate_url) }}">
      </div>
    </div>

    <div class="mt-4 d-flex gap-2">
      <a href="{{ route('admin.pcd_cv.courses.index') }}" class="btn btn-light border">Cancelar</a>
      <button type="submit" class="btn btn-primary">Guardar</button>
    </div>
  </form>
</div>
@endsection
