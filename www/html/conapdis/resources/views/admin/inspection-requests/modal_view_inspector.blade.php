<div class="modal fade" id="modalViewInspector" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Información del Fiscal</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="inspection_id" name="inspection_id">
        <div class="row">
            <div class="col-md-12">
                <p><strong>Nombre:</strong> <span id="inspectorName"></span></p>
                <p><strong>Email:</strong> <span id="inspectorEmail"></span></p>
                <p><strong>Teléfono:</strong> <span id="inspectorPhone"></span></p>
                <p><strong>Estado:</strong> <span id="inspectorState"></span></p>
                <p><strong>Municipio:</strong> <span id="inspectorMunicipality"></span></p>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <!-- <button type="button" class="btn btn-danger" id="removeInspector">Quitar Asignación</button> -->
        <button type="button" class="btn btn-secondary close-modal-inspector" data-dismiss="modal" aria-label="Close">Cerrar</button>
      </div>
    </div>
  </div>
</div> 