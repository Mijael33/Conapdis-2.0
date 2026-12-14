<form id="formCRUDTherapist" method="POST">
    @csrf
    <div class="form-row">
        <div class="col-md-3" hidden>
            <div class="form-group ">
                <label for="">Id</label>
                <input type="hidden" name="id" id="id" placeholder="Id" class="form-control" value="{{ ($actionplan && $actionplan->terapista) ? $actionplan->terapista->id : '' }}">
                <input type="hidden" name="tab" id="tab1" placeholder="Id" class="form-control" value="tab2">
                <input type="hidden" name="gf_action_plan_id" class="form-control gf_action_plan_id" value="{{ ($actionplan && $actionplan->terapista) ? $actionplan->terapista->gf_action_plan_id : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Datos de Identificación</label>
                <input type="number" name="identification_data" id="identification_data" placeholder="Datos de Identificación" class="form-control" value="{{ ($actionplan && $actionplan->terapista) ? $actionplan->terapista->identification_data : '' }}" min="0">
            </div>
        </div>
        <div class="col-md-4">
            <label>Fallas Articulatorias</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="articulation_disorders" id="articulation_disorders" onchange="handleSwitch(this,'diag')" {{ isset($actionplan->terapista) && isset($actionplan->terapista->articulation_disorders) ? ($actionplan->terapista->articulation_disorders ? 'checked' : '') : '' }} />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div id="diag" class="col-md-4" style="display:none">
            <div class="form-group">
                <label for="">Especifique</label>
                <input type="text" name="articulation_disorders_details" id="articulation_disorders_details" class="form-control" value="{{ ($actionplan && $actionplan->terapista) ? $actionplan->terapista->articulation_disorders_details : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <label>Retardo en el Desarrollo del Lenguaje</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="language_development_delay" id="language_development_delay" onchange="handleSwitch(this,'lang')" {{ isset($actionplan->terapista) && isset($actionplan->terapista->language_development_delay) ? ($actionplan->terapista->language_development_delay ? 'checked' : '') : '' }} />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div id="lang" class="col-md-4" style="display:none">
            <div class="form-group">
                <label for="">Especifique</label>
                <input type="text" name="language_development_delay_details" id="language_development_delay_details" class="form-control" value="{{ ($actionplan && $actionplan->terapista) ? $actionplan->terapista->language_development_delay_details : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <label>Alteraciones del Lenguaje</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="language_disorders" id="language_disorders" onchange="handleSwitch(this,'altr')" {{ isset($actionplan->terapista) && isset($actionplan->terapista->language_disorders) ? ($actionplan->terapista->language_disorders ? 'checked' : '') : '' }} />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div id="altr" class="col-md-4" style="display:none">
            <div class="form-group">
                <label for="">Especifique</label>
                <input type="text" name="language_disorders_details" id="language_disorders_details" class="form-control" value="{{ ($actionplan && $actionplan->terapista) ? $actionplan->terapista->language_disorders_details : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <label>Requiere algún Examen ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="requires_exam" id="requires_exam" onchange="handleSwitch(this,'exam')" {{ isset($actionplan->terapista) && isset($actionplan->terapista->requires_exam) ? ($actionplan->terapista->requires_exam ? 'checked' : '') : '' }} />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div id="exam" class="col-md-4" style="display:none">
            <div class="form-group">
                <label for="">Especifique</label>
                <input type="text" name="required_exam_details" id="required_exam_details" class="form-control" value="{{ ($actionplan && $actionplan->terapista) ? $actionplan->terapista->required_exam_details : '' }}">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Instrumento de Evaluación Utilizado</label>
                <input name="evaluation_instrument" id="evaluation_instrument" class="form-control" value="{{ ($actionplan && $actionplan->terapista) ? $actionplan->terapista->evaluation_instrument : '' }}" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Resultados Obtenidos</label>
                <textarea name="results" id="results_therapist" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->terapista) ? $actionplan->terapista->results : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Conclusiones</label>
                <textarea name="conclusion" id="conclusion_therapist" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->terapista) ? $actionplan->terapista->conclusion : '' }}</textarea>
            </div>
        </div>
    </div>
    <div class="col-12 d-flex justify-content-end mt-5">
        <button type="button" class="btn btn-light-success font-weight-bold mr-1 mb-1 btnSaveAttentions">Guardar</button>
    </div>
</form>