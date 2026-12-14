<form id="formCRUDCoordinationModule" method="POST"> 
  @csrf
<div class="row">

    <div class="col-md-4">
        <label>Nombre</label>
        <input class="form-control @error('name') is-invalid @enderror" placeholder="Name" name="name" id="name" type="text" value="{{ old('name',@$coordinationModule->name) }}" id="name" required>
    </div>


    <div class="col-md-4">
        <label>Slug</label>
        <input class="form-control @error('slug') is-invalid @enderror" placeholder="Slug" name="slug" id="slug" type="text" value="{{ old('slug',@$coordinationModule->slug) }}" id="slug" required>
    </div>
    <div class="col-md-4">
        <label>Módulo</label>
        <select class="form-control @error('module_id') is-invalid @enderror" name="module_id" id="module_id" required>
            <option value="">Seleccionar Módulo</option>
            @foreach($modules as $relatedItem)
                <option value="{{ $relatedItem->id }}" {{ old('module_id', @$coordinationModule->module_id) == $relatedItem->id ? 'selected' : '' }}>
                    {{ $relatedItem->name }}
                </option>
            @endforeach
        </select>
    </div>
  
</div>
</form>
        
