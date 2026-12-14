
        
        <div class="col-md-6">
            <label for="descripcion">Descripcion</label>
            <input class="form-control @error('descripcion') is-invalid @enderror" placeholder="Descripcion" name="descripcion" type="text" value="{{ old('descripcion',@$helpSpecific->descripcion) }}" id="descripcion">
            @error('descripcion')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    <div class="col-md-6">
        <label for="help_id">Help</label>
        
        <select class="form-select form-control @error('help_id') is-invalid @enderror" name="help_id" id="help_id">
            <option value="">Select Help</option>
            @foreach($helps as $relatedItem)
                <option value="{{ $relatedItem->id }}" {{ old('help_id', @$helpSpecific->help_id) == $relatedItem->id ? 'selected' : '' }}>
                    {{ $relatedItem->descripcion }}
                </option>
            @endforeach
        </select>
        
    </div>
        <div class="col-md-6">
            <label for="status">Status</label>
            
            <select class="form-control" name="status" id="status">
                <option value="">Seleccione...</option>
                <option value="ACTIVO">Activo</option>
                <option value="INACTIVO">Inactivo</option>
            </select>
            @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        
