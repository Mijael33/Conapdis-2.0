<form id="form-responsible" method="POST">
    @csrf
    <div class="col-md-2 hide">
        <input class="form-control" type="hidden" name="id" id="id" value="{{ optional($responsible)->id }}" {{ $disabled ?? '' }}>
        <input class="form-control ong_id" type="hidden" name="ong_id" id="ong_id" value="{{optional($ong)->id}}" {{ $disabled ?? '' }}>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group fv-plugins-icon-container">
                <label>ONG / Mov. Social / Fundación</label>
                <input type="text" name="name" id="razon_social_ong" class="form-control form-control-lg" value="{{optional($ong)->name }}" readonly {{ $disabled ?? '' }}>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group fv-plugins-icon-container">
                <label>Nombres y Apellidos</label>
                <input type="text" class="form-control  form-control-lg" name="full_name" id="full_name" placeholder="Nombres y Apellidos" value="{{ optional($responsible)->full_name }}" required {{ $disabled ?? '' }}>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Cédula</label>
                <input type="number"  min="0" class="form-control  form-control-lg" name="identity_card" id="identity_card" placeholder="Cédula" value="{{ optional($responsible)->identity_card }}" required {{ $disabled ?? '' }}>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Correo</label>
                <input readonly type="email"  min="0" class="form-control  form-control-lg" name="email" id="email" placeholder="Correo Electrónico" value="{{ optional($responsible)->email }}" required {{ $disabled ?? '' }}>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Teléfono 1</label>
                <input type="text" class="form-control  form-control-lg phone" name="phone_1" id="phone_1" placeholder="Teléfono 1" value="{{ optional($responsible)->phone_1 }}" required {{ $disabled ?? '' }}>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Teléfono 2</label>
                <input type="text" class="form-control  form-control-lg phone" name="phone_2" id="phone_2" placeholder="Teléfono 2" value="{{ optional($responsible)->phone_2 }}" {{ $disabled ?? '' }}>
            </div>
        </div>
        <div class="col-12 d-flex justify-content-end mt-5">
            <button type="button" id="btnSaveResponsibleOng" class="btn btn-light-success font-weight-bold mr-1 mb-1 setup_ong"></button>
        </div>
    </div>
</form>
