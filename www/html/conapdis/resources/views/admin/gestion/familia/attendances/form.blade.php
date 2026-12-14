<form id="form-attendances" method="POST">
    @csrf
    <div class="form-row">
        <div class="col-md-3" hidden>
            <div class="form-group ">
                <label for="">Id</label>
                <input type="hidden" name="id" id="id" placeholder="Id" class="form-control" value="{{ ($obj) ? $obj->id : '' }}">
                <input type="hidden" name="tab" id="tab1" placeholder="Id" class="form-control" value="tab1">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Nombres</label>
                <input type="text" name="first_name" id="first_name" required placeholder="Nombres" class="form-control" value="{{ ($obj) ? $obj->first_name : '' }}">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Apellidos</label>
                <input type="text" name="last_name" id="last_name" required placeholder="Apellidos" class="form-control" value="{{ ($obj) ? $obj->last_name : '' }}">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label class="col-12">Fecha de Nacimiento<span class="require">*</span></label>
                <input type="date" name="birthdate" id="birthdate" class="form-control" required onchange="calcularEdad('birthdate','age_for_attention')" value="{{ ($obj) ? $obj->birthdate : '' }}">
            </div>
        </div>
        <div class="col-md-3">
            <label for="">Edad</label>
            <input type="text" name="age_for_attention" required id="age_for_attention" placeholder="Edad" class="form-control" value="{{ ($obj) ? $obj->age_for_attention : '' }}" readonly>
        </div>
        <div class="col-md-3">
            <label for="">Cédula</label>
            <input type="text" name="identity_card" required id="identity_card" placeholder="99999999" class="form-control cedula" min="0" value="{{ ($obj) ? $obj->identity_card : '' }}">
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">¿ Tiene discapacidad ? </label>
                <select name="have_a_disability" id="have_a_disability" required class="form-control" onchange="handleOfficce('have_a_disability','disability','addrequired')"><!-- debe tener un id que genere un evento que habilite el formulario de tipo y grado -->
                    <option value="">Seleccione...</option>
                    <option value="1" {{ ($obj->have_a_disability) == 1 ? 'selected' : '' }}>Si</option>
                    <option value="0" {{ ($obj->have_a_disability) == 0 ? 'selected' : '' }}>No</option>
                </select>
            </div>
        </div>
        <div class="col-md-3 disability" style="display: none;">
            <div class="form-group">
                <label for="">Tipo Discapacidad General</label>
                <select name="tipo_discapacidad_general_id" id="tipo_discapacidad_general_id" class="form-control addrequired specific" data-tab="tab_1" data-pcd="tipo_discapacidad_especifica_id_pcd" data-value="tipo_discapacidad_especifica_id" data-endpoint="get_discapacidad_especifica">
                    <option value="">Seleccione...</option>
                    @foreach($Tipodiscapacidad as $tipo)
                    <option value="{{ $tipo->id }}" {{ ($obj->tipo_discapacidad_general_id) == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3 disability " style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Tipo de Discapacidad Específica</label>
                <select name="tipo_discapacidad_especifica_id" class="form-control tipo_discapacidad_especifica_id" required>

                </select>
                <div class="fv-plugins-message-container"></div>
            </div>
        </div>
        <div class="col-md-3 disability" style="display: none;">
            <div class="form-group">
                <label for="">Grado Discapacidad</label>
                <select name="grado_discapacidad_id" id="grado_discapacidad_id" class="form-control addrequired">
                    <option value="">Seleccione...</option>
                    @foreach($gradosdiscapacidad as $dis)
                    <option value="{{ $dis->id }}" {{ ($obj->grado_discapacidad_id) == $dis->id ? 'selected' : '' }}>{{ $dis->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Sexo</label>
                <select name="sexo_id" id="sexo_id" class="form-control" required>
                    <option value="">Seleccione...</option>
                    @foreach($gender as $sex)
                    <option value="{{ $sex->id }}" {{ ($obj->sexo_id) == $sex->id ? 'selected' : '' }}>{{ $sex->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Ubicación Geográfica</label>
                <select name="geographic_location" id="geographic_location" class="form-control" required>
                    <option value="">Seleccione...</option>
                    <option value="rural" {{ ($obj->geographic_location) == 'rural' ? 'selected' : '' }}>Rural</option>
                    <option value="urbana" {{ ($obj->geographic_location) == 'urbana' ? 'selected' : '' }}>Urbana</option>
                    <option value="turistica" {{ ($obj->geographic_location) == 'turistica' ? 'selected' : '' }}>Turística</option>
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Tipo de Solicitud</label>
                <select name="is_family" id="is_family" class="form-control" onchange="handleRelatioship(this,'relatioship')" required>
                    <option value="">Seleccione...</option>
                    <option value="1" {{ ($obj->is_family) == 1 ? 'selected' : '' }}>Personal</option>
                    <option value="2" {{ ($obj->is_family) == 2 ? 'selected' : '' }}>Familiar</option>
                </select>
            </div>
        </div>
        <div class="col-md-3 relatioship" style="display:none;">
            <div class="form-group">
                <label for="">Parentesco</label>
                <select name="relatioship" id="relatioship_" class="form-control" required>
                    <option value="">Seleccione...</option>
                    @foreach($relationship as $relation)
                        <option value="{{ $relation->id }}"  {{ ($obj->relatioship) == $relation->id ? 'selected' : '' }}>{{ $relation->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <label for="">Dirección:</label>
            <textarea name="addres" id="addres" rows="2" class="form-control" required>{{ ($obj) ? $obj->addres : ''}}</textarea>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Estado</label>
                <select name="estado_id" id="estado_id" class="form-control estado_id" data-value="municipio_id" data-endpoint="get_municipios" data-municipio="{{ ($obj) ? $obj->municipio_id : ''}} " required>
                    <option value="">Seleccione...</option>
                    @foreach($states as $st)
                    <option value=" {{$st->id}}" {{ ($obj->estado_id) == $st->id ? 'selected' : '' }}>{{ $st->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Municipio</label>
                <select name="municipio_id" id="municipio_id" class="form-control municipio_id" data-value="parroquia_id" data-endpoint="get_parishes" data-parroquia="{{ ($obj) ? $obj->parroquia_id : ''}}" required>

                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Parroquia</label>
                <select name="parroquia_id" id="parroquia_id" class="form-control parroquia_id" required>

                </select>
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label class="col-12">Fecha de Solicitud<span class="require">*</span></label>
                <input type="date" name="date_of_request" id="date_of_request" class="form-control" id="" value="{{ ($obj) ? $obj->date_of_request : '' }}" required>
            </div>
        </div>
        <div class="col-md-3">
            <label for="">Teléfono</label>
            <input type="text" name="phone_number" id="phone_number" placeholder="(xxx)-xxx-xx-xx" class="form-control phone" value="{{ $obj->phone_number }}" required>
        </div>
        <div class="col-md-3">
            <label for="">Correo Electrónico</label>
            <input type="email" name="email" id="email" placeholder="Correo" class="form-control" value="{{ $obj->email }}">
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Referido Por:</label>
                <input type="text" name="referred_by" id="referred_by" placeholder="Referido Por:" class="form-control" value="{{ $obj->referred_by }}">
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group">
                <label for="">Requiere Interprete</label>
                <select name="require_interpreter" id="require_interpreter" class="form-control" onchange="handleRelatioshipInterpreter(this,'type_interpreter')" required>
                    <option value="">Seleccione...</option>
                    <option value="1" {{ ($obj->require_interpreter) == 1 ? 'selected' : '' }}>Si</option>
                    <option value="2" {{ ($obj->require_interpreter) == 2 ? 'selected' : '' }}>No</option>
                </select>
            </div>
        </div>
        <div class="col-md-3 type_interpreter" style="display: none;">
            <div class="form-group">
                <label for="">Tipo de Intérprete:</label>
                <select name="tipo_interprete_id" id="tipo_interprete_id" class="form-control" required  style="text-transform: uppercase;">
                    <option value="">Seleccione...</option>
                    @foreach($tipointerpretes as $tipo)
                    <option value="{{ $tipo->id }}" {{ ($obj->tipo_interprete_id) == $tipo->id ? 'selected' : '' }}>{{ $tipo->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>


    </div>

    <div class="col-12 d-flex justify-content-end mt-5">
        <button type="button" id="btnSaveAttendacnce" class="btn btn-light-success font-weight-bold mr-1 mb-1"></button>
    </div>

</form>