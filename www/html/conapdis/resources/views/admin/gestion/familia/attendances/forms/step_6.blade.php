<form id="formBalance">
    <h4 class="mb-10 font-weight-bold text-dark">Agregar Ingresos / Egresos</h4>
    <div class="form-row">
        <div class="col-md-3" hidden>
            <div class="form-group ">
                <input type="hidden" name="id" id="id_balance" class="form-control">
                <input type="hidden" name="gf_socioeconomic_id" id="gf_socioeconomic_id" class="form-control">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group fv-plugins-icon-container">
                <label class="col-12">Ingreso / Egreso</label>
                <select name="type_balance" id="type_balance" class="form-control" required>
                    <option value="">seleccione...</option>
                    <option value="income">Ingreso</option>
                    <option value="expense">Egreso</option>
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group fv-plugins-icon-container">
                <label class="col-12">Orígen</label>
                <select name="type_origin" id="type_origin" class="form-control" required>
                    <option value="">seleccione...</option>
                    <option value="padre">Padre</option>
                    <option value="madre">Madre</option>
                    <option value="otros">Otros</option>
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Descripción</label>
                <input type="text" name="description" id="description" required placeholder="Descripción" class="form-control" >
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Monto</label>
                <input type="number" name="monthly" id="monthly" required placeholder="Monto" class="form-control" min="1" >
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container mt-7">
                <button class="btn btn-light-info font-weight-bolder text-uppercase px-9 py-4" id="addBalance" data-value="btnBalance"><i class="flaticon2-plus"></i></button>
            </div>
        </div>
    </div>
</form>

<form action="" id="formTotales">
    <div class="col-md-6">
        <div class="col-md-3" hidden>
            <div class="form-group ">
                <input type="hidden" name="id" id="id_socio_economic" class="form-control">
                
            </div>
        </div>
            <div class="form-group">
                <label for="">Total Ingresos</label>
                <input type="number" name="total_income" id="total_income"  placeholder="Total Ingreso"  class="form-control"  readonly>
                
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Total Egresos</label>
                <input type="number" name="total_expense" id="total_expense"  placeholder="Total Egreso"  class="form-control"  readonly>
                
            </div>
        </div>
</form>

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <table class="display table table-striped table-bordered" style="width:100%" id="tableBalance">

                </table>
            </div>
        </div>
    </div>
</div>