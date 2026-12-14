
        
    <div class="col-md-6">
        <label for="busine_id">Busine</label>
        
        <select class="form-select @error('busine_id') is-invalid @enderror" name="busine_id" id="busine_id">
            <option value="">Select Busine</option>
            @foreach($busines as $relatedItem)
                <option value="{{ $relatedItem->id }}" {{ old('busine_id', @$consultancyCase->busine_id) == $relatedItem->id ? 'selected' : '' }}>
                    {{ $relatedItem->name }}
                </option>
            @endforeach
        </select>
        @error('busine_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="guide_inspection_id">Guide_inspection</label>
        
        <select class="form-select @error('guide_inspection_id') is-invalid @enderror" name="guide_inspection_id" id="guide_inspection_id">
            <option value="">Select Guide_inspection</option>
            @foreach($guide_inspections as $relatedItem)
                <option value="{{ $relatedItem->id }}" {{ old('guide_inspection_id', @$consultancyCase->guide_inspection_id) == $relatedItem->id ? 'selected' : '' }}>
                    {{ $relatedItem->name }}
                </option>
            @endforeach
        </select>
        @error('guide_inspection_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="user_id">User</label>
        
        <select class="form-select @error('user_id') is-invalid @enderror" name="user_id" id="user_id">
            <option value="">Select User</option>
            @foreach($users as $relatedItem)
                <option value="{{ $relatedItem->id }}" {{ old('user_id', @$consultancyCase->user_id) == $relatedItem->id ? 'selected' : '' }}>
                    {{ $relatedItem->name }}
                </option>
            @endforeach
        </select>
        @error('user_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
        <div class="col-md-6">
            <label for="status">Status</label>
            <input class="form-control @error('status') is-invalid @enderror" placeholder="Status" name="status" type="text" value="{{ old('status',@$consultancyCase->status) }}" id="status">
            @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="observations">Observations</label>
            <input class="form-control @error('observations') is-invalid @enderror" placeholder="Observations" name="observations" type="text" value="{{ old('observations',@$consultancyCase->observations) }}" id="observations">
            @error('observations')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        
