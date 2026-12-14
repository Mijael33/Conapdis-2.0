<form id="registroTrabajador" action="#" role="form" style="display: contents;">
    <div class="form-group hide">
        <input type="hidden" id="worker_registration_id" name="id">
        <input type="hidden" class="form-control type-form"  name="user_id" value="{{ \Auth::user()->id }}">
        <input type="hidden" class="form-control type-form guide_inspection_id"  name="guide_inspection_id" value="{{ isset($guiaInspection) ? $guiaInspection->id : '' }}">

    </div>
    @csrf
    <div class="form-group col-lg-12">
        <h3><b>9.   DEL REGISTRO DE TRABAJADORES (AS) CON DISCAPACIDAD ANTE EL CONAPDIS</b></h3>
    </div>

    <legend style="font-style: oblique;" class="text-center">Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad - G.O. N° 6.817- Extraordinaria 27/06/2024   Artículo: 56.</legend>
    <div class="form-group col-lg-12">
       
    </div>

    <h5 class="justify"><b>De  la  Información  trimestral  Emitida  al  CONAPDIS  sobre  el  Número  de  Trabajadores  (as)  con Discapacidad Empleados (as), Su Identidad, Tipo de Discapacidad y Actividad que desempeña cada uno (a)</b></h5>

    <div class="form-group col-lg-12">
       
    </div>
 
    <div class="row">
        <div class="form-group col-lg-12">
            <span>¿La entidad de trabajo ha informado a <b>CONAPDIS</b>?</span><br>
            <div class="input-group">
                    <span class="radio">
                    <label>
                        <input type="radio" class="radiobox ha_informado_conapdis clear" name="ha_informado_conapdis" value="si" required
                            {{ (isset($guiderWorkerRegistration) && $guiderWorkerRegistration->ha_informado_conapdis === 'si') ? 'checked' : '' }} disabled>
                        <span> SI</span> 
                    </label>
                    <label>
                        <input type="radio" class="radiobox ha_informado_conapdis clear" name="ha_informado_conapdis" value="no" required
                            {{ (isset($guiderWorkerRegistration) && $guiderWorkerRegistration->ha_informado_conapdis === 'no') ? 'checked' : '' }} disabled>
                        <span> NO</span> 
                    </label>
                </span>
            </div>
        </div>
    </div>
    
    <!-- <div class="row" id="declaraciones">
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
                <span class="text-center" style="font-size:25px;color:red;padding: 15px;font-weight:bold;">NO se han realizado declaraciones</span>
            </div>
        @endif
    </div> -->
    <table>
         @php
            $decT1 = optional($declaraciones)->firstWhere('trimestre', 1);
            $decT2 = optional($declaraciones)->firstWhere('trimestre', 2);
            $decT3 = optional($declaraciones)->firstWhere('trimestre', 3);
            $decT4 = optional($declaraciones)->firstWhere('trimestre', 4);
        @endphp

        <tr>
            <td colspan="2">d. Último (s) Período (s) informado:</td>
            <td colspan="2">e. Constancia del Primer Trimestre: {{ $decT1 ? '(X)' : '_____' }}</td>
            <td colspan="2">f. De Fecha: {!! $decT1 && $decT1->fecha_registro ? \Carbon\Carbon::parse($decT1->fecha_registro)->format('d/m/Y') : '<strong>No Declarado</strong>' !!}</td>
            <td colspan="2"></td>
        </tr>
        <tr>
            <td colspan="2"></td>
            <td colspan="2">g. Constancia del Segundo Trimestre: {{ $decT2 ? '(X)' : '_____' }}</td>
            <td colspan="2">h. De Fecha: {!! $decT2 && $decT2->fecha_registro ? \Carbon\Carbon::parse($decT2->fecha_registro)->format('d/m/Y') : '<strong>No Declarado</strong>' !!}</td>
            <td colspan="2"></td>
        </tr>
        <tr>
            <td colspan="2"></td>
            <td colspan="2">i. Constancia del Tercer Trimestre: {{ $decT3 ? '(X)' : '_____' }}</td>
            <td colspan="2">j. De Fecha: {!! $decT3 && $decT3->fecha_registro ? \Carbon\Carbon::parse($decT3->fecha_registro)->format('d/m/Y') : '<strong>No Declarado</strong>' !!}</td>
            <td colspan="2"></td>
        </tr>
        <tr>
            <td colspan="2"></td>
            <td colspan="2">k. Constancia del Cuarto Trimestre: {{ $decT4 ? '(X)' : '_____' }}</td>
            <td colspan="2">l. De Fecha: {!! $decT4 && $decT4->fecha_registro ? \Carbon\Carbon::parse($decT4->fecha_registro)->format('d/m/Y') : '<strong>No Declarado</strong>' !!}</td>
            <td colspan="2"></td>
        </tr>

    </table><br>

    <div class="form-group col-lg-12 mt-5">
        <h3><b>10. DE LAS NORMAS Y REGLAMENTACIONES TÉCNICAS DE ACCESIBILIDAD</b></h3>
    </div>

    <ul>
        <li>Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad - G.O. N° 6.817 Extraordinaria- 27/06/2024 Artículo: 49</li>
        <li>Normas Covenin 2733:2004 Principios Generales para el Diseño, Proyecto, Construcción, Remodelación y Adecuación de Edificaciones para evitar las Barreras Físicas y que dichos espacios sean completamente Accesible y Transitable con Autonomía, Comodidad y Seguridad por las Personas.</li>
        <li>Normas que contienen disposiciones que al ser citadas por la Norma Venezolana NTF 2733:2004 constituyen requisitos de esta. Referencia normativa citadas: COVENIN: 187:2003 – 3296; 3297; 3298; 3330:1997 (ISO 7239); – 3655; 3656; 3657; 3658 y 3660:2001.</li>
        <li>Normas Internacionales que contienen disposiciones que al ser citadas por la Norma Venezolana NTF 2733:2004, constituyen requisitos de esta hasta tanto sea publicada la Norma Venezolana Correspondiente.</li>  
        <li>Hasta tanto sea publicada la Norma Venezolana correspondiente, aplicarán Normas y Reglamentaciones del Instituto Uruguayo de Normas Técnicas (UNIT) en materia de Accesibilidad al Medio Físico y Accesibilidad de la Tecnología de la Información.</li>
        <li>Toda edificación privada de uso público, debe cumplir con los requisitos mínimos establecidos en la Norma Técnica (NTF) Covenin 2733:2004 y demás normas referenciadas. </li>
    </ul>
</form>