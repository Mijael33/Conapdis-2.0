<form id="guiaInspection" action="#" role="form" style="display: contents;">
    <div class="form-group ">
    <input type="hidden" class="form-control type-form" id="id" name="id" readonly>
    <input type="hidden" class="form-control type-form"  name="user_id" value="{{ \Auth::user()->id }}" readonly>
    <input type="hidden" class="form-control type-form"  name="inspection_request_id" value="{{ isset($inspectionReq) ? $inspectionReq->id : '' }}" readonly>
    <input type="hidden" class="form-control type-form"  name="busine_id" value="{{ $busine->id }}" readonly>
    <input type="hidden" class="form-control"  name="guide_inspection_id" id="guiaInspectionhide" value="{{ isset($guiaInspection) ? $guiaInspection->id : '' }}" readonly>
       
        <!-- Campo para reinspección -->
       
    </div>
    @csrf
 
    <!-- <div class="form-group col-lg-12">
        <span class="btn btn-warning btn-md" id="generate-nomenclature" style="display:none;"></span>
    </div> -->
    <div class="form-group col-lg-12">
        <h3><b>1. GUIA DE INSPECCIÓN</b></h3>
    </div>
    <div class="form-group col-lg-6">
        <label for="num_guia">Nº Correlativo</label>
    <input class="form-control {{ $errors->has('num_guia') ? 'is-invalid' : '' }} nomenclature" type="text" id="nomenclature" name="nomenclature"  value="{{ (isset($guiaInspection->nomenclature)) ? $guiaInspection->nomenclature : '' }}" readonly>
        @if($errors->has('num_guia'))
            <div class="invalid-feedback">
                {{ $errors->first('num_guia') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.num_guia_helper') --}}</span>
    </div>

    <div class="form-group col-lg-6">
        <label for="date_inspection">Fecha de Inspección</label>
    <input class="form-control date {{ $errors->has('date_inspection') ? 'is-invalid' : '' }}" type="text" name="date_inspection" id="date_inspection" value="{{ (isset($guiaInspection->date_inspection)) ? $guiaInspection->date_inspection : date('d-m-Y') }}" readonly>
        @if($errors->has('date_inspection'))
            <div class="invalid-feedback">
                {{ $errors->first('date_inspection') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_inspection_helper') --}}</span>
    </div>

    <div class="form-group col-lg-12">
        <h3><b>2. DEL REGISTRO</b></h3>
    </div>

    <div class="form-group col-lg-4">
        <label for="date">Nº de Expediente</label>
    <input class="form-control {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="expedient_id" id="expedient_id" value="{{ (isset($expedient->num_expedient)) ? $expedient->num_expedient : '' }}" readonly>
        @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>
    <div class="form-group col-lg-4">
        <label for="date">Nº de Solicitud de Inspección</label>
    <input class="form-control {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="" id="" value=" {{ (isset($inspectionReq->payroll_number)) ? $inspectionReq->payroll_number : '' }} " readonly>
        @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>
    <div class="form-group col-lg-4">
        <label for="inspections_unit_id">Unidad de Fiscalización</label>
        <select class="form-control select2 {{ $errors->has('inspections_unit_id') ? 'is-invalid' : '' }}" name="inspections_unit_id" required disabled>
                @foreach($inspectionUnit as $id => $entry)
                <option value="{{ $id }}" {{ optional($guiaInspection)->inspection_unit_id == $id ? 'selected' : '' }}>{{ $entry }}</option>
                @endforeach
            </select>
        @if($errors->has('inspections_unit_id'))
            <div class="invalid-feedback">
                {{ $errors->first('inspections_unit_id') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>

    <div class="form-group col-lg-12">
        <h3><b>3.   DE LOS DATOS DE LA ENTIDAD DE TRABAJO O RAZÓN SOCIAL Y DIRECCIÓN</b></h3>
    </div>

    <div class="form-group col-lg-6">
        <label for="date">Razón Social</label>
    <input class="form-control {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="" id="" value="{{ (isset($busine->nombre)) ? $busine->nombre : '' }}" readonly>
        @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>
    <div class="form-group col-lg-6">
        <label for="date">Registro de Información Fiscal R.I.F</label>
    <input class="form-control {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="" id="" value="{{ (isset($busine->rif)) ? $busine->rif : '' }}" readonly>
        @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>
    <div class="form-group col-lg-12">
        <h5>C. Denominación Comercial</h5>
    </div>

    <div class="form-group col-lg-4">
        <label for="date">e. Estado</label>
    <input class="form-control {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="" id="" value="{{ (isset($busine->state)) ? $busine->state->nombre : '' }}" readonly>
        @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>
    <div class="form-group col-lg-4">
        <label for="date">f. Municipio</label>
    <input class="form-control {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="" id="" value="{{ (isset($busine->municipality)) ? $busine->municipality->nombre : '' }}" readonly>
        @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>
    <div class="form-group col-lg-4">
        <label for="date">g. Parroquia</label>
    <input class="form-control {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="" id="" value="{{ (isset($busine->parishe)) ? $busine->parishe->nombre : '' }}" readonly>
        @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>
    <div class="form-group col-lg-12">
        <h5>h. Dirección</h5>
    <textarea class="form-control" name="" id="" cols="140" rows="1" readonly>{{ (isset($busine)) ? $busine->direccion : '' }}</textarea>
    </div>
    <div class="form-group col-lg-6">
        <label for="date"> Número (s) telefonico (s)</label>
    <input class="form-control {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="" id="" value="{{ (isset($busine->telefono1)) ? $busine->telefono1 : '' }}" readonly>
        @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>
    <div class="form-group col-lg-6">
        <label for="date">E-mail</label>
    <input class="form-control {{ $errors->has('date') ? 'is-invalid' : '' }}" type="email" name="" id="" value="{{ (isset($busine->correo_electronico)) ? $busine->correo_electronico : '' }}" readonly>
        @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>

    <div class="form-group col-lg-12">
        <h3><b>4.   DEL REPRESENTANTE LEGAL DE LA ENTIDAD DE TRABAJO O RAZÓN SOCIAL</b></h3>
    </div>

    <div class="form-group col-lg-6">
        <label for="date">Nombre</label>
    <input class="form-control {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="" id="" value="{{ (isset($busine->nombres_representante_legal)) ? $busine->nombres_representante_legal : '' }}" readonly>
        @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>
    <div class="form-group col-lg-6">
        <label for="date">Apellido</label>
    <input class="form-control {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="" id="" value="{{ (isset($busine->apellidos_representante_legal)) ? $busine->apellidos_representante_legal : '' }}" readonly>
        @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>
    <div class="form-group col-lg-6">
        <label for="date">C.I.Nº</label>
    <input class="form-control {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="" id="" value="{{ (isset($busine->cedula_representante_legal)) ? $busine->cedula_representante_legal : '' }}" readonly>
        @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>
    <div class="form-group col-lg-6">
        <label for="date">Cargo</label>
    <input class="form-control {{ $errors->has('date') ? 'is-invalid' : '' }}" type="text" name="" id="" value="{{ (isset($busine->position)) ? $busine->position->nombre : '' }}" readonly>
        @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
        @endif
        <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
    </div>
</form>