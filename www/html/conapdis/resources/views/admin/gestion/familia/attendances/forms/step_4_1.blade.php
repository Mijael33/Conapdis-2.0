<form id="formSocioFamiliar">
    <h4 class="mb-10 font-weight-bold text-dark">DATOS SOCIOFAMILIARES (Grupo Familiar de las personas que viven el hogar) </h4>
    <div class="col-md-2 hide">
        <input class="form-control interview_id" type="hidden" name="gf_interview_id" id="gf_interview_id_et">
        <input class="form-control" type="hidden" name="gfam_pcd_advice_id" id="gfam_pcd_advice_id_et" value="{{ optional($gfampcdadvices)->id  }}">
        <input type="hidden" name="user_id" id="user_id_et" value="{{Auth::user()->id}}">
        <input class="form-control" type="hidden" name="id" id="sociofamily_id" class="sociofamily_id" value="{{ optional($sociofamily)->id }}">

    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group fv-plugins-icon-container">
                <label>Aspectos Importantes a resaltar en la relación familiar paréntesis (Existencia de vicios, violencia, depresión)</label>
                <textarea rows="2" type="text" class="form-control  form-control-lg" name="important_aspects" id="important_aspects" placeholder="Aspectos Importantes" required>{{ optional($sociofamily)->important_aspects }}</textarea>
            </div>
        </div>
    </div>
    <h4 class="mb-10 font-weight-bold text-dark">¿ EL CASO REQUIERE VISITA AL MEDIO INTIMO FAMILIAR ?</h4>
    <div class="col-md-3">
        <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;">
            <label style="width:71px;margin-right:-10px" class="col-2">No</label>
            <label>
                <input type="checkbox" name="is_required_intimate_family" id="is_required_intimate_family" onchange="handleSwitch(this,'family')" {{ isset($sociofamily) && isset($sociofamily->is_required_intimate_family) ? ($sociofamily->is_required_intimate_family ? 'checked' : '') : '' }} />
                <span></span>
            </label>
            <label class="col-3">Si</label>
        </span>
    </div>
    <div id="family" class="row" style="display: none;">
        <div class="col-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Fecha</label>
                <input type="date" class="form-control  form-control-lg" name="visit_date" id="visit_date" placeholder="Fecha" value="{{ optional($sociofamily)->visit_date }}">
            </div>
        </div>
        <div class="col-9">
            <div class="form-group fv-plugins-icon-container">
                <label>Motivo</label>
                <textarea rows="2" type="text" class="form-control  form-control-lg" name="motive" id="motive" placeholder="Motivo">{{ optional($sociofamily)->motive }}</textarea>
            </div>
        </div>
    </div>
</form>