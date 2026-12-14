<form id="datosRegistro" action="#" role="form" style="display: contents;">
    <div class="form-group hide">
        <input type="hidden" id="accesibilidad_id" name="id">
        <input type="hidden" id="normas_reglamentaciones_id" name="id">
        <input type="hidden" class="form-control type-form"  name="user_id" value="{{ \Auth::user()->id }}">
        <input type="hidden" class="form-control type-form guide_inspection_id"  name="guide_inspection_id" >
        <input type="hidden" class="form-control type-form"  name="busine_id" value="{{ ($busine) ? $busine->id : '' }}">
    </div>
    @csrf
    <div class="form-group col-lg-12">
        <h3><b>11. DE LA ACCESIBILIDAD PARA PERSONAS EN EDIFICACIONES</b></h3>
    </div>
    <div class="form-group col-lg-12">
        <h5><b>11.1. DE LAS DEFINICIONES:</b>Para el propósito de esta Guía de Inspección se aplican la siguientes definiciones:</h5>
    </div>
      <ul>
        <li><b>a) Accesibilidad:</b> Es la condición de las edificaciones y su entorno urbano que garantiza y/o facilita a las personas su ingreso, el recorrido, su utilización y el egreso de las mismas en forma segura, autónoma y cómoda.</li>
        <li><b>b) Accesibilidad Arquitectónica:</b> La condición de las edificaciones que garantiza el acceso a todos los ambientes a las personas, sin obstáculos ni barreras, con seguridad y de manera cómoda.</li>
        <li><b>c) Accesibilidad Urbana:</b> La condición de los ambientes y entornos urbanos que garantizan el desenvolvimiento seguro, autónomo y cómodo de las personas en ellos.</li>
        <li><b>d) Adecuación Urbanística:</b> Es aquella que establece los requisitos mínimos del diseño y la modificación de las obras urbanas existentes para que sean accesibles a las personas.</li>
        <li><b>e) Barreras Físicas:</b> Todos aquellos obstáculos físicos, infranqueables, que limiten o impidan el normal desenvolvimiento o uso de los bienes y servicios por las personas.</li>
        <li><b>f) Barreras Arquitectónicas:</b> Barreras físicas en las edificaciones que dificulten limiten o impidan el desenvolvimiento y uso seguro, autónomo, normal y cómodo de las personas en ellos.</li>
        <li><b>g) Barreras Urbanísticas:</b> Barreras físicas en los ambientes y entornos urbanos, que dificultan, limitan o impidan el desenvolvimiento y uso seguro, autónomo, normal y cómodo de las personas en ellos.</li>
        <li><b>h) Transitabilidad:</b> Características de las vías de circulación en las edificaciones y en los espacios urbanos, que permiten el libre tránsito de las personas con seguridad y comodidad.</li>
        <li><b>i) Edificaciones Privadas de Uso Público:</b> Son edificaciones de propiedad privada pero destinadas al uso público tal es el caso de comercios, oficinas, centros educativos y recreativos (teatros, cines y sala de espectáculos), clubes, asistenciales, entre otras.</li>
        <li><b>j) Asistencia:</b> Facilitar el acceso a las personas con discapacidad a formas de asistencia humana o animal e intermediarios, como también dispositivos técnicos para una movilidad de calidad, con la finalidad de lograr la inclusión en igualdad de condiciones.</li>
        <li><b>k) Servicio de Transporte:</b> Todos aquellos colectivos de pasajeros deben destinar en cada unidad, dos puestos adaptados para las personas con discapacidad y las adecuaciones requeridas por Ley.</li>
        <li><b>l) Garantizar la accesibilidad física, arquitectónica, mobiliario, tecnología inclusiva,</b> para brindar la posibilidad para el desarrollo e igualdad de condiciones en la educación.</li>
    </ul>

    
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.2. DE LOS REQUISITOS GENERALES DE ACCESIBILIDAD</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
                <th style="width: 120px;">
                    <select name="art_49" class="form-control">
                        <option value="0">Selec...</option>
                        @for ($i = 300; $i <= 1000; $i += 100)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><b>11.2.1.De las Aceras en las Salientes de la Edificación:</b> ¿Las aceras ubicadas en las salientes de  la  edificación se encuentran  libres  y sin obstáculos, lo que pudiera  determinar  barreras urbanísticas hacia el ambiente o entorno urbano?</td>
                <td><input type="radio" name="aceras_salientes" class="radio clear" value="si" {{ optional($guideEdificaciones)->aceras_salientes == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="aceras_salientes" class="radio clear" value="no" {{ optional($guideEdificaciones)->aceras_salientes == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="aceras_salientes" class="radio clear" value="na" {{ optional($guideEdificaciones)->aceras_salientes == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
                
            </tr>
            <tr>
                <td><b>11.2.2.De  las  Rampas  en  Aceras:</b>  ¿Los accesos de la edificación que no están a nivel de las aceras o en los cruces de una acera a otra, cuentan con rampas en las esquinas conforme a la Referencias Normativas por COVENIN 2733:2004 -   Diseño Norma COVENIN 3656?</td>
                <td><input type="radio" name="rampas_en_aceras" class="radio clear" value="si" {{ optional($guideEdificaciones)->rampas_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="rampas_en_aceras" class="radio clear" value="no" {{ optional($guideEdificaciones)->rampas_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="rampas_en_aceras" class="radio clear" value="na" {{ optional($guideEdificaciones)->rampas_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
                
            </tr>
            <tr>
                <td><b>11.2.3.Del ancho  en  Aceras:</b>¿las aceras cuentan con un ancho mínimo libre de 1,60 mts. sin obstáculos, ni ningún elemento (publicitario, poster o tensores, cabinas telefónicas, ni cestas o recolectores de basuras, entre otros) que interrumpan el paso libre indicado. Según Norma COVENIN 2733-2004.?</td>
                <td><input type="radio" name="ancho_en_aceras" class="radio clear" value="si" {{ optional($guideEdificaciones)->ancho_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="ancho_en_aceras" class="radio clear" value="no" {{ optional($guideEdificaciones)->ancho_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="ancho_en_aceras" class="radio clear" value="na" {{ optional($guideEdificaciones)->ancho_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
                
            </tr>
            <tr>
                <td><b>11.2.4.De  las  pendientes  en  Aceras:</b>¿las aceras cuentan con una pendiente transversal y longitudinal máxima hasta 2%, que no permita descargas de lluvias, ni drenaje directamente sobre las mismas, Según NormaCOVENIN 2733-2004.?</td>
                <td><input type="radio" name="pendiente_en_aceras" class="radio clear" value="si" {{ optional($guideEdificaciones)->pendiente_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="pendiente_en_aceras" class="radio clear" value="no" {{ optional($guideEdificaciones)->pendiente_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="pendiente_en_aceras" class="radio clear" value="na" {{ optional($guideEdificaciones)->pendiente_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.2.5.Del pavimento  Aceras:</b>¿las aceras cuentan con pavimento de una manera uniforme, exenta de irregularidades y antirresbalante? si el pavimento no fuera continuo las juntas no deben ser
                mayores a 1 cm, ni debe tener una profundidad mayor a 5 mm. Según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="modificacion_pavimento_aceras" value="si" {{ optional($guideEdificaciones)->modificacion_pavimento_aceras == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="modificacion_pavimento_aceras" value="no" {{ optional($guideEdificaciones)->modificacion_pavimento_aceras == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="modificacion_pavimento_aceras" value="na" {{ optional($guideEdificaciones)->modificacion_pavimento_aceras == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.2.6.De  las franjas de paso  en  Aceras:</b>Las aceras cuentan con la franja de paso continuo de 85 cm de ancho? si por razones de contexto urbano de casco Históricos, las aceras estuvieran recubiertas con piezas
                cuya junta supera 1 cm y colocar un código de Alerta indicando mediante un cambio de
                textura en el acabado de 1 metro de largo en los bordes de aceras y cruces en las esquinas,
                Según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" class="radio clear" name="franjas_de_paso_aceras" value="si" {{ optional($guideEdificaciones)->franjas_de_paso_aceras == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="franjas_de_paso_aceras" value="no" {{ optional($guideEdificaciones)->franjas_de_paso_aceras == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="franjas_de_paso_aceras" value="na" {{ optional($guideEdificaciones)->franjas_de_paso_aceras == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.2.7.De  las tapas en  Aceras:</b>¿Se encuentran niveladas las tapas metálicas, de cemento u otro material colocadas sobre las aceras para que queden al ras de la superficie del pavimento y a su vez las tapas de tanquillas no podrán tener separaciones superiores a 1 centímetro, según Norma COVENIN 2733-2004</td>
                <td><input type="radio" class="radio clear" name="tapas_en_aceras" value="si" {{ optional($guideEdificaciones)->tapas_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="tapas_en_aceras" value="no" {{ optional($guideEdificaciones)->tapas_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="tapas_en_aceras" value="na" {{ optional($guideEdificaciones)->tapas_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.2.8.De  las plataformas de descanso en  Aceras:</b>¿Las aceras cuentan con rampas y plataforma de descanso que facilite la circulación de personas en sillas de ruedas  y en los corredores de uso públicos, cuando se presenten desniveles considerables, Según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" class="radio clear" name="plataforma_de_descanso_en_aceras" value="si" {{ optional($guideEdificaciones)->plataforma_de_descanso_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="plataforma_de_descanso_en_aceras" value="no" {{ optional($guideEdificaciones)->plataforma_de_descanso_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="plataforma_de_descanso_en_aceras" value="na" {{ optional($guideEdificaciones)->plataforma_de_descanso_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.2.9.De  las modificaciones en  Aceras:</b>¿Las aceras cuentan con un ancho mínimo de 0,90 metros. Todo diseño de la rampa debe ser conforme a lo establecido en la Norma COVENIN 3656.</td>
                <td><input type="radio" class="radio clear" name="modificaciones_en_aceras" value="si" {{ optional($guideEdificaciones)->modificaciones_en_aceras == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="modificaciones_en_aceras" value="no" {{ optional($guideEdificaciones)->modificaciones_en_aceras == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="modificaciones_en_aceras" value="na" {{ optional($guideEdificaciones)->modificaciones_en_aceras == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
        </tbody>
    </table>
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.3. DE LA SEÑALIZACIÓN DE ACCESIBILIDAD</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>¿La  edificación  cuenta  con  señales  que  orienten  y  faciliten  la  transitabilidad  conforme  a  la Referencias Normativas de la Norma Técnica () COVENIN 2733:2004 - COVENIN 187; 330; 3296; 3297 y 3298?</td>
                <td><input type="radio" class="radio clear" name="edificaciones_senales" value="si" {{ optional($guideEdificaciones)->edificaciones_senales == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="edificaciones_senales" value="no" {{ optional($guideEdificaciones)->edificaciones_senales == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="edificaciones_senales" value="na" {{ optional($guideEdificaciones)->edificaciones_senales == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td>¿En  los  sitios  visibles  de  los  accesos  de  la  edificación,  cuentan  con  el  símbolo  internacional  de accesibilidad? </td>
                <td><input type="radio" class="radio clear" name="simbolo_internacional_senalizacion" value="si" {{ optional($guideEdificaciones)->simbolo_internacional_senalizacion == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="simbolo_internacional_senalizacion" value="no" {{ optional($guideEdificaciones)->simbolo_internacional_senalizacion == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="simbolo_internacional_senalizacion" value="na" {{ optional($guideEdificaciones)->simbolo_internacional_senalizacion == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
        </tbody>
    </table>
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.4. DE LOS ESTACIONAMIENTOS</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
                 <th style="width: 120px;">
                    <select name="art_54" class="form-control">
                        <option value="0">Selec...</option>
                        @for ($i = 300; $i <= 1000; $i += 100)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><b>11.4.1.</b> Debe disponer o adecuar puestos para estacionar vehículos conducidos o que transporten personas con movilidad reducida cumpliendo con las debidas especificaciones tales como dimensiones, ubicación y señalización de puestos; conforme a lo dispuesto en las normas COVENIN 2733, y la Referencia Normativa - COVENIN 187, 3330.</td>
                <td><input type="radio" class="radio clear" name="estacionamientos" value="si" {{ optional($guideEdificaciones)->estacionamientos == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="estacionamientos" value="no" {{ optional($guideEdificaciones)->estacionamientos == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="estacionamientos" value="na" {{ optional($guideEdificaciones)->estacionamientos == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td><b>11.4.2.</b> Debe colocar un cartel frente a cada uno de los puestos a que se hace referencia, cuyas medidas no deben ser menores a 30 x 45 cm y ubicado a una altura no mayor de 1,80 metros ni menor a 1 metro, esto entre el nivel del piso y la parte superior del cartel. Conforme a lo dispuesto a la Norma COVENIN 187.</td>
                <td><input type="radio" class="radio clear" name="cartel_referencia_estacionamiento" value="si" {{ optional($guideEdificaciones)->cartel_referencia_estacionamiento == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="cartel_referencia_estacionamiento" value="no" {{ optional($guideEdificaciones)->cartel_referencia_estacionamiento == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="cartel_referencia_estacionamiento" value="na" {{ optional($guideEdificaciones)->cartel_referencia_estacionamiento == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
        </tbody>
    </table>
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.5. EN LAS EDIFICACIONES<br> 11.5.1.De los Accesos: </b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
                 <th style="width: 120px;">
                    <select name="art_49" class="form-control">
                        <option value="0">Selec...</option>
                        @for ($i = 500; $i <= 1000; $i += 100)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><b>11.5.1.1.</b> ¿Los  accesos  a  la  edificación  disponen  de  rampas  conjuntamente  con  escaleras  en  los desniveles entre la acera y la edificación a nivel de planta baja?</td>
<td><input type="radio" class="radio clear" name="acceso_planta_baja" value="si" {{ optional($guideEdificaciones)->acceso_planta_baja == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="acceso_planta_baja" value="no" {{ optional($guideEdificaciones)->acceso_planta_baja == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="acceso_planta_baja" value="na" {{ optional($guideEdificaciones)->acceso_planta_baja == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>

            <tr>
                <td><b>11.5.1.2.</b> ¿Internamente  la  edificación  dispone  de  rampas  conjuntamente  con  escaleras  en  los desniveles en la planta baja hasta los medios de circulación vertical?</td>
<td><input type="radio" class="radio clear" name="acceso_pb_vertical" value="si" {{ optional($guideEdificaciones)->acceso_pb_vertical == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="acceso_pb_vertical" value="no" {{ optional($guideEdificaciones)->acceso_pb_vertical == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="acceso_pb_vertical" value="na" {{ optional($guideEdificaciones)->acceso_pb_vertical == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>

            <tr>
                <td><b>11.5.2.De  los  Pasillos:</b>  ¿Los  pasillos  de  la  edificación  cumplen  con  las  especificaciones  y dimensiones tales como iluminación natural o artificial, ancho y extremo que permita el giro de  una  persona  en  silla  de  rueda,  entre  otras  especificaciones  que  deben  verificarse conforme a lo dispuesto en las reglamentaciones técnicas COVENIN  2733?</td>
<td><input type="radio" class="radio clear" name="de_los_pasillos" value="si" {{ optional($guideEdificaciones)->de_los_pasillos == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="de_los_pasillos" value="no" {{ optional($guideEdificaciones)->de_los_pasillos == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="de_los_pasillos" value="na" {{ optional($guideEdificaciones)->de_los_pasillos == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.5.3.Del ancho en  los  Pasillos:</b> ¿ Los pasillos cuentan con un ancho mínimo de 1,50 metros y en los extremos puede girar una persona en silla de rueda, y los extremos del pasillo  disponen de un diámetro libre mínimo de 1,50 metros. Según Norma COVENIN 2733-2004.</td>
<td><input type="radio" class="radio clear" name="del_ancho_en_pasillos" value="si" {{ optional($guideEdificaciones)->del_ancho_en_pasillos == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="del_ancho_en_pasillos" value="no" {{ optional($guideEdificaciones)->del_ancho_en_pasillos == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="del_ancho_en_pasillos" value="na" {{ optional($guideEdificaciones)->del_ancho_en_pasillos == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.5.4.De la superficie en  los  Pisos:</b> ¿los pisos cuentan con una superficie lisa y anti resbalante, y con textura y/o color como código de Alerta en los ingresos a espacios, inicio y
                terminación de rampa, de escalera bordes, balcones, etc. Y deberá evitar el uso de
                alfombra sueltas y de pelo largo, de ser necesaria su colocación estas deben ser de pelo
                corto y adherida al piso, principalmente los bordes, véase también en la Norma COVENIN
                3655..</td>
<td><input type="radio" class="radio clear" name="de_la_superficie_en_los_pisos" value="si" {{ optional($guideEdificaciones)->de_la_superficie_en_los_pisos == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="de_la_superficie_en_los_pisos" value="no" {{ optional($guideEdificaciones)->de_la_superficie_en_los_pisos == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="de_la_superficie_en_los_pisos" value="na" {{ optional($guideEdificaciones)->de_la_superficie_en_los_pisos == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.5.5. De  las  Escaleras:</b>  Las  escaleras  de  la  edificación  cumplen  con  las  dimensiones  y especificaciones  conforme  a  lo  dispuesto  en  las  normas  y  reglamentaciones  técnicas COVENIN  2733 y las Referencias Normativas de esta - COVENIN 3657, 3658, 187 y 3298?</td>
<td><input type="radio" class="radio clear" name="de_las_escaleras" value="si" {{ optional($guideEdificaciones)->de_las_escaleras == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="de_las_escaleras" value="no" {{ optional($guideEdificaciones)->de_las_escaleras == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="de_las_escaleras" value="na" {{ optional($guideEdificaciones)->de_las_escaleras == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.5.6. Del ancho en Escaleras:</b> ¿Las escaleras cuentan con un ancho mínimo de 1,20 metros, su huella entre 28 y 32 centímetro y su contra huella entre 14 y 18 centímetro, sin salientes.?  Según Norma COVENIN 2733-2004.</td>
<td><input type="radio" class="radio clear" name="del_ancho_en_escaleras" value="si" {{ optional($guideEdificaciones)->del_ancho_en_escaleras == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="del_ancho_en_escaleras" value="no" {{ optional($guideEdificaciones)->del_ancho_en_escaleras == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="del_ancho_en_escaleras" value="na" {{ optional($guideEdificaciones)->del_ancho_en_escaleras == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.5.7. De los pasamanos en Escaleras:</b> ¿Las escaleras disponen de pasamanos en toda su longitud y ambos sentidos de circulación, a una altura entre 80 y 90 centímetros, medidos entre la superficie del piso y con una separación de la pared de 5 centímetros, Según Norma COVENIN 2733-2004.?</td>
<td><input type="radio" class="radio clear" name="pasamanos_en_escaleras" value="si" {{ optional($guideEdificaciones)->pasamanos_en_escaleras == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="pasamanos_en_escaleras" value="no" {{ optional($guideEdificaciones)->pasamanos_en_escaleras == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="pasamanos_en_escaleras" value="na" {{ optional($guideEdificaciones)->pasamanos_en_escaleras == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
        </tbody>
    </table>
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.5.8.De las Barandas en Rampas y Escaleras</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>En  caso  de  ausencia  de  paredes  laterales  que  representa  un  peligro  de  caída:  ¿Las  rampas  y escaleras   disponen de barandas firmes, pasamanos con la altura de 80 y 90 cm., capacidad de carga ≥ 150 Kg y distanciamiento entre barras ≤ 15 cm. al menos en un sentido?</td>
<td><input type="radio" class="radio clear" name="de_las_barandas" value="si" {{ optional($guideEdificaciones)->de_las_barandas == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="de_las_barandas" value="no" {{ optional($guideEdificaciones)->de_las_barandas == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="de_las_barandas" value="na" {{ optional($guideEdificaciones)->de_las_barandas == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>

        </tbody>
    </table>
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.5.9.De las Puertas</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>¿Los ambientes de la edificación separados mediante puertas, en cualquier tipo de modalidad, se prevé  el  paso  a  personas  en  silla  de  ruedas  cumpliendo  con  las  dimensiones  y  especificaciones de  las  puertas  tales  como  sistemas  manuales  de  apertura  y  cierre  y  umbrales,  conforme  a  lo dispuesto en las normas y reglamentaciones técnicas COVENIN  2733.  </td>
<td><input type="radio" class="radio clear" name="de_las_puertas" value="si" {{ optional($guideEdificaciones)->de_las_puertas == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="de_las_puertas" value="no" {{ optional($guideEdificaciones)->de_las_puertas == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="de_las_puertas" value="na" {{ optional($guideEdificaciones)->de_las_puertas == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>

        </tbody>
    </table>
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.5.10.De los Puntos de control:</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>Si  la  edificación  tiene  establecido  puntos  de  control,  ¿al  menos  uno  de  los  puntos  de  control cumple  con  las  dimensiones  de  ancho  mínimo  de  90  cm.,  que  no  obstaculice  el  paso  de  una persona  en  silla  de  rueda  conforme  a  lo  dispuesto  en  las  normas  y  reglamentaciones  técnicas COVENIN  2733?.</td>
<td><input type="radio" class="radio clear" name="de_los_puntos_de_control" value="si" {{ optional($guideEdificaciones)->de_los_puntos_de_control == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="de_los_puntos_de_control" value="no" {{ optional($guideEdificaciones)->de_los_puntos_de_control == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="de_los_puntos_de_control" value="na" {{ optional($guideEdificaciones)->de_los_puntos_de_control == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>

        </tbody>
    </table>
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.5.11.De los Ascensores:</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>Los  ascensores  de  la  edificación  cumplen  con  las  dimensiones  y  especificaciones  de  los dispositivos tales como plataforma de cabina, puertas del ascensor, botón del panel control, botón de emergencia y de parada, botón de llamada en cada nivel, pasamanos en los cerramientos fijos y  dispositivos  y  luminosos;  conforme  a  lo  dispuesto  en  las  normas  y  reglamentaciones  técnicas COVENIN  2733 y referencia normativa de esta - /3656? </td>
<td><input type="radio" class="radio clear" name="de_los_ascensores" value="si" {{ optional($guideEdificaciones)->de_los_ascensores == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="de_los_ascensores" value="no" {{ optional($guideEdificaciones)->de_los_ascensores == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="de_los_ascensores" value="na" {{ optional($guideEdificaciones)->de_los_ascensores == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>

        </tbody>
    </table>
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.5.12.De los Servicios Sanitarios:</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>Las salas de servicio sanitario de uso público de la edificación, son accesibles a una persona en silla de rueda de manera que su ocupante entre en el recinto, cierre la puerta, se dirija desde una posición  frontal  o  lateral  a  las  piezas  sanitarias  y  pueda  mantenerse  en  privado  conforme  a  lo dispuesto en las normas y reglamentaciones técnicas COVENIN  2733? </td>
<td><input type="radio" class="radio clear" name="de_los_servicios_sanitarios" value="si" {{ optional($guideEdificaciones)->de_los_servicios_sanitarios == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="de_los_servicios_sanitarios" value="no" {{ optional($guideEdificaciones)->de_los_servicios_sanitarios == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="de_los_servicios_sanitarios" value="na" {{ optional($guideEdificaciones)->de_los_servicios_sanitarios == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.5.12.1. Señalización:</b>  ¿Las  entradas  de  los  servicios  sanitarios  de  uso  público  de  la  edificación (accesibles a una persona en silla de ruedas) tienen colocados el símbolo internacional de accesibilidad? </td>
<td><input type="radio" class="radio clear" name="senalizacion" value="si" {{ optional($guideEdificaciones)->senalizacion == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="senalizacion" value="no" {{ optional($guideEdificaciones)->senalizacion == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="senalizacion" value="na" {{ optional($guideEdificaciones)->senalizacion == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.5.12.2. Lavamanos:</b>   ¿Los   lavamanos   cumplen   con   las   dimensiones   y   especificaciones   o accesorios, de tal manera que permita su uso a personas en sillas de ruedas, conforme a lo dispuesto en las normas y reglamentaciones técnicas COVENIN  2733?</td>
<td><input type="radio" class="radio clear" name="lavamanos" value="si" {{ optional($guideEdificaciones)->lavamanos == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="lavamanos" value="no" {{ optional($guideEdificaciones)->lavamanos == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="lavamanos" value="na" {{ optional($guideEdificaciones)->lavamanos == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.5.12.3. Barras de Sostén:</b> ¿Los recintos privados, accesibles a una persona en silla de ruedas, tienen  colocados  barreras  de  sostén  y  cumplen  con  las  dimensiones  y  especificaciones conforme a lo dispuesto en las normas y reglamentaciones técnicas COVENIN  2733? </td>
<td><input type="radio" class="radio clear" name="barra_de_sosten" value="si" {{ optional($guideEdificaciones)->barra_de_sosten == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="barra_de_sosten" value="no" {{ optional($guideEdificaciones)->barra_de_sosten == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="barra_de_sosten" value="na" {{ optional($guideEdificaciones)->barra_de_sosten == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.5.12.4. Accesorios  Sanitarios:</b>  ¿Los  accesorios  sanitarios  tales  como  dispensador  de  jabón, secador  de  manos,  dispensador  de  toallas  u  otros,  están  ubicados  a  una  altura  máxima de 1,00 m sobre el nivel del piso?</td>
<td><input type="radio" class="radio clear" name="accesorios_sanitarios" value="si" {{ optional($guideEdificaciones)->accesorios_sanitarios == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="accesorios_sanitarios" value="no" {{ optional($guideEdificaciones)->accesorios_sanitarios == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="accesorios_sanitarios" value="na" {{ optional($guideEdificaciones)->accesorios_sanitarios == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.5.12.5. Escusados  en  baño  de  uso  público:</b>  ¿El  recinto  utilizable  por  la  persona  en  silla  de ruedas,  se  ubica  lo  más  lejos  posible  de  la  entrada  principal  del  sanitarios  y  cumple  las dimensiones  y  demás  especificaciones  tales  como  dimensiones  mínimas  del  recinto, ancho mínimo de la puerta, espacio lateral para la transferencia desde la silla de rueda al WC  así  como  el  espacio  de  giro  de  maniobra;  conforme  a  lo  dispuesto  en  las  normas  y reglamentaciones técnicas COVENIN  2733?</td>
<td><input type="radio" class="radio clear" name="excusado_bano_publico" value="si" {{ optional($guideEdificaciones)->excusado_bano_publico == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="excusado_bano_publico" value="no" {{ optional($guideEdificaciones)->excusado_bano_publico == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="excusado_bano_publico" value="na" {{ optional($guideEdificaciones)->excusado_bano_publico == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.5.12.6. Urinarios:</b> ¿Las salas de servicios sanitarios de uso público para varones, al menos uno de los urinarios, cumplen las dimensiones y especificaciones conforme a lo dispuesto en las normas y reglamentaciones técnicas? (-2733)</td>
<td><input type="radio" class="radio clear" name="urinarios" value="si" {{ optional($guideEdificaciones)->urinarios == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="urinarios" value="no" {{ optional($guideEdificaciones)->urinarios == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="urinarios" value="na" {{ optional($guideEdificaciones)->urinarios == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.5.12.7. Duchas:</b> Las duchas cumplen las especificaciones conforme a lo dispuesto en las normas y reglamentaciones técnicas COVENIN  2733?</td>
<td><input type="radio" class="radio clear" name="duchas" value="si" {{ optional($guideEdificaciones)->duchas == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="duchas" value="no" {{ optional($guideEdificaciones)->duchas == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="duchas" value="na" {{ optional($guideEdificaciones)->duchas == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
        </tbody>
    </table>
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.5.9.VENTANAS, CONTROLES Y ACCESORIOS EN GENERAL</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td><b>11.5.9.1. La  altura  de  las  cerraduras  de  ventanas,  controles  y  accesorios</b>  que  puedan  ser manipulados  por  los  usuarios,  así  como  <b>el  borde  inferior  de  las  ventanas</b>  en  los ambientes  de  permanencia  prolongadas  por  personas  ¿cumplen  las  especificaciones  o dimensiones conforme con lo dispuesto en la norma técnica COVENIN  2733? </td>
<td><input type="radio" class="radio clear" name="altura_cerradura_ventanas" value="si" {{ optional($guideEdificaciones)->altura_cerradura_ventanas == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="altura_cerradura_ventanas" value="no" {{ optional($guideEdificaciones)->altura_cerradura_ventanas == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="altura_cerradura_ventanas" value="na" {{ optional($guideEdificaciones)->altura_cerradura_ventanas == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>

            <tr>
                <td><b> 11.5.10 TOMA   DE   ELECTRICIDAD,   DE   COMUNICACIONES   E   INTERRUPTORES   DE CIRCUITOS DE ILUMINACIÓN</b></td>
               <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
                
            </tr>

            <tr>
                <td><b>11.5.10.1. Las  tomas  de  electricidad  y  de  comunicaciones,  así  como  los  interruptores  de  los circuitos de iluminación ¿cumplen las especificaciones o dimensiones conforme con lo dispuesto en la norma técnica COVENIN  2733? </b></td>
<td><input type="radio" class="radio clear" name="tomas_electricidad" value="si" {{ optional($guideEdificaciones)->tomas_electricidad == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="tomas_electricidad" value="no" {{ optional($guideEdificaciones)->tomas_electricidad == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="tomas_electricidad" value="na" {{ optional($guideEdificaciones)->tomas_electricidad == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>
             <tr>
                <td><b> 11.5.11 PLAZAS Y PARQUES</b></td>
               <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
                
            </tr>
            <tr>
                <td> 11.5.11.1.¿cuentan con rampas para superar desniveles u obstáculos con proximidad no mayor a 2 metros en las zonas de cominerías de plazas y parques, como se prescriben en la Norma COVENINI 3656?</td>
<td><input type="radio" class="radio clear" name="rampas_plazas_parques" value="si" {{ optional($guideEdificaciones)->rampas_plazas_parques == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="rampas_plazas_parques" value="no" {{ optional($guideEdificaciones)->rampas_plazas_parques == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="rampas_plazas_parques" value="na" {{ optional($guideEdificaciones)->rampas_plazas_parques == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td> 11.5.11.2.¿Existen juntas en las rampas no continuas no mayores de 1 centímetro, y barandas en aquellas rampas o escaleras que exista potencial peligro de caída.?</td>
<td><input type="radio" class="radio clear" name="juntas_rampas" value="si" {{ optional($guideEdificaciones)->juntas_rampas == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="juntas_rampas" value="no" {{ optional($guideEdificaciones)->juntas_rampas == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="juntas_rampas" value="na" {{ optional($guideEdificaciones)->juntas_rampas == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td> 11.5.11.3.¿los bancos cuentan con brazos firmes en los extremos, con agarraderas de ancho o diámetro no menor de 3.5 centímetro, según la Norma COVENIN 2733-2004.?</td>
<td><input type="radio" class="radio clear" name="bancos_en_plaza" value="si" {{ optional($guideEdificaciones)->bancos_en_plaza == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="bancos_en_plaza" value="no" {{ optional($guideEdificaciones)->bancos_en_plaza == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="bancos_en_plaza" value="na" {{ optional($guideEdificaciones)->bancos_en_plaza == 'na' ? 'checked' : '' }} disabled></td>
            </tr>

            <tr>
                <td><b>11.5.12.   CENTROS  CULTURALES,  DE  ENTRETENIMIENTO  Y  SALA  DE  ESPECTACULOS PÚBLICOS</b> </td>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
                <th style="width: 120px;">
                    <select name="art_31" class="form-control">
                        <option value="0">Selec...</option>
                        @for ($i = 300; $i <= 1000; $i += 100)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </th>
                
            </tr>
            <tr>
                <td> 11.5.12.1.De ser un lugar de esparcimiento y recreación cerrado, tales como   teatros, cines, auditórium, entre otros, ¿tienen reservados y demarcados lugares para la ubicación de  personas  en  silla  de  ruedas,  conforme  con  lo  dispuesto  en  la  norma  técnica  -2733?</td>
<td><input type="radio" class="radio clear" name="lugar_de_esparcimiento" value="si" {{ optional($guideEdificaciones)->lugar_de_esparcimiento == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="lugar_de_esparcimiento" value="no" {{ optional($guideEdificaciones)->lugar_de_esparcimiento == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="lugar_de_esparcimiento" value="na" {{ optional($guideEdificaciones)->lugar_de_esparcimiento == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td><b>11.5.12.2.</b>¿Los  <b>lugares  para  las  personas  en  sillas  de  rueda</b>  están  ubicados  sobre zonas  horizontales  de  tal  manera  que,  permita  una  buena  visión  hacia  el  área  donde  se presenta  el  evento,  cumpliendo  así  las  características  conforme  con  lo  dispuesto  en  la norma técnica -2733?   </td>
<td><input type="radio" class="radio clear" name="lugares_silla_rueda_vision" value="si" {{ optional($guideEdificaciones)->lugares_silla_rueda_vision == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="lugares_silla_rueda_vision" value="no" {{ optional($guideEdificaciones)->lugares_silla_rueda_vision == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="lugares_silla_rueda_vision" value="na" {{ optional($guideEdificaciones)->lugares_silla_rueda_vision == 'na' ? 'checked' : '' }} disabled></td>
            </tr>
            <tr>
                <td><b>11.5.12.3.</b>¿Promueve la participación de las personas con discapacidad en las actividades deportivas generales en todos los niveles, así como la oportunidad de organizar y desarrollar las actividades deportivas y recreativas específicas entre otras?   </td>
<td><input type="radio" class="radio clear" name="participacion_discapacidad_deporte" value="si" {{ optional($guideEdificaciones)->participacion_discapacidad_deporte == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="participacion_discapacidad_deporte" value="no" {{ optional($guideEdificaciones)->participacion_discapacidad_deporte == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="participacion_discapacidad_deporte" value="na" {{ optional($guideEdificaciones)->participacion_discapacidad_deporte == 'na' ? 'checked' : '' }} disabled></td>
                <td> 
                    <select name="art_31_deporte" class="form-control">
                        <option value="0">Selec...</option>
                        @for ($i = 300; $i <= 500; $i += 100)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </td>
            </tr>
            <tr>
                <td><b>11.5.12.4.</b>¿Promueve la participación e inclusión de las personas con discapacidad en las actividades culturales y artísticas generales en todos los niveles para su beneficio y enriquecimiento de la sociedad?  </td>
<td><input type="radio" class="radio clear" name="participacion_discapacidad_cultural" value="si" {{ optional($guideEdificaciones)->participacion_discapacidad_cultural == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="participacion_discapacidad_cultural" value="no" {{ optional($guideEdificaciones)->participacion_discapacidad_cultural == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="participacion_discapacidad_cultural" value="na" {{ optional($guideEdificaciones)->participacion_discapacidad_cultural == 'na' ? 'checked' : '' }} disabled></td>
                <td>
                    <select name="art_31_cultura" class="form-control">
                        <option value="0">Selec...</option>
                        @for ($i = 300; $i <= 500; $i += 100)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </td>
            </tr>
            <tr>
                <td><b>11.5.12.5.</b>¿Promueve el esparcimiento y recreación en cuanto a el turismo accesible con un enfoque diferenciado? </td>
<td><input type="radio" class="radio clear" name="turismo_accesible" value="si" {{ optional($guideEdificaciones)->turismo_accesible == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="turismo_accesible" value="no" {{ optional($guideEdificaciones)->turismo_accesible == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="turismo_accesible" value="na" {{ optional($guideEdificaciones)->turismo_accesible == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
        </tbody>
    </table>
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.5.13 PICTOGRAMAS</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
                <th style="width: 120px;">
                    <select name="art_48" class="form-control">
                        <option value="0">Selec...</option>
                        @for ($i = 300; $i <= 1000; $i += 100)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>• Persona con discapacidad motora (símbolo internacional de accesibilidad).
                    • Persona con discapacidad auditiva.
                    • Persona con discapacidad intelectual.
                    • Persona con discapacidad Visual.</td>
<td><input type="radio" class="radio clear" name="pictogramas" value="si" {{ optional($guideEdificaciones)->pictogramas == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="pictogramas" value="no" {{ optional($guideEdificaciones)->pictogramas == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="pictogramas" value="na" {{ optional($guideEdificaciones)->pictogramas == 'na' ? 'checked' : '' }} disabled></td>
                
            </tr>



        </tbody>
    </table>
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.5.14 TRANSPORTE PÚBLICO</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
                <th style="width: 120px;">
                    <select name="art_54" class="form-control">
                        <option value="0">Selec...</option>
                        @for ($i = 300; $i <= 1000; $i += 100)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>11.5.14.1 Dispone de dos (2) puestos adaptados para las personas con discapacidad, con
                seguridad de sujeción inmovilizadora, identificados con el símbolo internacional de accesibilidad.</td>
<td><input type="radio" class="radio clear" name="puestos_adaptados_discapacidad" value="si" onclick="actualizarValorCampo('puestos_adaptados_discapacidad', 'input_puestos_adaptados_discapacidad', 200)" {{ optional($guideEdificaciones)->puestos_adaptados_discapacidad == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="puestos_adaptados_discapacidad" value="no" onclick="actualizarValorCampo('puestos_adaptados_discapacidad', 'input_puestos_adaptados_discapacidad', 200)" {{ optional($guideEdificaciones)->puestos_adaptados_discapacidad == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="puestos_adaptados_discapacidad" value="na" onclick="actualizarValorCampo('puestos_adaptados_discapacidad', 'input_puestos_adaptados_discapacidad', 200)" {{ optional($guideEdificaciones)->puestos_adaptados_discapacidad == 'na' ? 'checked' : '' }} disabled></td>
                <td><input type="text" class="form-control" name="art_52" id="input_puestos_adaptados_discapacidad" value="" readonly></td>
            </tr>
            <tr>
                <td>11.5.14.2 Cuenta con entradas directas a nivel de piso plano o en rampa y sistemas de elevación para facilitar el acceso a las personas con discapacidad.</td>
<td><input type="radio" class="radio clear" name="entradas_directas_discapacidad" value="si" {{ optional($guideEdificaciones)->entradas_directas_discapacidad == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="entradas_directas_discapacidad" value="no" {{ optional($guideEdificaciones)->entradas_directas_discapacidad == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="entradas_directas_discapacidad" value="na" {{ optional($guideEdificaciones)->entradas_directas_discapacidad == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td>11.5.14.3 Dispone de un espacio para el traslado de las ayudas humanas o de las herramientas y dispositivos técnicos, entre otros de las personas con discapacidad.</td>
<td><input type="radio" class="radio clear" name="traslado_ayudas" value="si" {{ optional($guideEdificaciones)->traslado_ayudas == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="traslado_ayudas" value="no" {{ optional($guideEdificaciones)->traslado_ayudas == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="traslado_ayudas" value="na" {{ optional($guideEdificaciones)->traslado_ayudas == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td>11.5.14.4 ¿Posee el símbolo internacional y la placa especial expedida por las autoridades competente?</td>
<td><input type="radio" class="radio clear" name="simbolo_internacional" value="si" {{ optional($guideEdificaciones)->simbolo_internacional == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="simbolo_internacional" value="no" {{ optional($guideEdificaciones)->simbolo_internacional == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="simbolo_internacional" value="na" {{ optional($guideEdificaciones)->simbolo_internacional == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
        </tbody>
    </table>
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.5.15 ACCESIBILIDAD A SERVICIOS DE INFORMACIÓN, COMUNICACIÓN Y TECNOLOGIAS DE LA COMUNICACIONES.</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
                  <th style="width: 120px;">
                    <select name="art_38" class="form-control">
                        <option value="0">Selec...</option>
                        @for ($i = 500; $i <= 1000; $i += 100)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>11.5.15.1 ¿Garantiza como medio de comunicación social, público, privado, comunitario o alternativo, incluye de forma obligatoria en su programación mensajes que promuevan el respeto a los derechos humanos de las personas con discapacidad?</td>
<td><input type="radio" class="radio clear" name="mensajes_promueven_respeto" value="si" {{ optional($guideEdificaciones)->mensajes_promueven_respeto == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="mensajes_promueven_respeto" value="no" {{ optional($guideEdificaciones)->mensajes_promueven_respeto == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="mensajes_promueven_respeto" value="na" {{ optional($guideEdificaciones)->mensajes_promueven_respeto == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td>11:5.15.2 ¿Promueve el acceso de servicios de información, comunicaciones y de otro tipo incluidos
                los servicios electrónicos como también presentar subtítulos, traducción a la lengua de señas
                venezolana u otras medidas necesarias que garanticen la inclusión de personas con discapacidad
                auditiva, así como su adaptación a las nuevas tecnologías a fin de garantizar la inclusión de todas
                las personas con discapacidad?</td>
<td><input type="radio" class="radio clear" name="acceso_servicios_inclusion_auditiva" value="si" {{ optional($guideEdificaciones)->acceso_servicios_inclusion_auditiva == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="acceso_servicios_inclusion_auditiva" value="no" {{ optional($guideEdificaciones)->acceso_servicios_inclusion_auditiva == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="acceso_servicios_inclusion_auditiva" value="na" {{ optional($guideEdificaciones)->acceso_servicios_inclusion_auditiva == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td>11:5.15.3 ¿El prestador de servicio cumple con la programación de servicios de televisión abierta y canales de producción nacional audiovisual que difundan de forma obligatoria campañas y mensajes dirigidos a la formación y concientización en materia de discapacidad, diariamente en horario todo usuario?</td>
<td><input type="radio" class="radio clear" name="programacion_tv" value="si" onclick="actualizarValorCampo('programacion_tv', 'programacion_tv', 300)" {{ optional($guideEdificaciones)->programacion_tv == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="programacion_tv" value="no" onclick="actualizarValorCampo('programacion_tv', 'programacion_tv', 300)" {{ optional($guideEdificaciones)->programacion_tv == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="programacion_tv" value="na" onclick="actualizarValorCampo('garantia_derecho_educacion', 'programacion_tv', 300)" {{ optional($guideEdificaciones)->programacion_tv == 'na' ? 'checked' : '' }} disabled></td>
                <td><input type="text" name="art_38_tv" id="programacion_tv" class="form-control" val=""></td>
            </tr>
        </tbody>
    </table>
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.5.16. ANIMALES DE ASISTENCIA</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
                 <th style="width: 120px;">
                    <select name="art_47" class="form-control">
                        <option value="0">Selec...</option>
                        @for ($i = 20; $i <= 100; $i += 10)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>11.5.16.1 ¿Facilita el acceso a las personas con discapacidad, que tienen como acompañantes animales entrenados y certificados para sus necesidades de apoyo y servicios?</td>
<td><input type="radio" class="radio clear" name="animales_asistencia" value="si" {{ optional($guideEdificaciones)->animales_asistencia == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="animales_asistencia" value="no" {{ optional($guideEdificaciones)->animales_asistencia == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="animales_asistencia" value="na" {{ optional($guideEdificaciones)->animales_asistencia == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
        </tbody>
    </table>
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.5.17. EDUCACIÓN</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
                <th style="width:     120px;">
                    <select class="form-control">
                        <option value="0">Selec...</option>
                        @for ($i = 100; $i <= 300; $i += 100)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>11.5.17.1 ¿Garantiza el derecho a la educación en cualquiera de sus niveles y modalidades sin
                ningún tipo de discriminación con equidad e igualdad de oportunidades, realizando los ajustes
                razonables acordes a las necesidades individuales entre otros.?</td>
                <td><input type="radio" class="radio clear" name="garantia_derecho_educacion" value="si" onclick="actualizarValorCampo('garantia_derecho_educacion', 'input_garantia_educacion', 500)"></td>
                <td><input type="radio" class="radio clear" name="garantia_derecho_educacion" value="no" onclick="actualizarValorCampo('garantia_derecho_educacion', 'input_garantia_educacion', 500)"></td>
                <td><input type="radio" class="radio clear" name="garantia_derecho_educacion" value="na" onclick="actualizarValorCampo('garantia_derecho_educacion', 'input_garantia_educacion', 500)"></td>
                <td><input type="text" class="form-control" name="input_garantia_derecho_educacion" id="input_garantia_educacion" value="" readonly></td>
            </tr>
      
            <tr>
                <td>11.5.17.2 ¿Tiene la institución educativa en cualquiera de sus niveles las modalidades de
                    formación permanente del personal docente, asimismo intérpretes de lengua de señas venezolana
                    donde se tenga población con discapacidad auditiva y con sordoceguera, a los fines de satisfacer
                    sus necesidades comunicativas y educativas entre otros.?</td>
<td><input type="radio" class="radio clear" name="niveles_de_modalidad_formacion" value="si" {{ optional($guideEdificaciones)->niveles_de_modalidad_formacion == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="niveles_de_modalidad_formacion" value="no" {{ optional($guideEdificaciones)->niveles_de_modalidad_formacion == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" name="niveles_de_modalidad_formacion" value="na" {{ optional($guideEdificaciones)->niveles_de_modalidad_formacion == 'na' ? 'checked' : '' }} disabled></td>
                <td> 
                    <select name="art_28_29_30" class="form-control">
                        <option value="0">Selec...</option>
                        @for ($i = 100; $i <= 300; $i += 100)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </td>
            </tr>
            <tr>
                <td>11.5.17.3 ¿Garantiza el ingreso del tres por ciento (3%) de total de sus plazas de las personas con discapacidad en cada carrera o programa nacional de formación entre otros?</td>
<td><input type="radio" name="tres_por_ciento" value="si" {{ optional($guideEdificaciones)->tres_por_ciento == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="tres_por_ciento" value="no" {{ optional($guideEdificaciones)->tres_por_ciento == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="tres_por_ciento" value="na" {{ optional($guideEdificaciones)->tres_por_ciento == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
            <tr>
                <td>11.5.17.4 ¿Cumple con programas y servicios interdisciplinarios que respondan a sus
                potencialidades y necesidades según su edad mental, con la finalidad de garantizar la atención
                educativa integral, entre otros?</td>
<td><input type="radio" name="cumple_programas_servicios" value="si" {{ optional($guideEdificaciones)->cumple_programas_servicios == 'si' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="cumple_programas_servicios" value="no" {{ optional($guideEdificaciones)->cumple_programas_servicios == 'no' ? 'checked' : '' }} disabled></td>
                <td><input type="radio" class="radio clear" name="cumple_programas_servicios" value="na" {{ optional($guideEdificaciones)->cumple_programas_servicios == 'na' ? 'checked' : '' }} disabled></td>
                <td></td>
            </tr>
        </tbody>
    </table>
</form>

<!-- Panel flotante de total de montos -->
<div id="monto-total-panel" class="monto-panel" aria-live="polite" role="status">
    <div class="monto-content">
        <div class="monto-title">Total montos</div>
        <div id="monto-total-value" class="monto-value">0 / 1000</div>
        <div class="monto-bar-outer" aria-hidden="true">
            <div id="monto-total-bar" class="monto-bar-inner" style="width:0%"></div>
        </div>
    </div>
</div>

<style>
    .monto-panel{font-family:Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;background:#ffffff;border-radius:12px;box-shadow:0 8px 30px rgba(2,6,23,0.08);padding:14px 18px;min-width:200px;color:#0f172a;border:1px solid rgba(15,23,42,0.06)}
    .monto-title{font-size:12px;color:#64748b;margin-bottom:6px}
    .monto-value{font-weight:700;font-size:16px;margin-bottom:8px;color:#0b1220}
    .monto-bar-outer{background:#eef2f7;border-radius:10px;height:10px;overflow:hidden}
    .monto-bar-inner{height:100%;background:linear-gradient(90deg,#06b6d4,#10b981);border-radius:10px;width:0%;transition:width .35s ease}
    @media(max-width:600px){ .monto-panel{right:12px;bottom:12px;min-width:160px;padding:10px} }
    /* Posición fija */
    #monto-total-panel{position:fixed;right:20px;bottom:20px;z-index:9999}
</style>

<script>
    (function(){
        const MAX_SUM = 1000;
        function parseVal(v){ v = v==null?0:v; v = v.toString().trim(); let n = parseInt(v,10); return isNaN(n)?0:n; }
        function getMonetaryElements(){
            const form = document.getElementById('datosRegistro') || document;
            const selects = Array.from(form.querySelectorAll('select.form-control'));
            const inputs = Array.from(form.querySelectorAll('input[type="text"]'));
            const monetarySelects = selects.filter(s=> Array.from(s.options).some(o=> /^\d+$/.test(o.value) && parseInt(o.value,10) > 0));
            const monetaryInputs = inputs.filter(i=> {
                return !!i.id && (i.id.startsWith('input_') || i.id === 'programacion_tv' || i.id === 'input_puestos_adaptados_discapacidad' || i.id === 'input_garantia_educacion' || /^art_/.test(i.name || ''));
            });
            return {monetarySelects, monetaryInputs};
        }
        function computeTotal(){
            const {monetarySelects, monetaryInputs} = getMonetaryElements();
            let sum = 0;
            monetarySelects.forEach(s=> sum += parseVal(s.value));
            monetaryInputs.forEach(i=> sum += parseVal(i.value));
            return sum;
        }
        function computeSumExcept(exclude){
            const {monetarySelects, monetaryInputs} = getMonetaryElements();
            let sum = 0;
            monetarySelects.forEach(s=> { if(s !== exclude) sum += parseVal(s.value); });
            monetaryInputs.forEach(i=> { if(i !== exclude) sum += parseVal(i.value); });
            return sum;
        }
        function ensureSweetAlert(){
            if(window.Swal) return Promise.resolve(window.Swal);
            return new Promise((resolve)=>{
                const existing = document.querySelector('script[data-swalsrc]');
                if(existing){ existing.addEventListener('load', ()=> resolve(window.Swal)); return; }
                const s = document.createElement('script');
                s.setAttribute('data-swalsrc','1');
                s.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
                s.onload = ()=> resolve(window.Swal);
                s.onerror = ()=> resolve(null);
                document.head.appendChild(s);
            });
        }
        function showWarning(msg){
            ensureSweetAlert().then(Swal => {
                if(Swal){
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'warning',
                        title: msg,
                        showConfirmButton: false,
                        timer: 3500
                    });
                } else {
                    alert(msg);
                }
            });
        }
        function updatePanel(total){
            const elValue = document.getElementById('monto-total-value');
            const elBar = document.getElementById('monto-total-bar');
            if(!elValue || !elBar) return;
            elValue.textContent = total + ' / ' + MAX_SUM;
            const pct = Math.min(100, Math.round((total / MAX_SUM) * 100));
            elBar.style.width = pct + '%';
            // change color progressively
            if(pct >= 100) elBar.style.background = 'linear-gradient(90deg,#ef4444,#dc2626)';
            else if(pct >= 80) elBar.style.background = 'linear-gradient(90deg,#f59e0b,#f97316)';
            else elBar.style.background = 'linear-gradient(90deg,#06b6d4,#10b981)';
        }
        function onChangeHandler(e){
            const el = e.target;
            const old = parseVal(el.dataset.prevValue || 0);
            const newVal = parseVal(el.value);
            const sumOthers = computeSumExcept(el);
            const total = sumOthers + newVal;
            if(total > MAX_SUM){
                showWarning('La suma de los montos no puede exceder ' + MAX_SUM + '.');
                // revertir al valor anterior
                if(el.tagName && el.tagName.toLowerCase() === 'select'){
                    const opt = Array.from(el.options).find(o=> parseVal(o.value) === old);
                    if(opt) el.value = opt.value; else el.value = 0;
                } else {
                    el.value = old ? old : '';
                }
                // actualizar panel con el valor real después de revertir
                updatePanel(computeTotal());
            } else {
                el.dataset.prevValue = newVal;
                updatePanel(total);
            }
        }
        function init(){
            const {monetarySelects, monetaryInputs} = getMonetaryElements();
            monetarySelects.forEach(s=>{
                s.dataset.prevValue = parseVal(s.value);
                s.addEventListener('change', onChangeHandler);
            });
            monetaryInputs.forEach(i=>{
                i.dataset.prevValue = parseVal(i.value);
                i.addEventListener('input', onChangeHandler);
            });
            // Re-define la función global para mantener comportamiento actual y disparar validación
            window.actualizarValorCampo = function(nombreCampo, idInput, monto) {
                var radios = document.getElementsByName(nombreCampo);
                var input = document.getElementById(idInput);
                let valor = '';
                for (let i = 0; i < radios.length; i++) {
                    if (radios[i].checked) {
                        valor = radios[i].value;
                        break;
                    }
                }
                if (valor === 'si') {
                    input.value = '';
                } else if (valor === 'no') {
                    input.value = monto;
                } else {
                    input.value = '';
                }
                // disparar evento para validación y actualización del panel
                var ev = new Event('input', { bubbles: true });
                input.dispatchEvent(ev);
            };
            // inicializar panel con el total actual
            updatePanel(computeTotal());
        }
        document.addEventListener('DOMContentLoaded', init);
    })();
</script>
    <script>
        // Inicializar radios 'na' como checked y controlar cada select por su name
        document.addEventListener('DOMContentLoaded', function () {
            // Marcar por defecto todos los radios con value="na" como checked (no sobrescribe si ya estaba checked)
           /*  document.querySelectorAll('input[type="radio"][value="na"]').forEach(function (r) {
                if (!r.checked) r.checked = true;
            }); */

            var form = document.getElementById('datosRegistro') || document;
            // Seleccionar todos los selects con atributo name dentro del formulario
            var selects = Array.prototype.slice.call(form.querySelectorAll('select[name]'));

            selects.forEach(function (sel) {
                // Iniciar deshabilitado
                sel.disabled = true;

                // Buscar radios asociados: preferir los radios dentro de la misma tabla (tbody), si no, la misma fila (tr)
                var radios = [];
                var table = sel.closest('table');
                if (table) {
                    radios = Array.prototype.slice.call(table.querySelectorAll('tbody input[type="radio"]'));
                }
                if (radios.length === 0) {
                    var tr = sel.closest('tr');
                    if (tr) radios = Array.prototype.slice.call(tr.querySelectorAll('input[type="radio"]'));
                }

                // Fallback: buscar radios cuyo name tenga relación con el nombre del select (por si están agrupados por convención)
                if (radios.length === 0) {
                    var selName = sel.getAttribute('name') || '';
                    var allRadios = Array.prototype.slice.call(form.querySelectorAll('input[type="radio"]'));
                    radios = allRadios.filter(function (r) {
                        return r.name && (r.name.indexOf(selName) !== -1 || selName.indexOf(r.name) !== -1);
                    });
                }

                if (radios.length === 0) return; // si no hay radios asociados, saltar

                // Función que actualiza el estado del select asociado
                function updateForSelect() {
                    // Habilitar sólo si existe algún radio asociado que esté marcado con value === 'no'
                    var anyCheckedNo = radios.some(function (r) { return r.checked && r.value === 'no'; });
                    sel.disabled = !anyCheckedNo;
                }

                // Añadir listeners de cambio a los radios asociados
                radios.forEach(function (r) {
                    r.addEventListener('change', updateForSelect);
                });

                // Evaluación inicial (después de inicializar 'na')
                updateForSelect();
            });
        });
    </script>