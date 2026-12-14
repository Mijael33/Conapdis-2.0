<div class="modal" id="mCRUDREGISTER">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title title"></h4>
                <button type="button" class="close" data-dismiss="modal" >&times;</button>
            </div>
            <form id="formCRUDREGISTER" role="form">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="hide">
                            <div class="form-group hide">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}" id="token"/>
                                <input type="hidden" name="task_id" id="task_id" value="" />
                                <input type="hidden" name="id" id="id" value="" />
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="required" for="name">{{ trans('cruds.task.fields.first_name') }}</label>
                                <input class="form-control" type="text" name="first_name" id="first_name"  required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="required" for="status_id">{{ trans('cruds.task.fields.last_name') }}</label>
                                <input class="form-control" type="text" name="last_name" id="last_name" value="{{ old('last_name', '') }}" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group md-form">
                                <label for="start_time">{{ trans('cruds.task.fields.sex') }}</label>
                            <select name="sex" id="sex" class="form-control">
                                    <option value="M">Masculino</option>
                                    <option value="F">Femenino</option>
                            </select>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>{{ trans('cruds.task.fields.age') }}</label>
                                <input class="form-control"  type="number"  name="age" id="age" value="{{ old('age', '') }}" pattern="[0-9]+" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>{{ trans('cruds.task.fields.phone') }}</label>
                                <input class="form-control" type="number"  name="phone" id="phone" value="{{ old('phone', '') }}" pattern="[0-9]+" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label >{{ trans('cruds.task.fields.identification_card') }}</label>
                                <input class="form-control" type="number"  name="identification_card" id="identification_card" value="{{ old('identification_card', '') }}" pattern="[0-9]+" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group md-form">
                                <label for="start_time">{{ trans('cruds.task.fields.disability') }}</label>
                            <select name="disability" id="disability" class="form-control">
                                    <option value="si">Si</option>
                                    <option value="no">No</option>
                            </select>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group md-form">
                                <label for="start_time">{{ trans('cruds.task.fields.politics_peas') }}</label>
                            <select name="politics_peas" id="politics_peas" class="form-control">
                                    <option value="si">Si</option>
                                    <option value="no">No</option>
                            </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label>{{ trans('cruds.task.fields.observation') }}</label>
                                <textarea class="form-control" name="observation" id="observation" cols="20" rows="1"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input class="btn btn-primary" id="btSaveCompetitor" value="" />
                    <button type="button" class="btn btn-danger"  data-dismiss="modal" >Cerrar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<style>
    #btSaveCompetitor{
        width: 66px;
    }
</style>
