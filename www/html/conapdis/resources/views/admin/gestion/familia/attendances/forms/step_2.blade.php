<form id="formMedical">
    <div class="row ml-2">
        <h3>DATOS MÉDICOS DE LA PCD</h3>
        <div class="hide">
            <input type="hidden" name="gf_interview_id" class="interview_id" id="interview_id_medical">
            <input class="form-control" type="hidden" name="gfam_pcd_advice_id" value="{{ optional($gfampcdadvices)->id  }}">
            <input type="hidden" name="user_id" value="{{Auth::user()->id}}">
            <input type="hidden" name="id" id="medicalId" class="medical_id" value="{{ $medical->id ?? '' }}">
        </div>
        <div class="col-md-12">
            <div class="form-group fv-plugins-icon-container">
                <label>Diagnóstico</label>
                <textarea class="form-control" name="medical_diagnosis" id="medical_diagnosis" rows="3" required>{{ optional($medical)->medical_diagnosis }}</textarea>
            </div>
        </div>

        <div class="col-md-3">
            <label>Recibe tratamiento Médico ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="receive_medical_treatment" id="receive_medical_treatment" onchange="handleSwitchChange(this,'who')" {{ isset($medical) && isset($medical->receive_medical_treatment) ? ($medical->receive_medical_treatment ? 'checked' : '') : '' }} />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div id="who" class="col-md-3" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Cuál Tratamiento Recibe ?</label>
                <input type="text" class="form-control  form-control-lg" name="medical_treatment" id="medical_treatment" placeholder="Tratamiento" value="{{ optional($medical)->medical_treatment }}">
            </div>
        </div>
        <div class="col-md-3">
            <label>Recibe rehabilitación ?</label><br>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="receive_rehabilitation" id="receive_rehabilitation" onchange="handleSwitchChange(this,'where')" {{ isset($medical) && isset($medical->receive_rehabilitation) ? ($medical->receive_rehabilitation ? 'checked' : '') : '' }} />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div id="where" class="col-md-3" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Lugar donde Recibe ?</label>
                <input type="text" class="form-control  form-control-lg" name="place_rehabilitation" id="place_rehabilitation" placeholder="Lugar donde Recibe" value="{{ optional($medical)->place_rehabilitation }}">
            </div>
        </div>
        <div class="col-md-3">
            <label>Posee Certificado de PCD ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="has_pcd_certificate" id="has_pcd_certificate" onchange="handleSwitchChange(this,'pcd')" {{ isset($medical) && isset($medical->has_pcd_certificate) ? ($medical->has_pcd_certificate ? 'checked' : '') : '' }} />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div id="pcd" class="col-md-3" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>N° de Certificado</label>
                <input type="number" class="form-control  form-control-lg" name="certificate_number" id="certificate_number" placeholder="N° de Certificado" required min="1" value="{{ optional($medical)->certificate_number }}">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Tipo de Discapacidad General</label>
                <select type="select" class="form-control  form-control-lg specific" name="tipo_discapacidad_general_id" id="tipo_discapacidad_id" data-value="tipo_discapacidad_especifica_id" data-endpoint="get_discapacidad_especifica" required>
                    <option>Seleccione...</option>
                    @foreach($Tipodiscapacidad as $tipo)
                    <option value="{{ $tipo->id }}" {{ optional($medical)->tipo_discapacidad_general_id == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                    @endforeach
                </select>
                <div class="fv-plugins-message-container"></div>
            </div>
        </div>
        <!--  <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Tipo de Discapacidad Específica</label>
                <select name="tipo_discapacidad_especifica_id" id="tipo_discapacidad_especifica_id" class="form-control form-control-lg">

                </select>
                <div class="fv-plugins-message-container"></div>
            </div>
        </div> -->
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Grado de Discapacidad</label>
                <select type="select" name="grado_discapacidad_id" id="grado_discapacidad_id" class="form-control  form-control-lg" required>
                    <option>Seleccione...</option>
                    @foreach($gradosdiscapacidad as $grado)
                    <option value="{{ $grado->id }}" {{ optional($medical)->grado_discapacidad_id == $grado->id ? 'selected' : '' }}>{{ $grado->nombre }}</option>
                    @endforeach
                </select>
                <div class="fv-plugins-message-container"></div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group fv-plugins-icon-container">
                <label>Antecedentes de la situación (Motivo de porque adquirió la discapacidad)</label>
                <textarea class="form-control" name="background_situation" id="background_situation" rows="3" required>{{ optional($medical)->background_situation }}</textarea>
            </div>
        </div>
    </div>
</form>