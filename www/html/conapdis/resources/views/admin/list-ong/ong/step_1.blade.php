<form id="form-ong" method="POST">
    @csrf
    <div class="col-md-2 hide">
        <input class="form-control" type="hidden" name="id" id="id" value="{{optional($ong)->id}}" {{ $disabled ?? '' }}>         
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Tipo de Rif</label>
                  <select name="type_rif_id" id="type_rif_id" class="form-control form-control-lg" required disabled>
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
                <input type="text" name="rif" id="rif" class="form-control form-control-lg"  placeholder="J-12345678" maxlength="11" value="{{optional($ong)->rif }}" {{ $disabled ?? '' }} readonly>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>ONG / Mov. Social / Fundación</label>
                <input type="text" name="name" id="name_razon_social" class="form-control form-control-lg" value="{{optional($ong)->name }}" {{ $disabled ?? '' }}>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Tipo</label>
                <select name="tipo_organizacion_social_id" id="tipo_organizacion_social_id" class="form-control form-control-lg" required>
                    <option value="">Seleccione...</option>
                    @foreach($tipoOrganizacionSocial as $tipo)
                    <option value="{{ $tipo->id }}"  {{ optional($ong)->tipo_organizacion_social_id == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Objeto</label>
                <input type="text" name="object" id="object" class="form-control form-control-lg" value="{{optional($ong)->object }}" readonly>
                   <!-- <select name="object" id="object" class="form-control form-control-lg" required>
                    <option value="">Seleccione...</option>
                    @foreach($tipodiscapacidadgeneral as $dg)
                    <option value="{{ $dg->id }}">{{ $dg->nombre }}</option>
                    @endforeach
                    </select> -->
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group fv-plugins-icon-container">
                <label>Razón Social</label>
                <input type="text" class="form-control  form-control-lg" name="company_name" id="company_name" placeholder="Razón Social" value="{{optional($ong)->company_name }}" required {{ $disabled ?? '' }}>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Estado</label>
                <select name="state_id" id="state_id" class="form-control ong estado_id" data-value="municipality_id" data-endpoint="get_municipios" data-municipio="{{ ($ong) ? $ong->municipality_id : ''}} " required {{ $disabled ?? '' }}>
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
                <select name="municipality_id" id="municipality_id" class="form-control municipality_id ong municipio_id" data-value="parishe_id" data-endpoint="get_parishes" data-parroquia="{{ ($ong) ? $ong->parishe_id : ''}}" {{ $disabled ?? '' }}>

                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="">Parroquia</label>
                <select name="parishe_id" id="parishe_id" class="form-control parishe_id parroquia_id" {{ $disabled ?? '' }}>

                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group fv-plugins-icon-container">
                <label>Dirección</label>
                <textarea type="text" class="form-control  form-control-lg" name="address" id="address" placeholder="Dirección" value="" required {{ $disabled ?? '' }}>{{optional($ong)->address }}</textarea>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Teléfono 1</label>
                <input type="text" class="form-control  form-control-lg phone" name="phone_1" id="phone_1" placeholder="(xxx)-xxx-xx-xx" value="{{optional($ong)->phone_1 }}" required {{ $disabled ?? '' }}>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Teléfono 2</label>
                <input type="text" class="form-control  form-control-lg phone" name="phone_2" id="phone_2" placeholder="(xxx)-xxx-xx-xx" value="{{optional($ong)->phone_2 }}" {{ $disabled ?? '' }}>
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
                <input type="number" class="form-control  form-control-lg" name="took"  min="0" placeholder="Tomo" value="{{optional($ong)->took }}" required readonly>
            </div>
        </div>
        <div id="folio" class="col-md-3 {{ (optional($ong)->type_rif_id == 6) ? 'd-none' : '' }}">
            <div class="form-group fv-plugins-icon-container">
                <label>Folio</label>
                <input type="number" class="form-control  form-control-lg" name="folio"  min="0" placeholder="Folio" value="{{optional($ong)->folio }}" required readonly>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Número</label>
                <input type="number" class="form-control  form-control-lg" name="number" id="number" min="0" placeholder="Número" value="{{optional($ong)->number }}" required {{ $disabled ?? '' }}>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group fv-plugins-icon-container">
                <label>Año</label>
                <input type="text" class="form-control  form-control-lg" name="year" id="year" placeholder="Año" value="{{optional($ong)->year }}" required {{ $disabled ?? '' }}>
            </div>
        </div>

        <div class="col-12 d-flex justify-content-end mt-5">
            <button type="button" id="btnSaveOng" class="btn btn-light-success font-weight-bold mr-1 mb-1 setup_ong"></button>
        </div>
   </div>
</form>
