<form action="" id="formInterprete" enctype="multipart/form-data">
    <h3>DATOS GENERALES</h3><br>

    <div class="row">
        <div>
            <input class="form-control" type="hidden" name="id" id="id_interpreter">
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Tipo de Documento</label>
                <select type="text" class="form-control  form-control-lg" name="document_type" id="document_type" placeholder="Tipo de Documento" value="" required>
                    <option value="#">Seleccione</option>
                    <option value="cedula">Cédula</option>
                    <option value="pasaporte">Pasaporte</option>
                    <option value="otro">Otro</option>
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <label for="">Documento</label>
            <input type="number" class="form-control  form-control-lg" name="identity_card" id="identity_card" placeholder="Documento" min="0" required>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Nombre</label>
                <input type="text" class="form-control  form-control-lg" name="first_name" id="first_name" placeholder="Nombres" value="" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Apellido</label>
                <input type="text" class="form-control  form-control-lg" name="last_name" id="last_name" placeholder="Apellidos" value="" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Sexo</label>
                <select type="text" class="form-control  form-control-lg" name="sex" id="sex_id" placeholder="Sexo" value="" required>
                    <option value="">Seleccione</option>
                    @foreach($genders as $sex)
                    <option value="{{ $sex->id }}">{{ $sex->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Fecha de Nacimiento</label>
                <input type="date" class="form-control  form-control-lg" name="date_of_birth" id="date_of_birth" onchange="calcularEdad('date_of_birth', 'age')" placeholder="Fecha de Nacimiento" value="" required>
            </div>
        </div>
        <div class="col-md-3">
            <label for="">Edad</label>
            <input type="number" class="form-control  form-control-lg" name="age" id="age" placeholder="Edad" min="1" readonly>
        </div>
        <div class="col-md-3">
            <label for="image">Imagen de perfil</label>
            <input type="file" class="form-control" name="image" id="image" accept="image/png, image/jpeg, image/jpg">
            <span id="image-error" class="text-danger"></span>
        </div>
        <div class="col-md-3">
            <label for="">Certificado de Discapacidad</label>
            <input type="number" class="form-control  form-control-lg" name="homeland_card" id="homeland_card" placeholder="Certificado de Discapacidad" min="0">
        </div>
        <div class="col-md-3">
            <label for="">Correo Electrónico</label>
            <input type="email" class="form-control  form-control-lg" name="email" id="email" placeholder="Correo" min="0">
        </div>
        <div class="col-md-3">
            <label for="">Teléfono 1</label>
            <input type="text" class="form-control  form-control-lg phone" name="phone_1" id="phone_1" placeholder="Teléfono 1" required>
        </div>
        <div class="col-md-3">
            <label for="">Teléfono 2</label>
            <input type="text" class="form-control  form-control-lg phone" name="phone_2" id="phone_2" placeholder="Teléfono 2">
        </div>
        <div class="col-md-3">
            <label for="">Teléfono 3</label>
            <input type="text" class="form-control  form-control-lg phone" name="phone_3" id="phone_3" placeholder="Teléfono 3">
        </div>
        <div class="col-md-3">
            <label for="">Twiter</label>
            <input type="text" class="form-control  form-control-lg" name="twitter" id="twitter" placeholder="Twitter">
        </div>
        <div class="col-md-3">
            <label for="">Instagram</label>
            <input type="text" class="form-control  form-control-lg" name="instagram" id="instagram" placeholder="Instagram">
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Estado</label>
                <select name="estado_id" id="state_id" class="form-control estado_id" data-value="municipality_id" data-endpoint="get_municipios" data-municipio="" required>
                    <option value="">Seleccione</option>
                    @foreach($states as $state)
                    <option value="{{ $state->id }}">{{ $state->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Municipio</label>
                <select name="municipio_id" id="municipality_id" class="form-control municipio_id" data-value="parroquia_id" data-endpoint="get_parishes" data-parroquia="" required>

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
        <div class="col-md-9">
            <div class="form-group">
                <label for="">Dirección</label>
                <textarea name="address" id="address" rows="2" class="form-control"></textarea>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Ubicación Geográfica</label>
                <select type="text" class="form-control  form-control-lg" name="geographic_location" id="geographic_location" placeholder="Ubicación Geográfica" value="" required>
                    <option value="#">Seleccione</option>
                    <option value="urbana">Urbana</option>
                    <option value="rural">Rural</option>
                    <option value="turistica">Turistica</option>
                    <option value="otro">Otro</option>
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Indicar si Usted es:</label>
                <select name="type_interprete_id" id="type_interprete_id" class="form-control parroquia_id" required  style="text-transform: uppercase;">
                    <option value="">Seleccione...</option>
                    @foreach($tipointerpretes as $tipo)
                    <option value="{{ $tipo->id }}">{{ $tipo->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Fecha de Registro</label>
                <input type="date" class="form-control  form-control-lg fecha" name="date_register" id="date_register" placeholder="Fecha de Registro" value="" required>
            </div>
        </div>
    </div>
    <div class="border-bottom">
        <h3>Información de Discapacidad</h3>
    </div>
    <br><br>
    <div class="row">

        <div class="col-md-3">
            <label>Presenta Alguna Discapacidad </label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="have_discapacidad" id="have_discapacidad" onchange="handleSwitchModify(this,'disc')" />
                    <span></span>
                </label>
                <label class="col-4">Si</label>
            </span>
        </div>
        <div class="col-md-3 disc" style="display: none;">
            <label for="">N° de Certificado</label>
            <input type="number" class="form-control  form-control-lg" name="number_certificate" id="number_certificate" placeholder="N° de Certificado" min="0">
        </div>
        <div class="col-md-3 disc" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Tipo de Discapacidad</label>
                <select type="select" class="form-control  form-control-lg" name="tipo_discapacidad_id" id="tipo_discapacidad_id">
                    <option value="">Seleccione...</option>
                    @foreach($tipodiscapacidad as $tipo)
                    <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                    @endforeach


                </select>
                <div class="fv-plugins-message-container"></div>
            </div>
        </div>
        <div class="col-md-3 disc" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Grado de Discapacidad</label>
                <select type="select" name="grado_discapacidad_id" id="grado_discapacidad_id" class="form-control  form-control-lg" required>
                    <option value="">Seleccione...</option>
                    @foreach($gradosdiscapacidad as $grado)
                    <option value="{{ $grado->id }}">{{ $grado->nombre }}</option>
                    @endforeach
                </select>
                <div class="fv-plugins-message-container"></div>
            </div>
        </div>
        <div class="col-md-3">
            <label>Utiliza Ayuda Técnica o Elemento de Apoyo ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="have_ayuda_tecnica" id="have_ayuda_tecnica" onchange="handleSwitchHelp(this,'help')" />
                    <span></span>
                </label>
                <label class="col-4">Si</label>
            </span>
        </div>
        <div class="col-md-3 help" style="display: none;">
            <label for="">Ayuda Técnica</label>
            <input type="text" class="form-control  form-control-lg" name="technical_help" id="technical_help" placeholder="Especifique">
        </div>
        <div class="col-md-3">
            <label>¿Tiene algún Familiar con discapacidad Auditiva, Sordo, Sordoceguera, o visual?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="have_family_discapacity" id="have_family_discapacity" onchange="handleSwitchParentezco(this,'parenz')"/>
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div class="col-md-3 parenz" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Parentesco</label>
                <select type="text" class="form-control  form-control-lg" name="relationship" id="relationship" placeholder="Parentezco" value="">
                    <option value="">Seleccione</option>
                    <option value="hermano">Hermano</option>
                    <option value="tio">Tio</option>
                    <option value="abuelo">Abuelo</option>
                    <option value="otro">Otro</option>
                    <!-- @foreach($relationship as $relation)
                        <option value="{{ $relation->id }}">{{ $relation->name }}</option>
                    @endforeach -->
                </select>
            </div>
        </div>
    </div>
</form>