@extends('layout.default')

@section('content')
<div class="container" role="main" aria-labelledby="exp-form-title">
  <h1 id="exp-form-title" class="mb-4">{{ $model->id ? 'Editar' : 'Nueva' }} experiencia</h1>

  <form method="POST" action="{{ $model->id ? route('admin.pcd_cv.experiences.update', $model->id) : route('admin.pcd_cv.experiences.store') }}">
    @csrf
    @if($model->id) @method('PUT') @endif

    <div class="row g-3">
      <div class="col-12 col-md-6">
        <label for="company" class="form-label">Empresa *</label>
        <input type="text" id="company" name="company" class="form-control" value="{{ old('company', $model->company) }}" required>
      </div>
      <div class="col-12 col-md-6">
        <label for="position" class="form-label">Cargo *</label>
        <input type="text" id="position" name="position" class="form-control" value="{{ old('position', $model->position) }}" required>
      </div>
      <div class="col-12">
        <label for="description" class="form-label">Descripción</label>
        <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $model->description) }}</textarea>
      </div>
      <div class="col-12 col-md-4">
        <label for="start_date" class="form-label">Inicio *</label>
        <input type="date" id="start_date" name="start_date" class="form-control" value="{{ old('start_date', optional($model->start_date)->format('Y-m-d')) }}" required>
      </div>
      <div class="col-12 col-md-4">
        <label for="end_date" class="form-label">Fin</label>
        <input type="date" id="end_date" name="end_date" class="form-control" value="{{ old('end_date', optional($model->end_date)->format('Y-m-d')) }}">
      </div>
      <div class="col-12 col-md-4 d-flex align-items-end">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="1" id="current" name="current" {{ old('current', $model->current) ? 'checked' : '' }}>
          <label class="form-check-label" for="current">Actualmente</label>
        </div>
      </div>
    </div>

    <div class="mt-4 d-flex gap-2">
      <a href="{{ route('admin.pcd_cv.experiences.index') }}" class="btn btn-light border">Cancelar</a>
      <button type="submit" class="btn btn-primary">Guardar</button>
    </div>
  </form>
</div>
@endsection
