               
<div class="col-md-12">
    <div class="text-center mb-3">
        <h2 class="text-vino">Empresas Registradas</h2>
    </div>
    <div class="register_bussines">
        <div class="mr-2">
            <label for="from" class="d-block">Desde:</label>
            <input type="date" id="from_empresa" name="from_empresa" class="form-control form-control-sm">
        </div>
        <div class="mr-2">
            <label for="to" class="d-block">Hasta:</label>
            <input type="date" id="to_empresa" name="to_empresa" class="form-control form-control-sm">
        </div>
        <div>
            <button id="filtrar_empresa" class="btn btn-sm btn-primary mt-8">Filtrar</button>
        </div>
    </div>
    <table class="table table-responsive table-bordered" id="table-empresas">
        
    </table>
</div>