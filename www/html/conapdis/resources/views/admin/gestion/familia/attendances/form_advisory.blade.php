<form id="form-advisory" method="POST">
    @csrf
    <div class="form-row">
        <div class="col-md-3" hidden>
            <div class="form-group ">
                <label for="">Id</label>
                <input type="hidden" name="id" id="" placeholder="Id" class="form-control" value="{{ ($obj->pcd) ? $obj->pcd->id : '' }}">
                <input type="hidden" name="gfam_attendance_id" id="gfam_attendance_id" placeholder="Id" class="form-control" value="{{ ($obj->pcd) ? $obj->pcd->gfam_attendance_id : '' }}">
                <input type="hidden" name="tab" id="tab2" placeholder="Id" class="form-control" value="tab2">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Nombres</label>
                <input type="text" name="first_name" id="first_name" placeholder="Nombres" class="form-control" value="{{ ($obj->pcd) ? $obj->pcd->first_name : '' }}" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Apellidos</label>
                <input type="text" name="last_name" id="last_name" placeholder="Apellidos" class="form-control" value="{{ ($obj->pcd) ? $obj->pcd->last_name : '' }}" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label class="col-12">Fecha de Nacimiento<span class="require">*</span></label>
                <input type="date" name="birthdate" id="birthdate_advices" class="form-control" onchange="calcularEdad('birthdate_advices','age_for_attention_advices')" value="{{ ($obj->pcd) ? $obj->pcd->birthdate : '' }}" required>
            </div>
        </div>
        <div class="col-md-3">
            <label for="">Edad</label>
            <input type="text" name="age_for_attention" id="age_for_attention_advices" placeholder="Edad" class="form-control" readonly value="{{ ($obj->pcd) ? $obj->pcd->age_for_attention : '' }}" required>
        </div>
        <div class="col-md-3">
            <label for="">Cédula</label>
            <input type="text" name="identity_card" id="identity_card" placeholder="99999999" class="form-control cedula" min="0" value="{{ ($obj->pcd) ? $obj->pcd->identity_card : '' }}" required>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">¿ Tiene discapacidad ? </label>
                <select name="have_a_disability" id="have_a_disability_advisory" class="form-control" onchange="handleOfficce('have_a_disability_advisory','disability_advisory','addrequiredspecific')"><!-- debe tener un id que genere un evento que habilite el formulario de tipo y grado -->
                    <option value="">Seleccione...</option>
                    <option value="1" {{ optional($obj->pcd)->have_a_disability == 1 ? 'selected' : '' }}>Si</option>
                    <option value="0" {{ optional($obj->pcd)->have_a_disability == 0 ? 'selected' : '' }}>No</option>
                </select>
            </div>
        </div>
        <div class="col-md-3 disability_advisory" style="display: none;">
            <div class="form-group">
                <label for="">Tipo Discapacidad General</label>
                <select name="tipo_discapacidad_general_id" class="form-control specific_pcd addrequiredspecific" data-tab="tab_2" data-value="tipo_discapacidad_especifica_id_pcd" data-endpoint="get_discapacidad_especifica">
                    <option value="">Seleccione...</option>
                    @foreach($Tipodiscapacidad as $tipos)
                    <option value="{{ $tipos->id }}" {{ optional($obj->pcd)->tipo_discapacidad_general_id == $tipos->id ? 'selected' : '' }}>{{ $tipos->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3 disability_advisory " style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Tipo de Discapacidad Específica</label>
                <select name="tipo_discapacidad_especifica_id" class="form-control tipo_discapacidad_especifica_id_pcd addrequiredspecific">

                </select>
                <div class="fv-plugins-message-container"></div>
            </div>
        </div>
        <div class="col-md-3 disability_advisory " style="display: none;">
            <div class="form-group">
                <label for="">Grado Discapacidad</label>
                <select name="grado_discapacidad_id" id="grado_discapacidad_id" class="form-control addrequiredspecific">
                    <option value="">Seleccione...</option>
                    @foreach($gradosdiscapacidad as $dis)
                    <option value="{{ $dis->id }}" {{ optional($obj->pcd)->grado_discapacidad_id == $dis->id ? 'selected' : '' }}>{{ $dis->nombre }}</option>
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
                    <option value="{{ $sex->id }}" {{ optional($obj->pcd)->sexo_id == $sex->id ? 'selected' : '' }}>{{ $sex->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Estado Civil</label>
                <select name="marital_status" id="marital_status" class="form-control" required>
                    <option value="">Seleccione...</option>
                    <option value="soltero" {{ optional($obj->pcd)->marital_status == 'soltero' ? 'selected' : '' }}>Soltero(a)</option>
                    <option value="casado" {{ optional($obj->pcd)->marital_status == 'casado' ? 'selected' : '' }}>Casado(a)</option>
                    <option value="viudo" {{ optional($obj->pcd)->marital_status == 'viudo' ? 'selected' : '' }}>Viudo(a)</option>
                    <option value="concubinato" {{ optional($obj->pcd)->marital_status == 'concubinato' ? 'selected' : '' }}>Concubinato</option>
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Ubicación Geográfica</label>
                <select name="geographic_location" id="geographic_location" class="form-control" required>
                    <option value="">Seleccione...</option>
                    <option value="rural" {{ optional($obj->pcd)->geographic_location == 'rural' ? 'selected' : '' }}>Rural</option>
                    <option value="urbana" {{ optional($obj->pcd)->geographic_location == 'urbana' ? 'selected' : '' }}>Urbana</option>
                    <option value="turistica" {{ optional($obj->pcd)->geographic_location == 'turistica' ? 'selected' : '' }}>Turística</option>
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <label for="">Teléfono</label>
            <input type="text" name="phone_number" id="phone_number" placeholder="(xxx)-xxx-xx-xx" class="form-control phone"  value="{{ ($obj->pcd) ? $obj->pcd->phone_number : '' }}" required>
        </div>
        <div class="col-md-12">
            <label for="">Dirección:</label>
            <textarea name="addres" id="addres" rows="2" class="form-control" required>{{ ($obj->pcd) ? $obj->pcd->addres : '' }}</textarea>
        </div>

        <div class="col-md-3">
            <div class="form-group">
                <label for="">Estado</label>
                <select name="estado_id" id="estado_id_pcd" class="form-control estado_id" data-value="municipio_id" data-endpoint="get_municipios" data-municipio="{{ ($obj->pcd) ? $obj->pcd->municipio_id : ''}}" required>
                    @foreach($states as $st)
                    <option value="{{$st->id}}" {{ optional($obj->pcd)->estado_id == $st->id ? 'selected' : '' }}>{{ $st->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Municipio</label>
                <select name="municipio_id" id="municipio_id_pcd" class="form-control municipio_id" data-value="parroquia_id" data-endpoint="get_parishes" data-parroquia="{{ ($obj->pcd) ? $obj->pcd->parroquia_id : ''}}" required>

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
            <div class="form-group">
                <label for="">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="">Seleccione...</option>
                    <option value="abierto" {{ optional($obj->pcd)->status == 'abierto' ? 'selected' : '' }}>Abierto</option>
                    <option value="cerrado" {{ optional($obj->pcd)->status == 'cerrado' ? 'selected' : '' }}>Cerrado</option>
                    <option value="abordado" {{ optional($obj->pcd)->status == 'abordado' ? 'selected' : '' }}>Abordado</option>
                    <option value="activo" {{ optional($obj->pcd)->status == 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ optional($obj->pcd)->status == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Oficio</label>
                <input name="office" id="office" class="form-control" value="{{ ($obj->pcd) ? $obj->pcd->office : '' }}" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Nombre de Institución</label>
                <input name="name_institution" id="name_institution" class="form-control" value="{{ ($obj->pcd) ? $obj->pcd->name_institution : '' }}" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Nivel de Educación</label>
                <input type="text" name="education_level" id="education_level" class="form-control" value="{{ ($obj->pcd) ? $obj->pcd->education_level : '' }}" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Motivo de Solicitud</label>
                <input name="reason_for_request" id="reason_for_request" class="form-control" value="{{ ($obj->pcd) ? $obj->pcd->reason_for_request : '' }}" required>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label for="">Dirección de Institución </label>
                <textarea name="address_institution" id="address_institution" class="form-control" required>{{ ($obj->pcd) ? $obj->pcd->address_institution : '' }}</textarea>
            </div>
        </div>
    </div>

    <div class="col-12 d-flex justify-content-end mt-5">
        <button type="button" id="btnSaveAdvisory" class="btn btn-light-success font-weight-bold mr-1 mb-1"></button>
    </div>

</form>