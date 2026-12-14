<form id="formCRUDMedical" method="POST">
    @csrf
    <div class="form-row">
        <div class="col-md-3" hidden>
            <div class="form-group hide">
                <label for="">Id</label>
                <input type="hidden" name="id" id="id" placeholder="Id" class="form-control" value="{{ ($actionplan && $actionplan->medical) ? $actionplan->medical->id : '' }}">
                <input type="hidden" name="tab" id="tab1" placeholder="Id" class="form-control" value="tab2">
                <input type="hidden" name="gf_action_plan_id" class="form-control gf_action_plan_id" value="{{ ($actionplan && $actionplan->medical) ? $actionplan->medical->gf_action_plan_id : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">N° de Expediente</label>
                <input type="number" name="file_number" id="file_number" placeholder="N° de Expediente" class="form-control" value="{{ ($actionplan && $actionplan->medical) ? $actionplan->medical->file_number : '' }}" min="0">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Referido por:</label>
                <input type="text" name="referred_by" id="referred_by" placeholder="Referido por" class="form-control" value="{{ ($actionplan && $actionplan->medical) ? $actionplan->medical->referred_by : '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <label>¿ Tiene Diagnóstico ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="has_diagnosis" id="has_diagnosis" onchange="handleSwitch(this,'diag')" {{ isset($actionplan->medical) && isset($actionplan->medical->has_diagnosis) ? ($actionplan->medical->has_diagnosis ? 'checked' : '') : '' }} />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div id="diag" class="col-md-6" style="display:none">
            <div class="form-group">
                <label for="">Diagnóstico</label>
                <textarea name="diagnosis" id="diagnosis" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->medical) ? $actionplan->medical->diagnosis : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Motivo de la Consulta</label>
                <textarea name="reason_for_consultation" id="reason_for_consultation" rows="2" class="form-control" required>{{ ($actionplan && $actionplan->medical) ? $actionplan->medical->reason_for_consultation : '' }}</textarea>
            </div>
        </div>
        <div class="col-md-3">
            <label>¿ Recibe Tratamiento Médico ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="medical_treatment" id="medical_treatment" {{ isset($actionplan->medical) && isset($actionplan->medical->medical_treatment) ? ($actionplan->medical->medical_treatment ? 'checked' : '') : '' }} />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
    </div>
    <div class="col-12 d-flex justify-content-end mt-5">
        <button type="button" class="btn btn-light-success font-weight-bold mr-1 mb-1 btnSaveAttentions">Guardar</button>
    </div>
</form>