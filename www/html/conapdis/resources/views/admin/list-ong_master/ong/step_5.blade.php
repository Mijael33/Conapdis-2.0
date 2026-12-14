<form id="form-documentation" method="POST">
    @csrf
    <div class="col-md-2 hide">
        <input class="form-control" type="hidden" name="id" id="id">
        <input class="form-control ong_id" type="hidden" name="ong_id" id="ong_id">
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group fv-plugins-icon-container">
                <label>Rif</label>
                <input type="file" name="rif" class="form-control form-control-lg" placeholder="Rif" accept=".pdf, .png, .jpg, .jpeg" required onchange="previsualizarArchivo(this)" id="rif">
                <div style="margin-top:20px;" id="rif-previsualizacion"></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group fv-plugins-icon-container">
                <label>Cédula del presidente de la ONG</label>
                <input type="file" class="form-control form-control-lg" name="acta" placeholder="Acta Constitutiva" accept=".pdf, .png, .jpg, .jpeg" required onchange="previsualizarArchivo(this)" id="acta">
                <div style="margin-top:20px;" id="acta-previsualizacion"></div>
            </div>
        </div>
        <div class="col-12 d-flex justify-content-end mt-5">
            @if($metodo == 'save')
            <button type="button" id="btnSaveDocumentation" class="btn btn-light-success font-weight-bold mr-1 mb-1">Guardar</button>
            @elseif($metodo == 'edit')
            <button type="button" id="btnSaveDocumentation" class="btn btn-light-success font-weight-bold mr-1 mb-1">Actualizar</button>
            @else
            <a href="javascript:history.back()" class="btn btn-light-success font-weight-bold mr-1 mb-1">Finalizar</a>
            @endif
        </div>
    </div>
</form>
