<form action="" id="formInformeSocial">
    <h4 class="mb-10 font-weight-bold text-dark">¿LA FAMILIA REQUIERE INFORME SOCIAL?</h4>
    <div class="col-md-2 hide">
        <input class="form-control interview_id" type="hidden" name="gf_interview_id" id="gf_interview_id_et">
        <input class="form-control" type="hidden" name="gfam_pcd_advice_id" id="gfam_pcd_advice_id_et" value="{{ optional($gfampcdadvices)->id  }}">
        <input type="hidden" name="user_id" id="user_id_et" value="{{Auth::user()->id}}">
        <input type="hidden" name="id" id="socialReportId" class="gf_social_report_id" value="{{ optional($socialreport)->id  }}">
    </div>
    <div class="col-md-3">
        <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;">
            <label style="width:71px;margin-right:-10px" class="col-2">No</label>
            <label>
                <input type="checkbox" name="is_required_social_report" id="is_required_social_report" onchange="handleSwitch(this,'informe')" {{ isset($socialreport) && isset($socialreport->is_required_social_report) ? ($socialreport->is_required_social_report ? 'checked' : '') : '' }} />
                <span></span>
            </label>
            <label class="col-3">Si</label>
        </span>
    </div>
    <div id="informe" class="row" style="display: none;">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group fv-plugins-icon-container">
                    <label>Dimensión Familiar:</label>
                    <textarea rows="2" type="text" class="form-control  form-control-lg" name="dimensions_familiar" id="dimensions_familiar" placeholder="Aspectos Importantes" required>{{ optional($socialreport)->dimensions_familiar }}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group fv-plugins-icon-container">
                    <label>Dimensión de Salud:</label>
                    <textarea rows="2" type="text" class="form-control  form-control-lg" name="dimensions_salud" id="dimensions_salud" placeholder="Aspectos Importantes" required>{{ optional($socialreport)->dimensions_salud }}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group fv-plugins-icon-container">
                    <label>Dimensión Habitacional:</label>
                    <textarea rows="2" type="text" class="form-control  form-control-lg" name="dimensions_habitacional" id="dimensions_habitacional" placeholder="Aspectos Importantes" required>{{ optional($socialreport)->dimensions_habitacional }}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group fv-plugins-icon-container">
                    <label>Dimensión Educativa:</label>
                    <textarea rows="2" type="text" class="form-control  form-control-lg" name="dimensions_educativa" id="dimensions_educativa" placeholder="Aspectos Importantes" required>{{ optional($socialreport)->dimensions_educativa }}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group fv-plugins-icon-container">
                    <label>Dimensión Económica:</label>
                    <textarea rows="2" type="text" class="form-control  form-control-lg" name="dimensions_economica" id="dimensions_economica" placeholder="Aspectos Importantes" required>{{ optional($socialreport)->dimensions_economica }}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group fv-plugins-icon-container">
                    <label>Recomendaciones:</label>
                    <textarea rows="2" type="text" class="form-control  form-control-lg" name="recommendations" id="recommendations" placeholder="Aspectos Importantes" required>{{ optional($socialreport)->recommendations }}</textarea>
                </div>
            </div>
        </div>
    </div>
</form>