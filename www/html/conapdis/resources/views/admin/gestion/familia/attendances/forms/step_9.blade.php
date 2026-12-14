<form action="" id="formResult">
    <h4 class="mb-10 font-weight-bold text-dark">¿EL CASO SERÁ LLEVADO A DISCUSIÓN POR EL EQUIPO INTERDISCIPLINARIO?</h4>
    <div class="col-md-2 hide">
        <input class="form-control interview_id" type="hidden" name="gf_interview_id" id="gf_interview_id_et">
        <input class="form-control" type="hidden" name="gfam_pcd_advice_id" id="gfam_pcd_advice_id_et" value="{{ optional($gfampcdadvices)->id  }}">
        <input type="hidden" name="user_id" id="user_id_et" value="{{Auth::user()->id}}">

    </div>
    <div class="col-md-3">
        <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;">
            <label style="width:71px;margin-right:-10px" class="col-2">No</label>
            <label>
                <input type="checkbox" name="is_required_team_discussion" id="discusion" onchange="handleSwitchEspecialistas(this, 'especialistas')" {{ isset($resultcase) && isset($resultcase->is_required_team_discussion) ? ($resultcase->is_required_team_discussion ? 'checked' : '') : '' }} />
                <span></span>
            </label>
            <label class="col-3">Si</label>
        </span>
    </div>
    <div class="col-md-12">
        <div class="col-md-3" id="input_motivo">
            <div class="form-group fv-plugins-icon-container">
                <label>Motivo</label>
                <input type="text" class="form-control  form-control-lg" name="motive_interdisciplinario" id="motive_interdisciplinario" placeholder="Motivo Interdisciplinario" value="{{ optional($resultcase)->motive_interdisciplinario }}">
            </div>
        </div>
        <br><br>
    </div>
    <div id="especialistas" class="row" style="display: none;margin-top: -53px;padding: 38px;">
    <div class="col-md-12">
        <label>Conclusiones y Recomendaciones:</label>
        <textarea class="form-control  form-control-lg" name="conclusion" id="conclusion">{{ optional($resultcase)->conclusion }}</textarea>
    </div>
    <!-- <h5><strong>Indicar la atención Individual por Especialistas:</strong> </h5><br>

    @php $i = 1; @endphp
    @foreach($especialidades as $index => $especialidad)

    <div class="asignar d-flex mb-3">
        <div class="title_esp mr-10">
            <p class=""><strong>{{ $especialidad }}:</strong></p>
        </div>
        <div class="switch_select mr-10" style="margin-top:-7px">
            <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;">
                <label>No</label>
                <label>
                    <input type="checkbox" name="tsocial" id="tsocial" onchange="handleSwitchEspecialistasBtn(this, 'btn_select_{{$i}}')" />
                    <span></span>
                </label>
                <label>Si</label>
            </span>
        </div>
        <div class="btn_select" id="btn_select_{{$i}}" style="display: none;">
            <button type="button" class="btn btn-light-success btn-xs font-weight-bold mr-1 mb-1" id="btn_{{$i}}" onclick="comboBoxEspecialista('{{ $index }}')" data-toggle="modal" data-target="#mCRUDTerapista">
                Asignar Especialista
            </button>
        </div>
    </div>
    @php $i++; @endphp
    @endforeach -->

</div>
</form>
