<div class="col-md-8"></div>


<form id="observaciones" action="#" role="form" style="width:100%;">
    @csrf
    <div class="form-group hide">
        <input type="hidden" id="id" name="id">
        <input type="hidden" class="form-control type-form" name="user_id" id="user_id" value="{{ \Auth::user()->id }}">
        <input type="hidden" class="form-control type-form guide_inspection_id" id="guide_inspectionId" name="guide_inspection_id" value="{{ isset($guiaInspection) ? $guiaInspection->id : '' }}">
        <input type="hidden" class="form-control type-form"  name="busine_id" value="{{ $busine->id }}">
    </div>
    <div class="form-group col-lg-12">
        <h3><b>SUSPENSIÓN DEL PROCESO DE FISCALIZACIÓN</b></h3><br><br>
        <table style="width:100%; border:1px solid #333; border-collapse:collapse;">
            <tr>
                <td style="width:50%; border:1px solid #333; padding:4px;">Fecha:<input type="date" name="fecha_suspension" id="fecha_suspension" class="form-control" style="width:80%; display:inline-block; margin-left:5px;" value="{{ isset($guideobservations) ? $guideobservations->fecha_suspension : '' }}"></td>
                <td style="width:50%; border:1px solid #333; padding:4px;">Hora:<input type="time" name="hora_suspension" id="hora_suspension" class="form-control" style="width:80%; display:inline-block; margin-left:5px;" value="{{ isset($guideobservations) ? $guideobservations->hora_suspension : '' }}"></td>
            </tr>
            <tr>
                <td colspan="2" style="border:1px solid #333; padding:4px;"><b>MOTIVOS:</b></td>
            </tr>
            <tr>
                <td colspan="2" style="border:1px solid #333; padding:4px;">
                    <textarea name="motivos_suspension" id="motivos_suspension" class="form-control" rows="3" style="width:100%;">{{ isset($guideobservations) ? $guideobservations->motivos_suspension : '' }}</textarea>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="border:1px solid #333; padding:4px;"><b>OBSERVACIONES:</b></td>
            </tr>
            <tr>
                <td colspan="2" style="border:1px solid #333; padding:4px;">
                    <textarea name="observaciones_suspension" id="observaciones_suspension" class="form-control" rows="5" style="width:100%;">{{ isset($guideobservations) ? $guideobservations->observaciones__suspension : '' }}</textarea>
                </td>
            </tr>
        </table>
    </div>
    <div style="float:right" class="save_">
         <button type="button" class="btn btn-primary clear" onclick="update();" name="addRow" id="addRow" disabled >Actualizar</button>
    </div>
</form>

<!-- Modal -->
<!-- <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
</div> -->