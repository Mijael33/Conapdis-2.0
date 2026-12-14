<form id="formCRUDCoordinationWorkshop" method="POST"> 
  @csrf
    <div class="row">
        <input type="text" class="form-control" name="id" value="{{ old('hidden_field', @$coordinationWorkshop->id) }}" hidden>   
        <div class="col-md-4">
            <label for="example-search-input">Descripción</label>
            <input class="form-control @error('description') is-invalid @enderror" placeholder="Descripción" name="description" id="description" type="text" value="{{ old('description',@$coordinationWorkshop->description) }}" required>
        </div>
        <div class="col-md-4">
            <label for="example-search-input">Horas</label>
            <input class="form-control @error('hours') is-invalid @enderror" placeholder="Horas" name="hours" id="hours" type="text" value="{{ old('hours',@$coordinationWorkshop->hours) }}" required>
        </div>
        <div class="col-md-4">
            <label for="coordination_module_id">Módulo de Coordinación</label>

            <select class="form-control @error('coordination_module_id') is-invalid @enderror" name="coordination_module_id" id="coordination_module_id" required>
                <option value="">Seleccionar Módulo de Coordinación</option>
                @foreach($coordination_modules as $relatedItem)
                    <option value="{{ $relatedItem->id }}" {{ old('coordination_module_id', @$coordinationWorkshop->coordination_module_id) == $relatedItem->id ? 'selected' : '' }}>
                        {{ $relatedItem->name }}
                    </option>
                @endforeach
            </select>
            @error('coordination_module_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div><br>
    <div class="card-footer">
        <div class="row">
            <div class="col-lg-12 d-flex justify-content-end">
                <button  id="btn-CoordinationWorkshop" type="button" class="btn btn-light-success font-weight-bold mr-1 mb-1">Guardar</button>
                <button type="reset" class="btn btn-secondary font-weight-bold mr-1 mb-1">Cancelar</button>
            </div>
        </div>
    </div>
</form>
        
