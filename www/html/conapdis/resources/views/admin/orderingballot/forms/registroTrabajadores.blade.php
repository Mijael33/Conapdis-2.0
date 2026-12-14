<form id="registroTrabajador" action="#" role="form" style="display: contents;">
    <div class="form-group hide">
        <input type="hidden" id="id" name="id">
        <input type="hidden" class="form-control type-form" name="user_id" value="{{ \Auth::user()->id }}">
        <input type="hidden" class="form-control type-form guide_inspection_id" name="guide_inspection_id" value="{{ isset($guiaInspection) ? $guiaInspection->id : '' }}">

    </div>
    @csrf
    <div class="form-group col-lg-12">
        <h3><b>9. DEL REGISTRO DE TRABAJADORES (AS) CON DISCAPACIDAD ANTE EL CONAPDIS</b></h3>
    </div>

    <legend style="font-style: oblique;" class="text-center">Ley para las Personas con Discapacidad - G.O. N° 38.598 - 05/01/2007 Artículos: 72.</legend>
    <div class="form-group col-lg-12">

    </div>

    <h5 class="justify"><b>De la Información Semestral Emitida al CONAPDIS sobre el Número de Trabajadores (as) con Discapacidad Empleados (as), Su Identidad, Tipo de Discapacidad y Actividad que desempeña cada uno (a)</b></h5>

    <div class="form-group col-lg-12">

    </div>
    <div class="row">
        <div class="form-group col-lg-12" id="chk_informado_conapdis">
            <span>¿La entidad de trabajo ha informado a <b>CONAPDIS</b>?</span><br>
            <div class="input-group">
                <span class="radio">
                    <label>
                        <input type="radio" class="radiobox ha_informado_conapdis" name="ha_informado_conapdis" value="si" {{ optional($GuideWorkerRegistration)->ha_informado_conapdis == 'si' ? 'checked' : '' }}>
                        <span> SI</span>
                    </label>
                    <label>
                        <input type="radio" class="radiobox ha_informado_conapdis" name="ha_informado_conapdis" value="no" {{ optional($GuideWorkerRegistration)->ha_informado_conapdis == 'no' ? 'checked' : '' }}>
                        <span> NO</span>
                    </label>
                </span>
            </div>

            @if($errors->has('date'))
            <div class="invalid-feedback">
                {{ $errors->first('date') }}
            </div>
            @endif
            <span class="help-block">{{-- trans('cruds.antecedent.fields.date_helper') --}}</span>
        </div>
        <div class="form-group col-lg-6" id="select" style="display:none">
            <label for="date_segundo_sem">Periodo</label>
            <select name="periodo_id" id="periodo_id" class="form-control">
                @foreach($periods as $period)
                <option value="{{$period->id}}" {{ ($GuideWorkerRegistration) ?  $GuideWorkerRegistration->periodo_id == $period->id ? 'selected' : '' : '' }}>{{$period->nombre}}</option>
                @endforeach
            </select>
            @if($errors->has('periodo_id'))
            <div class="invalid-feedback">
                {{ $errors->first('periodo_id') }}
            </div>
            @endif
            <span class="help-block">{{-- trans('cruds.antecedent.fields.date_segundo_sem_helper') --}}</span>
        </div>
    </div>

    <div class="row" id="periodo_si" style="display:none">
        <div class="form-group col-lg-6">
            <label for="constancia_primer_sem">Constancia del Primer Semestre</label>
            <input class="checkbox {{ $errors->has('constancia_primer_sem') ? 'is-invalid' : '' }}" type="checkbox" name="constancia_primer_sem" id="constancia_primer_sem" value="si" {{ optional($GuideWorkerRegistration)->constancia_primer_sem == 'si' ? 'checked' : '' }}>
            @if($errors->has('constancia_primer_sem'))
            <div class="invalid-feedback">
                {{ $errors->first('constancia_primer_sem') }}
            </div>
            @endif
            <span class="help-block">{{-- trans('cruds.antecedent.fields.constancia_primer_sem_helper') --}}</span>
        </div>
        <div class="form-group col-lg-6">
            <label for="date_primer_sem">De Fecha</label>
            <input class="form-control date {{ $errors->has('date_primer_sem') ? 'is-invalid' : '' }}" type="text" name="date_primer_sem" id="date_primer_sem" value="{{ optional($GuideWorkerRegistration)->date_primer_sem }}">
            @if($errors->has('date_primer_sem'))
            <div class="invalid-feedback">
                {{ $errors->first('date_primer_sem') }}
            </div>
            @endif
            <span class="help-block">{{-- trans('cruds.antecedent.fields.date_primer_sem_helper') --}}</span>
        </div>
        <div class="form-group col-lg-6">
            <label for="constancia_segundo_sem">Constancia del Segundo Semestre</label>
            <input class="checkbox {{ $errors->has('constancia_segundo_sem') ? 'is-invalid' : '' }}" type="checkbox" name="constancia_segundo_sem" id="constancia_segundo_sem" value="si" {{ optional($GuideWorkerRegistration)->constancia_segundo_sem == 'si' ? 'checked' : '' }}>
            @if($errors->has('constancia_segundo_sem'))
            <div class="invalid-feedback">
                {{ $errors->first('constancia_segundo_sem') }}
            </div>
            @endif
            <span class="help-block">{{-- trans('cruds.antecedent.fields.constancia_segundo_sem_helper') --}}</span>
        </div>

        <div class="form-group col-lg-6">
            <label for="date_segundo_sem">De Fecha</label>
            <input class="form-control date {{ $errors->has('date_segundo_sem') ? 'is-invalid' : '' }}" type="text" name="date_segundo_sem" id="date_segundo_sem" value="{{ optional($GuideWorkerRegistration)->date_segundo_sem }}">
            @if($errors->has('date_segundo_sem'))
            <div class="invalid-feedback">
                {{ $errors->first('date_segundo_sem') }}
            </div>
            @endif
            <span class="help-block">{{-- trans('cruds.antecedent.fields.date_segundo_sem_helper') --}}</span>
        </div>
    </div>


    <div class="form-group col-lg-12">
        <h3><b>10. DE LAS NORMAS Y REGLAMENTACIONES TÉCNICAS DE ACCESIBILIDAD</b></h3>
    </div>

    <ul>
        <li>Ley para las Personas con Discapacidad - G.O. N° 38.598 - 05/01/2007 Artículo 31</li>
        <li>FONDONORMA 2733:2004 Principios Generales para el Diseño, Proyecto, Construcción, Remodelación y Adecuación de Edificaciones para evitar las Barreras Físicas y que dichos espacios sean completamente Accesible y Transitable con Autonomía, Comodidad y Seguridad por las Personas.</li>
        <li>Normas que contienen disposiciones que al ser citadas por la Norma Venezolana NTF 2733:2004 constituyen requisitos de esta. Referencia normativa citadas: COVENIN: 187:2003 – 3296; 3297; 3298; 3330:1997 (ISO 7239); – 3655; 3656; 3657; 3658 y 3660:2001.</li>
        <li>Normas Internacionales que contienen disposiciones que al ser citadas por la Norma Venezolana NTF 2733:2004, constituyen requisitos de esta hasta tanto sea publicada la Norma Venezolana Correspondiente. </li>
        <li>Hasta tanto sea publicada la Norma Venezolana correspondiente, aplicarán Normas y Reglamentaciones del Instituto Uruguayo de Normas Técnicas (UNIT) en materia de Accesibilidad al Medio Físico y Accesibilidad de la Tecnología de la Información.</li>
        <li>Toda edificación privada de uso público, debe cumplir con los requisitos mínimos establecidos en la Norma Técnica (NTF) FONDONORMA 2733:2004 y REFERENCIAS NORMATIVAS DE ESTA.</li>
    </ul>
</form>