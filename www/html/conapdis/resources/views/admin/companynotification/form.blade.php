
        
        <div class="col-md-6">
            <label for="user_id_fiscal">User  Fiscal</label>
            <input class="form-control @error('user_id_fiscal') is-invalid @enderror" placeholder="User  Fiscal" name="user_id_fiscal" type="text" value="{{ old('user_id_fiscal',@$companyNotification->user_id_fiscal) }}" id="user_id_fiscal">
            @error('user_id_fiscal')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    <div class="col-md-6">
        <label for="empresa_id">Empresa</label>
        
        <select class="form-select @error('empresa_id') is-invalid @enderror" name="empresa_id" id="empresa_id">
            <option value="">Select Empresa</option>
            @foreach($empresas as $relatedItem)
                <option value="{{ $relatedItem->id }}" {{ old('empresa_id', @$companyNotification->empresa_id) == $relatedItem->id ? 'selected' : '' }}>
                    {{ $relatedItem->name }}
                </option>
            @endforeach
        </select>
        @error('empresa_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

        
