<form action="" id="formComunitaria">
    <h4 class="mb-10 font-weight-bold text-dark">ORGANIZACIÓN Y PARTICIPACIÓN COMUNITARIA</h4>
    <div class="col-md-2 hide">
        <input class="form-control gs_interpreter_id" type="hidden" name="gs_interpreter_id" id="gs_interpreter_id">
        <input type="hidden" name="id" id="id_comunicacion">
    </div>
    <div class="row">
        <div class="col-md-6">
            <label>¿Participa activamente en las comunidades de sordos? (si o no)</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="participate_deaf_communities" id="participate_deaf_communities" onchange="handleSwitchModify(this,'disc_sordo')" />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div class="col-md-6 disc_sordo" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Indique cual comunidad de sordos (colocar descripción clara de la comunidad, sin resumir) </label>
                <textarea class="form-control  form-control-lg" name="which_community" id="which_community"></textarea>
            </div>
        </div>

        <div class="col-md-6 disc_sordo" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Tiempo que emplea en dicha participación</label>
                <select type="text" class="form-control  form-control-lg" name="time_spent" id="time_spent" value="" required>
                    <option value="#">Seleccione</option>
                    <option value="horas">Horas</option>
                    <option value="diario">Diario</option>
                    <option value="semanal">Semanal</option>
                    <option value="quincenal">Quincenal</option>
                    <option value="mensual">Mensual</option>
                    <option value="anual">Anual</option>
                    <option value="otros">Otros</option>
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <label>¿Participa usted en alguna organización, federación, asociación u otra institución que trabaje como puente comunicacional de personas sordas, sordoceguera o con discapacidad visual? </label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="participate_organization_federation" id="participate_organization_federation" onchange="handleSwitchModify(this,'disc_institucion')"/>
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div class="col-md-6 disc_institucion" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>indique en cuál institución participa</label>
                <input type="text" class="form-control  form-control-lg" name="name_institution" id="name_institution" placeholder="Lugar donde se Realizó" required>
            </div>
        </div>

        <div class="col-md-6">
            <label>¿Es usted miembro de las Comunidades de Aprendizaje de Intérpretes, Traductores, de Lengua de Señas Venezolana? </label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="community_member_learning" id="community_member_learning" onchange="handleSwitchModify(this,'disc_univ')"/>
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div class="col-md-6 disc_univ" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>indique el nombre de la comunidad en la que es miembro</label>
                <input type="text" class="form-control  form-control-lg" name="name_community" id="name_community" placeholder="indique el nombre de la comunidad en la que es miembro" required>
            </div>
        </div>
        <div class="col-md-6 disc_univ" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>a que Universidad pertenece:</label>
                <input type="text" class="form-control  form-control-lg" name="name_university" id="name_university" placeholder="indique el nombre de la comunidad en la que es miembro" required>
            </div>
        </div>
        <div class="col-md-6">
            <label>¿Es usted miembro de alguna asociación, organización, federación o movimiento de Intérpretes, Traductor, Guía intérprete de Lengua de Señas Venezolana y Guía vidente ILSV, GI, GV, Traductor? </label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="association_member" id="association_member" onchange="handleSwitchModify(this,'chk_association')"/>
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div class="col-md-6 chk_association" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>indique el nombre de la institución en la que es miembro</label>
                <input type="text" class="form-control  form-control-lg" name="name_association" id="name_association" placeholder="indique el nombre de la comunidad en la que es miembro" required>
            </div>
        </div>

        <div class="col-md-6">
            <label>Usted está dispuesto (a) en participar voluntariamente como Intérprete, Traductor de Lengua de Señas Venezolana, Guía intérprete y Guía vidente en Servicios de Interpretación para el Consejo Nacional para las Personas con Discapacidad, Misión José Gregorio Hernández, u otras Organizaciones relacionadas con la discapacidad.? </label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="volunteering" id="volunteering" onchange="handleSwitchModify(this,'voluntario')"/>
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div class="col-md-6 voluntario" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Especifique tiempo disponible para prestar sus servicios como Intérprete, Traductor de Lengua de Señas Venezolana, Guía intérprete y Guía vidente en Servicios de Interpretación para el Consejo Nacional para las Personas con Discapacidad, Misión José Gregorio Hernández, u otras Organizaciones relacionadas con la discapacidad</label>
                <input type="text" class="form-control  form-control-lg" name="time_volunteer" id="time_volunteer" placeholder="indique el nombre de la comunidad en la que es miembro" required>
            </div>
        </div>
        <div class="col-md-6 voluntario" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Especifique horas y días de la semana disponible para prestar su servicio socio comunitario o labor social como Interprete Traductor de Lengua de Señas Venezolana, Guía intérprete y Guía vidente en Servicios de Interpretación para el Consejo Nacional para las Personas con Discapacidad y Misión José Gregorio Hernández.</label>
                <input type="text" class="form-control  form-control-lg" name="days_volunteer" id="days_volunteer" placeholder="indique el nombre de la comunidad en la que es miembro" required>
            </div>
        </div>
    </div>
</form>