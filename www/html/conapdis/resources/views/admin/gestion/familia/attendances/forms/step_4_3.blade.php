<form action="" id="formSocioInstitution">
    <h4 class="mb-10 font-weight-bold text-dark">¿ EL CASO REQUIERE ENLACES INTERINSTITUCIONAL, EDUCATIVA Y/O COMUNITARIA ?</h4>
    <div class="col-md-2 hide">
        <input class="form-control gfam_socio_family_id" type="hidden" name="gfam_socio_family_id" id="gf_socio_family_id">
        <input type="hidden" name="user_id" id="user_id_et" value="{{Auth::user()->id}}">
        <input class="form-control" type="hidden" name="id" id="institutionId" class="institucion_id">
    </div>
    <div class="col-md-3">
        <span class="switch switch-outline switch-icon switch-success" style="display:flex; flex-direction:row;align-items: center;">
            <label style="width:71px;margin-right:-10px" class="col-2">No</label>
            <label>
                <input type="checkbox" name="is_required_institution" id="is_required_institution" onchange="handleSwitch(this,'institution_')" {{ isset($sociofamily) && isset($sociofamily->is_required_institution) ? ($sociofamily->is_required_institution ? 'checked' : '') : '' }} />
                <span></span>
            </label>
            <label class="col-3">Si</label>
        </span>
    </div>
    <div id="institution_" class="row" style="display: none;">
        @include('admin.gestion.familia.attendances.partials.institution')
    </div>
</form>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <table class="display table table-striped table-bordered" style="width:100%" id="table-institution">

                </table>
            </div>
        </div>
    </div>
</div>