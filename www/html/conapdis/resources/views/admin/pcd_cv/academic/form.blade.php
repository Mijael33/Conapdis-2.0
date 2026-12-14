@extends('layout.default')

@section('content')
<div class="container" role="main" aria-labelledby="acad-form-title">
  <h1 id="acad-form-title" class="mb-4">{{ $model->id ? 'Editar' : 'Nueva' }} formación</h1>

  <form method="POST" action="{{ $model->id ? route('admin.pcd_cv.academic.update', $model->id) : route('admin.pcd_cv.academic.store') }}">
    @csrf
    @if($model->id) @method('PUT') @endif

    <div class="row g-3">
      <div class="col-12 col-md-6">
        <label for="level" class="form-label">Nivel *</label>
        <input type="text" id="level" name="level" class="form-control" value="{{ old('level', $model->level) }}" required>
      </div>
      <div class="col-12 col-md-6">
        <label for="institution" class="form-label">Institución *</label>
        <input type="text" id="institution" name="institution" class="form-control" value="{{ old('institution', $model->institution) }}" required>
      </div>
      <div class="col-12">
        <label for="degree_title" class="form-label">Título</label>
        <input type="text" id="degree_title" name="degree_title" class="form-control" value="{{ old('degree_title', $model->degree_title) }}">
      </div>
      <div class="col-12 col-md-6">
        <label for="start_date" class="form-label">Inicio *</label>
        <input type="date" id="start_date" name="start_date" class="form-control" value="{{ old('start_date', optional($model->start_date)->format('Y-m-d')) }}" required>
      </div>
      <div class="col-12 col-md-6">
        <label for="end_date" class="form-label">Fin</label>
        <input type="date" id="end_date" name="end_date" class="form-control" value="{{ old('end_date', optional($model->end_date)->format('Y-m-d')) }}">
      </div>
      <div class="col-12">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="1" id="in_progress" name="in_progress" {{ old('in_progress', $model->in_progress) ? 'checked' : '' }}>
          <label class="form-check-label" for="in_progress">En curso</label>
        </div>
      </div>
    </div>

    <div class="mt-4 d-flex gap-2">
      <a href="{{ route('admin.pcd_cv.academic.index') }}" class="btn btn-light border">Cancelar</a>
      <button type="submit" class="btn btn-primary">Guardar</button>
    </div>
  </form>
</div>
@endsection
