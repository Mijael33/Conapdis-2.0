
        
    <div class="col-md-6">
        <label for="ong_id">Ong</label>
        
        <select class="form-select @error('ong_id') is-invalid @enderror" name="ong_id" id="ong_id">
            <option value="">Select Ong</option>
            @foreach($ongs as $relatedItem)
                <option value="{{ $relatedItem->id }}" {{ old('ong_id', @$documentationOng->ong_id) == $relatedItem->id ? 'selected' : '' }}>
                    {{ $relatedItem->name }}
                </option>
            @endforeach
        </select>
        @error('ong_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
        <div class="col-md-6">
            <label for="rif">Rif</label>
            <input class="form-control @error('rif') is-invalid @enderror" placeholder="Rif" name="rif" type="text" value="{{ old('rif',@$documentationOng->rif) }}" id="rif">
            @error('rif')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="acta">Acta</label>
            <input class="form-control @error('acta') is-invalid @enderror" placeholder="Acta" name="acta" type="text" value="{{ old('acta',@$documentationOng->acta) }}" id="acta">
            @error('acta')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        
