<form action="" id="formAntecedentes">
    <h4 class="mb-10 font-weight-bold text-dark">ANTECEDENTES ETIOLÓGICOS</h4>
    <div class="col-md-2 hide">
        <input class="form-control interview_id" type="hidden" name="gf_interview_id" id="gf_interview_id_et"  >
        <input class="form-control" type="hidden" name="id" id="etiological_id">
        <input class="form-control" type="hidden" name="gfam_pcd_advice_id" id="gfam_pcd_advice_id_et" value="{{ $gfampcdadvices->id ?? '' }}">
        <input type="hidden" name="user_id" id="user_id_et" value="{{Auth::user()->id}}">
        
    </div>
    <div class="row">
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Revisión de Informes</label>
                <input type="text" class="form-control  form-control-lg" name="review_reporrts" id="review_reporrts" placeholder="Revisión de Informes" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Fecha</label>
                <input type="date" class="form-control  form-control-lg" name="date" id="date" placeholder="Fecha" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Especialista</label>
                <input type="text" class="form-control  form-control-lg" name="specialist" id="specialist" placeholder="Especialista" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Institución</label>
                <input type="text" class="form-control  form-control-lg" name="institution" id="institution" placeholder="Institución" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Lugar</label>
                <input type="text" class="form-control  form-control-lg" name="place" id="place" placeholder="Lugar" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Conclusión</label>
                <input type="text" class="form-control  form-control-lg" name="conclusion" id="conclusion" placeholder="Conclusión">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Recomendaciones</label>
                <input type="text" class="form-control  form-control-lg" name="recommendations" id="recommendations" placeholder="Recomendaciones">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container mt-7">
                <button class="btn btn-light-info font-weight-bolder text-uppercase px-9 py-4" id="addAntecendents" data-value="btnantec"><i class="flaticon2-plus"></i></button>
            </div>
        </div>
    </div>
</form>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <table class="display table table-striped table-bordered" id="table-antecedentes" style="width:100%">

                </table>
            </div>
        </div>
    </div>
</div>