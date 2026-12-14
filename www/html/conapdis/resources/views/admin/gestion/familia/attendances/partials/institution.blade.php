<div class="col-md-3">
    <div class="form-group fv-plugins-icon-container">
        <label>Institución y/o Comunidad</label>
        <input type="text" class="form-control  form-control-lg" name="name" id="name_inst" placeholder="Nombre de la Institución" value="" required>
    </div>
</div>
<div class="col-md-3">
    <div class="form-group fv-plugins-icon-container">
        <label>Teléfono</label>
        <input type="number" class="form-control  form-control-lg" name="phone_number" id="phone_number_inst" placeholder="Teléfono Persona de Contacto" value="" required>
    </div>
</div>
<div class="col-md-3">
    <div class="form-group fv-plugins-icon-container">
        <label>Email</label>
        <input type="email" class="form-control  form-control-lg" name="email" id="email_inst" placeholder="Email Persona de Contacto" value="">
    </div>
</div>
<div class="col-md-3">
    <div class="form-group fv-plugins-icon-container">
        <label>Persona de Contacto</label>
        <input type="text" class="form-control  form-control-lg" name="contact_person" id="contact_person_inst" placeholder="Persona de Contacto" value="" required>
    </div>
</div>
<div class="col-md-3">
    <div class="form-group fv-plugins-icon-container">
        <label>Cargo</label>
        <input type="text" class="form-control  form-control-lg" name="post" id="post_inst" placeholder="Cargo Persona de Contacto" value="">
    </div>
</div>
<div class="col-md-3">
    <div class="form-group">
        <label for="">Niño o Adolescente</label>
        <select name="child_or_adolescent" id="child_or_adolescent" class="form-control" required>
            <option value="">Seleccione...</option>
            <option value="child">Niño</option>
            <option value="adolescent">Adolescente</option>
        </select>
    </div>
</div>
<div class="col-md-3">
    <div class="form-group">
        <label for="">Estado</label>
        <select name="estado_id" id="state_id_gf" class="form-control" data-value="municipality_id_gf" data-endpoint="get_municipios">
            @foreach($states as $st)
            <option value="{{$st->id}}">{{ $st->nombre }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="col-md-3">
    <div class="form-group">
        <label for="">Municipio</label>
        <select name="municipio_id" id="municipality_id_gf" class="form-control municipality_id" data-value="parishe_id" data-endpoint="get_parishes">

        </select>
    </div>
</div>
<div class="col-md-3">
    <div class="form-group">
        <label for="">Parroquia</label>
        <select name="parroquia_id" id="parishe_id" class="form-control parishe_id">

        </select>
    </div>
</div>
<div class="col-md-3">
    <div class="form-group">
        <label for="">Ubicación Geográfica</label>
        <select name="geographic_location" id="geographic_location" class="form-control" required>
            <option value="">Seleccione...</option>
            <option value="rural">Rural</option>
            <option value="urbana">Urbana</option>
            <option value="turistica">Turística</option>
        </select>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group fv-plugins-icon-container">
        <label>Dirección</label>
        <textarea type="text" class="form-control  form-control-lg" name="address" id="address_inst" placeholder="Dirección" value="" required></textarea>
    </div>
</div>



<div class="col-md-6">
    <div class="form-group fv-plugins-icon-container">
        <label>Motivo</label>
        <textarea type="text" class="form-control  form-control-lg" name="reason_for_Visit" id="reason_for_Visit_inst" placeholder="Motivo de la Visita" value="" required></textarea>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group fv-plugins-icon-container">
        <label>Observaciones</label>
        <textarea type="text" class="form-control  form-control-lg" name="observations" id="observations_inst" placeholder="Motivo de la Visita" value="" required></textarea>
    </div>
</div>
<div class="col-md-12 d-flex justify-content-end">
    <div class="form-group fv-plugins-icon-container mt-7">
        <button class="btn btn-light-info font-weight-bolder text-uppercase px-9 py-4" id="addinstituion" data-value="btninstituion"><i class="flaticon2-plus"></i></button>
    </div>
</div>