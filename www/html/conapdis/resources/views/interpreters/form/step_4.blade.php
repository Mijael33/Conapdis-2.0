<form action="" id="formCursos">
    <h4 class="mb-10 font-weight-bold text-dark">CURSOS REALIZADOS</h4>
    <div class="col-md-2 hide">
        <input class="form-control gs_interpreter_id" type="hidden" name="gs_interpreter_id" id="gs_interpreter_id" value="">
        <input type="hidden" name="id" id="cursos_id">
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Nombre del Curso</label>
                <input type="text" class="form-control  form-control-lg" name="name" id="name" placeholder="Nombre del Curso" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Lugar donde se Realizó</label>
                <input type="text" class="form-control  form-control-lg" name="place" id="place" placeholder="Lugar donde se Realizó" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Institución</label>
                <input type="text" class="form-control  form-control-lg" name="institution" id="institution" placeholder="Institución donde lo Realizó" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Año</label>
                <input type="number" class="form-control  form-control-lg" name="year_course" id="year_course" placeholder="Año en qu lo Realizó" required min="0">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container mt-7">
                <button class="btn btn-light-info font-weight-bolder text-uppercase px-9 py-4" id="addCursos" data-value="btnCursos">Agregar  <i class="flaticon2-plus"></i></button>
            </div>
        </div>
    </div>
</form>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <table class="display table table-striped table-bordered" id="table-cursos" style="width:100%">

                </table>
            </div>
        </div>
    </div>
</div>