<form id="formCRUDTypeInterprete" method="POST"> 
  @csrf
<div class="row">
        

<div class="col-md-12">
    <div class="form-group row">
        <label for="example-search-input" class="col-2 col-form-label text-lg-right">Name</label>
        <input type="hidden" name="id" value="{{ old('id',@$typeInterprete->id) }}">
        <div class="col-10">
            <input class="form-control @error('name') is-invalid @enderror" placeholder="Name" name="name" id="name" type="text" value="{{ old('name',@$typeInterprete->name) }}" id="name" required>
        </div>
    </div>
</div>


</div>
<div class="card-footer">
		<div class="row">
			<div class="col-lg-12 d-flex justify-content-end">
				<button  id="btn-TypeInterprete" type="button" class="btn btn-warning mr-2">Guardar</button>
				<button type="reset" class="btn btn-secondary">Cancelar</button>
			</div>
		</div>
	</div>
</form>
        
