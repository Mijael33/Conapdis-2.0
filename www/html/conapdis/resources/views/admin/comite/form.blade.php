
        
        <div class="col-md-6">
            <label for="nombre">Nombre</label>
            <input class="form-control @error('nombre') is-invalid @enderror" placeholder="Nombre" name="nombre" type="text" value="{{ old('nombre',@$comite->nombre) }}" id="nombre">
            @error('nombre')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="nombre_consejo_comunal">Nombre Consejo Comunal</label>
            <input class="form-control @error('nombre_consejo_comunal') is-invalid @enderror" placeholder="Nombre Consejo Comunal" name="nombre_consejo_comunal" type="text" value="{{ old('nombre_consejo_comunal',@$comite->nombre_consejo_comunal) }}" id="nombre_consejo_comunal">
            @error('nombre_consejo_comunal')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="fecha_constitucion">Fecha Constitucion</label>
            <input class="form-control @error('fecha_constitucion') is-invalid @enderror" placeholder="Fecha Constitucion" name="fecha_constitucion" type="text" value="{{ old('fecha_constitucion',@$comite->fecha_constitucion) }}" id="fecha_constitucion">
            @error('fecha_constitucion')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="estado">Estado</label>
            <input class="form-control @error('estado') is-invalid @enderror" placeholder="Estado" name="estado" type="text" value="{{ old('estado',@$comite->estado) }}" id="estado">
            @error('estado')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="municipio">Municipio</label>
            <input class="form-control @error('municipio') is-invalid @enderror" placeholder="Municipio" name="municipio" type="text" value="{{ old('municipio',@$comite->municipio) }}" id="municipio">
            @error('municipio')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="parroquia">Parroquia</label>
            <input class="form-control @error('parroquia') is-invalid @enderror" placeholder="Parroquia" name="parroquia" type="text" value="{{ old('parroquia',@$comite->parroquia) }}" id="parroquia">
            @error('parroquia')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="sector">Sector</label>
            <input class="form-control @error('sector') is-invalid @enderror" placeholder="Sector" name="sector" type="text" value="{{ old('sector',@$comite->sector) }}" id="sector">
            @error('sector')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="correlativo">Correlativo</label>
            <input class="form-control @error('correlativo') is-invalid @enderror" placeholder="Correlativo" name="correlativo" type="text" value="{{ old('correlativo',@$comite->correlativo) }}" id="correlativo">
            @error('correlativo')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="fecha_registro">Fecha Registro</label>
            <input class="form-control @error('fecha_registro') is-invalid @enderror" placeholder="Fecha Registro" name="fecha_registro" type="text" value="{{ old('fecha_registro',@$comite->fecha_registro) }}" id="fecha_registro">
            @error('fecha_registro')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="fecha_revisado">Fecha Revisado</label>
            <input class="form-control @error('fecha_revisado') is-invalid @enderror" placeholder="Fecha Revisado" name="fecha_revisado" type="text" value="{{ old('fecha_revisado',@$comite->fecha_revisado) }}" id="fecha_revisado">
            @error('fecha_revisado')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="created_by">Created By</label>
            <input class="form-control @error('created_by') is-invalid @enderror" placeholder="Created By" name="created_by" type="text" value="{{ old('created_by',@$comite->created_by) }}" id="created_by">
            @error('created_by')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="updated_by">Updated By</label>
            <input class="form-control @error('updated_by') is-invalid @enderror" placeholder="Updated By" name="updated_by" type="text" value="{{ old('updated_by',@$comite->updated_by) }}" id="updated_by">
            @error('updated_by')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        
