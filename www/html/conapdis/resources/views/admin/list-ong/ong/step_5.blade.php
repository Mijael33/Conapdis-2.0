<form id="form-documentation" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="col-md-2 hide">
        <input class="form-control" type="hidden" name="id" id="id" value="{{ optional($documentationOng)->id }}" {{ $disabled ?? '' }}>
    <input class="form-control ong_id" type="hidden" name="ong_id" id="ong_id" value="{{ optional($ong)->id }}" {{ $disabled ?? '' }}>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group fv-plugins-icon-container">
                <label style="font-weight: bold; font-size: 18px;">Rif</label>
                
                @if(optional($documentationOng)->rif)
                    <div style="margin-top: 20px;">
                        @php
                            $rifPath = optional($documentationOng)->rif;
                            $rifExtension = pathinfo($rifPath, PATHINFO_EXTENSION);
                        @endphp
                        @if(in_array($rifExtension, ['png', 'jpg', 'jpeg']))
                            <img src="{{ asset('storage/uploads/ong/'.optional($documentationOng)->rif) }}" alt="Rif" style="max-width: 300px; max-height: 300px;">
                        @else
                            <a class="btn btn-light-info font-weight-bold mr-1 mb-1 btn-xs" href="{{ asset('storage/uploads/ong/'.optional($documentationOng)->rif) }}" target="_blank">Ver Rif</a>
                        @endif
                    </div>
                    @else
                    <input type="file" name="rif" class="form-control form-control-lg" placeholder="Rif" accept=".pdf, .png, .jpg, .jpeg" onchange="previsualizarArchivo(this)" id="rif">
                    <div style="margin-top:20px;" id="rif-previsualizacion"></div>
                @endif
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group fv-plugins-icon-container">
                <label style="font-weight: bold; font-size: 18px;">Copia de Cédula</label>
                
                @if(optional($documentationOng)->acta)
                    <div style="margin-top: 20px;">
                        @php
                            $actaPath = optional($documentationOng)->acta;
                            $actaExtension = pathinfo($actaPath, PATHINFO_EXTENSION);
                        @endphp
                        @if(in_array($actaExtension, ['png', 'jpg', 'jpeg']))
                            <img src="{{ asset('storage/uploads/ong/'.optional($documentationOng)->acta) }}" alt="Acta Constitutiva" style="max-width: 300px; max-height: 300px;">
                        @else
                            <a class="btn btn-light-info font-weight-bold mr-1 mb-1 btn-xs" href="{{ asset('storage/uploads/ong/'.optional($documentationOng)->acta) }}" target="_blank">Ver  Acta Constitutiva</a>
                        @endif
                    </div>
                    @else
                    <input type="file" name="acta" class="form-control form-control-lg" placeholder="Copia de Cédula" accept=".pdf, .png, .jpg, .jpeg" onchange="previsualizarArchivo(this)" id="acta">
                    <div style="margin-top:20px;" id="acta-previsualizacion"></div>
                @endif
            </div>
        </div>
        <div class="col-12 d-flex justify-content-end mt-5">
            @if($metodo == 'save')
                <button type="button" id="btnSaveDocumentation" class="btn btn-light-success font-weight-bold mr-1 mb-1" {{ $disabled ?? '' }}>Guardar</button>
            @elseif($metodo == 'edit')
                <button type="button" id="btnSaveDocumentation" class="btn btn-light-success font-weight-bold mr-1 mb-1" {{ $disabled ?? '' }}>Actualizar</button>
            @else
                <a href="javascript:history.back()" class="btn btn-light-success font-weight-bold mr-1 mb-1" {{ $disabled ?? '' }}>Finalizar</a>
            @endif
        </div>
    </div>
</form>
