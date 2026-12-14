
        
    <div class="col-md-6">
        <label for="user_id">User</label>
        
        <select class="form-select @error('user_id') is-invalid @enderror" name="user_id" id="user_id">
            <option value="">Select User</option>
            @foreach($users as $relatedItem)
                <option value="{{ $relatedItem->id }}" {{ old('user_id', @$sanctioningTicket->user_id) == $relatedItem->id ? 'selected' : '' }}>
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
                <option value="{{ $relatedItem->id }}" {{ old('busine_id', @$sanctioningTicket->busine_id) == $relatedItem->id ? 'selected' : '' }}>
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
                <option value="{{ $relatedItem->id }}" {{ old('guide_inspection_id', @$sanctioningTicket->guide_inspection_id) == $relatedItem->id ? 'selected' : '' }}>
                    {{ $relatedItem->name }}
                </option>
            @endforeach
        </select>
        @error('guide_inspection_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
        <div class="col-md-6">
            <label for="current_date">Current Date</label>
            <input class="form-control @error('current_date') is-invalid @enderror" placeholder="Current Date" name="current_date" type="text" value="{{ old('current_date',@$sanctioningTicket->current_date) }}" id="current_date">
            @error('current_date')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="ticket_type">Ticket Type</label>
            <input class="form-control @error('ticket_type') is-invalid @enderror" placeholder="Ticket Type" name="ticket_type" type="text" value="{{ old('ticket_type',@$sanctioningTicket->ticket_type) }}" id="ticket_type">
            @error('ticket_type')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="art_32">Art 32</label>
            <input class="form-control @error('art_32') is-invalid @enderror" placeholder="Art 32" name="art_32" type="text" value="{{ old('art_32',@$sanctioningTicket->art_32) }}" id="art_32">
            @error('art_32')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="art_33">Art 33</label>
            <input class="form-control @error('art_33') is-invalid @enderror" placeholder="Art 33" name="art_33" type="text" value="{{ old('art_33',@$sanctioningTicket->art_33) }}" id="art_33">
            @error('art_33')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="art_36">Art 36</label>
            <input class="form-control @error('art_36') is-invalid @enderror" placeholder="Art 36" name="art_36" type="text" value="{{ old('art_36',@$sanctioningTicket->art_36) }}" id="art_36">
            @error('art_36')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="art_56">Art 56</label>
            <input class="form-control @error('art_56') is-invalid @enderror" placeholder="Art 56" name="art_56" type="text" value="{{ old('art_56',@$sanctioningTicket->art_56) }}" id="art_56">
            @error('art_56')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="art_48">Art 48</label>
            <input class="form-control @error('art_48') is-invalid @enderror" placeholder="Art 48" name="art_48" type="text" value="{{ old('art_48',@$sanctioningTicket->art_48) }}" id="art_48">
            @error('art_48')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="art_49">Art 49</label>
            <input class="form-control @error('art_49') is-invalid @enderror" placeholder="Art 49" name="art_49" type="text" value="{{ old('art_49',@$sanctioningTicket->art_49) }}" id="art_49">
            @error('art_49')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="art_52">Art 52</label>
            <input class="form-control @error('art_52') is-invalid @enderror" placeholder="Art 52" name="art_52" type="text" value="{{ old('art_52',@$sanctioningTicket->art_52) }}" id="art_52">
            @error('art_52')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="art_54">Art 54</label>
            <input class="form-control @error('art_54') is-invalid @enderror" placeholder="Art 54" name="art_54" type="text" value="{{ old('art_54',@$sanctioningTicket->art_54) }}" id="art_54">
            @error('art_54')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="status">Status</label>
            <input class="form-control @error('status') is-invalid @enderror" placeholder="Status" name="status" type="text" value="{{ old('status',@$sanctioningTicket->status) }}" id="status">
            @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        
