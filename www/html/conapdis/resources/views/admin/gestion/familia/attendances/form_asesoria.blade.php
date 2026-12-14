<div class="form-row">
    <div class="col-md-3">
        <div class="form-group">
            <label for="">Nombres</label>
            <input type="text" name="first_name" placeholder="Nombres" class="form-control" value="{{ $obj->first_name }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="">Apellidos</label>
            <input type="text" name="last_name" placeholder="Apellidos" class="form-control" value="{{ $obj->last_name }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group fv-plugins-icon-container">
            <label class="col-12">Fecha de Nacimiento<span class="require">*</span></label>
            <input type="date" name="birthdate" class="form-control" value="{{ $obj->birthdate }}" id="" required>
        </div>
    </div>
    <div class="col-md-3">
        <label for="">Edad</label>
        <input type="text" name="age" placeholder="Edad" class="form-control" value="{{ $obj->age }}" readonly>
    </div>
    <div class="col-md-3">
        <label for="">Cédula</label>
        <input type="number" name="identification_card" placeholder="Cédula" class="form-control" value="{{ $obj->identification_card }}" min="0">
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="">¿ Tiene discapacidad ? </label>
            <select name="has_disability" id="has_disability" class="form-control"><!-- debe tener un id que genere un evento que habilite el formulario de tipo y grado -->
                <option value="">Seleccione...</option>
                <option value="si">Si</option>
                <option value="no">No</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="">Tipo y Grado</label>
            <input type="text" name="type_and_grade" placeholder="Nombres" class="form-control" value="{{ $obj->type_and_grade }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="">Sexo</label>
            <select name="gender" id="gender" class="form-control">
                <option value="">Seleccione...</option>
                <option value="F">Femenino</option>
                <option value="M">Masculino</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="">Parentesco</label>
            <select name="relationship" id="relationship" class="form-control">
                <option value="">Seleccione...</option>
                <option value="padre">Padre</option>
                <option value="madre">Madre</option>
                <option value="hermano">Hermano</option>
                <option value="abuelo">Abuela(o)</option>
                <option value="otro">Otro</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="">Estado</label>
            <select name="state_id" id="state_id" class="form-control">

            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="">Municipio</label>
            <select name="municipality_id" id="municipality_id" class="form-control">

            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="">Parroquia</label>
            <select name="parishe_id" id="parishe_id" class="form-control">

            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="">Ubicación Geográfica</label>
            <select name="geographic_location" id="geographic_location" class="form-control">
                <option value="">Seleccione...</option>
                <option value="rural">Rural</option>
                <option value="urbana">Urbana</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group fv-plugins-icon-container">
            <label class="col-12">Fecha de Solicitud<span class="require">*</span></label>
            <input type="date" name="request_date" class="form-control" value="{{ $obj->request_date }}" id="" required>
        </div>
    </div>
    <div class="col-md-3">
        <label for="">Teléfono</label>
        <input type="number" name="phone" placeholder="Teléfono" class="form-control" value="{{ $obj->phone }}" min="0">
    </div>
    <div class="col-md-3">
        <label for="">Correo Electrónico</label>
        <input type="email" name="email" placeholder="Correo" class="form-control" value="{{ $obj->email }}">
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="">Referido Por:</label>
            <input type="text" name="referred_by" placeholder="Referido Por:" class="form-control" value="{{ $obj->referred_by }}">
        </div>
    </div>
</div>