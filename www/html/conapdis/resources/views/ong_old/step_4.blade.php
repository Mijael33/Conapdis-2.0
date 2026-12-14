@if($metodo != 'show')
    <form action="" id="formBeneficiary">
    @csrf
    <div class="col-md-2 hide">
        <input type="hidden" id="help_edit_id" name="help_edit_id" value="">
        <input class="form-control ong_id" type="hidden" name="ong_id" id="ong_id4" value="1">
    </div>
    <div class="row align-items-end">
        <div class="col-md-9">
            <div class="form-group mb-0">
                <label for="addhelp">Herramientas y Dispositivos Técnicos</label>
                <select name="help_id" id="addhelp" class="form-control form-control-lg">
                    <option value="">Seleccione...</option>
                    @foreach($helps as $help)
                    <option value="{{$help['id']}}">{{ $help['valor'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <button type="button" id="btnSaveHelp" class="btn btn-primary btn-block mb-2">Guardar Ayuda Técnica</button>
        </div>
    </div>
</form>
@endif
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <table class="display table table-striped table-bordered" id="table-help" style="width:100%">

                </table>
            </div>
        </div>
    </div>
    <div class="col-md-12 d-flex justify-content-end">
        <div class="form-group fv-plugins-icon-container mt-7">
            <button class="btn btn-light-info font-weight-bold mr-1 mb-1 continuenext" id="btn-documentation-next"  data-numbertab="5" data-tab="tab-documentation" ><i class="flaticon2-arrow">Continuar</i></button>
        </div>
    </div>
</div>