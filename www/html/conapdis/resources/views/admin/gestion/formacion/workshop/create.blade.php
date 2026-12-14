@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.create') }} Talleres
        <a href="javascript:history.back()" class="btn btn-primary btn-sm"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" id="formCRUDacta" action="{{ route("admin.gestion.formacion.workshop.store") }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="coordination_module_id">Módulo de Coordinación</label>
                    <select class="form-control coordination_module_id" name="coordination_module_id" id="coordination_module_id" required>
                        <option value="">Seleccionar Módulo de Coordinación</option>
                        @foreach($coordination_modules as $relatedItem)
                            <option value="{{ $relatedItem->id }}" {{ old('coordination_module_id', @$coordinationWorkshop->coordination_module_id) == $relatedItem->id ? 'selected' : '' }}>
                                {{ $relatedItem->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('coordination_module_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
            </div>
            <div class="form-group">
                <label for="name">Nombre del Taller</label>
                <select class="form-control @error('coordination_workshop_id') is-invalid @enderror" name="coordination_workshop_id" id="coordination_workshop_id" required>

                </select>
            </div>
            <div class="form-group">
                <label for="date">Fondo del Certificado Anverso</label>
                <input class="form-control" type="file" name="format" id="format">
            </div>
            <div class="form-group">
                <label for="date">Fondo del Certificado Reverso</label>
                <input class="form-control" type="file" name="format_reverse" id="format_reverse">
            </div>
            <div class="form-group">
                <label for="date">Status</label>
                <select class="form-control  {{ $errors->has('status') ? 'is-invalid' : '' }}" name="status" id="status">
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
                </select>
            </div>
            <div class="form-group">
                <label for="date">Unidades (MMV-BCV) por Participante</label>
                <input type="number" class="form-control" name="amount_by_participant" id="amount_by_participant" placeholder="Unidades (MMV-BCV) por Participante" min="0" readonly>
            </div>
            <div class="form-group">
                <label for="date">Requiere Firma del Facilitador</label>
                <select class="form-control  {{ $errors->has('facilitator_signature') ? 'is-invalid' : '' }}" name="facilitator_signature" id="facilitator_signature">
                    <option value="1">Si</option>
                    <option value="0">No</option>
                </select>
            </div>
            <div class="form-group">
                <button class="btn btn-success" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
@section('scripts')
<script>
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
</script>
<script src="{{ asset('js/modules/gestion/workshop.js') }}"></script>
@endsection