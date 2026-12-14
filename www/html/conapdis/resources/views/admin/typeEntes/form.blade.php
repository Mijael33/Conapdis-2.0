
        
        <div class="col-md-6">
            <label for="name">Name</label>
            <input class="form-control @error('name') is-invalid @enderror" placeholder="Name" name="name" type="text" value="{{ old('name',@$typeEnte->name) }}" id="name">
            @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="status">Status</label>
            <input class="form-control @error('status') is-invalid @enderror" placeholder="Status" name="status" type="text" value="{{ old('status',@$typeEnte->status) }}" id="status">
            @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        
