
        
        <div class="col-md-6">
            <label for="correlativo">Correlativo</label>
            <input class="form-control @error('correlativo') is-invalid @enderror" placeholder="Correlativo" name="correlativo" type="text" value="{{ old('correlativo',@$administrativeProvidence->correlativo) }}" id="correlativo">
            @error('correlativo')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="current_date">Current Date</label>
            <input class="form-control @error('current_date') is-invalid @enderror" placeholder="Current Date" name="current_date" type="text" value="{{ old('current_date',@$administrativeProvidence->current_date) }}" id="current_date">
            @error('current_date')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    <div class="col-md-6">
        <label for="user_id">User</label>
        
        <select class="form-select @error('user_id') is-invalid @enderror" name="user_id" id="user_id">
            <option value="">Select User</option>
            @foreach($users as $relatedItem)
                <option value="{{ $relatedItem->id }}" {{ old('user_id', @$administrativeProvidence->user_id) == $relatedItem->id ? 'selected' : '' }}>
                    {{ $relatedItem->name }}
                </option>
            @endforeach
        </select>
        @error('user_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="busine_id">Busine</label>
        
        <select class="form-select @error('busine_id') is-invalid @enderror" name="busine_id" id="busine_id">
            <option value="">Select Busine</option>
            @foreach($busines as $relatedItem)
                <option value="{{ $relatedItem->id }}" {{ old('busine_id', @$administrativeProvidence->busine_id) == $relatedItem->id ? 'selected' : '' }}>
                    {{ $relatedItem->name }}
                </option>
            @endforeach
        </select>
        @error('busine_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

        
