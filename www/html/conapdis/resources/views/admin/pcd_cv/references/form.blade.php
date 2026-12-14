@extends('layout.default')

@section('content')
<div class="container" role="main" aria-labelledby="ref-form-title">
  <h1 id="ref-form-title" class="mb-4">{{ $model->id ? 'Editar' : 'Nueva' }} referencia</h1>

  <form method="POST" action="{{ $model->id ? route('admin.pcd_cv.references.update', $model->id) : route('admin.pcd_cv.references.store') }}">
    @csrf
    @if($model->id) @method('PUT') @endif

    <div class="row g-3">
      <div class="col-12 col-md-6">
        <label for="name" class="form-label">Nombre *</label>
        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $model->name) }}" required>
      </div>
      <div class="col-12 col-md-6">
        <label for="relationship" class="form-label">Parentesco</label>
        <input type="text" id="relationship" name="relationship" class="form-control" value="{{ old('relationship', $model->relationship) }}">
      </div>
      <div class="col-12 col-md-6">
        <label for="phone" class="form-label">Teléfono</label>
        <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $model->phone) }}">
      </div>
      <div class="col-12 col-md-6">
        <label for="email" class="form-label">Correo</label>
        <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $model->email) }}">
      </div>
    </div>

    <div class="mt-4 d-flex gap-2">
      <a href="{{ route('admin.pcd_cv.references.index') }}" class="btn btn-light border">Cancelar</a>
      <button type="submit" class="btn btn-primary">Guardar</button>
    </div>
  </form>
</div>
@endsection
