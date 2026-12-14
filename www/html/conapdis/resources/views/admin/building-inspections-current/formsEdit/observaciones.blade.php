<div class="col-md-8"></div>

<br><br>

<div class="form-group col-lg-12">

    <div class="card" style="padding: 15px;">
        <div style="margin-top:10px;" class="col-md-4">
            <button type="button" class="btn btn-primary" onclick="openModal();">
                Nueva 
            </button>
        </div><br>
        <table class="table table-striped table-bordered table-hover order-column" id="dtTable" width="100%">
            <thead></thead>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="observaciones" action="#" role="form" style="display: contents;">
            @csrf
            <div class="form-group hide">
                <input type="hidden" id="id" name="id">
                <input type="hidden" class="form-control type-form" name="user_id" id="user_id" value="{{ \Auth::user()->id }}">
                <input type="hidden" class="form-control type-form guide_inspection_id" id="guide_inspectionId" name="guide_inspection_id" value="{{ isset($guiaInspection) ? $guiaInspection->id : '' }}">
                <input type="hidden" class="form-control type-form"  name="busine_id" value="{{ $busine->id }}">
            </div>
            <div class="invisible">
                <input type="text" name="observationJson" id="observationJson">
            </div>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Observación</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">


                    <div class="form-group col-md-12">
                        <label for="obreros">Agregar observación</label>
                        <input type="hidden" id="observation_id">
                        <textarea name="observation" id="observation" cols="50" class="form-control" rows="5"></textarea>
                    </div>
                    <input type="hidden" id="date_observation" value=" {{ date('Y-m-d') }} ">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal();">Cerrar</button>
                    <button type="button" class="btn btn-primary" onclick="save();" name="addRow" id="addRow">Guardar Observación</button>
                    <button type="button" class="btn btn-primary" onclick="update();" name="addRow" id="addRow1" style="display:none;">Actualizar Observación</button>
                </div>
            </div>
        </form>
    </div>
</div>