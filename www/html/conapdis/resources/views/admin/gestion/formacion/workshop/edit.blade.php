@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.edit') }} Taller
        <a href="javascript:history.back()" class="btn btn-primary btn-sm"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.gestion.formacion.workshop.update", [$obj->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="coordination_module_id">Módulo de Coordinación</label>
                    <select class="form-control coordination_module_id" name="coordination_module_id" id="coordination_module_id" required>
                        <option value="">Seleccionar Módulo de Coordinación</option>
                        @foreach($coordination_modules as $relatedItem)
                            <option value="{{ $relatedItem->id }}" {{ old('coordination_module_id', $obj->coordination_module_id) == $relatedItem->id ? 'selected' : '' }}>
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
                    <option value="">Seleccionar Taller</option>
                    @if(isset($coordination_workshops) && count($coordination_workshops) > 0)
                        @foreach($coordination_workshops as $workshop)
                            <option value="{{ $workshop->id }}" {{ old('coordination_workshop_id', $obj->coordination_workshop_id) == $workshop->id ? 'selected' : '' }}>
                                {{ $workshop->description }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="form-group">
                <label for="date">Fondo del Certificado Anverso</label>
                <input class="form-control" type="file" name="format" id="format">
                <img src="{{ asset('storage/images/fondos/'.optional($obj)->format) }}" alt="Formato de Certificado" style="max-width: 300px; max-height: 300px;">
                @error('myFile')
                <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="date">Fondo del Certificado Reverso</label>
                <input class="form-control" type="file" name="format_reverse" id="format_reverse">
                <img src="{{ asset('storage/images/fondos/'.optional($obj)->format_reverse) }}" alt="Formato de Certificado" style="max-width: 300px; max-height: 300px;">
                @error('myFile')
                <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="date">Status</label>
                <select class="form-control  {{ $errors->has('status') ? 'is-invalid' : '' }}" name="status" id="status">
                    <option value="activo" {{($obj->status == 'activo') ? 'selected' : ''}}>Activo</option>
                    <option value="inactivo" {{($obj->status == 'inactivo') ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>
            <div class="form-group">
                <label for="date">Monto por Participante</label>
                <input type="number" class="form-control" name="amount_by_participant" id="amount_by_participant" placeholder="Monto en $" min="1" value="{{ old('amount_by_participant', $obj->amount_by_participant) }}">
            </div>
            <div class="form-group">
                <label for="date">Requiere Firma del Facilitador</label>
                <select class="form-control  {{ $errors->has('facilitator_signature') ? 'is-invalid' : '' }}" name="facilitator_signature" id="facilitator_signature">
                    <option value="1" {{($obj->facilitator_signature == 1) ? 'selected' : ''}}>Si</option>
                    <option value="0" {{($obj->facilitator_signature == 0) ? 'selected' : ''}}>No</option>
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
    document.getElementById('format').addEventListener('change', function(event) {
        var file = event.target.files[0];
        var size = file.size;
        var allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];

        if (!allowedTypes.includes(file.type)) {
            alert('Por favor, selecciona un archivo de imagen (PNG, JPEG o JPG).');
            this.value = ''; // Limpiar el campo de entrada
        } else if (size > 2097152) { // 2MB en bytes
            alert('El tamaño máximo del archivo es de 2MB.');
            this.value = '';
        }
    });
    //
</script>
<script>
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
</script>
<script src="{{ asset('js/modules/gestion/workshop.js') }}"></script>
@endsection