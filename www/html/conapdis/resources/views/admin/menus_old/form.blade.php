<div class="card">
    <div class="card-body">
        <div class="form-row">
            <div class="col-md-4">
                <label for="">Título</label>
                <input type="text" name="title" id="title" class="form-control" value="{{$obj->title}}">
            </div>
            <div class="col-md-4">
                <label for="">Página</label>
                <input type="text" name="page" id="page" class="form-control" value="{{$obj->page}}">
            </div>
            <div class="col-md-4">
                <label for="">Roles</label>
                <select name="roles[]" id="roles" class="form-control form-control-solid form-control-lg select2" multiple>
                    @foreach($roles as $id => $rol)
                    <option value="{{ $id }}" {{ in_array($id,  $roles ?? []) ? 'selected' : '' }}>{{ $rol }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="">Menú Padre</label>
                <input type="text" name="parent_id" id="parent_id" class="form-control" value="{{$obj->parent_id}}">
            </div>
            <div class="col-md-4">
                <label for="">Orden</label>
                <input type="text" name="order" id="order" class="form-control" value="{{$obj->order}}">
            </div>
            <div class="col-md-4">
                <label for="">Status</label>
                <select name="active" id="active" class="form-control select" value="{{$obj->active}}">
                    <option value="1" {{($obj->active == 1) ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{($obj->active == 0) ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>
        </div>
    </div>
</div>
