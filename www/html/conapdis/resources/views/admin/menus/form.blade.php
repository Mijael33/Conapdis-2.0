<div class="card">
    <div class="card-body">
        <div class="form-row">
            <div class="col-md-12">
                <label for="">Nombre del Menú</label>
                <input type="text" name="name" id="name" class="form-control" value="{{$obj->name}}">
            </div>
            <div class="col-md-12">
                <label for="">Descripción</label>
                <textarea name="description" id="description" class="form-control">{{$obj->description}}</textarea>
            </div>
        </div>
    </div>
</div>
