<form id="form-ong" method="POST">
    @csrf
    <div class="col-md-2 hide">
        <input class="form-control" type="hidden" name="id" id="id">         
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Tipo de Rif</label>
                  <select name="type_rif_id" id="type_rif_id" class="form-control form-control-lg" required>
                    <option value="">Seleccione...</option>
                    @foreach($typerif as $type)
                        <option value="{{ $type->id }}" {{ optional($ong)->type_rif_id == $type->id ? 'selected' : '' }}>{{ $type->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>N° Rif</label>
                <input type="text" name="rif" id="rif" class="form-control form-control-lg" placeholder="V-12345678-0, E-12345678-0, J-12345678-0" maxlength="12" value="{{ optional($ong)->rif }}" required pattern="^[VEJGCP]-\d{8}-\d$" title="RIF válido: V/E/J/G/C/P-12345678-0" data-messages='{"pattern":"El formato debe ser una letra válida (V E J G C P), 8 dígitos y 1 dígito verificador. Ejemplo: V-12345678-0"}' oninput="this.value = this.value.toUpperCase();">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>ONG / Mov. Social / Fundación</label>
                <input type="text" name="name" id="name_razon_social" class="form-control form-control-lg" value="{{optional($ong)->name }}" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Tipo de Organización Social</label>
                <select name="tipo_organizacion_social_id" id="tipo_organizacion_social_id" class="form-control form-control-lg" required>
                    <option value="">Seleccione...</option>
                    @foreach($tipoOrganizacionSocial as $tipo)
                    <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Razón Social</label>
                <input type="text" class="form-control  form-control-lg" name="company_name" id="company_name" placeholder="Razón Social" value="{{optional($ong)->company_name }}" required>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Teléfono 1</label>
                <input type="text" class="form-control  form-control-lg phone" name="phone_1" id="phone_1" placeholder="(xxx)-xxx-xxxx" value="{{optional($ong)->phone_1 }}" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Teléfono 2</label>
                <input type="text" class="form-control  form-control-lg phone" name="phone_2" id="phone_2" placeholder="(xxx)-xxx-xxxx" value="{{optional($ong)->phone_2 }}" >
            </div>
        </div>
        <div class="col-md-8">
            <div class="form-group fv-plugins-icon-container">
                <label>Objeto</label>
                <textarea type="text" name="object" id="object" class="form-control form-control-lg" required>{{optional($ong)->object }}</textarea>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Estado</label>
                <select name="state_id" id="state_id" class="form-control ong estado_id" data-value="municipality_id" data-endpoint="get_municipios" data-municipio="{{ ($ong) ? $ong->municipality_id : ''}} " required>
                    <option value="">Seleccione...</option>
                    @foreach($states as $st)
                    <option value="{{$st->id}}" {{ optional($ong)->state_id == $st->id ? 'selected' : '' }}>{{ $st->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Municipio</label>
                <select name="municipality_id" id="municipality_id" class="form-control municipality_id ong municipio_id" data-value="parishe_id" data-endpoint="get_parishes" data-parroquia="{{ ($ong) ? $ong->parishe_id : ''}}" required>

                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Parroquia</label>
                <select name="parishe_id" id="parishe_id" class="form-control parishe_id parroquia_id" required>

                </select>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group fv-plugins-icon-container">
                <label>Dirección</label>
                <textarea type="text" class="form-control  form-control-lg" name="address" id="address" placeholder="Dirección" value="" required>{{optional($ong)->address }}</textarea>
            </div>
        </div>
        <div class="col-md-6 {{ (optional($ong)->type_rif_id != 6) ? 'd-none' : '' }}" id="official_gazette_group">
            <div class="form-group fv-plugins-icon-container">
                <label>Gaceta Oficial</label>
                <input type="text" name="official_gazette" id="official_gazette" class="form-control form-control-lg" value="{{optional($ong)->official_gazette }}">
            </div>
        </div>
        <div id="took" class="col-md-3 {{ (optional($ong)->type_rif_id == 6) ? 'd-none' : '' }}">
            <div class="form-group fv-plugins-icon-container">
                <label>Tomo</label>
                <input type="number" class="form-control  form-control-lg" name="took"  min="0" placeholder="Tomo" value="{{optional($ong)->took }}" required>
            </div>
        </div>
        <div id="folio" class="col-md-3 {{ (optional($ong)->type_rif_id == 6) ? 'd-none' : '' }}">
            <div class="form-group fv-plugins-icon-container">
                <label>Folio</label>
                <input type="number" class="form-control  form-control-lg" name="folio"  min="0" placeholder="Folio" value="{{optional($ong)->folio }}" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Número</label>
                <input type="number" class="form-control  form-control-lg" name="number" id="number" min="0" placeholder="Número" value="{{optional($ong)->number }}" required>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Año</label>
                <input type="text" class="form-control  form-control-lg" name="year" id="year" placeholder="Año" value="{{optional($ong)->year }}" required>
            </div>
        </div>

        <div class="col-12 d-flex justify-content-end mt-5">
            <button type="button" id="btnSaveOng" class="btn btn-light-success font-weight-bold mr-1 mb-1 setup_ong"></button>
        </div>
   </div>
</form>