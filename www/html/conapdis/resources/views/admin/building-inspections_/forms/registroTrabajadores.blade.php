<form id="registroTrabajador" action="#" role="form" style="display: contents;">
    <div class="form-group hide">
        <input type="hidden" id="register_workerid" name="id">
        <input type="hidden" class="form-control type-form"  name="user_id" value="{{ \Auth::user()->id }}">
        <input type="hidden" class="form-control type-form guide_inspection_id"  name="guide_inspection_id" value="{{ isset($guiaInspection) ? $guiaInspection->id : '' }}">

    </div>
    @csrf
    <div class="form-group col-lg-12">
        <h3><b>9.   DEL REGISTRO DE TRABAJADORES (AS) CON DISCAPACIDAD ANTE EL CONAPDIS</b></h3>
    </div>

    <legend style="font-style: oblique;" class="text-center">Ley para las Personas con Discapacidad - G.O. N° 38.598 - 05/01/2007 Artículos: 72.</legend>
    <div class="form-group col-lg-12">
       
    </div>

    <h5 class="justify"><b>De  la  Información  Semestral  Emitida  al  CONAPDIS  sobre  el  Número  de  Trabajadores  (as)  con Discapacidad Empleados (as), Su Identidad, Tipo de Discapacidad y Actividad que desempeña cada uno (a)</b></h5>

    <div class="form-group col-lg-12">
       
    </div>
    <div class="row">
        <div class="form-group col-lg-12" id="chk_informado_conapdis">
            <span>¿La entidad de trabajo ha informado a <b>CONAPDIS</b>?</span><br>
            <div class="input-group">
                    <span class="radio">
                    <label>
                        <input type="radio" class="radiobox ha_informado_conapdis" name="ha_informado_conapdis" value="si" required>
                        <span> SI</span> 
                    </label>
                    <label>
                        <input type="radio" class="radiobox ha_informado_conapdis" name="ha_informado_conapdis" value="no" required>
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
                    <option value="{{$period->id}}">{{$period->nombre}}</option>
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
    <div class="row" id="declaraciones">
        @if(isset($declaraciones) && count($declaraciones) > 0)
            <div class="col-12">
                <table class="table table-sm table-bordered table-striped" style="width:auto; min-width:400px;">
                    <thead class="thead-light">
                        <tr>
                            <th style="background: #464E5F;color: white;">Periodo</th>
                            <th style="background: #464E5F;color: white;">Fecha registro</th>
                            <th style="background: #464E5F;color: white;">Total trabajadores</th>
                            <th style="background: #464E5F;color: white;">Trabajadores con discapacidad</th>
                            <th style="background: #464E5F;color: white;">Personas discapacidades</th>
                            <th style="background: #464E5F;color: white;">Observaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($declaraciones as $declaracion)
                            <tr>
                                <td style="text-align:center">{{ $declaracion['periodo'] ?? '' }}</td>
                                <td style="text-align:center">
                                    {{ isset($declaracion['fecha_registro']) && $declaracion['fecha_registro'] ? \Carbon\Carbon::parse($declaracion['fecha_registro'])->format('d/m/Y') : '' }}
                                </td>
                                <td style="text-align:center">{{ $declaracion['numero_total_trabajadores'] ?? '' }}</td>
                                <td style="text-align:center">{{ $declaracion['trabajadores_discapacidad'] ?? '' }}</td>
                                <td style="text-align:center">{{ $declaracion['personas_discapacidades'] ?? '' }}</td>
                                <td style="text-align:center">{{ $declaracion['observaciones'] ?? '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
           <div class="col-12" style="margin-top: 10%;text-transform: uppercase;padding-bottom: 15px">
                <span class="text-center" style="font-size:25px;color:red;font-weight:bold;">NO se han realizado declaraciones</span>
            </div>
        @endif
    </div>

    

    <div class="form-group col-lg-12">
        <h3><b>10. DE LAS NORMAS Y REGLAMENTACIONES TÉCNICAS DE ACCESIBILIDAD</b></h3>
    </div>

    <ul>
        <li>Ley para las Personas con Discapacidad - G.O. N° 38.598 - 05/01/2007 Artículo 31</li>
        <li>FONDONORMA  2733:2004  Principios  Generales  para  el  Diseño,  Proyecto,  Construcción,  Remodelación  y  Adecuación  de Edificaciones  para  evitar  las  Barreras  Físicas  y  que  dichos  espacios  sean  completamente  Accesible  y  Transitable  con Autonomía, Comodidad y Seguridad por las Personas.</li>
        <li>Normas  que  contienen  disposiciones  que  al  ser  citadas  por  la  Norma  Venezolana  NTF  2733:2004  constituyen  requisitos  de esta. Referencia normativa citadas: COVENIN: 187:2003 – 3296; 3297; 3298; 3330:1997 (ISO 7239); – 3655; 3656; 3657; 3658 y 3660:2001.</li>
        <li>Normas Internacionales que contienen disposiciones que al ser citadas por la Norma Venezolana NTF 2733:2004, constituyen requisitos de esta hasta tanto sea publicada la Norma Venezolana Correspondiente. </li>  
        <li>Hasta tanto sea publicada la Norma Venezolana correspondiente, aplicarán Normas y Reglamentaciones del Instituto Uruguayo de Normas Técnicas (UNIT) en materia de Accesibilidad al Medio Físico y Accesibilidad de la Tecnología de la Información.</li>
        <li>Toda  edificación  privada  de  uso  público,  debe  cumplir  con  los  requisitos  mínimos  establecidos  en  la  Norma  Técnica  (NTF) FONDONORMA 2733:2004 y REFERENCIAS NORMATIVAS DE ESTA.</li>
    </ul>
</form>