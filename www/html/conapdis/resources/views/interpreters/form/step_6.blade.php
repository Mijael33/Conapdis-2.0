<form action="" id="formLaboral">
    <h4 class="mb-10 font-weight-bold text-dark">INFORMACIÓN LABORAL</h4>
    <div class="col-md-2 hide">
        <input class="form-control gs_interpreter_id" type="hidden" name="gs_interpreter_id" id="gs_interpreter_id">
        <input type="hidden" name="id" id="id_laboral">
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Status Laboral</label>
                <select type="text" class="form-control  form-control-lg" name="status" id="status_work" value="" required>
                    <option value="#">Seleccione</option>
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Situación Laboral</label>
                <select type="text" class="form-control  form-control-lg" name="status" id="status_work" value="" required>
                    <option value="#">Seleccione</option>
                    <option value="formal">Formal</option>
                    <option value="informal">Informal</option>
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Institución</label>
                <select type="text" class="form-control  form-control-lg" name="institution " id="institution_work" value="" required>
                    <option value="#">Seleccione</option>
                    <option value="publica">Pública</option>
                    <option value="privada">Privada</option>
                    <option value="mixta">Mixta</option>
                    <option value="a_destajo">A Destajo</option>
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>¿Actualmente se encuentra usted laborando como Usuario, Intérprete, Traductor de Lengua de Señas Venezolana, Guía Intérprete, Guía Vidente?</label>
                <select type="text" class="form-control  form-control-lg" name="is_working_interpreter " id="is_working_interpreter" value="" required>
                    <option value="#">Seleccione</option>
                    <option value="usuario_lsv">Actualmente trabajo como Usuario de LSV</option>
                    <option value="interprete_lsv">Actualmente trabajo como Intérprete de LSV</option>
                    <option value="guia_interprete">Actualmente trabajo como Guía Intérprete</option>
                    <option value="guia_vidente">Actualmente trabajo como Guía Vidente</option>
                    <option value="traductor">Actualmente trabajo como Traductor</option>
                    <option value="no_aplica">No Aplica</option>
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Indique en cuál Institución Labora </label>
                <input type="text" class="form-control  form-control-lg" name="institution_work" id="institution_work" placeholder="Lugar donde se Realizó" required>
            </div>
        </div>
        <div class="col-md-3 sistemas">
            <div class="form-group fv-plugins-icon-container">
                <label>Indique en cuál contexto trabaja actualmente</label>
                <select type="text" class="form-control  form-control-lg" name="contexts_performe" id="contexts_performe" value="" required>
                    <option value="#">Seleccione</option>
                    <option value="educativo">Educativo</option>
                    <option value="judicial">Judicial</option>
                    <option value="salud">Salud</option>
                    <option value="cultural">Cultural</option>
                    <option value="religioso">Religioso</option>
                    <option value="deportivo">Deportivo</option>
                    <option value="politico">Politico</option>
                    <option value="comunicacion_social">Medios de Comunicación Social</option>
                </select>
            </div>
        </div>
        <div class="col-md-4 canalsocial" style="display:none">
            <div class="form-group fv-plugins-icon-container">
                <label>Indique que Canal o Red Social</label>
                <input type="text" class="form-control  form-control-lg" name="canal_tv" id="canal_tv" placeholder="Indique canal">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Cargo que Ocupa</label>
                <input type="text" class="form-control  form-control-lg" name="position_held" id="position_held" placeholder="Cargo que Ocupa" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Tiempo de Servicio (Años)</label>
                <input type="number" min="0" class="form-control  form-control-lg" name="time_service" id="time_service" placeholder="Tiempo de Servicio" required>
            </div>
        </div>
        <div class="col-md-3">
            <label>Posee Funciones en la institución como Intérprete, Trductor de Lengua de Señas Venezolana, Guía Intérprete, Guía Vidente - ITLSV/GIV? </label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="has_functions_interpreter" id="has_functions_interpreter" />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>


    </div>
</form>