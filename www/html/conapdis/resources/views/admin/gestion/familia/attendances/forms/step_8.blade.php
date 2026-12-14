<form action="" id="formSocialGrupoFamiliar">
    <h4 class="mb-10 font-weight-bold text-dark">DATOS DEL GRUPO FAMILIAR</h4>
    <div class="col-md-2 hide">
        <input class="form-control gf_social_report_id" type="hidden" name="gf_social_report_id" id="gf_social_report_id">
        <input type="hidden" name="user_id" id="user_id_et" value="{{Auth::user()->id}}">
        <input class="form-control" type="hidden" name="id" id="socialGrupoFamilyId">
    </div>
    <div class="row">
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Nombre</label>
                <input type="text" class="form-control  form-control-lg" name="first_name" id="first_name_family" placeholder="Nombres" value="" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Apellido</label>
                <input type="text" class="form-control  form-control-lg" name="last_name" id="last_name_family" placeholder="Apellidos" value="" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Edad</label>
                <input type="number" class="form-control  form-control-lg" name="age" id="age" placeholder="Edad" min="1" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Sexo</label>
                <select type="text" class="form-control  form-control-lg" name="sexo_id" id="sexo_id_family" placeholder="Sexo" value="" required>
                    <option value="">Seleccione</option>
                    @foreach($genders as $sex)
                    <option value="{{ $sex->id }}">{{ $sex->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Parentesco</label>
                <input type="text" class="form-control  form-control-lg" name="relationship" id="relationship_family" placeholder="Parentesco" value="" required>
            </div>
        </div>
        <div class="col-md-3">
            <label>Tiene Discapacidad ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="receive_medical_treatment" id="receive_medical_treatment" onchange="handleSwitchFiveStep(this,'ten_disc','reqid')" {{ isset($medical) && isset($medical->receive_medical_treatment) ? ($medical->receive_medical_treatment ? 'checked' : '') : '' }} />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div id="ten_disc" class="col-md-3" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Tipo de Discapacidad</label>
                <select type="select" class="form-control  form-control-lg reqid" name="tipo_discapacidad_id" id="tipo_discapacidad_id_family" required>
                    <option value="">Seleccione...</option>
                    @foreach($Tipodiscapacidad as $tipo)
                    <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                    @endforeach
                </select>
                <div class="fv-plugins-message-container"></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Ocupación</label>
                <input type="text" class="form-control  form-control-lg" name="occupation" id="occupation" placeholder="Ocupación" value="" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container mt-7">
                <button class="btn btn-light-info font-weight-bolder text-uppercase px-9 py-4" id="addfamilygroupReport" data-value="btnfamilygroupReport"><i class="flaticon2-plus"></i></button>
            </div>
        </div>
    </div>
</form>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <table class="display table table-striped table-bordered" style="width:100%" id="table-familygroupReport">

                </table>
            </div>
        </div>
    </div>
</div>