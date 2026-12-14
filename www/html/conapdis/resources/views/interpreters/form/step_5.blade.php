<form action="" id="formDesempeno">
    <h3>DESEMPEÑO PROFESIONAL</h3><br>
    <div class="col-md-2 hide">
        <input class="form-control gs_interpreter_id" type="hidden" name="gs_interpreter_id" id="gs_interpreter_id" value="">
        <input type="hidden" name="id" id="id_desenpeno">
    </div>
    <div class="row">
        <div class="col-md-3">
            <label>Ha sido usted alguna vez certificado como: Intérprete, Traductor LSV, GI, GV ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="hidden" name="have_been_certified" value="0">
                    <input type="checkbox" name="have_been_certified" value="1" id="have_been_certified" onchange="handleSwitchModifyRequired(this,'level','req')" />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div class="col-md-3 level" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Nivel Alcanzado</label>
                <select type="text" class="form-control  form-control-lg req" name="level_reached" id="level_reached" value="">
                    <option value="">Seleccione...</option>
                    <option value="consolidado">Consolidado</option>
                    <option value="iniciado">Iniciado</option>
                    <option value="avanzado">Avanzado</option>
                    <option value="interprete">Intérprete en Formación</option>
                    <option value="guia_interprete">Guía Intérprete</option>
                    <option value="guia_vidente">Guía Vidente</option>
                    <option value="intermedio">Intermedio</option>
                    <option value="traductor">Traductor</option>
                </select>
            </div>
        </div>
        <div class="col-md-3 level" style="display: none;">
            <label for="">Organización que le otorgó el Certificado</label>
            <input type="text" class="form-control  form-control-lg req" name="organization_awarded_certificate" id="organization_awarded_certificate">
        </div>
        <div class="col-md-3 level" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>N° Certificado</label>
                <input type="number" class="form-control  form-control-lg req" min="0" name="number_certificate" id="number_certificate_" placeholder="N° Certificado" value="">
            </div>
        </div>
        <div class="col-md-3 level" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Fecha de Emisión</label>
                <input type="date" class="form-control  form-control-lg req fecha" name="issue_date" id="issue_date" placeholder="Fecha de Nacimiento" value="">
            </div>
        </div>
        <div class="col-md-9">
            <div class="form-group fv-plugins-icon-container">
                <label>¿En cuál de los siguientes Oficios usted se ha desempeñado? </label>
                <select class="form-control  form-control-lg select2" name="trades_performed[]" id="trades_performed" value="" onchange="handleOfficceStep5($(this).val())" required multiple>
                    <option value="">Seleccione</option>
                    <option value="usuario">Usuario de LSV</option>
                    <option value="Interprete">Interprete LSV</option>
                    <option value="traductor">Traductor de LSV</option>
                    <option value="guia_interprete">Guía Intérprete</option>
                    <option value="guia_vidente">Guía Vidente</option>
                    <option value="facilitador_braile">Facilitador de Braille</option>
                    <option value="facilitador_O_M">Facilitados de O y M (Orientación y Movilidad)</option>
                </select>
            </div>
        </div>
        <div class="col-md-3 sistemas" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Sistemas Alfabéticos </label>
                <select type="text" class="form-control  form-control-lg" name="alphabetic_systems" id="alphabetic_systems" value="" required>
                    <option value="">Seleccione</option>
                    <option value="dactilologico">Sistema Dactilológico</option>
                    <option value="escritura_tactil">Escritura Táctil en letras Mayúsculas</option>
                    <option value="braille">Braille Manual</option>
                    <option value="maquina_touch"></option>
                </select>
            </div>
        </div>
        <div class="col-md-3 sistemas" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Sistemas NO Alfabéticos </label>
                <select type="text" class="form-control  form-control-lg" name="no_alphabetic_systems" id="no_alphabetic_systems" value="" required>
                    <option value="">Seleccione</option>
                    <option value="campo_visual">Lengua de Señas dentro del Campo Visual</option>
                    <option value="corta_distancia">Lengua de señas a Corta Distancia </option>
                    <option value="lengua_tactil">Lengua de señas Táctil o Apoyada</option>
                </select>
            </div>
        </div>
        <div class="col-md-3 sistemas" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Sistemas basados en la Lengua Oral </label>
                <select type="text" class="form-control  form-control-lg" name="oral_language_systems" id="oral_language_systems" value="" required>
                    <option value="">Seleccione</option>
                    <option value="lengua_oral">Lengua oral adaptada </option>
                    <option value="tadoma">Método Tadoma</option>
                    <option value="bimodal">Bimodal (simultaneo)</option>
                </select>
            </div>
        </div>
        <div class="col-md-3 sistemas" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>¿En cuál de los siguientes contextos se ha desempeñado?</label>
                <select type="text" class="form-control  form-control-lg" name="contexts_played" id="contexts_played" value="" required>
                    <option value="">Seleccione</option>
                    <option value="educativo">Educativo</option>
                    <option value="judicial">Judicial</option>
                    <option value="salud">Salud</option>
                    <option value="comunicacion_social">Medios de Comunicación Social</option>
                    <option value="cultural">Cultural</option>
                    <option value="religioso">Religioso</option>
                    <option value="deportivo">Deportivo</option>
                    <option value="comunitario">Comunitario</option>
                    <option value="politico">Contexto Político</option>
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <label for="">Tiempo de Experiencia como Interprete (Años)</label>
            <input type="number" class="form-control  form-control-lg" name="experience_time" id="experience_time" placeholder="Experiencia como Interprete" min="0">
        </div>
        <div class="col-md-3">
            <label>Indique cómo aprendió</label>
            <input type="text" class="form-control  form-control-lg" name="how_learn" id="how_learn" placeholder="Indique cómo aprendió" value="" required>
        </div>
        <div class="col-md-3">
            <label>Habla otro Idioma? </label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="hidden" name="other_language" value="0">
                    <input type="checkbox" name="other_language" value="1" id="other_language" onchange="handleSwitchnew(this,'other')" />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div id="other" class="col-md-3" style="display:none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Indique Cual</label>
                <input type="text" class="form-control  form-control-lg other" name="which_language" id="which_language" value="">
            </div>
        </div>
        <div class="col-md-3">
            <label>Habla Lengua de Señas de otro País? </label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="hidden" name="sign_language_other_country" value="0">
                    <input type="checkbox" name="sign_language_other_country" value="1" id="sign_language_other_country" onchange="handleSwitchnew(this,'other_country')" />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div id="other_country" class="col-md-3" style="display:none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Indique Cual</label>
                <input type="text" class="form-control  form-control-lg other_country" name="which_language_sign" id="which_language_sign" value="">
            </div>
        </div>
    </div>
</form>