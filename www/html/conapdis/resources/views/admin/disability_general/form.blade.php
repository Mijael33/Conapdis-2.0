
        
    <div class="col-md-6">
        <label for="tipo_discapacidad_id">Discapacidad General</label>
        
        <select class="form-select form-control @error('tipo_discapacidad_id') is-invalid @enderror" name="tipo_discapacidad_id" id="tipo_discapacidad_id">
            <option value="">Select Tipo_discapacidad</option>
            @if($tipo_discapacidads->count() > 0)  
                @foreach($tipo_discapacidads as $relatedItem)
                    <option value="{{ $relatedItem->id }}">
                        {{ $relatedItem->nombre }}
                    </option>
                @endforeach
            @else
                <option value="">No hay tipos de discapacidad disponibles</option>
            @endif
            
        </select>
        @error('tipo_discapacidad_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
        <div class="col-md-6">
            <label for="nombre">Nombre</label>
            <input class="form-control @error('nombre') is-invalid @enderror" placeholder="Nombre" name="nombre" type="text" value="{{ old('nombre',@$tiposDiscapacidadGeneral->nombre) }}" id="nombre">
            @error('nombre')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="created_by">Created By</label>
            <input class="form-control @error('created_by') is-invalid @enderror" placeholder="Created By" name="created_by" type="text" value="{{ old('created_by',@$tiposDiscapacidadGeneral->created_by) }}" id="created_by">
            @error('created_by')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="updated_by">Updated By</label>
            <input class="form-control @error('updated_by') is-invalid @enderror" placeholder="Updated By" name="updated_by" type="text" value="{{ old('updated_by',@$tiposDiscapacidadGeneral->updated_by) }}" id="updated_by">
            @error('updated_by')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        
