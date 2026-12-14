<form action="" id="formSocioEconomico">
    <h4 class="mb-10 font-weight-bold text-dark">¿ LA FAMILIA REQUIERE INFORME SOCIOECONÓMICO ?</h4>
    <div class="col-md-2 hide">
        <input class="form-control interview_id" type="hidden" name="gf_interview_id" id="gf_interview_id_et">
        <input class="form-control" type="hidden" name="gfam_pcd_advice_id" id="gfam_pcd_advice_id_et" value="{{ optional($gfampcdadvices)->id  }}">
        <input type="hidden" name="user_id" id="user_id_et" value="{{Auth::user()->id}}">
        <input type="hidden" name="id" id="socioEconomicId" class="gf_socioeconomic_id" value="{{ optional($socioeconomic)->id }}">
    </div>
    <div class="col-md-3">
        <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;">
            <label style="width:71px;margin-right:-10px" class="col-2">No</label>
            <label>
                <input type="checkbox" name="is_required_socioeconomic_report" id="is_required_socioeconomic_report" onchange="handleSwitch(this,'socio')" {{ isset($socioeconomic) && isset($socioeconomic->is_required_socioeconomic_report) ? ($socioeconomic->is_required_socioeconomic_report ? 'checked' : '') : '' }} />
                <span></span>
            </label>
            <label class="col-3">Si</label>
        </span>
    </div>
    <div class="row" id="socio" style="display: none;">
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Fecha</label>
                <input type="date" class="form-control  form-control-lg" name="evaluation_date" id="evaluation_date" placeholder="Fecha" value="{{ optional($socioeconomic)->evaluation_date }}" required>
            </div>
        </div>
        <div class="col-md-9">
            <div class="form-group fv-plugins-icon-container">
                <label>Motivo de la Remisión</label>
                <textarea rows="2" type="text" class="form-control  form-control-lg" name="reason_referral" id="reason_referral" placeholder="Motivo de la Remisión" value="" required>{{ optional($socioeconomic)->reason_referral }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group fv-plugins-icon-container">
                <label>Área Socio Familiar (Área Socioafectivas) </label>
                <textarea rows="2" type="text" class="form-control  form-control-lg" name="socio_family_area" id="socio_family_area" placeholder="Área Socio Familiar" value="" required>{{ optional($socioeconomic)->socio_family_area }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group fv-plugins-icon-container">
                <label>Área Médico Social (Sexualidad)</label>
                <textarea rows="2" type="text" class="form-control  form-control-lg" name="socio_medical_area" id="socio_medical_area" placeholder="Área Médico Social" value="" required>{{ optional($socioeconomic)->socio_medical_area }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group fv-plugins-icon-container">
                <label>Área SocioEconómica</label>
                <textarea rows="2" type="text" class="form-control  form-control-lg" name="socio_economic_area" id="socio_economic_area" placeholder="Área SocioEconómica" value="" required>{{ optional($socioeconomic)->socio_economic_area }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group fv-plugins-icon-container">
                <label>Área Físico Ambiental</label>
                <textarea rows="2" type="text" class="form-control  form-control-lg" name="socio_physical_environmental" id="socio_physical_environmental" placeholder="Área Físico Ambiental" value="" required>{{ optional($socioeconomic)->socio_physical_environmental }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group fv-plugins-icon-container">
                <label>Área de Recreación y Esparcimiento</label>
                <textarea rows="2" type="text" class="form-control  form-control-lg" name="socio_recreation_leisure_area" id="socio_recreation_leisure_area" placeholder="Área de Recreación y Esparcimiento" value="" required>{{ optional($socioeconomic)->socio_physical_environmental }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group fv-plugins-icon-container">
                <label>Conclusiones</label>
                <textarea type="text" class="form-control  form-control-lg" name="conclusion" id="conclusion" placeholder="Conclusiones" value="" required>{{ optional($socioeconomic)->conclusion }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group fv-plugins-icon-container">
                <label>Recomendaciones</label>
                <textarea type="text" class="form-control  form-control-lg" name="recommendations" id="recommendations" placeholder="Recomendaciones" value="" required>{{ optional($socioeconomic)->recommendations }}</textarea>
            </div>
        </div>
    </div>
</form>