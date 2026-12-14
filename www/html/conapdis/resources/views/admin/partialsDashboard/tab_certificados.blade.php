<ul class="nav nav-tabs" id="myTab" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" id="certificadas-tab" data-toggle="tab" href="#certificadas" role="tab" aria-controls="certificadas" aria-selected="true">PCD Certificadas</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="no-certificadas-tab" data-toggle="tab" href="#no-certificadas" role="tab" aria-controls="no-certificadas" aria-selected="false">PCD Registradas (No Certificadas)</a>
    </li>
</ul>

<div class="tab-content" id="myTabContent">
    <div class="tab-pane fade show active" id="certificadas" role="tabpanel" aria-labelledby="certificadas-tab">
        <div class="mb-3">
            <button id="descargar-certificadas" class="btn btn-success mt-5 mb-5">PCD Certificados</button>
        </div>
        <table id="tablacertificadas" class="table table-bordered">
        </table>
    </div>
    <div class="tab-pane fade" id="no-certificadas" role="tabpanel" aria-labelledby="no-certificadas-tab">
        <div class="mb-3">
            <button id="descargar-no-certificadas" class="btn btn-success mt-5 mb-5">PCD No Certificados</button>
        </div>
        <table id="tabla-no-certificadas" class="table table-bordered">
        </table>
    </div>
</div>