<form action="" id="formInterview">
    <h3>DATOS DE LA MADRE</h3>
    <div class="col-md-2 hide">
        <input class="form-control" type="hidden" name="gfam_pcd_advice_id" value="{{ optional($gfampcdadvices)->id  }}">
        <input type="hidden" name="user_id" value="{{Auth::user()->id}}">
        <input type="hidden" name="id" id="interviewId" value="{{ optional($initialinterview)->id }}" class="interview_id">

    </div>
    <div class="row">
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Nombre y Apellido</label>
                <input type="text" class="form-control  form-control-lg" name="mom_names" id="mom_names" placeholder="Nombres y Apellidos" value="{{ ($gfamattendance && $gfamattendance->sexo_id == 2) ? ($gfamattendance->first_name . ' ' . $gfamattendance->last_name) : optional($initialinterview)->mom_names }}">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Fecha de Nacimiento</label>
                <input type="date" class="form-control  form-control-lg" name="mom_birthdate" id="mom_birthdate" placeholder="Fecha de Nacimiento" value="{{ ($gfamattendance && $gfamattendance->sexo_id == 2) ? $gfamattendance->birthdate : optional($initialinterview)->mom_birthdate }}">
            </div>
        </div>
        <div class="col-md-3">
            <label for="">Cédula</label>
            <input type="text" class="form-control  form-control-lg cedula" name="mom_identity_card" id="mom_identity_card" placeholder="99999999" min="0" value="{{ ($gfamattendance && $gfamattendance->sexo_id == 2) ? $gfamattendance->identity_card : optional($initialinterview)->mom_identity_card }}">
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Sexo</label>
                <select type="text" class="form-control  form-control-lg" name="mom_sexo_id" id="mom_sexo_id" placeholder="Sexo">
                    <option value="">Seleccione</option>
                    @foreach($genders as $sex)
                    <option value="{{ $sex->id }}" {{ ($gfamattendance && $gfamattendance->sexo_id == 2 && $gfamattendance->sexo_id == $sex->id) ? 'selected' : (optional($initialinterview)->mom_sexo_id == $sex->id ? 'selected' : '') }}>{{ $sex->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <label>Tiene Discapacidad ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="have_discapacidad_mom" id="have_discapacidad_mom" onchange="handleSwitchModify(this,'disc')" {{ isset($initialinterview) && isset($initialinterview->have_discapacidad_mom) ? ($initialinterview->have_discapacidad_mom ? 'checked' : '') : '' }} />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div class="col-md-3 disc" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Tipo de Discapacidad General</label>
                <select type="select" class="form-control  form-control-lg specific" name="mom_discapacidad_id" id="mom_discapacidad_id" data-value="mom_discapacidad_especifica_id" data-endpoint="get_discapacidad_especifica">
                    <option value="">Seleccione...</option>
                    @foreach($Tipodiscapacidad as $tipo)
                    <option value="{{ $tipo->id }}" {{ optional($initialinterview)->mom_discapacidad_id == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                    @endforeach
                </select>
                <div class="fv-plugins-message-container"></div>
            </div>
        </div>
        <div class="col-md-3 disc" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Tipo de Discapacidad Específica</label>
                <select name="mom_discapacidad_especifica_id" id="mom_discapacidad_especifica_id" class="form-control form-control-lg">

                </select>
                <div class="fv-plugins-message-container"></div>
            </div>
        </div>
        <div class="col-md-3 disc" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Grado de Discapacidad</label>
                <select type="select" name="mom_grade_discapacidad_id" id="mom_grade_discapacidad_id" class="form-control  form-control-lg">
                    <option value="">Seleccione...</option>
                    @foreach($gradosdiscapacidad as $grado)
                    <option value="{{ $grado->id }}" {{ optional($initialinterview)->mom_grade_discapacidad_id == $grado->id ? 'selected' : '' }}>{{ $grado->nombre }}</option>
                    @endforeach
                </select>
                <div class="fv-plugins-message-container"></div>
            </div>
        </div>
        <div class="col-md-3">
            <label>ES UN CUIDADOR ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="mom_is_caregiver" id="is_carigiver_mom" onchange="handleSwitchCaregiver(this,'cuidador','mom')" {{ isset($initialinterview) && isset($initialinterview->mom_is_caregiver) ? ($initialinterview->mom_is_caregiver ? 'checked' : '') : '' }} />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
    </div>
    <hr>
    <h3>DATOS DEL PADRE</h3>
    <div class="row">
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Nombre y Apellido</label>
                <input type="text" class="form-control  form-control-lg" name="dad_names" id="dad_names" placeholder="Nombres y Apellidos" value="{{ ($gfamattendance && $gfamattendance->sexo_id != 2) ? ($gfamattendance->first_name . ' ' . $gfamattendance->last_name) : optional($initialinterview)->dad_names }}">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Fecha de Nacimiento</label>
                <input type="date" class="form-control  form-control-lg" name="dad_birthdate" id="dad_birthdate" placeholder="Fecha de Nacimiento" value="{{ ($gfamattendance && $gfamattendance->sexo_id != 2) ? $gfamattendance->birthdate : optional($initialinterview)->dad_birthdate }}">
            </div>
        </div>
        <div class="col-md-3">
            <label for="">Cédula</label>
            <input type="text" class="form-control  form-control-lg cedula" name="dad_identity_card" id="dad_identity_card" placeholder="99999999" value="{{ ($gfamattendance && $gfamattendance->sexo_id != 2) ? $gfamattendance->identity_card : optional($initialinterview)->dad_identity_card }}">
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Sexo</label>
                <select type="text" class="form-control  form-control-lg" name="dad_sexo_id" id="dad_sexo_id" placeholder="Institución" value="">
                    <option value="">Seleccione</option>
                    @foreach($genders as $sex)
                    <option value="{{ $sex->id }}" {{ ($gfamattendance && $gfamattendance->sexo_id != 2 && $gfamattendance->sexo_id == $sex->id) ? 'selected' : (optional($initialinterview)->dad_sexo_id == $sex->id ? 'selected' : '') }}>{{ $sex->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <label>Tiene Discapacidad ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="have_discapacidad_dad" id="have_discapacidad_dad" onchange="handleSwitchModify(this,'disc_dad')" {{ isset($initialinterview) && isset($initialinterview->have_discapacidad_dad) ? ($initialinterview->have_discapacidad_dad ? 'checked' : '') : '' }} />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div class="col-md-3 disc_dad" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Tipo de Discapacidad General</label>
                <select type="select" class="form-control  form-control-lg specific" name="dad_discapacidad_id" id="dad_discapacidad_id" data-value="dad_discapacidad_especifica_id" data-endpoint="get_discapacidad_especifica">
                    <option value="">Seleccione...</option>
                    @foreach($Tipodiscapacidad as $tipo)
                    <option value="{{ $tipo->id }}" {{ optional($initialinterview)->dad_discapacidad_id == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                    @endforeach
                </select>
                <div class="fv-plugins-message-container"></div>
            </div>
        </div>
        <div class="col-md-3 disc_dad" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Tipo de Discapacidad Específica</label>
                <select name="dad_discapacidad_especifica_id" id="dad_discapacidad_especifica_id" class="form-control form-control-lg">

                </select>
                <div class="fv-plugins-message-container"></div>
            </div>
        </div>
        <div class="col-md-3 disc_dad" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Grado de Discapacidad</label>
                <select type="select" name="dad_grade_discapacidad_id" id="dad_grade_discapacidad_id" class="form-control  form-control-lg">
                    <option value="">Seleccione...</option>
                    @foreach($gradosdiscapacidad as $grado)
                    <option value="{{ $grado->id }}" {{ optional($initialinterview)->dad_grade_discapacidad_id == $grado->id ? 'selected' : '' }}>{{ $grado->nombre }}</option>
                    @endforeach
                </select>
                <div class="fv-plugins-message-container"></div>
            </div>
        </div>
        <div class="col-md-3">
            <label>ES UN CUIDADOR ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="dad_is_caregiver" id="is_carigiver_dad" onchange="handleSwitchCaregiver(this,'cuidador','dad')" {{ isset($initialinterview) && isset($initialinterview->dad_is_caregiver) ? ($initialinterview->dad_is_caregiver ? 'checked' : '') : '' }} />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
    </div>
    <hr>

    <div id="cuidador" class="row ml-2">
        <div class="col-md-12">
            <h3>DATOS DEL CUIDADOR</h3>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Nombre y Apellido</label>
                <input type="text" class="form-control  form-control-lg" name="caregiver_names" id="caregiver_names" placeholder="Nombres y Apellidos" value="{{ optional($initialinterview)->caregiver_names }}">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Fecha de Nacimiento</label>
                <input type="date" class="form-control  form-control-lg" name="caregiver_birthdate" id="caregiver_birthdate" placeholder="Fecha de Nacimiento" value="{{ optional($initialinterview)->caregiver_birthdate }}">
            </div>
        </div>
        <div class="col-md-3">
            <label for="">Cédula</label>
            <input type="text" class="form-control  form-control-lg cedula" name="caregiver_identity_card" id="caregiver_identity_card" placeholder="99999999" value="{{ optional($initialinterview)->caregiver_identity_card }}">
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Sexo</label>
                <select type="text" class="form-control  form-control-lg" name="caregiver_sexo_id" id="caregiver_sexo_id" placeholder="Institución" value="">
                    <option value="">Seleccione</option>
                    @foreach($genders as $sex)
                    <option value="{{ $sex->id }}" {{ optional($initialinterview)->caregiver_sexo_id == $sex->id ? 'selected' : '' }}>{{ $sex->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <label>Tiene Discapacidad ?</label>
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;width:270px;">
                <label style="width:71px;margin-right:-10px" class="col-2">No</label>
                <label>
                    <input type="checkbox" name="have_discapacidad_caregiver" id="have_discapacidad_caregiver" onchange="handleSwitchModify(this,'disc_caregiver')" {{ isset($initialinterview) && isset($initialinterview->have_discapacidad_caregiver) ? ($initialinterview->have_discapacidad_caregiver ? 'checked' : '') : '' }} />
                    <span></span>
                </label>
                <label class="col-3">Si</label>
            </span>
        </div>
        <div class="col-md-3 disc_caregiver" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Tipo de Discapacidad General</label>
                <select type="select" class="form-control  form-control-lg specific" name="caregiver_discapacidad_id" id="caregiver_discapacidad_id" data-value="caregiver_discapacidad_especifica_id" data-endpoint="get_discapacidad_especifica">
                    <option value="">Seleccione...</option>
                    @foreach($Tipodiscapacidad as $tipo)
                    <option value="{{ $tipo->id }}" {{ optional($initialinterview)->caregiver_discapacidad_id == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                    @endforeach
                </select>
                <div class="fv-plugins-message-container"></div>
            </div>
        </div>
        <!-- <div class="col-md-3 disc_caregiver" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Tipo de Discapacidad Específica</label>
                <select name="caregiver_discapacidad_especifica_id" id="caregiver_discapacidad_especifica_id" class="form-control form-control-lg">

                </select>
                <div class="fv-plugins-message-container"></div>
            </div>
        </div> -->
        <div class="col-md-3 disc_caregiver" style="display: none;">
            <div class="form-group fv-plugins-icon-container">
                <label>Grado de Discapacidad</label>
                <select type="select" name="caregiver_grade_discapacidad_id" id="caregiver_grade_discapacidad_id" class="form-control  form-control-lg">
                    <option value="">Seleccione...</option>
                    @foreach($gradosdiscapacidad as $grado)
                    <option value="{{ $grado->id }}" {{ optional($initialinterview)->caregiver_grade_discapacidad_id == $grado->id ? 'selected' : '' }}>{{ $grado->nombre }}</option>
                    @endforeach
                </select>
                <div class="fv-plugins-message-container"></div>
            </div>
        </div>
    </div>
</form>