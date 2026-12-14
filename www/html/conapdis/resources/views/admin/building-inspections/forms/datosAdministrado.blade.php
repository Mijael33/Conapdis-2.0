<form id="datosAdmin" action="#" role="form" style="display: contents;">
    <div class="form-group hide">
        <input type="hidden" id="id" name="id" class="guide_inspection_id">
        <input type="hidden" class="form-control type-form"  name="user_id" value="{{ \Auth::user()->id }}">
        <input type="hidden" class="form-control type-form"  name="busine_id" value="{{ ($busine) ? $busine->id : '' }}">
        <input type="hidden" class="form-control type-form"  name="num_guia" value="{{ $num_guia }}" readonly>
        <input type="hidden" class="form-control type-form"  name="date_inspection" value="{{ date('Y-m-d') }}">
        <!--input type="hidden" class="form-control type-form"  name="expedient_id" value="{{ ($expedient) ? $expedient->id : '' }}"-->
        <input type="hidden" class="form-control type-form inspection_unit_id"  name="inspection_unit_id">
        <input type="hidden" class="form-control type-form"  name="inspection_request_id" id="inspection_request_id" value="{{ ($inspectionReq) ? $inspectionReq->id : '' }}">
        <input class="form-control" type="hidden" name="nomenclature"  value="{{ $correlativo ?? '' }}" readonly>
    </div>
    @csrf

    <div class="form-group col-lg-12">
        <h3><b>5.   DE LOS DATOS DEL ADMINISTRADO (A) DESIGNADO (A) PARA EL ACOMPAÑAMIENTO DURANTE LA PRACTICA DE LA INSPECCIÓN</b></h3>
    </div>

    <div class="form-group col-lg-4">
        <label for="name_admin_designe">Nombre (s)</label>
        <input class="form-control {{ $errors->has('name_admin_designe') ? 'is-invalid' : '' }}" type="text" name="name_admin_designe" id="name_admin_designe" value="{{ old('name_admin_designe') }}">
        @if($errors->has('name_admin_designe'))
            <div class="invalid-feedback">
                {{ $errors->first('name_admin_designe') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.name_admin_designe_helper') --}}</span>
    </div>
    <div class="form-group col-lg-4">
        <label for="last_name_admin_designe">Apellido (s)</label>
        <input class="form-control {{ $errors->has('last_name_admin_designe') ? 'is-invalid' : '' }}" type="text" name="last_name_admin_designe" id="last_name_admin_designe" value="{{ old('last_name_admin_designe') }}">
        @if($errors->has('last_name_admin_designe'))
            <div class="invalid-feedback">
                {{ $errors->first('last_name_admin_designe') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.last_name_admin_designe_helper') --}}</span>
    </div>
    <div class="form-group col-lg-4">
        <label for="identity_card_admin">C.I.Nº</label>
        <input class="form-control {{ $errors->has('identity_card_admin') ? 'is-invalid' : '' }}" type="number" min="1000000" max="99999999" name="identity_card_admin" id="identity_card_admin" value="{{ old('identity_card_admin') }}" minlength="7" maxlength="8" required>
        @if($errors->has('identity_card_admin'))
            <div class="invalid-feedback">
                {{ $errors->first('identity_card_admin') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.identity_card_admin_helper') --}}</span>
    </div>
    <div class="form-group col-lg-4">
        <label for="position_id">Cargo</label>
            <select class="form-control select2 {{ $errors->has('position_id') ? 'is-invalid' : '' }}" name="position_id" id="position_id" required>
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
                <select class="form-control" name="prefix_admin" id="prefix_admin">
                    <option value="0412">0412</option>
                    <option value="0422">0422</option>
                    <option value="0414">0414</option>
                    <option value="0424">0424</option>
                    <option value="0416">0416</option>
                    <option value="0426">0426</option>
                    <option value="0212">0212</option>
                </select>
            </div>
            <div class="col-lg-8">
                <label for="phone_admin">Telefono</label>
                <input class="form-control {{ $errors->has('phone_admin') ? 'is-invalid' : '' }}" type="number" name="phone_admin" id="phone_admin" value="{{ old('phone_admin') }}">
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
        <input class="form-control {{ $errors->has('email_admin') ? 'is-invalid' : '' }}" type="email" name="email_admin" id="email_admin" value="{{ old('email_admin') }}">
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
            <select class="form-control select2 {{ $errors->has('occupation_type_id') ? 'is-invalid' : '' }}" name="occupation_type_id" id="occupation_type_id" required>
                @foreach($occupation_types as $id => $entry)
                    <option value="{{ $id }}" {{ old('occupation_type_id') == $id ? 'selected' : '' }}>{{ $entry }}</option>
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
        <input class="form-control {{ $errors->has('ejecutivos') ? 'is-invalid' : '' }} ejecutivos" min="0" type="number" name="ejecutivos" id="ejecutivos" value="0">
        @if($errors->has('ejecutivos'))
            <div class="invalid-feedback">
                {{ $errors->first('ejecutivos') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.ejecutivos_helper') --}}</span>
    </div>
    <div class="form-group col-lg-6">
        <label for="empleados">Empleados o Empleadas</label>
        <input class="form-control {{ $errors->has('empleados') ? 'is-invalid' : '' }} empleados" min="0" type="number" name="empleados" id="empleados" value="0">
        @if($errors->has('empleados'))
            <div class="invalid-feedback">
                {{ $errors->first('empleados') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.empleados_helper') --}}</span>
    </div>
    <div class="form-group col-lg-6">
        <label for="obreros">Obreros u Obreras</label>
        <input class="form-control {{ $errors->has('obreros') ? 'is-invalid' : '' }} obreros" min="0" type="number" name="obreros" id="obreros" value="0">
        @if($errors->has('obreros'))
            <div class="invalid-feedback">
                {{ $errors->first('obreros') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.obreros_helper') --}}</span>
    </div>
    <div class="form-group col-lg-6">
        <label for="total_nomina">Total Nómina</label>
        <input class="form-control {{ $errors->has('total_nomina') ? 'is-invalid' : '' }}" min="0" type="number" name="total_nomina" id="total_nomina" readonly value="{{ old('total_nomina') }}">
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

    <table class=" table-striped table-responsive">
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
                <td colspan="2">1 Persona C/Discapacidad</td>
                <td colspan="2">2 Persona C/Discapacidad</td>
                <td colspan="2">3 Persona C/Discapacidad</td>
                <td colspan="2">4 Persona C/Discapacidad</td>
                <td colspan="2">5 Persona C/Discapacidad</td>
            </tr>
            <tr>
            <td><input type="radio" class="rango-nomina-input" name="de_20_a_39" value="si">SI</td>
            <td><input type="radio" class="rango-nomina-input" name="de_20_a_39" value="no">NO</td>

            <td><input type="radio" class="rango-nomina-input" name="de_40_a_59" value="si">SI</td>
            <td><input type="radio" class="rango-nomina-input" name="de_40_a_59" value="no">NO</td>

            <td><input type="radio" class="rango-nomina-input" name="de_60_a_79" value="si">SI</td>
            <td><input type="radio" class="rango-nomina-input" name="de_60_a_79" value="no">NO</td>

            <td><input type="radio" class="rango-nomina-input" name="de_80_a_99" value="si">SI</td>
            <td><input type="radio" class="rango-nomina-input" name="de_80_a_99" value="no">NO</td>

            <td><input type="radio" class="rango-nomina-input" name="de_100_a_119" value="si">SI</td>
            <td><input type="radio" class="rango-nomina-input" name="de_100_a_119" value="no">NO</td>
        </tr>
        </tbody>
    </table>

    <legend>Si  supera  el  número  119  del  Total  Nómina  (T.N.)  Especificar  Número  de Personas con Discapacidad Permanente Incorporadas al Plantel de Trabajo:</legend>
    <input type="text" class="form-control" name="people_disabilities" id="people_disabilities">

    <div class="form-group col-lg-12" style="margin-top: 20px;">
        <label>g. Ley especial de Trabajadores y trabajadoras Articulo 11</label>
        <div class="form-check-inline">
            <label class="form-check-label">
                Aplica: Sí
                <input type="radio" class="form-check-input clear" name="ley_trabajadores" value="si">
            </label>
        </div>
        <div class="form-check-inline">
            <label class="form-check-label">
                No
                <input type="radio" class="form-check-input clear" name="ley_trabajadores" value="no">
            </label>
        </div>
        @if($errors->has('ley_trabajadores'))
            <div class="text-danger small">{{ $errors->first('ley_trabajadores') }}</div>
        @endif
    </div>

    <script>
        // Al enfocar: si el valor es "0" lo borramos para facilitar la edición.
        // Al perder el foco: si queda vacío, restauramos el "0".
        document.addEventListener('DOMContentLoaded', function () {
            ['ejecutivos', 'empleados', 'obreros'].forEach(function (id) {
                var el = document.getElementById(id);
                if (!el) return;

                el.addEventListener('focus', function () {
                    if (this.value === '0') this.value = '';
                });

                el.addEventListener('blur', function () {
                    if (String(this.value).trim() === '') this.value = '0';
                });
            });
        });
    </script>
</form>