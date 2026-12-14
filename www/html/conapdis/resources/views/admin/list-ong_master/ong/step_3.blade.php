@if($metodo != 'show')
<form action="" id="formBeneficiary">
    @csrf
    <div class="col-md-2 hide">
        <input class="form-control" type="hidden" name="id" id="id">
        <input class="form-control ong_id" type="hidden" name="ong_id" id="ong_id">
    </div>
    <div class="row">
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Cédula</label>
                <input type="number" class="form-control  form-control-lg" name="identity_card" id="identity_card_benef" placeholder="Cédula" required min="0">
            </div>
            <div class="col-md-3">
                <div class="form-group fv-plugins-icon-container">
                    <label>N° Certificado</label>
                    <input type="text" class="form-control  form-control-lg" name="certificate_number" id="certificate_number" placeholder="N° Certificado" {{ $disabled ?? '' }}>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group fv-plugins-icon-container mt-7">
                    <button class="btn btn-light-info font-weight-bolder text-uppercase px-9 py-4" id="addBeneficiary" data-value="btnantec" {{ $disabled ?? '' }}><i class="flaticon2-plus"></i></button>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Nombre</label>
                <input type="text" class="form-control  form-control-lg" name="first_name" placeholder="Nombre" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Apellido</label>
                <input type="text" class="form-control  form-control-lg" name="last_name" placeholder="Apellido" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Sexo</label>
                <select name="sex_id" class="form-control" required>
                    <option value="">Seleccione...</option>
                    @foreach($sexos as $sex)
                    <option value="{{$sex->id}}">{{ $sex->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Correo</label>
                <input type="email" min="0" class="form-control  form-control-lg" name="email" placeholder="Correo Electrónico" value="" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Fecha Nacimiento</label>
                <input type="date" class="form-control  form-control-lg" name="birthdate" id="birthdate" placeholder="Fecha de Nacimiento" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Teléfono 1</label>
                <input type="text" class="form-control  form-control-lg phone" name="phone_1" placeholder="Teléfono 1" value="" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Teléfono 2</label>
                <input type="text" class="form-control  form-control-lg phone" name="phone_2" placeholder="Teléfono 2" value="">
            </div>
        </div>
        <div class="col-md-3 disability">
            <div class="form-group">
                <label for="">Discapacidad</label>
                <select name="tipo_discapacidad_general_id" id="tipo_discapacidad_general_id" class="form-control form-control-lg">
                    <option value="">Seleccione...</option>
                    @foreach($tipodiscapacidadgeneral as $tdg)
                    <option value="{{$tdg->id}}">{{ $tdg->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>N° Certificado</label>
                <input type="text" class="form-control  form-control-lg" name="certificate_number" id="certificate_number" placeholder="N° Certificado">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Ayuda Técnica Recibida</label>
                <select name="technical_help_id" id="technical_help_id" class="form-control form-control-lg">
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container mt-7">
                <button class="btn btn-light-info font-weight-bolder text-uppercase px-9 py-4" id="addBeneficiary" data-value="btnantec"><i class="flaticon2-plus"></i></button>
            </div>
        </div>
    </div>
</form>
@endif
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <table class="display table table-striped table-bordered" id="table-beneficiary" style="width:100%">
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-12 d-flex justify-content-end">
        <div class="form-group fv-plugins-icon-container mt-7">
            <button class="btn btn-light-info font-weight-bold mr-1 mb-1 continuenext" id="btn-documentation-next" data-numbertab="5" data-tab="tab-documentation"><i class="flaticon2-arrow">Continuar</i></button>
        </div>
    </div>
</div>
