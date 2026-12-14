<form id="formCRUDTableSetting" method="POST"> 
  @csrf
<div class="row">
        

<div class="col-md-12">
    <div class="form-group row">
        <label for="example-search-input" class="col-2 col-form-label text-lg-right">Nombre Tabla</label>
        <div class="col-10">
            <input class="form-control @error('nombre_tabla') is-invalid @enderror" placeholder="Nombre Tabla" name="nombre_tabla" id="nombre_tabla" type="text" value="{{ old('nombre_tabla',@$tableSetting->nombre_tabla) }}" id="nombre_tabla" required>
        </div>
    </div>
</div>


<div class="col-md-12">
    <div class="form-group row">
        <label for="example-search-input" class="col-2 col-form-label text-lg-right">Es Principal</label>
        <div class="col-10">
            <input class="form-control @error('es_principal') is-invalid @enderror" placeholder="Es Principal" name="es_principal" id="es_principal" type="text" value="{{ old('es_principal',@$tableSetting->es_principal) }}" id="es_principal" required>
        </div>
    </div>
</div>


<div class="col-md-12">
    <div class="form-group row">
        <label for="example-search-input" class="col-2 col-form-label text-lg-right">Descripcion</label>
        <div class="col-10">
            <input class="form-control @error('descripcion') is-invalid @enderror" placeholder="Descripcion" name="descripcion" id="descripcion" type="text" value="{{ old('descripcion',@$tableSetting->descripcion) }}" id="descripcion" required>
        </div>
    </div>
</div>


</div>
<div class="card-footer">
		<div class="row">
			<div class="col-lg-12 d-flex justify-content-end">
				<button  id="btn-TableSetting" type="button" class="btn btn-warning mr-2">Guardar</button>
				<button type="reset" class="btn btn-secondary">Cancelar</button>
			</div>
		</div>
	</div>
</form>
        
