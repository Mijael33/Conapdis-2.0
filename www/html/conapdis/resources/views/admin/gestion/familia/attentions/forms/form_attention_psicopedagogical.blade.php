<form id="formCRUDPsicopedagical" method="POST">
    @csrf
    <div class="form-row">
        <div class="col-md-3" >
            <div class="form-group hide">
                <input type="hidden" name="id" id="id" placeholder="Id" class="form-control" value="{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->id : '' }} ">
                <input type="hidden" name="tab" id="tab1" placeholder="Id" class="form-control" value="tab2">
                <input type="hidden" name="gf_action_plan_id" class="form-control gf_action_plan_id" value="{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->gf_action_plan_id : '' }}">
            
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Fecha de Evaluación</label>
                <input type="date" name="evaluation_date" id="evaluation_date_psico" placeholder="Fecha de Evaluación" class="form-control" value="{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->evaluation_date : '' }}">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Grado de Instrucción</label>
                <input type="text" name="educational_level" id="educational_level_psico" placeholder="Grado de Instrucción" class="form-control" value="{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->educational_level : '' }}">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Oficio</label>
                <input type="text" name="occupation" id="occupation_psico" placeholder="Oficio" class="form-control" value="{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->occupation : '' }}">
            </div>
        </div>
        <div class="col-md-3">
            <label>¿ Estudia ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="is_studying" id="is_studying" onchange="handleSwitchClass(this,'study')" {{ isset($actionplan->psicopedagogical) && isset($actionplan->psicopedagogical->is_studying) ? ($actionplan->psicopedagogical->is_studying ? 'checked' : '') : '' }}/>
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div class="col-md-6 study" style="display: none;">
            <div class="form-group">
                <label for="">Nombre del Centro Educativo</label>
                <input type="text" name="educational_center" id="educational_center_psico" placeholder="Nombre del Centro Educativo" class="form-control" value="{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->educational_center : '' }}">
            </div>
        </div>
        <div class="col-md-6 study" style="display: none;">
            <div class="form-group">
                <label for="">Ubicación</label>
                <input type="text" name="location" id="location_psico" placeholder="Ubicación" class="form-control" value="{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->location : '' }}">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Área Psicomotora</label>
                <textarea name="psychomotor_area" id="psychomotor_area" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->psychomotor_area : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Área Intelectual</label>
                <textarea name="intellectual_area" id="intellectual_area" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->intellectual_area : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Área Académica</label>
                <textarea name="academic_area" id="academic_area" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->academic_area : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Área de Lenguaje</label>
                <textarea name="language_area" id="language_area" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->language_area : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Área Emocional-Social</label>
                <textarea name="emotional_social_area" id="emotional_social_area" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->emotional_social_area : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Lectura</label>
                <input name="reading" id="reading" rows="2" class="form-control" required value="{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->reading : '' }}">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Escritura</label>
                <input name="writing" id="writing" rows="2" class="form-control" required value="{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->writing : '' }}">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Cálculo</label>
                <input name="calculation" id="calculation" rows="2" class="form-control" required value="{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->calculation : '' }}">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Observaciones Generales</label>
                <textarea name="observations" id="observations_psico" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->observations : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Conclusiones y Recomendaciones</label>
                <textarea name="conclusions_and_recommendations" id="conclusions_and_recommendations_psico" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->psicopedagogical) ? $actionplan->psicopedagogical->conclusions_and_recommendations : '' }}</textarea>
            </div>
        </div>
    </div>
    <div class="col-12 d-flex justify-content-end mt-5">
        <button type="button" class="btn btn-light-success font-weight-bold mr-1 mb-1 btnSaveAttentions">Guardar</button>
    </div>
</form>