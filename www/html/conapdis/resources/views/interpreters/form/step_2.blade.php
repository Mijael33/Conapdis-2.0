<form action="" id="formReferences">
    <h4 class="mb-10 font-weight-bold text-dark">REFERENCIAS PERSONALES</h4>
    <div class="col-md-2 hide">
        <input class="form-control gs_interpreter_id" type="hidden" name="gs_interpreter_id" id="gs_interpreter_id" value="">
        <input type="hidden" name="id" id="reference_id">
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Cédula</label>
                <input type="number" class="form-control  form-control-lg" name="identity_card" id="identity_card_reference" placeholder="Cédula" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Nombres y Apellidos</label>
                <input type="text" class="form-control  form-control-lg" name="full_name" id="full_name" placeholder="nombres y Apellidos" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Teléfono Contacto</label>
                <input type="text" class="form-control  form-control-lg phone" name="contact" id="contact" placeholder="Teléfono Contacto" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container mt-7">
                <button class="btn btn-light-info font-weight-bolder text-uppercase px-9 py-4" id="addReferens" data-value="btnReferenc">Agregar  <i class="flaticon2-plus"></i></button>
            </div>
        </div>
    </div>
</form>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <table class="display table table-striped table-bordered" id="table-references" style="width:100%">

                </table>
            </div>
        </div>
    </div>
</div>