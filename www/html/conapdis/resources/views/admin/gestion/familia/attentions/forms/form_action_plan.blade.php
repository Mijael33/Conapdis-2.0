<form id="formCRUD" method="POST">
    @csrf
    <div class="form-row">
        <div class="col-md-3" hidden>
            <div class="form-group hide">
                <label for="">Id</label>
                <input type="hidden" name="id" id="id" placeholder="Id" class="form-control" value="{{ optional($actionplan)->id }}">
                <input type="hidden" name="gfam_pcd_advices_id" placeholder="Id" class="form-control" value="{{ ($id) }}">
                <input type="hidden" name="tab" id="tab1" placeholder="Id" class="form-control" value="tab1">
                <input type="hidden" name="user_id" class="form-control " value="{{$userId}}">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Situación Problema o solicitud realizada</label>
                <textarea name="problem_situation" id="problem_situation" rows="2" class="form-control">{{ optional($actionplan)->problem_situation }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Objetivo General por especialista</label>
                <textarea name="general_objective" id="general_objective" rows="2" class="form-control">{{ optional($actionplan)->general_objective }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Objetivos Específicos por especialista</label>
                <textarea name="specific_objectives" id="specific_objectives" rows="2" class="form-control">{{ optional($actionplan)->specific_objectives }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Estrategias o Acciones realizadas por especialista</label>
                <textarea name="strategies_actions" id="strategies_actions" rows="2" class="form-control">{{ optional($actionplan)->strategies_actions }}</textarea>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="">Acciones a realizar por especialista</label>
                <textarea name="actions_to_perform" id="actions_to_perform" rows="2" class="form-control">{{ optional($actionplan)->actions_to_perform }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Conducta Meta por especialista</label>
                <textarea name="target_behavior" id="target_behavior" rows="2" class="form-control">{{ optional($actionplan)->target_behavior }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Observaciones del especialista</label>
                <textarea name="observations" id="observations" rows="2" class="form-control">{{ optional($actionplan)->observations }}</textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Responsable : </label>
                <input type="text" name="responsible" id="responsible" placeholder="Responsable" class="form-control" value="{{ optional($actionplan)->responsible }}">
            </div>
        </div>
    </div>
    <div class="col-12 d-flex justify-content-end mt-5">
        <button type="button" class="btn btn-light-success font-weight-bold mr-1 mb-1 btnSaveAttentions">Guardar</button>
    </div>
</form>