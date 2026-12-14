<div class="col-md-12">
    <div class="text-center mb-3">
        <h2 class="text-vino">Facilitadores Interpretes</h2>
    </div>
</div>
<div class="col-12 mb-3 resumen_pcd">
    <div class="mr-2">
        <button class="btn btn-success form-control-sm mt-8" id="sheetjsexport"><b>Descargar Excel</b></button>
    </div>
 <!--    <div class="resumen_pcd_1 d-flex">
        <div class="mr-2">
            <label for="start_date" class="d-block">Desde :</label>
            <input type="date" id="from" name="from" class="form-control form-control-sm">
        </div>
        <div class="mr-2">
            <label for="start_date" class="d-block">Hasta :</label>
            <input type="date" id="to" name="to" class="form-control form-control-sm">
        </div>
        <div>
            <button id="filtrar" class="btn btn-sm btn-primary mt-8">Filtrar</button>
        </div>
    </div> -->
</div>
<div class="col-12">
    
    <div class="table-responsive">
        <table class="table table-bordered" id="table-resumen">
            <thead class="bg-vino text-white">
                <tr>
                    <th scope="col">RESUMEN</th>
                    <th scope="col" class="text-total" style="color:white !important">TOTALES</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="background-color: #76923c;color: white;">Facilitadores Sistema Braile</td>
                    <td id="braile" class="text-total"></td>
                </tr>
                <tr>
                    <td style="background-color: #31859b;color: white;">Facilitadores Guía Interprete</td>
                    <td id="guia_interprete_" class="text-total"></td>
                </tr>
                <tr>
                    <td style="background-color: #548dd4;color: white;">Facilitadores Masculinos Consolidados</td>
                    <td id="total_masculinos_consolidados" class="text-total"></td>
                </tr>
                <tr>
                    <td style="background-color: #e264af;color: white;">Facilitadores Femeninos Consolidados</td>
                    <td id="total_femeninos_consolidados" class="text-total"></td>
                </tr>
                <tr>
                    <td style="background-color: #e36c09;color: white;">Atendidos con Discapacidad</td>
                    <td id="con_discapacidad" class="text-total"></td>
                </tr>
                <tr>
                    <td style="background-color: #953734;color: white;">Atendidos Sin Discapacidad</td>
                    <td id="sin_discapacidad" class="text-total"></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>