<form id="datosAdmin" action="#" role="form" style="display: contents;">
    <div class="form-group hide ">
    <input type="hidden" class="form-control type-form clear" id="datos_admin_id" name="id" value="{{ optional($guiaInspection)->id }}" readonly>
    <input type="hidden" class="form-control type-form"  name="user_id" value="{{ \Auth::user()->id }}" readonly>
    <input type="hidden" class="form-control type-form"  name="busine_id" value="{{ ($busine) ? $busine->id : '' }}" readonly>
    <input type="hidden" class="form-control type-form"  name="num_guia" id="num_guia_id_next" value="" readonly>
    <input type="hidden" class="form-control type-form"  name="date_inspection" value="{{ date('Y-m-d') }}" readonly>
    <input type="hidden" class="form-control type-form inspection_unit_id"  name="inspection_unit_id" readonly>
    <input type="hidden" class="form-control type-form"  name="inspection_request_id" id="inspection_request_id" value="{{ ($inspectionReq) ? $inspectionReq->id : '' }}" readonly>
    <input type="hidden" class="form-control type-form"  name="type_inspection" id="type_inspection" readonly>
    <input type="hidden" class="form-control type-form" name="parent_id" id="parent_id" value="" readonly>
    <input type="hidden" class="form-control type-form nomenclature"  name="nomenclature" id="nomenclature" value="{{ isset($guiaInspection) ? $guiaInspection->nomenclature : '' }}" readonly>
     <input class="form-control" type="text" name="expedient_id"  value="{{ (isset($expedient->num_expedient)) ? $expedient->num_expedient : '' }}" hidden readonly>
    </div>
    @csrf

    <div class="form-group col-lg-12">
        <h3><b>5.   DE LOS DATOS DEL ADMINISTRADO (A) DESIGNADO (A) PARA EL ACOMPAÑAMIENTO DURANTE LA PRACTICA DE LA INSPECCIÓN</b></h3>
    </div>

    <div class="form-group col-lg-4">
        <label for="name_admin_designe">Nombre (s)</label>
    <input class="form-control {{ $errors->has('name_admin_designe') ? 'is-invalid' : '' }} clear" type="text" name="name_admin_designe" id="name_admin_designe" value="{{ $guiaInspection->name_admin_designe }}" readonly>
        @if($errors->has('name_admin_designe'))
            <div class="invalid-feedback">
                {{ $errors->first('name_admin_designe') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.name_admin_designe_helper') --}}</span>
    </div>
    <div class="form-group col-lg-4">
        <label for="last_name_admin_designe">Apellido (s)</label>
    <input class="form-control {{ $errors->has('last_name_admin_designe') ? 'is-invalid' : '' }} clear" type="text" name="last_name_admin_designe" id="last_name_admin_designe" value="{{ $guiaInspection->last_name_admin_designe }}" readonly>
        @if($errors->has('last_name_admin_designe'))
            <div class="invalid-feedback">
                {{ $errors->first('last_name_admin_designe') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.last_name_admin_designe_helper') --}}</span>
    </div>
    <div class="form-group col-lg-4">
        <label for="identity_card_admin">C.I.Nº</label>
    <input class="form-control {{ $errors->has('identity_card_admin') ? 'is-invalid' : '' }} clear" type="number" min="0" name="identity_card_admin" id="identity_card_admin" value="{{ $guiaInspection->identity_card_admin }}" readonly>
        @if($errors->has('identity_card_admin'))
            <div class="invalid-feedback">
                {{ $errors->first('identity_card_admin') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.identity_card_admin_helper') --}}</span>
    </div>
    <div class="form-group col-lg-4">
        <label for="position_id">Cargo</label>
            <select class="form-control select2 {{ $errors->has('position_id') ? 'is-invalid' : '' }} clear" name="position_id" id="position_id" required disabled>
                @foreach($positions as $id => $entry)
                    <option value="{{ $id }}" {{ ($guiaInspection) ? $guiaInspection->position_id == $id ? 'selected' : '' : '' }}>{{ $entry }}</option>
                @endforeach
            </select>
        @if($errors->has('position_id'))
            <div class="invalid-feedback">
                {{ $errors->first('position_id') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.position_id_helper') --}}</span>
    </div>
     <div class="form-group col-lg-8">
        <div class="row">
            <div class="col-lg-4">
                <label for="prefix_admin">Prefijo</label>
                <select class="form-control clear" name="prefix_admin" id="prefix_admin">
                    <option value="0412" {{ optional($guiaInspection->prefix_admin) == '0412' ? 'selected' : '' }}>0412</option>
                    <option value="0422" {{ optional($guiaInspection->prefix_admin) == '0422' ? 'selected' : '' }}>0422</option>
                    <option value="0414" {{ optional($guiaInspection->prefix_admin) == '0414' ? 'selected' : '' }}>0414</option>
                    <option value="0424" {{ optional($guiaInspection->prefix_admin) == '0424' ? 'selected' : '' }}>0424</option>
                    <option value="0416" {{ optional($guiaInspection->prefix_admin) == '0416' ? 'selected' : '' }}>0416</option>
                    <option value="0426" {{ optional($guiaInspection->prefix_admin) == '0426' ? 'selected' : '' }}>0426</option>
                    <option value="0212" {{ optional($guiaInspection->prefix_admin) == '0212' ? 'selected' : '' }}>0212</option>
                <!-- select deshabilitado -->
                <script>document.getElementById('prefix_admin').setAttribute('disabled', 'disabled');</script>
                </select>
            </div>
            <div class="col-lg-8">
             <label for="phone_admin">Telefono</label>
     
    <input class="form-control {{ $errors->has('phone_admin') ? 'is-invalid' : '' }} clear" type="number" name="phone_admin" id="phone_admin" value="{{ $guiaInspection->phone_admin }}" readonly>
        @if($errors->has('phone_admin'))
            <div class="invalid-feedback">
                {{ $errors->first('phone_admin') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
            </div>
        </div>
    </div>
    <div class="form-group col-lg-4">
        <label for="email_admin">E-mail</label>
        
    <input class="form-control {{ $errors->has('email_admin') ? 'is-invalid' : '' }} clear" type="email" name="email_admin" id="email_admin" value="{{ $guiaInspection->email_admin }}" readonly>
        @if($errors->has('email_admin'))
            <div class="invalid-feedback">
                {{ $errors->first('email_admin') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.email_admin_helper') --}}</span>
    </div>

    <div class="form-group col-lg-12">
        <h3><b>6.   DE LA CLASIFICACIÓN DE LA EDIFICACIÓN SEGÚN EL TIPO DE OCUPACIÓN</b></h3>
    </div>

    <div class="form-group col-lg-6">
        <div class="form-group">
            <label for="occupation_type_id" class="required">Ocupación</label>
            <select class="form-control select2 {{ $errors->has('occupation_type_id') ? 'is-invalid' : '' }} clear" name="occupation_type_id" id="occupation_type_id" required disabled>
                @foreach($occupation_types as $id => $entry)
                    <option value="{{ $id }}" {{ $guiaInspection->occupation_type_id == $id ? 'selected' : '' }}>{{ $entry }}</option>
                @endforeach
            </select>
            @if($errors->has('occupation_type_id'))
                <div class="invalid-feedback">
                    {{ $errors->first('occupation_type_id') }}
                </div>
            @endif

        </div>
    </div>

    <div class="form-group col-lg-12">
        <h3><b>7.   DEL EMPLEO PARA LAS PERSONAS CON DISCAPACIDAD – INSERCIÓN LABORAL</b></h3>
    </div>

    <div class="form-group col-lg-12">
        <h5>7.1. De la Nómina Total</h5>
    </div>

    <div class="form-group col-lg-6">
        <label for="ejecutivos">Ejecutivos o Ejecutivas</label>
       
    <input class="form-control {{ $errors->has('ejecutivos') ? 'is-invalid' : '' }} clear" min="0" type="number" name="ejecutivos" id="ejecutivos" value="{{ optional($guideLaborInsertion)->ejecutivos }}" disabled>
        @if($errors->has('ejecutivos'))
            <div class="invalid-feedback">
                {{ $errors->first('ejecutivos') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.ejecutivos_helper') --}}</span>
    </div>
    <div class="form-group col-lg-6">
        <label for="empleados">Empleados o Empleadas</label>
    
    <input class="form-control {{ $errors->has('empleados') ? 'is-invalid' : '' }} clear" min="0" type="number" name="empleados" id="empleados" value="{{ optional($guideLaborInsertion)->empleados }}" disabled>
        @if($errors->has('empleados'))
            <div class="invalid-feedback">
                {{ $errors->first('empleados') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.empleados_helper') --}}</span>
    </div>
    <div class="form-group col-lg-6">
        <label for="obreros">Obreros u Obreras</label>
     
    <input class="form-control {{ $errors->has('obreros') ? 'is-invalid' : '' }} clear" min="0" type="number" name="obreros" id="obreros" value="{{ optional($guideLaborInsertion)->obreros }}" disabled>
        @if($errors->has('obreros'))
            <div class="invalid-feedback">
                {{ $errors->first('obreros') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.obreros_helper') --}}</span>
    </div>
    <div class="form-group col-lg-6">
        <label for="total_nomina">Total Nómina</label>
   
    <input class="form-control {{ $errors->has('total_nomina') ? 'is-invalid' : '' }} clear" min="0" type="number" name="total_nomina" id="total_nomina" readonly value="{{ optional($guideLaborInsertion)->total_nomina }}" disabled>
        @if($errors->has('total_nomina'))
            <div class="invalid-feedback">
                {{ $errors->first('total_nomina') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.total_nomina_helper') --}}</span>
    </div>

    <div class="form-group col-lg-12">
        <h5><b>7.2.   Del 5% de las Personas con Discapacidad Permanente Incorporadas al Plantel de Trabajo</b></h5>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th colspan="2">De 20 a 39 (T.N.)</th>
                <th colspan="2">De 40 a 59 (T.N.)</th>
                <th colspan="2">De 60 a 79 (T.N.)</th>
                <th colspan="2">De 80 a 99 (T.N.)</th>
                <th colspan="2">De 100 a 119 (T.N.)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
            <td>
                <input type="radio" class="rango-nomina-input clear" name="de_20_a_39" value="si"
                    {{ (isset($guideLaborInsertion->de_20_a_39) && $guideLaborInsertion->de_20_a_39 == 'si') ? 'checked' : '' }} disabled>SI
            </td>
            <td>
                <input type="radio" class="rango-nomina-input clear" name="de_20_a_39" value="no"
                    {{ (isset($guideLaborInsertion->de_20_a_39) && $guideLaborInsertion->de_20_a_39 == 'no') ? 'checked' : '' }} disabled>NO
            </td>

            <td>
                <input type="radio" class="rango-nomina-input clear" name="de_40_a_59" value="si"
                    {{ (isset($guideLaborInsertion->de_40_a_59) && $guideLaborInsertion->de_40_a_59 == 'si') ? 'checked' : '' }} disabled>SI
            </td>
            <td>
                <input type="radio" class="rango-nomina-input clear" name="de_40_a_59" value="no"
                    {{ (isset($guideLaborInsertion->de_40_a_59) && $guideLaborInsertion->de_40_a_59 == 'no') ? 'checked' : '' }} disabled>NO
            </td>

            <td>
                <input type="radio" class="rango-nomina-input clear" name="de_60_a_79" value="si"
                    {{ (isset($guideLaborInsertion->de_60_a_79) && $guideLaborInsertion->de_60_a_79 == 'si') ? 'checked' : '' }} disabled>SI
            </td>
            <td>
                <input type="radio" class="rango-nomina-input clear" name="de_60_a_79" value="no"
                    {{ (isset($guideLaborInsertion->de_60_a_79) && $guideLaborInsertion->de_60_a_79 == 'no') ? 'checked' : '' }} disabled>NO
            </td>

            <td>
                <input type="radio" class="rango-nomina-input clear" name="de_80_a_99" value="si"
                    {{ (isset($guideLaborInsertion->de_80_a_99) && $guideLaborInsertion->de_80_a_99 == 'si') ? 'checked' : '' }} disabled>SI
            </td>
            <td>
                <input type="radio" class="rango-nomina-input clear" name="de_80_a_99" value="no"
                    {{ (isset($guideLaborInsertion->de_80_a_99) && $guideLaborInsertion->de_80_a_99 == 'no') ? 'checked' : '' }} disabled>NO
            </td>

            <td>
                <input type="radio" class="rango-nomina-input clear" name="de_100_a_119" value="si"
                    {{ (isset($guideLaborInsertion->de_100_a_119) && $guideLaborInsertion->de_100_a_119 == 'si') ? 'checked' : '' }} disabled>SI
            </td>
            <td>
                <input type="radio" class="rango-nomina-input clear" name="de_100_a_119" value="no"
                    {{ (isset($guideLaborInsertion->de_100_a_119) && $guideLaborInsertion->de_100_a_119 == 'no') ? 'checked' : '' }} disabled>NO
            </td>
        </tr>
        </tbody>
    </table>

    <legend>Si  supera  el  número  119  del  Total  Nómina  (T.N.)  Especificar  Número  de Personas con Discapacidad Permanente Incorporadas al Plantel de Trabajo:</legend>

    <input type="text" class="form-control" name="people_disabilities" id="people_disabilities" readonly>

    <div class="form-group col-lg-12">
        <label>g. Ley especial de Trabajadores y trabajadoras Articulo 11</label>
        <div class="form-check-inline">
            <label class="form-check-label">
                Aplica: Sí
                <input type="radio" class="form-check-input clear" name="ley_trabajadores" value="si"
                    {{ (isset($guideLaborInsertion->ley_trabajadores) && $guideLaborInsertion->ley_trabajadores == 'si') ? 'checked' : '' }} disabled>
            </label>
        </div>
        <div class="form-check-inline">
            <label class="form-check-label">
                No
                <input type="radio" class="form-check-input clear" name="ley_trabajadores" value="no"
                    {{ (isset($guideLaborInsertion->ley_trabajadores) && $guideLaborInsertion->ley_trabajadores == 'no') ? 'checked' : '' }} disabled>
            </label>
        </div>
        @if($errors->has('ley_trabajadores'))
            <div class="invalid-feedback">
                {{ $errors->first('ley_trabajadores') }}
            </div>
        @endif
    </div>
</form>