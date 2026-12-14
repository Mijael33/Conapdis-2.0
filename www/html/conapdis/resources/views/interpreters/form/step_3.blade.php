<form action="#" id="formEducativos">
    <h4 class="mb-10 font-weight-bold text-dark">DATOS EDUCATIVOS Y PROFESIONALES (agregue los datos académicos en todos los niveles cursados) </h4>
    <div class="col-md-2 hide">
        <input class="form-control gs_interpreter_id" type="hidden" name="gs_interpreter_id" id="gs_interpreter_id" value="">
        <input type="hidden" name="id" id="education_id">
    </div>
    <div class="row">
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Nivel de Instrucción</label>
                <select type="text" class="form-control  form-control-lg" name="level_instruction_id" id="level_instruction_id" placeholder="Nivel de Instrucción" value="" required>
                    <option value="">Seleccione</option>
                    @foreach($levelIntruccion as $level)
                    <option value="{{ $level->id }}">{{ $level->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Título Obtenido</label>
                <input type="text" class="form-control  form-control-lg" name="degree_obtained" id="degree_obtained" placeholder="Título Obtenido" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Año</label>
                <input type="number" class="form-control  form-control-lg" name="year_degree" id="year_degree" placeholder="Año de Graduación" required min="0">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Institucion que avala el Curso</label>
                <input type="text" class="form-control  form-control-lg" name="name_institution" id="name_institution" placeholder="Nombre de la Institución" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container mt-7">
                <button class="btn btn-light-info font-weight-bolder text-uppercase px-9 py-4" id="addEducativo" data-value="btnEducativo">Agregar <i class="flaticon2-plus"></i></button>
            </div>
        </div>
    </div>
</form>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <table class="display table table-striped table-bordered" id="table-education" style="width:100%">

                </table>
            </div>
        </div>
    </div>
</div>