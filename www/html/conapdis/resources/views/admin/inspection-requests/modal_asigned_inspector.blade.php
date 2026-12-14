<div class="modal fade" id="modalInspector" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Asignar Solicitud</h5>
        <button type="button" class="close cerrar" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="POST" action="{{ route("admin.inspection.requests.saveInspector") }}" id="formInspector">
        @csrf
            <div class="row">
                <input type="hidden" id="inspection_request_id" name="inspection_request_id">
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="state_id">Estado</label>
                        <select class="form-control" name="state_id" id="state_id" data-value="municipality_id" data-endpoint="get_municipios" required>
                            <option selected value="0">-- Seleccione un Estado --</option>
                            @foreach($states as $row => $val)
                                <option value="{{ $row }}">{{ $val }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="municipality_id">Municipio</label>
                        <select class="form-control" name="municipality_id" id="municipality_id" data-value="user_id" data-endpoint="get_users_inspector" required>
                            
                        </select>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="form-group">
                        <label for="user_id">Fiscales</label>
                        <select class="form-control" name="user_id" id="user_id" required>
                            
                        </select>
                    </div>
                </div>
           
          
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary asigned-inspector" id="save">Guardar</button>
        <button type="button" class="btn btn-secondary closeInspector" data-dismiss="modal" aria-label="Close">Cerrar</button>
      </div>
    </div>
  </div>
</div>