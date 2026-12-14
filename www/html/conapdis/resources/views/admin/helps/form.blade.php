
        
        <div class="col-md-6">
            <label for="descripcion">Descripcion</label>
            <input class="form-control @error('descripcion') is-invalid @enderror" placeholder="Descripcion" name="descripcion" type="text" value="{{ old('descripcion',@$help->descripcion) }}" id="descripcion">
            @error('descripcion')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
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

        
