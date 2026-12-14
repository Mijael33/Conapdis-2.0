
<form id="formCRUDSuplier" method="POST">
    @csrf
    <div class="col-md-3" hidden>
        <div class="form-group ">
            <label for="">Id</label>
            <input type="hidden" name="id" id="id" placeholder="Id" class="form-control" value="{{ ($suplier) ? $suplier->id : '' }}">
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <label for="type_rif">Tipo de Rif</label>
            <select name="type_rif" id="type_rif" class="form-control" required>
                <option value="">Seleccione...</option>
                @foreach($typerif as $type)
                    <option value="{{ $type->id }}" {{ optional($suplier)->type_rif == $type->id ? 'selected' : '' }}>{{ $type->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label for="rif">Rif</label>
            <input class="form-control @error('rif') is-invalid @enderror" placeholder="Rif" name="rif" type="text" value="{{ old('rif',@$suplier->rif) }}" id="rif" required>
        </div>
        <div class="col-md-4">
            <label for="name">Nombre</label>
            <input class="form-control @error('name') is-invalid @enderror" placeholder="Name" name="name" type="text" value="{{ old('name',@$suplier->name) }}" id="name" required>
        </div>
        <div class="col-md-4">
            <label for="phone">Teléfono</label>
            <input class="form-control @error('phone') is-invalid @enderror phone" placeholder="(xxx)-xxx-xx-xx" name="phone" type="text" value="{{ old('phone',@$suplier->phone) }}" id="phone" required>
        </div>
        <div class="col-md-4">
            <label for="email">Email</label>
            <input class="form-control @error('email') is-invalid @enderror" placeholder="Email" name="email" type="text" value="{{ old('email',@$suplier->email) }}" id="email" required>
        </div>
        <div class="col-md-4">
            <label for="social networks">Redes Sociales</label>
            <input class="form-control @error('social_networks') is-invalid @enderror" placeholder="Social Networks" name="social_networks" type="text" value="{{ old('social_networks',@$suplier->social_networks) }}" id="social_networks">
        </div>
        <div class="col-md-12 mt-5 mb-5">
            <h4><strong>DIRECCIÓN SEDE DEL PROVEERDOR DE SERVICIO</strong></h4>
        </div>
        <div class="col-md-4">
            <label for="state_id">Estado</label>
            <select class="form-control supliers estado_id" name="state_id" id="state_id" data-value="municipality_id" data-endpoint="get_municipios" data-municipio="{{ ($suplier) ? $suplier->municipality_id : ''}} ">
                <option value="">Seleccione...</option>
                @foreach($states as $relatedItem)
                    <option value="{{ $relatedItem->id }}" {{ old('state_id', @$suplier->state_id) == $relatedItem->id ? 'selected' : '' }}>
                        {{ $relatedItem->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label for="municipality_id">Municipio</label>    
            <select class="form-control supliers municipality_id municipio_id" name="municipality_id" id="municipality_id" data-value="parishe_id" data-endpoint="get_parishes" data-parroquia="{{ ($suplier) ? $suplier->parishe_id : ''}}">
            </select>
        </div>
        <div class="col-md-4">
            <label for="parishe_id">Parroquia</label> 
            <select class="form-control parishe_id  parroquia_id"  name="parishe_id" id="parishe_id">
            </select>
        </div>
        <div class="col-md-12">
            <label for="address">Dirección</label>
            <input class="form-control @error('address') is-invalid @enderror" placeholder="Dirección" name="address" type="text" value="{{ old('address',@$suplier->address) }}" id="address">
        </div>
        <div class="col-md-12 mt-5 mb-5">
            <h4><strong>ACTIVIDAD ECONÓMICA</strong></h4>
        </div>
        <div class="col-md-4">
            <label for="goods_supplier">Proveedor de Bienes</label>
            <select class="form-select @error('parishe_id') is-invalid @enderror form-control" name="goods_supplier" id="goods_supplier">
                <option value="si">Si</option>
                <option value="no">No</option>
            </select>
        </div>
        <div class="col-md-4">
            <label for="goods_supplier_type">Tipo de Proveedor de Bienes</label>
            <input class="form-control @error('goods_supplier_type') is-invalid @enderror" placeholder="Tipo de Proveedor de Bienes" name="goods_supplier_type" type="text" value="{{ old('goods_supplier_type',@$suplier->goods_supplier_type) }}" id="goods_supplier_type">
        </div>
        <div class="col-md-4">
            <label for="services_supplier">Proveedor de Servicio</label>
            <input class="form-control @error('services_supplier') is-invalid @enderror" placeholder="Proveedor de Servicio" name="services_supplier" type="text" value="{{ old('services_supplier',@$suplier->services_supplier) }}" id="services_supplier">
        </div>
        <div class="col-md-4">
            <label for="services_supplier_type">Tipo de Proveedor de Servicio</label>
            <input class="form-control @error('services_supplier_type') is-invalid @enderror" placeholder="Tipo de Proveedor de Servicio" name="services_supplier_type" type="text" value="{{ old('services_supplier_type',@$suplier->services_supplier_type) }}" id="services_supplier_type">
        </div>
        <div class="col-md-4">
            <label for="available_physical_space">¿ Cuenta con espacio físico ?</label>
            <select  class="form-control @error('available_physical_space') is-invalid @enderror" onchange="handleSwitchModifyRequired(this,'physical_space','req')" placeholder="¿ Cuenta con espacio físico ?" name="available_physical_space" type="text" value="{{ old('available_physical_space',@$suplier->available_physical_space) }}" id="available_physical_space">
                <option value="">Seleccione...</option>
                <option value="si" {{ $suplier->available_physical_space == 'si' ? 'selected' : '' }}>Si</option>
                <option value="no" {{ $suplier->available_physical_space == 'no' ? 'selected' : '' }}>No</option>
            </select>
        </div>
        <div class="col-md-4 physical_space" style="display:none;">
            <label for="state_id_physical_space">Estado Espacio Físico</label>
            <select class="form-control req supliers state" name="state_id_physical_space" id="state_id_physical_space" data-value="municipality_id_physical_space" data-endpoint="get_municipios" data-municipio="{{ ($suplier) ? $suplier->municipality_id_physical_space : ''}} ">
                <option value="">Seleccione...</option>
                @foreach($states as $relatedItem)
                    <option value="{{ $relatedItem->id }}" {{ $suplier->state_id_physical_space == $relatedItem->id ? 'selected' : '' }}>
                        {{ $relatedItem->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 physical_space" style="display:none;">
            <label for="municipality_id_physical_space">Municipio Espacio Físico</label>
            <select class="form-control req supliers municipality_id_physical_space municipality" name="municipality_id_physical_space" id="municipality_id_physical_space" data-value="parishe_id_physical_space" data-endpoint="get_parishes" data-parroquia="{{ ($suplier) ? $suplier->parishe_id_physical_space : ''}}">
            </select>
        </div>
        <div class="col-md-4 physical_space" style="display:none;">
            <label for="parishe_id_physical_space">Parroquia Espacio Físico</label>
            <select class="form-control req parishe_id_physical_space parishes" name="parishe_id_physical_space" id="parishe_id_physical_space">
            </select>
        </div>
        <div class="col-md-4 physical_space" style="display:none;">
            <label for="address_physical_space">Dirección del Espacio Físico</label>
            <input class="form-control req" placeholder="Address Physical Space" name="address_physical_space" type="text" value="{{ old('address_physical_space',@$suplier->address_physical_space) }}" id="address_physical_space">
        </div>
        <div class="col-md-12 mt-5 mb-5">
            <h4><strong>SERVICIOS PRESTADOS</strong></h4>
        </div>
        <div class="col-md-4">
            <label for="type_disability_service">¿ Ofrece Bienes y Servicios a personas con Discapacidad ?</label>
            <select  class="form-control @error('type_disability_service') is-invalid @enderror" onchange="handleSwitchModifyRequired(this,'disc','req_disc')" placeholder="¿ Ofrece Bienes y Servicios a personas con Discapacidad ?" name="type_disability_service" type="text" value="{{ old('type_disability_service',@$suplier->type_disability_service) }}" id="type_disability_service">
                <option value="">Seleccione...</option>
                <option value="si" {{ $suplier->type_disability_service == 'si' ? 'selected' : '' }}>Si</option>
                <option value="no" {{ $suplier->type_disability_service == 'no' ? 'selected' : '' }}>No</option>
            </select>
        </div>
        <div class="col-md-4 disc" style="display: none;">
            <div class="form-group">
                <label for="">Tipo Discapacidad General</label>
                <select name="tipo_discapacidad_general_id" class="form-control req_disc" data-tab="tab_2" >
                    <option value="">Seleccione...</option>
                    @foreach($Tipodiscapacidad as $tipos)
                    <option value="{{ $tipos->id }}" {{ optional($suplier)->tipo_discapacidad_general_id == $tipos->id ? 'selected' : '' }}>{{ $tipos->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <label for="has_staff">¿ Tiene personal a su cargo ?</label>
            <select  class="form-control" onchange="handleSwitchModifyRequired(this,'staff','req_staff')" placeholder="¿ Tiene personal a su cargo ?" name="has_staff" type="text" value="{{ old('has_staff',@$suplier->has_staff) }}" id="has_staff">
                <option value="">Seleccione...</option>
                <option value="si" {{ $suplier->has_staff == 'si' ? 'selected' : '' }}>Si</option>
                <option value="no" {{ $suplier->has_staff == 'no' ? 'selected' : '' }}>No</option>
            </select>
        </div>
        <div class="col-md-4 staff" style="display: none;">
            <label for="staff_quantity">Indique Cuantas</label>
            <input class="form-control req_staff" placeholder="Indique Cuantas" name="staff_quantity" type="text" value="{{ old('staff_quantity',@$suplier->staff_quantity) }}" id="staff_quantity">
        </div>
        <div class="col-md-4">
            <label for="has_staff">¿ Tiene a su cargo Equipo Multidisciplinario ?</label>
            <select  class="form-control @error('has_equipment_multidisciplinary') is-invalid @enderror" placeholder="¿ Tiene a su cargo Equipo Multidisciplinario ?" name="has_equipment_multidisciplinary" type="text" value="{{ old('has_equipment_multidisciplinary',@$suplier->has_equipment_multidisciplinary) }}" id="has_equipment_multidisciplinary">
                <option value="">Seleccione...</option>
                <option value="si" {{ $suplier->has_equipment_multidisciplinary == 'si' ? 'selected' : '' }}>Si</option>
                <option value="no" {{ $suplier->has_equipment_multidisciplinary == 'no' ? 'selected' : '' }}>No</option>
            </select>
        </div>
        <div class="col-md-4">
            <label for="services_offer">Mencione cuales servicios profesionales ofrece</label>
            <select  class="form-control @error('services_offer') is-invalid @enderror"  placeholder="Servicios Profesionales" name="services_offer" type="text" value="{{ old('services_offer',@$suplier->services_offer) }}" id="services_offer">
                <option value="">Seleccione...</option>
                <option value="to" {{ $suplier->services_offer == 'to' ? 'selected' : '' }}>TO</option>
                <option value="tl" {{ $suplier->services_offer == 'tl' ? 'selected' : '' }}>TL</option>
                <option value="psicologia" {{ $suplier->services_offer == 'psicologia' ? 'selected' : '' }}>PSICOLOGÍA</option>
                <option value="psicopedagogia" {{ $suplier->services_offer == 'psicopedagogia' ? 'selected' : '' }}>PSICOPEDAGOGÍA</option>
            </select>
        </div>
        <div class="col-md-4">
            <label for="requires_proof_registration">Requiere Constancia de Registro</label>
            <select  class="form-control @error('requires_proof_registration') is-invalid @enderror" onchange="handleSwitchModifyRequired(this,'voucher','req_voucher')" placeholder="Requiere Constancia de Registro" name="requires_proof_registration" type="text" value="{{ old('requires_proof_registration',@$suplier->requires_proof_registration) }}" id="requires_proof_registration">
                <option value="">Seleccione...</option>
                <option value="si" {{ $suplier->requires_proof_registration == 'si' ? 'selected' : '' }}>Si</option>
                <option value="no" {{ $suplier->requires_proof_registration == 'no' ? 'selected' : '' }}>No</option>
            </select>
        </div>
        <div class="col-md-4 voucher" style="display: none;">
            <label for="payment_voucher">Voucher de Pago</label>
            <input class="form-control req_voucher" placeholder="Adjuntar Voucher de Pago" name="payment_voucher" type="file" value="{{ old('payment_voucher',@$suplier->payment_voucher) }}" id="payment_voucher">
        </div>
    </div>
    @if($metodo != 'show')
        <div class="form-group mt-5 d-flex justify-content-end">
            <button class="btn btn-light-success font-weight-bold mr-1 mb-1" id="btn-Suplier">
                {{ trans('global.save') }}
            </button>
        </div>
    @endif
</form>
@if($metodo == 'show')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('formCRUDSuplier');
            if (form) {
                Array.from(form.elements).forEach(function(el) {
                    if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
                        el.readOnly = true;
                    } else if (el.tagName === 'SELECT' || el.type === 'file') {
                        el.disabled = true;
                    }
                });
                // Deshabilitar el botón de guardar si existe
                const btn = document.getElementById('btn-Suplier');
                if (btn) btn.disabled = true;
            }
        });
    </script>
@endif
        