<div class="col-md-12">
    <div class="text-center mb-3">
        <h2 class="text-vino">Resumen PCD </h2>
    </div>
</div>
<div class="col-12 mb-3 resumen_pcd">
    <div class="mr-2">
        <button class="btn btn-success form-control-sm mt-8" id="sheetjsexport"><b>Descargar Excel</b></button>
    </div>
    <div class="resumen_pcd_1 d-flex">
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
    </div>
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
                    <td style="background-color: #76923c;color: white;">Total Certificadas</td>
                    <td id="total_certificadas" class="text-total"></td>
                </tr>
                <tr>
                    <td style="background-color: #548dd4;color: white;">Total Masculinos</td>
                    <td id="total_masculinos" class="text-total"></td>
                </tr>
                <tr>
                    <td style="background-color: #e264af;color: white;">Total Femeninos</td>
                    <td id="total_femeninos" class="text-total"></td>
                </tr>
                <tr>
                    <td style="background-color: #e36c09;color: white;">Total 0-18 años</td>
                    <td id="total_0_18" class="text-total"></td>
                </tr>
                <tr>
                    <td style="background-color: #953734;color: white;">Total 19-50 años</td>
                    <td id="total_19_50" class="text-total"></td>
                </tr>
                <tr>
                    <td style="background-color: #31859b;color: white;">Total +50 años</td>
                    <td id="total_mas_50" class="text-total"></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>