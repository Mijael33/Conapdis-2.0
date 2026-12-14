
        
    <div class="col-md-6">
        <label for="estado_id">Estado</label>
        
        <select class="form-select @error('estado_id') is-invalid @enderror" name="estado_id" id="estado_id">
            <option value="">Select Estado</option>
            @foreach($estados as $relatedItem)
                <option value="{{ $relatedItem->id }}" {{ old('estado_id', @$sectore->estado_id) == $relatedItem->id ? 'selected' : '' }}>
                    {{ $relatedItem->name }}
                </option>
            @endforeach
        </select>
        @error('estado_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="municipio_id">Municipio</label>
        
        <select class="form-select @error('municipio_id') is-invalid @enderror" name="municipio_id" id="municipio_id">
            <option value="">Select Municipio</option>
            @foreach($municipios as $relatedItem)
                <option value="{{ $relatedItem->id }}" {{ old('municipio_id', @$sectore->municipio_id) == $relatedItem->id ? 'selected' : '' }}>
                    {{ $relatedItem->name }}
                </option>
            @endforeach
        </select>
        @error('municipio_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="parroquia_id">Parroquia</label>
        
        <select class="form-select @error('parroquia_id') is-invalid @enderror" name="parroquia_id" id="parroquia_id">
            <option value="">Select Parroquia</option>
            @foreach($parroquias as $relatedItem)
                <option value="{{ $relatedItem->id }}" {{ old('parroquia_id', @$sectore->parroquia_id) == $relatedItem->id ? 'selected' : '' }}>
                    {{ $relatedItem->name }}
                </option>
            @endforeach
        </select>
        @error('parroquia_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
        <div class="col-md-6">
            <label for="nombre">Nombre</label>
            <input class="form-control @error('nombre') is-invalid @enderror" placeholder="Nombre" name="nombre" type="text" value="{{ old('nombre',@$sectore->nombre) }}" id="nombre">
            @error('nombre')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="created_by">Created By</label>
            <input class="form-control @error('created_by') is-invalid @enderror" placeholder="Created By" name="created_by" type="text" value="{{ old('created_by',@$sectore->created_by) }}" id="created_by">
            @error('created_by')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="updated_by">Updated By</label>
            <input class="form-control @error('updated_by') is-invalid @enderror" placeholder="Updated By" name="updated_by" type="text" value="{{ old('updated_by',@$sectore->updated_by) }}" id="updated_by">
            @error('updated_by')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        
