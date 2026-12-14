<form id="datosRegistro" action="#" role="form" style="display: contents;">
    <div class="form-group hide">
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
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><b>11.2.1.De las Aceras en las Salientes de la Edificación:</b> ¿Las aceras ubicadas en las salientes de  la  edificación se encuentran  libres  y sin obstáculos, lo que pudiera  determinar  barreras urbanísticas hacia el ambiente o entorno urbano?</td>
                <td><input type="radio" name="aceras_salientes" class="radio" value="si"></td>
                <td><input type="radio" name="aceras_salientes" class="radio" value="no"></td>
                <td><input type="radio" name="aceras_salientes" class="radio" value="na"></td>
                
            </tr>
            <tr>
                <td><b>11.2.2.De  las  Rampas  en  Aceras:</b>  ¿Los  accesos  de  la  edificación  que  no  están  a  nivel  de  las aceras o en los cruces de una acera a otra, cuentan con rampas en las esquinas conforme a  la  Referencias  Normativas  de  la  Norma  Técnica   COVENIN  2733:2004  -   Diseño Norma COVENIN 3656?</td>
                <td><input type="radio" name="rampas_en_aceras" value="si"></td>
                <td><input type="radio" name="rampas_en_aceras" value="no"></td>
                <td><input type="radio" name="rampas_en_aceras" value="na"></td>
                
            </tr>
            <tr>
                <td><b>11.2.3.Del ancho  en  Aceras:</b>¿las aceras cuentan con un ancho mínimo libre de 1,60 mts. sin obstáculos, ni ningún elemento (publicitario, poster o tensores, cabinas telefónicas, ni cestas o recolectores de basuras, entre otros) que interrumpan el paso libre indicado. Según Norma COVENIN 2733-2004.?</td>
                <td><input type="radio" name="ancho_en_aceras" value="si"></td>
                <td><input type="radio" name="ancho_en_aceras" value="no"></td>
                <td><input type="radio" name="ancho_en_aceras" value="na"></td>
                
            </tr>
            <tr>
                <td><b>11.2.4.De  las  pendientes  en  Aceras:</b>¿las aceras cuentan con una pendiente transversal y longitudinal máxima hasta 2%, que no permita descargas de lluvias, ni drenaje directamente sobre las mismas, Según NormaCOVENIN 2733-2004.?</td>
                <td><input type="radio" name="pendiente_en_aceras" value="si"></td>
                <td><input type="radio" name="pendiente_en_aceras" value="no"></td>
                <td><input type="radio" name="pendiente_en_aceras" value="na"></td>
            </tr>
            <tr>
                <td><b>11.2.5.Del pavimento  Aceras:</b>¿las aceras cuentan con pavimento de una manera uniforme, exenta de irregularidades y antirresbalante? si el pavimento no fuera continuo las juntas no deben ser
                mayores a 1 cm, ni debe tener una profundidad mayor a 5 mm. Según Norma COVENIN2733-2004.</td>
                <td><input type="radio" name="modificacion_pavimento_aceras" value="si"></td>
                <td><input type="radio" name="modificacion_pavimento_aceras" value="no"></td>
                <td><input type="radio" name="modificacion_pavimento_aceras" value="na"></td>
            </tr>
            <tr>
                <td><b>11.2.6.De  las franjas de paso  en  Aceras:</b>Las aceras cuentan con la franja de paso continuo de 85 cm de ancho? si por razones de contexto urbano de casco Históricos, las aceras estuvieran recubiertas con piezas
                cuya junta supera 1 cm y colocar un código de Alerta indicando mediante un cambio de
                textura en el acabado de 1 metro de largo en los bordes de aceras y cruces en las esquinas,
                Según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="franjas_de_paso_aceras" value="si"></td>
                <td><input type="radio" name="franjas_de_paso_aceras" value="no"></td>
                <td><input type="radio" name="franjas_de_paso_aceras" value="na"></td>
            </tr>
            <tr>
                <td><b>11.2.7.De  las tapas en  Aceras:</b>¿Se encuentran niveladas las tapas metálicas, de cemento u otro material colocadas sobre las aceras para que queden al ras de la superficie del pavimento y a su vez las tapas de tanquillas no podrán tener separaciones superiores a 1 centímetro, según Norma COVENIN 2733-2004</td>
                <td><input type="radio" name="tapas_en_aceras" value="si"></td>
                <td><input type="radio" name="tapas_en_aceras" value="no"></td>
                <td><input type="radio" name="tapas_en_aceras" value="na"></td>
            </tr>
            <tr>
                <td><b>11.2.8.De  las plataformas de descanso en  Aceras:</b>¿Las aceras cuentan con rampas y plataforma de descanso que facilite la circulación de personas en sillas de ruedas  y en los corredores de uso públicos, cuando se presenten desniveles considerables, Según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="plataforma_de_descanso_en_aceras" value="si"></td>
                <td><input type="radio" name="plataforma_de_descanso_en_aceras" value="no"></td>
                <td><input type="radio" name="plataforma_de_descanso_en_aceras" value="na"></td>
            </tr>
            <tr>
                <td><b>11.2.9.De  las modificaciones en  Aceras:</b>¿Las aceras cuentan con un ancho mínimo de 0,90 metros. Todo diseño de la rampa debe ser conforme a lo establecido en la Norma COVENIN 3656.</td>
                <td><input type="radio" name="modificaciones_en_aceras" value="si"></td>
                <td><input type="radio" name="modificaciones_en_aceras" value="no"></td>
                <td><input type="radio" name="modificaciones_en_aceras" value="na"></td>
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
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>¿La  edificación  cuenta  con  señales  que  orienten  y  faciliten  la  transitabilidad  conforme  a  la Referencias Normativas de la Norma Técnica () COVENIN 2733:2004 - COVENIN 187; 330; 3296; 3297 y 3298?</td>
                <td><input type="radio" name="edificaciones_senales" value="si"></td>
                <td><input type="radio" name="edificaciones_senales" value="no"></td>
                <td><input type="radio" name="edificaciones_senales" value="na"></td>
                
            </tr>
            <tr>
                <td>¿En  los  sitios  visibles  de  los  accesos  de  la  edificación,  cuentan  con  el  símbolo  internacional  de accesibilidad? </td>
                <td><input type="radio" name="simbolo_internacional_senalizacion" value="si"></td>
                <td><input type="radio" name="simbolo_internacional_senalizacion" value="no"></td>
                <td><input type="radio" name="simbolo_internacional_senalizacion" value="na"></td>
                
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
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><b>11.4.1.</b> Debe disponer o adecuar puestos para estacionar vehículos conducidos o que transporten personas con movilidad reducida cumpliendo con las debidas especificaciones tales como dimensiones, ubicación y señalización de puestos; conforme a lo dispuesto en las normas COVENIN 2733, y la Referencia Normativa - COVENIN 187, 3330.</td>
                <td><input type="radio" name="estacionamientos" value="si"></td>
                <td><input type="radio" name="estacionamientos" value="no"></td>
                <td><input type="radio" name="estacionamientos" value="na"></td>
            </tr>
            <tr>
                <td><b>11.4.2.</b> Debe colocar un cartel frente a cada uno de los puestos a que se hace referencia, cuyas medidas no deben ser menores a 30 x 45 cm y ubicado a una altura no mayor de 1,80 metros ni menor a 1 metro, esto entre el nivel del piso y la parte superior del cartel. Conforme a lo dispuesto a la Norma COVENIN 187.</td>
                <td><input type="radio" name="cartel_referencia_estacionamiento" value="si"></td>
                <td><input type="radio" name="cartel_referencia_estacionamiento" value="no"></td>
                <td><input type="radio" name="cartel_referencia_estacionamiento" value="na"></td>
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
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><b>11.5.1.1.</b> ¿Los  accesos  a  la  edificación  disponen  de  rampas  conjuntamente  con  escaleras  en  los desniveles entre la acera y la edificación a nivel de planta baja?</td>
                <td><input type="radio" name="acceso_planta_baja" value="si"></td>
                <td><input type="radio" name="acceso_planta_baja" value="no"></td>
                <td><input type="radio" name="acceso_planta_baja" value="na"></td>
                
            </tr>

            <tr>
                <td><b>11.5.1.2.</b> ¿Internamente  la  edificación  dispone  de  rampas  conjuntamente  con  escaleras  en  los desniveles en la planta baja hasta los medios de circulación vertical?</td>
                <td><input type="radio" name="acceso_pb_vertical" value="si"></td>
                <td><input type="radio" name="acceso_pb_vertical" value="no"></td>
                <td><input type="radio" name="acceso_pb_vertical" value="na"></td>
                
            </tr>

            <tr>
                <td><b>11.5.2.De  los  Pasillos:</b>  ¿Los  pasillos  de  la  edificación  cumplen  con  las  especificaciones  y dimensiones tales como iluminación natural o artificial, ancho y extremo que permita el giro de  una  persona  en  silla  de  rueda,  entre  otras  especificaciones  que  deben  verificarse conforme a lo dispuesto en las reglamentaciones técnicas COVENIN  2733?</td>
                <td><input type="radio" name="de_los_pasillos" value="si"></td>
                <td><input type="radio" name="de_los_pasillos" value="no"></td>
                <td><input type="radio" name="de_los_pasillos" value="na"></td>
                
            </tr>
            <tr>
                <td><b>11.5.3.Del ancho en  los  Pasillos:</b> ¿ Los pasillos cuentan con un ancho mínimo de 1,50 metros y en los extremos puede girar una persona en silla de rueda, y los extremos del pasillo  disponen de un diámetro libre mínimo de 1,50 metros. Según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="del_ancho_en_pasillos" value="si"></td>
                <td><input type="radio" name="del_ancho_en_pasillos" value="no"></td>
                <td><input type="radio" name="del_ancho_en_pasillos" value="na"></td>
                
            </tr>
            <tr>
                <td><b>11.5.4.De la superficie en  los  Pisos:</b> ¿los pisos cuentan con una superficie lisa y anti resbalante, y con textura y/o color como código de Alerta en los ingresos a espacios, inicio y
                terminación de rampa, de escalera bordes, balcones, etc. Y deberá evitar el uso de
                alfombra sueltas y de pelo largo, de ser necesaria su colocación estas deben ser de pelo
                corto y adherida al piso, principalmente los bordes, véase también en la Norma COVENIN
                3655..</td>
                <td><input type="radio" name="de_la_superficie_en_los_pisos" value="si"></td>
                <td><input type="radio" name="de_la_superficie_en_los_pisos" value="no"></td>
                <td><input type="radio" name="de_la_superficie_en_los_pisos" value="na"></td>
            </tr>
            <tr>
                <td><b>11.5.5. De  las  Escaleras:</b>  Las  escaleras  de  la  edificación  cumplen  con  las  dimensiones  y especificaciones  conforme  a  lo  dispuesto  en  las  normas  y  reglamentaciones  técnicas COVENIN  2733 y las Referencias Normativas de esta - COVENIN 3657, 3658, 187 y 3298?</td>
                <td><input type="radio" name="de_las_escaleras" value="si"></td>
                <td><input type="radio" name="de_las_escaleras" value="no"></td>
                <td><input type="radio" name="de_las_escaleras" value="na"></td>
            </tr>
            <tr>
                <td><b>11.5.6. Del ancho en Escaleras:</b> ¿Las escaleras cuentan con un ancho mínimo de 1,20 metros, su huella entre 28 y 32 centímetro y su contra huella entre 14 y 18 centímetro, sin salientes.?  Según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="del_ancho_en_escaleras" value="si"></td>
                <td><input type="radio" name="del_ancho_en_escaleras" value="no"></td>
                <td><input type="radio" name="del_ancho_en_escaleras" value="na"></td>
            </tr>
            <tr>
                <td><b>11.5.7. De los pasamanos en Escaleras:</b> ¿Las escaleras disponen de pasamanos en toda su longitud y ambos sentidos de circulación, a una altura entre 80 y 90 centímetros, medidos entre la superficie del piso y con una separación de la pared de 5 centímetros, Según Norma COVENIN 2733-2004.?</td>
                <td><input type="radio" name="pasamanos_en_escaleras" value="si"></td>
                <td><input type="radio" name="pasamanos_en_escaleras" value="no"></td>
                <td><input type="radio" name="pasamanos_en_escaleras" value="na"></td>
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
                <td><input type="radio" name="de_las_barandas" value="si"></td>
                <td><input type="radio" name="de_las_barandas" value="no"></td>
                <td><input type="radio" name="de_las_barandas" value="na"></td>
                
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
                <td><input type="radio" name="de_las_puertas" value="si"></td>
                <td><input type="radio" name="de_las_puertas" value="no"></td>
                <td><input type="radio" name="de_las_puertas" value="na"></td>
                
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
                <td><input type="radio" name="de_los_puntos_de_control" value="si"></td>
                <td><input type="radio" name="de_los_puntos_de_control" value="no"></td>
                <td><input type="radio" name="de_los_puntos_de_control" value="na"></td>
                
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
                <td><input type="radio" name="de_los_ascensores" value="si"></td>
                <td><input type="radio" name="de_los_ascensores" value="no"></td>
                <td><input type="radio" name="de_los_ascensores" value="na"></td>
                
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
                <td><input type="radio" name="de_los_servicios_sanitarios" value="si"></td>
                <td><input type="radio" name="de_los_servicios_sanitarios" value="no"></td>
                <td><input type="radio" name="de_los_servicios_sanitarios" value="na"></td>
                
            </tr>
            <tr>
                <td><b>11.5.12.1. Señalización:</b>  ¿Las  entradas  de  los  servicios  sanitarios  de  uso  público  de  la  edificación (accesibles a una persona en silla de ruedas) tienen colocados el símbolo internacional de accesibilidad? </td>
                <td><input type="radio" name="senalizacion" value="si"></td>
                <td><input type="radio" name="senalizacion" value="no"></td>
                <td><input type="radio" name="senalizacion" value="na"></td>
                
            </tr>
            <tr>
                <td><b>11.5.12.2. Lavamanos:</b>   ¿Los   lavamanos   cumplen   con   las   dimensiones   y   especificaciones   o accesorios, de tal manera que permita su uso a personas en sillas de ruedas, conforme a lo dispuesto en las normas y reglamentaciones técnicas COVENIN  2733?</td>
                <td><input type="radio" name="lavamanos" value="si"></td>
                <td><input type="radio" name="lavamanos" value="no"></td>
                <td><input type="radio" name="lavamanos" value="na"></td>
                
            </tr>
            <tr>
                <td><b>11.5.12.3. Barras de Sostén:</b> ¿Los recintos privados, accesibles a una persona en silla de ruedas, tienen  colocados  barreras  de  sostén  y  cumplen  con  las  dimensiones  y  especificaciones conforme a lo dispuesto en las normas y reglamentaciones técnicas COVENIN  2733? </td>
                <td><input type="radio" name="barra_de_sosten" value="si"></td>
                <td><input type="radio" name="barra_de_sosten" value="no"></td>
                <td><input type="radio" name="barra_de_sosten" value="na"></td>
                
            </tr>
            <tr>
                <td><b>11.5.12.4. Accesorios  Sanitarios:</b>  ¿Los  accesorios  sanitarios  tales  como  dispensador  de  jabón, secador  de  manos,  dispensador  de  toallas  u  otros,  están  ubicados  a  una  altura  máxima de 1,00 m sobre el nivel del piso?</td>
                <td><input type="radio" name="accesorios_sanitarios" value="si"></td>
                <td><input type="radio" name="accesorios_sanitarios" value="no"></td>
                <td><input type="radio" name="accesorios_sanitarios" value="na"></td>
                
            </tr>
            <tr>
                <td><b>11.5.12.5. Escusados  en  baño  de  uso  público:</b>  ¿El  recinto  utilizable  por  la  persona  en  silla  de ruedas,  se  ubica  lo  más  lejos  posible  de  la  entrada  principal  del  sanitarios  y  cumple  las dimensiones  y  demás  especificaciones  tales  como  dimensiones  mínimas  del  recinto, ancho mínimo de la puerta, espacio lateral para la transferencia desde la silla de rueda al WC  así  como  el  espacio  de  giro  de  maniobra;  conforme  a  lo  dispuesto  en  las  normas  y reglamentaciones técnicas COVENIN  2733?</td>
                <td><input type="radio" name="excusado_bano_publico" value="si"></td>
                <td><input type="radio" name="excusado_bano_publico" value="no"></td>
                <td><input type="radio" name="excusado_bano_publico" value="na"></td>
                
            </tr>
            <tr>
                <td><b>11.5.12.6. Urinarios:</b> ¿Las salas de servicios sanitarios de uso público para varones, al menos uno de los urinarios, cumplen las dimensiones y especificaciones conforme a lo dispuesto en las normas y reglamentaciones técnicas? (-2733)</td>
                <td><input type="radio" name="urinarios" value="si"></td>
                <td><input type="radio" name="urinarios" value="no"></td>
                <td><input type="radio" name="urinarios" value="na"></td>
                
            </tr>
            <tr>
                <td><b>11.5.12.7. Duchas:</b> Las duchas cumplen las especificaciones conforme a lo dispuesto en las normas y reglamentaciones técnicas COVENIN  2733?</td>
                <td><input type="radio" name="duchas" value="si"></td>
                <td><input type="radio" name="duchas" value="no"></td>
                <td><input type="radio" name="duchas" value="na"></td>
                
            </tr>

        </tbody>
    </table>
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.5.13.VENTANAS, CONTROLES Y ACCESORIOS EN GENERAL</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td><b>11.5.13.1. La  altura  de  las  cerraduras  de  ventanas,  controles  y  accesorios</b>  que  puedan  ser manipulados  por  los  usuarios,  así  como  <b>el  borde  inferior  de  las  ventanas</b>  en  los ambientes  de  permanencia  prolongadas  por  personas  ¿cumplen  las  especificaciones  o dimensiones conforme con lo dispuesto en la norma técnica COVENIN  2733? </td>
                <td><input type="radio" name="altura_cerradura_ventanas" value="si"></td>
                <td><input type="radio" name="altura_cerradura_ventanas" value="no"></td>
                <td><input type="radio" name="altura_cerradura_ventanas" value="na"></td>
                
            </tr>

            <tr>
                <td><b> 11.5.14 TOMA   DE   ELECTRICIDAD,   DE   COMUNICACIONES   E   INTERRUPTORES   DE CIRCUITOS DE ILUMINACIÓN</b></td>
               <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
                
            </tr>

            <tr>
                <td><b>11.5.14.1. Las  tomas  de  electricidad  y  de  comunicaciones,  así  como  los  interruptores  de  los circuitos de iluminación ¿cumplen las especificaciones o dimensiones conforme con lo dispuesto en la norma técnica COVENIN  2733? </b></td>
                <td><input type="radio" name="tomas_electricidad" value="si"></td>
                <td><input type="radio" name="tomas_electricidad" value="no"></td>
                <td><input type="radio" name="tomas_electricidad" value="na"></td>
                
            </tr>
             <tr>
                <td><b> 11.5.15 PLAZAS Y PARQUES</b></td>
               <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
                
            </tr>
            <tr>
                <td>11.5.15.1 Deberán existir rampas para superar desniveles u obstáculos con proximidad no mayor a 2 metros en las zonas de caminerías de plazas y parques, como se prescriben en la Norma COVENINI 3656.</td>
                <td><input type="radio" name="rampas_plazas_parques" value="si"></td>
                <td><input type="radio" name="rampas_plazas_parques" value="no"></td>
                <td><input type="radio" name="rampas_plazas_parques" value="na"></td>
            </tr>
            <tr>
                <td>11.5.15.2 ¿Existen juntas en las rampas no continuas no mayores de 1 centímetro, y barandas en aquellas rampas o escaleras que exista potencial peligro de caída?</td>
                <td><input type="radio" name="juntas_rampas" value="si"></td>
                <td><input type="radio" name="juntas_rampas" value="no"></td>
                <td><input type="radio" name="juntas_rampas" value="na"></td>
            </tr>
            <tr>
                <td>11.5.15.3 ¿los bancos cuentan con brazos firmes en los extremos, con agarraderas de ancho o diámetro no menor de 3.5 centímetro, según la Norma COVENIN 2733-2004.?</td>
                <td><input type="radio" name="bancos_en_plaza" value="si"></td>
                <td><input type="radio" name="bancos_en_plaza" value="no"></td>
                <td><input type="radio" name="bancos_en_plaza" value="na"></td>
            </tr>

            <tr>
                <td><b>11.5.16.   CENTROS  CULTURALES,  DE  ENTRETENIMIENTO  Y  SALA  DE  ESPECTACULOS PÚBLICOS</b> </td>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
                
            </tr>
            <tr>
                <td>11.5.16.1 De ser un lugar de esparcimiento y recreación cerrado, tales como   teatros, cines, auditórium, entre otros, ¿tienen reservados y demarcados lugares para la ubicación de  personas  en  silla  de  ruedas,  conforme  con  lo  dispuesto  en  la  norma  técnica  -2733?</td>
                <td><input type="radio" name="lugar_de_esparcimiento" value="si"></td>
                <td><input type="radio" name="lugar_de_esparcimiento" value="no"></td>
                <td><input type="radio" name="lugar_de_esparcimiento" value="na"></td>
            </tr>
            <tr>
                <td><b>11.5.16.2.</b>¿Los  <b>lugares  para  las  personas  en  sillas  de  rueda</b>  están  ubicados  sobre zonas  horizontales  de  tal  manera  que,  permita  una  buena  visión  hacia  el  área  donde  se presenta  el  evento,  cumpliendo  así  las  características  conforme  con  lo  dispuesto  en  la norma técnica -2733?   </td>
                <td><input type="radio" name="lugares_silla_rueda_vision" value="si"></td>
                <td><input type="radio" name="lugares_silla_rueda_vision" value="no"></td>
                <td><input type="radio" name="lugares_silla_rueda_vision" value="na"></td>
            </tr>
            <tr>
                <td><b>11.5.16.3.</b>¿Promueve la participación de las personas con discapacidad en las actividades deportivas generales en todos los niveles, así como la oportunidad de organizar y desarrollar las actividades deportivas y recreativas específicas entre otras?   </td>
                <td><input type="radio" name="participacion_discapacidad_deporte" value="si"></td>
                <td><input type="radio" name="participacion_discapacidad_deporte" value="no"></td>
                <td><input type="radio" name="participacion_discapacidad_deporte" value="na"></td>
            </tr>
            <tr>
                <td><b>11.5.16.4.</b>¿Promueve la participación e inclusión de las personas con discapacidad en las actividades culturales y artísticas generales en todos los niveles para su beneficio y enriquecimiento de la sociedad?  </td>
                <td><input type="radio" name="participacion_discapacidad_cultural" value="si"></td>
                <td><input type="radio" name="participacion_discapacidad_cultural" value="no"></td>
                <td><input type="radio" name="participacion_discapacidad_cultural" value="na"></td>
            </tr>
            <tr>
                <td><b>11.5.16.5.</b>¿Promueve el esparcimiento y recreación en cuanto a el turismo accesible con un enfoque diferenciado? </td>
                <td><input type="radio" name="turismo_accesible" value="si"></td>
                <td><input type="radio" name="turismo_accesible" value="no"></td>
                <td><input type="radio" name="turismo_accesible" value="na"></td>
            </tr>

        </tbody>
    </table>
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.5.17 PICTOGRAMAS</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>• Persona con discapacidad motora (símbolo internacional de accesibilidad).
                    • Persona con discapacidad auditiva.
                    • Persona con discapacidad intelectual.
                    • Persona con discapacidad Visual.</td>
                <td><input type="radio" name="pictogramas" value="si"></td>
                <td><input type="radio" name="pictogramas" value="no"></td>
                <td><input type="radio" name="pictogramas" value="na"></td>
                
            </tr>

        </tbody>
    </table>
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>11.5.18 TRANSPORTE PÚBLICO</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>11.5.18.1 Dispone de dos (2) puestos adaptados para las personas con discapacidad, con
                seguridad de sujeción inmovilizadora, identificados con el símbolo internacional de accesibilidad.</td>
                <td><input type="radio" name="puestos_adaptados_discapacidad" value="si"></td>
                <td><input type="radio" name="puestos_adaptados_discapacidad" value="no"></td>
                <td><input type="radio" name="puestos_adaptados_discapacidad" value="na"></td>
            </tr>
            <tr>
                <td>11.5.18.2 Cuenta con entradas directas a nivel de piso plano o en rampa y sistemas de elevación para facilitar el acceso a las personas con discapacidad.</td>
                <td><input type="radio" name="entradas_directas_discapacidad" value="si"></td>
                <td><input type="radio" name="entradas_directas_discapacidad" value="no"></td>
                <td><input type="radio" name="entradas_directas_discapacidad" value="na"></td>
            </tr>
            <tr>
                <td>11.5.18.3 Dispone de un espacio para el traslado de las ayudas humanas o de las herramientas y dispositivos técnicos, entre otros de las personas con discapacidad.</td>
                <td><input type="radio" name="traslado_ayudas" value="si"></td>
                <td><input type="radio" name="traslado_ayudas" value="no"></td>
                <td><input type="radio" name="traslado_ayudas" value="na"></td>
            </tr>
            <tr>
                <td>11.5.18.4 ¿Posee el símbolo internacional y la placa especial expedida por las autoridades competente?</td>
                <td><input type="radio" name="simbolo_internacional" value="si"></td>
                <td><input type="radio" name="simbolo_internacional" value="no"></td>
                <td><input type="radio" name="simbolo_internacional" value="na"></td>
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
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>11.5.15.1 ¿Garantiza como medio de comunicación social, público, privado, comunitario o alternativo, incluye de forma obligatoria en su programación mensajes que promuevan el respeto a los derechos humanos de las personas con discapacidad?</td>
                <td><input type="radio" name="mensajes_promueven_respeto" value="si"></td>
                <td><input type="radio" name="mensajes_promueven_respeto" value="no"></td>
                <td><input type="radio" name="mensajes_promueven_respeto" value="na"></td>
            </tr>
            <tr>
                <td>11:5.15.2 ¿Promueve el acceso de servicios de información, comunicaciones y de otro tipo incluidos
                los servicios electrónicos como también presentar subtítulos, traducción a la lengua de señas
                venezolana u otras medidas necesarias que garanticen la inclusión de personas con discapacidad
                auditiva, así como su adaptación a las nuevas tecnologías a fin de garantizar la inclusión de todas
                las personas con discapacidad?</td>
                <td><input type="radio" name="acceso_servicios_inclusion_auditiva" value="si"></td>
                <td><input type="radio" name="acceso_servicios_inclusion_auditiva" value="no"></td>
                <td><input type="radio" name="acceso_servicios_inclusion_auditiva" value="na"></td>
            </tr>
            <tr>
                <td>11:5.15.3 ¿El prestador de servicio cumple con la programación de servicios de televisión abierta y canales de producción nacional audiovisual que difundan de forma obligatoria campañas y mensajes dirigidos a la formación y concientización en materia de discapacidad, diariamente en horario todo usuario?</td>
                <td><input type="radio" name="programacion_tv" value="si"></td>
                <td><input type="radio" name="programacion_tv" value="no"></td>
                <td><input type="radio" name="programacion_tv" value="na"></td>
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
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>11.5.16.1 ¿Facilita el acceso a las personas con discapacidad, que tienen como acompañantes animales entrenados y certificados para sus necesidades de apoyo y servicios?</td>
                <td><input type="radio" name="animales_asistencia" value="si"></td>
                <td><input type="radio" name="animales_asistencia" value="no"></td>
                <td><input type="radio" name="animales_asistencia" value="na"></td>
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
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>11.5.17.1 ¿Garantiza el derecho a la educación en cualquiera de sus niveles y modalidades sin
                ningún tipo de discriminación con equidad e igualdad de oportunidades, realizando los ajustes
                razonables acordes a las necesidades individuales entre otros.?</td>
                <td><input type="radio" name="garantia_derecho_educacion" value="si"></td>
                <td><input type="radio" name="garantia_derecho_educacion" value="no"></td>
                <td><input type="radio" name="garantia_derecho_educacion" value="na"></td>
            </tr>
            <tr>
                <td>11.5.17.2 ¿Tiene la institución educativa en cualquiera de sus niveles las modalidades de
                    formación permanente del personal docente, asimismo intérpretes de lengua de señas venezolana
                    donde se tenga población con discapacidad auditiva y con sordoceguera, a los fines de satisfacer
                    sus necesidades comunicativas y educativas entre otros.?</td>
                <td><input type="radio" name="niveles_de_modalidad_formacion" value="si"></td>
                <td><input type="radio" name="niveles_de_modalidad_formacion" value="no"></td>
                <td><input type="radio" name="niveles_de_modalidad_formacion" value="na"></td>
            </tr>
            <tr>
                <td>11.5.17.3 ¿Garantiza el ingreso del tres por ciento (3%) de total de sus plazas de las personas con discapacidad en cada carrera o programa nacional de formación entre otros?</td>
                <td><input type="radio" name="tres_por_ciento" value="si"></td>
                <td><input type="radio" name="tres_por_ciento" value="no"></td>
                <td><input type="radio" name="tres_por_ciento" value="na"></td>
            </tr>
            <tr>
                <td>11.5.17.4 ¿Cumple con programas y servicios interdisciplinarios que respondan a sus
                potencialidades y necesidades según su edad mental, con la finalidad de garantizar la atención
                educativa integral, entre otros?</td>
                <td><input type="radio" name="cumple_programas_servicios" value="si"></td>
                <td><input type="radio" name="cumple_programas_servicios" value="no"></td>
                <td><input type="radio" name="cumple_programas_servicios" value="na"></td>
            </tr>
        </tbody>
    </table>
</form>