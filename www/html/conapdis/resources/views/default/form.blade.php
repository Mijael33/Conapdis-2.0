<div class="form-row">
    <div class="col-md-4">
        <input type="text" name="first_name" placeholder="Nombre" class="form-control" value="{{ $obj->first_name }}">
    </div>
    <div class="col-md-4">
        <input type="text" name="email" placeholder="Email" class="form-control" value="{{ $obj->email }}">
    </div>

    <div class="col-md-4">
        <input type="text" name="password" placeholder="Contraseña" class="form-control" value="{{ $obj->password }}">
    </div>
</div>