
<form id="datosRegistro" action="#" role="form" style="display: contents;">

    <div class="form-group hide">
        <input type="hidden" id="id" name="id" value="{{ $orderingAccesibilities->id }}">
        <input type="hidden" class="form-control type-form guide_inspection_id"  name="guide_inspection_id" value="{{ $id_guide }}" >
    </div>
    @csrf
    <div class="form-group col-lg-12">
        <h3><b>11.	DE LAS NORMAS Y REGLAMENTACIONES TÉCNICAS DE ACCESIBILIDAD</b></h3>
    </div>
    <ul>
        <li>Ley para las Personas con Discapacidad - G.O. N° 38.598 - 05/01/2007 Artículo 31</li>
        <li>FONDONORMA 2733:2004 Principios Generales para el Diseño, Proyecto, Construcción, Remodelación y Adecuación de Edificaciones 
            para evitar las Barreras Físicas y que dichos espacios sean completamente 
            Accesible y Transitable con Autonomía, Comodidad y Seguridad por las Personas.</li>
        <li>Normas que contienen disposiciones que al ser citadas por la Norma Venezolana NTF 2733:2004 constituyen requisitos de esta. Referencia normativa citadas: 
            COVENIN: 187:2003 – 3296; 3297; 3298; 3330:1997 (ISO 7239); – 3655; 3656; 3657; 3658 y 3660:2001.</li>
        <li>Normas Internacionales que contienen disposiciones que al ser citadas por la Norma Venezolana NTF 2733:2004, constituyen requisitos de esta hasta tanto sea publicada la Norma Venezolana Correspondiente.</li>  
        <li>Hasta tanto sea publicada la Norma Venezolana correspondiente, aplicarán Normas y Reglamentaciones del Instituto Uruguayo de Normas Técnicas (UNIT) en materia de Accesibilidad al Medio Físico y Accesibilidad de la Tecnología de la Información.</li>
        <li>Toda edificación privada de uso público, debe cumplir con los requisitos mínimos establecidos en la Norma Técnica (NTF) FONDONORMA 2733:2004 y REFERENCIAS NORMATIVAS DE ESTA.</li>
        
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
                <td><b>11.2.1 Deberá construir, adecuar o mantener las aceras con un ancho mínimo libre de 1,60 mts. sin obstáculos, ni ningún elemento (publicitario, poster o tensores, cabinas telefónicas, ni cestas o recolectores de basuras, entre otros) que interrumpan el paso libre indicado. Según Norma COVENIN 2733-2004.</b> </td>
                <td><input type="radio" name="access_711" class="radio" value="si" @if ($orderingAccesibilities->access_711 == "si") checked @endif></td>
                <td><input type="radio" name="access_711" class="radio" value="no" @if ($orderingAccesibilities->access_711 == "no") checked @endif></td>
                <td><input type="radio" name="access_711" class="radio" value="na" @if ($orderingAccesibilities->access_711 == "na") checked @endif></td>
            </tr>
            <tr>
                <td><b>11.2.2	Deberá adecuar la pendiente de la acera transversal y longitudinal máxima hasta 2%, y no debe existir descarga de lluvias, ni drenaje directamente sobre las mismas, Según Norma COVENIN 2733-2004.</b> </td>
                <td><input type="radio" name="access_712" value="si" @if ($orderingAccesibilities->access_712 == "si") checked @endif></td>
                <td><input type="radio" name="access_712" value="no" @if ($orderingAccesibilities->access_712 == "no") checked @endif></td>
                <td><input type="radio" name="access_712" value="na" @if ($orderingAccesibilities->access_712 == "na") checked @endif></td>
            </tr>
            <tr>
                <td><b>11.2.3	Deberá modificar el pavimento de las aceras de una manera uniforme, exenta de irregularidades y antirrebalante, si el pavimento no fuera continuo las juntas no deben ser mayores a 1 cm, ni debe tener una profundidad mayor a 5 mm. Según Norma COVENIN 2733-2004.</b> </td>
                <td><input type="radio" name="access_713" value="si" @if ($orderingAccesibilities->access_713 == "si") checked @endif></td>
                <td><input type="radio" name="access_713" value="no" @if ($orderingAccesibilities->access_713 == "no") checked @endif></td>
                <td><input type="radio" name="access_713" value="na" @if ($orderingAccesibilities->access_713 == "na") checked @endif></td>
            </tr>
            <tr>
                <td><b>11.2.4	Deberá colocar convenientemente una franja de paso continuo de 85 cm de ancho, si por razones de contexto urbano de casco Históricos, las aceras estuvieran recubiertas con piezas cuya junta supera 1 cm y colocar un código de Alerta indicando mediante un cambio de textura en el acabado de 1 metro de largo en los bordes de aceras y cruces en las esquinas, Según Norma COVENIN 2733-2004.</b> </td>
                <td><input type="radio" name="access_714" value="si" @if ($orderingAccesibilities->access_714 == "si") checked @endif></td>
                <td><input type="radio" name="access_714" value="no" @if ($orderingAccesibilities->access_714 == "no") checked @endif></td>
                <td><input type="radio" name="access_714" value="na" @if ($orderingAccesibilities->access_714 == "na") checked @endif></td>
            </tr>
            <tr>
                <td><b>11.2.5	Deberá nivelar las tapas metálicas, de cemento u otro material colocadas sobre las aceras para que queden al ras de la superficie del pavimento y a su vez las tapas de tanquillas no podrá tener separaciones superiores a 1 centímetro, según Norma  COVENIN 2733-2004</b> </td>
                <td><input type="radio" name="access_715" value="si" @if ($orderingAccesibilities->access_715 == "si") checked @endif></td>
                <td><input type="radio" name="access_715" value="no" @if ($orderingAccesibilities->access_715 == "no") checked @endif></td>
                <td><input type="radio" name="access_715" value="na" @if ($orderingAccesibilities->access_715 == "na") checked @endif></td>
            </tr>
            <tr>
                <td><b>11.2.6	Deberá colocarse rampas sobre las aceras en los accesos a las edificaciones que no estén a nivel de las mismas, así como en los cruces de una acera a otra y en las esquinas, Según Norma COVENIN 3656.</b> </td>
                <td><input type="radio" name="access_716" value="si" @if ($orderingAccesibilities->access_716 == "si") checked @endif></td>
                <td><input type="radio" name="access_716" value="no" @if ($orderingAccesibilities->access_716 == "no") checked @endif></td>
                <td><input type="radio" name="access_716" value="na" @if ($orderingAccesibilities->access_716 == "na") checked @endif></td>
            </tr>
            <tr>
                <td><b>11.2.7	Se deberá disponer de rampas y plataforma de descanso que facilite la circulación de personas en sillas de ruedas en las aceras y en los corredores de uso públicos, cuando se presenten desniveles considerables, Según Norma COVENIN 2733-2004.</b> </td>
                <td><input type="radio" name="access_717" value="si" @if ($orderingAccesibilities->access_717 == "si") checked @endif></td>
                <td><input type="radio" name="access_717" value="no" @if ($orderingAccesibilities->access_717 == "no") checked @endif></td>
                <td><input type="radio" name="access_717" value="na" @if ($orderingAccesibilities->access_717 == "na") checked @endif></td>
            </tr>
            <tr>
                <td><b>11.2.8	Deberá en caso de modificaciones y/o remodelaciones se admitirá un ancho mínimo de 0,90 metros. Todo diseño de la rampa debe ser conforme a lo establecido en la Norma COVENIN 3656.</b> </td>
                <td><input type="radio" name="access_718" value="si" @if ($orderingAccesibilities->access_718 == "si") checked @endif></td>
                <td><input type="radio" name="access_718" value="no" @if ($orderingAccesibilities->access_718 == "no") checked @endif></td>
                <td><input type="radio" name="access_718" value="na" @if ($orderingAccesibilities->access_718 == "na") checked @endif></td>
            </tr>
        </tbody>
    </table>

    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>12 DE LA SEÑALIZACIÓN DE ACCESIBILIDAD</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>12.1.1Se deberá colocar señales a fin de orientar y facilitar la transitabilidad de las personas en las edificaciones conforme a lo dispuesto en la Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="access_721" value="si" @if ($orderingAccesibilities->access_721 == "si") checked @endif></td>
                <td><input type="radio" name="access_721" value="no" @if ($orderingAccesibilities->access_721 == "no") checked @endif></td>
                <td><input type="radio" name="access_721" value="na" @if ($orderingAccesibilities->access_721 == "na") checked @endif></td>
                
            </tr>
            <tr>
                <td>12.1.2 Se deberá colocar en sitios visibles el símbolo internacional de accesibilidad en los accesos de las edificaciones y en los distintos espacios, en los cuales se hallan dispuestos facilidades de accesibilidad y de transitabilidad de las personas conforme a la presente Norma. </td>
                <td><input type="radio" name="access_722" value="si" @if ($orderingAccesibilities->access_722 == "si") checked @endif></td>
                <td><input type="radio" name="access_722" value="no" @if ($orderingAccesibilities->access_722 == "no") checked @endif></td>
                <td><input type="radio" name="access_722" value="na" @if ($orderingAccesibilities->access_722 == "na") checked @endif></td>
                
            </tr>
        </tbody>
    </table>

    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>13 DE LOS ESTACIONAMIENTOS</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><b>13.1.1</b>Debe disponer o adecuar puestos para estacionar vehículos conducidos o que transporten personas con movilidad reducida cumpliendo con las debidas especificaciones tales como dimensiones, ubicación y señalización de puestos; conforme a lo dispuesto en las normas y reglamentaciones técnicas FONDONORMA NTF 2733, y la Referencia Normativa - COVENIN 187.</td>
                <td><input type="radio" name="access_731" value="si" @if ($orderingAccesibilities->access_731 == "si") checked @endif></td>
                <td><input type="radio" name="access_731" value="no" @if ($orderingAccesibilities->access_731 == "no") checked @endif></td>
                <td><input type="radio" name="access_731" value="na" @if ($orderingAccesibilities->access_731 == "na") checked @endif></td>
                
            </tr>
            <tr>
                <td><b>13.1.2</b>Deberá colocar un cartel frente a cada uno de los puestos a que se hace referencia, como se muestra en la figura 9 de esta Ley, cuyas medidas no deben ser menores a 30 x 45 cm y ubicado a una altura no mayor de 1,80 metros ni menor a 1 metro, esto entre el nivel del piso y la parte superior del cartel. Conforme a lo dispuesto a la Norma COVENIN 187.</td>
                <td><input type="radio" name="access_732" value="si" @if ($orderingAccesibilities->access_732 == "si") checked @endif></td>
                <td><input type="radio" name="access_732" value="no" @if ($orderingAccesibilities->access_732 == "no") checked @endif></td>
                <td><input type="radio" name="access_732" value="na" @if ($orderingAccesibilities->access_732 == "na") checked @endif></td>
                
            </tr>
        </tbody>
    </table>

    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>13.2 EN LAS EDIFICACIONES<br> 13.2.1 De los Accesos: </b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><b>13.2.2</b>Deberá disponer de rampa conjuntamente con escaleras en los desniveles entre la acera y la edificación a nivel de planta baja, en los accesos a las edificaciones, prescrito en la Norma COVENIN 3656.</td>
                <td><input type="radio" name="access_741" value="si" @if ($orderingAccesibilities->access_741 == "si") checked @endif></td>
                <td><input type="radio" name="access_741" value="no" @if ($orderingAccesibilities->access_741 == "no") checked @endif></td>
                <td><input type="radio" name="access_741" value="na" @if ($orderingAccesibilities->access_741 == "na") checked @endif></td>
                
            </tr>

            <tr>
                <td><b>13.2.3</b>Debe disponer de rampas conjuntamente con escaleras en los desniveles desde la planta baja hasta los medios de circulación vertical, según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="access_742" value="si" @if ($orderingAccesibilities->access_742 == "si") checked @endif></td>
                <td><input type="radio" name="access_742" value="no" @if ($orderingAccesibilities->access_742 == "no") checked @endif></td>
                <td><input type="radio" name="access_742" value="na" @if ($orderingAccesibilities->access_742 == "na") checked @endif></td>
                
            </tr>

            <tr>
                <td><b>13.2.4 De  los  Pasillos:</b> : Deberá existir en los pasillos iluminación natural o artificial, según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="access_743" value="si" @if ($orderingAccesibilities->access_743 == "si") checked @endif></td>
                <td><input type="radio" name="access_743" value="no" @if ($orderingAccesibilities->access_743 == "no") checked @endif></td>
                <td><input type="radio" name="access_743" value="na" @if ($orderingAccesibilities->access_743 == "na") checked @endif></td>
                
            </tr>
            <tr>
                <td><b>13.2.5</b>7.4.3.	Los pasillos deberán tener un ancho mínimo de 1,50 metros y en los extremos de los pasillos debe preverse el giro de una persona en silla de rueda, por lo cual en cada extremo del pasillo debe disponer de un diámetro libre mínimo de 1,50 metros. Según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="access_744" value="si" @if ($orderingAccesibilities->access_744 == "si") checked @endif></td>
                <td><input type="radio" name="access_744" value="no" @if ($orderingAccesibilities->access_744 == "no") checked @endif></td>
                <td><input type="radio" name="access_744" value="na" @if ($orderingAccesibilities->access_744 == "na") checked @endif></td>
                
            </tr>
            <tr>
                <td><b>13.2.6</b> 7.4.4.	Deberá garantizar una superficie de los pisos lisa y anti resbalante, y se debe colocar cambio de textura y/o color como código de Alerta en los ingresos a espacios, inicio y terminación de rampa, de escalera bordes, balcones, etc. Y deberá evitar el uso de alfombra sueltas y de pelo largo, de ser necesaria su colocación estas deben ser de pelo corto y adherida al piso, principalmente los bordes, véase también en la Norma COVENIN 3655.</td>
                <td><input type="radio" name="access_745" value="si" @if ($orderingAccesibilities->access_745 == "si") checked @endif></td>
                <td><input type="radio" name="access_745" value="no" @if ($orderingAccesibilities->access_745 == "no") checked @endif></td>
                <td><input type="radio" name="access_745" value="na" @if ($orderingAccesibilities->access_745 == "na") checked @endif></td>
                
            </tr>

            <tr>
                <td><b>13.3 De  las  Escaleras:</b> Toda escalera de uso público deberá tener un ancho mínimo de 1,20 metros, su huella entre 28 y 32 centímetro y su contra huella entre 14 y 18 centímetro, sin salientes. La contra huella debe ser llena (no vacía) con tope para el pie del usuario. Según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="access_746" value="si" @if ($orderingAccesibilities->access_746 == "si") checked @endif></td>
                <td><input type="radio" name="access_746" value="no" @if ($orderingAccesibilities->access_746 == "no") checked @endif></td>
                <td><input type="radio" name="access_746" value="na" @if ($orderingAccesibilities->access_746 == "na") checked @endif></td>
                
            </tr>
            <tr>
                <td><b>13.3.1 De  las  Escaleras:</b>Toda escalera deberá disponer de pasamanos en toda su longitud y ambos sentidos de circulación, a una altura entre 80 y 90 centímetros, medidos entre la superficie del piso y con una separación de la pared de 5 centímetros, Según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="access_747" value="si" @if ($orderingAccesibilities->access_747 == "si") checked @endif></td>
                <td><input type="radio" name="access_747" value="no" @if ($orderingAccesibilities->access_747 == "no") checked @endif></td>
                <td><input type="radio" name="access_747" value="na" @if ($orderingAccesibilities->access_747 == "na") checked @endif></td>
                
            </tr>
        </tbody>
    </table>

    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>13.4 De las Barandas en Rampas y Escaleras</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>13.4.1 Deberá presentar en las rampas y escaleras barras firmes, pasamanos con la altura de 80 y 90 cm., capacidad de carga ≥ 150 Kg y distanciamiento entre barras ≤ 15 cm. al menos en un sentido, Según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="access_748" value="si" @if ($orderingAccesibilities->access_748 == "si") checked @endif></td>
                <td><input type="radio" name="access_748" value="no" @if ($orderingAccesibilities->access_748 == "no") checked @endif></td>
                <td><input type="radio" name="access_748" value="na" @if ($orderingAccesibilities->access_748 == "na") checked @endif></td>
            </tr>

        </tbody>
    </table>

    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>13.4.2 De los Puntos de Control:</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>Deberá estar libre de obstáculos para el paso de personas en sillas de ruedas, debe proveer un paso en aquellos sitios donde se establezcan o existan puntos de control con un ancho mínimo de 90 centímetro, Según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="access_749" value="si" @if ($orderingAccesibilities->access_749  == "si") checked @endif></td>
                <td><input type="radio" name="access_749" value="no" @if ($orderingAccesibilities->access_749  == "no") checked @endif></td>
                <td><input type="radio" name="access_749" value="na" @if ($orderingAccesibilities->access_749  == "na") checked @endif></td>
                
            </tr>

        </tbody>
    </table>

    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>13.4.3 De los Ascensores:</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>Deberá cumplir con las dimensiones y especificaciones de los dispositivos tales como plataforma de cabina, puertas del ascensor, botón del panel control, botón de emergencia y de parada, botón de llamada en cada nivel, pasamanos en los cerramientos fijos y dispositivos y luminosos; conforme a lo dispuesto en las normas y reglamentaciones técnicas FONDONORMA NTF 2733 y referencia Normativa de esta - NTF/3656?  </td>
                <td><input type="radio" name="access_7410" value="si" @if ($orderingAccesibilities->access_7410 == "si") checked @endif></td>
                <td><input type="radio" name="access_7410" value="no" @if ($orderingAccesibilities->access_7410 == "no") checked @endif></td>
                <td><input type="radio" name="access_7410" value="na" @if ($orderingAccesibilities->access_7410 == "na") checked @endif></td>
                
            </tr>

        </tbody>
    </table>

    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>13.5 De los Servicios Sanitarios:</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>Cada sala de servicio sanitario debe cumplir y garantizar la accesibilidad a la persona en silla de rueda de manera que su ocupante entre en el recinto, cierre la puerta, ¿se dirija desde una posición frontal o lateral a las piezas sanitarias y pueda mantenerse en privado conforme a lo dispuesto en las Normas y reglamentaciones técnicas FONDONORMA NTF 2733? </td>
                <td><input type="radio" name="access_7411" value="si" @if ($orderingAccesibilities->access_7411 == "si") checked @endif></td>
                <td><input type="radio" name="access_7411" value="no" @if ($orderingAccesibilities->access_7411 == "no") checked @endif></td>
                <td><input type="radio" name="access_7411" value="na" @if ($orderingAccesibilities->access_7411 == "na") checked @endif></td>
                
            </tr>
            <tr>
                <td><b>13.5.1 Señalización:</b>  Deberá colocarse en las entradas de los servicios sanitarios de uso público y privado el símbolo internacional de accesibilidad, según Norma COVENIN 2733-2004  </td>
                <td><input type="radio" name="access_7412" value="si" @if ($orderingAccesibilities->access_7412 == "si") checked @endif></td>
                <td><input type="radio" name="access_7412" value="no" @if ($orderingAccesibilities->access_7412 == "no") checked @endif></td>
                <td><input type="radio" name="access_7412" value="na" @if ($orderingAccesibilities->access_7412 == "na") checked @endif></td>
                
            </tr>
            <tr>
                <td><b>13.5.2 Lavamanos:</b>   Deberá existir lavamanos libre de obstáculos en su parte inferior solo con sus tuberías correspondientes. La altura del borde inferior o de cualquier otro accesorio debe estar entre 70 y 75 centímetros, y al menos un grifo de los lavamanos debe ser de tipo palanca, según Norma COVENIN 2733-2004</td>
                <td><input type="radio" name="access_74121" value="si" @if ($orderingAccesibilities->access_74121 == "si") checked @endif></td>
                <td><input type="radio" name="access_74121" value="no" @if ($orderingAccesibilities->access_74121 == "no") checked @endif></td>
                <td><input type="radio" name="access_74121" value="na" @if ($orderingAccesibilities->access_74121 == "na") checked @endif></td>
                
            </tr>
            <tr>
                <td><b>13.5.3 Barras de Sostén:</b>  Deberá colocarse barra de sostén ubicadas en las paredes adyacentes, separadas de estos 5 centímetros, a una altura entre 80 y 90 centímetros sobre el nivel del piso. Su diámetro será entre 3 y 5 centímetros, y soportar sin doblarse ni desprenderse una fuerza de 150 Kg., según Norma COVENIN 2733-2004. </td>
                <td><input type="radio" name="access_74122" value="si" @if ($orderingAccesibilities->access_74122 == "si") checked @endif></td>
                <td><input type="radio" name="access_74122" value="no" @if ($orderingAccesibilities->access_74122 == "no") checked @endif></td>
                <td><input type="radio" name="access_74122" value="na" @if ($orderingAccesibilities->access_74122 == "na") checked @endif></td>
                
            </tr>
            <tr>
                <td><b>13.5.4 Accesorios  Sanitarios:</b>  Deberá ubicarse a una altura máxima de 1 metro sobre la altura del piso, esto a lo correspondiente a los accesorios sanitarios tales como dispensador de jabón, secador de manos, dispensador de toallas u otros, según Norma COVENIN 2733-2004</td>
                <td><input type="radio" name="access_74123" value="si" @if ($orderingAccesibilities->access_74123 == "si") checked @endif></td>
                <td><input type="radio" name="access_74123" value="no" @if ($orderingAccesibilities->access_74123 == "no") checked @endif></td>
                <td><input type="radio" name="access_74123" value="na" @if ($orderingAccesibilities->access_74123 == "na") checked @endif></td>
                
            </tr>
            <tr>
                <td><b>13.5.5 Escusados  en  baño  de  uso  público:</b>  Deberá cumplir con los siguientes puntos: El recinto utilizable por la persona en silla de ruedas, debe estar  ubicado lo más lejos posible de la entrada principal del sanitarios y cumplir con las siguientes especificaciones  como dimensiones mínimas del recinto privado de 1.75 m. de ancho por 1.55 m. de largo, ancho mínimo de la puerta 0.90 m. con  espacio lateral para la transferencia desde la silla de rueda al WC cuyas dimensiones mínimas deben ser de 1.20 m x 0.80 m. y  así como el espacio de giro de maniobra entre las puerta y las piezas de 1.5 m. de diámetro( solo en los casos de espacios a remodelar se debe procurar sea posible el giro de al menos de 1.2 m de diámetros) conforme a lo dispuesto en las Normas y reglamentaciones técnicas FONDONORMA NTF 2733? </td>
                <td><input type="radio" name="access_74124" value="si" @if ($orderingAccesibilities->access_74124 == "si") checked @endif></td>
                <td><input type="radio" name="access_74124" value="no" @if ($orderingAccesibilities->access_74124 == "no") checked @endif></td>
                <td><input type="radio" name="access_74124" value="na" @if ($orderingAccesibilities->access_74124 == "na") checked @endif></td>
                
            </tr>
            <tr>
                <td><b>13.5.6 Urinarios:</b> Deberá haber en cada sala de servicios de uso público para varones, uno urinarios que debe cumplir las siguientes especificaciones; la distancia entre el borde superior de los urinarios y el piso no debe exceder de 45 centímetros, en urinarios colgados a la pared se deben instalar barras de sostén a cada lado del artefacto sanitario. Un extremo de cada barra se debe fijar al piso y el otro, a la pared, ¿en lo dispuesto en las Normas y reglamentaciones técnicas (NTF-2733)</td>
                <td><input type="radio" name="access_74125" value="si" @if ($orderingAccesibilities->access_74125 == "si") checked @endif></td>
                <td><input type="radio" name="access_74125" value="no" @if ($orderingAccesibilities->access_74125 == "no") checked @endif></td>
                <td><input type="radio" name="access_74125" value="na" @if ($orderingAccesibilities->access_74125 == "na") checked @endif></td>
                
            </tr>
            <tr>
                <td><b>13.5.7 Duchas:</b> Deberá ser de grifos preferiblemente tipo palanca, se recomienda la instalación de regadera tipo teléfono, el espacio de la ducha debe ser suficiente de modo que una persona sentada en una silla de rueda pueda practicar su higiene con comodidad, debe instalarse barra de sostén en las paredes adyacentes con las mismas especificaciones dadas para la barra de sostén. En los sectores de duchas dispuestos para el uso de personas con discapacidad no deben existir brocales ni ningún otro obstáculo en el piso, el acceso a las duchas debe ser sin desniveles con pendiente suave hacia el drenaje y piso anti resbalante. Según Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="access_74126" value="si" @if ($orderingAccesibilities->access_74126 == "si") checked @endif></td>
                <td><input type="radio" name="access_74126" value="no" @if ($orderingAccesibilities->access_74126 == "no") checked @endif></td>
                <td><input type="radio" name="access_74126" value="na" @if ($orderingAccesibilities->access_74126 == "na") checked @endif></td>
                
            </tr>

        </tbody>
    </table>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th ><h3><b>14 VENTANAS, CONTROLES Y ACCESORIOS EN GENERAL</b></h3></th>
                <th >SI</th>
                <th >NO</th>
                <th >N/A</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td><b>14.1.1 </b><b>Debe existir ventanas con controles, cerraduras y accesorios a una altura comprendida entre 0.50 y 1.20 metros para que puedan ser manipulados por los usuarios.</b> </td>
                <td><input type="radio" name="access_74127" value="si" @if ($orderingAccesibilities->access_74127 == "si") checked @endif></td>
                <td><input type="radio" name="access_74127" value="no" @if ($orderingAccesibilities->access_74127 == "no") checked @endif></td>
                <td><input type="radio" name="access_74127" value="na" @if ($orderingAccesibilities->access_74127 == "na") checked @endif></td>
                
            </tr>

            <tr>
                <td><b>14.1.2  Deberá existir en el borde inferior de la ventana una altura que no debe superar los 90 centímetros por encima del nivel del piso, esto en aquellos ambientes de permanencia prolongada por las personas, según Norma COVENIN 2733-2004</b></td>
                <td><input type="radio" name="access_74131" value="si" @if ($orderingAccesibilities->access_74131 == "si") checked @endif></td>
                <td><input type="radio" name="access_74131" value="no" @if ($orderingAccesibilities->access_74131 == "no") checked @endif></td>
                <td><input type="radio" name="access_74131" value="na" @if ($orderingAccesibilities->access_74131 == "na") checked @endif></td>
                
            </tr>

            <tr>
                <td><b>14.2 TOMA DE ELECTRICIDAD, DE COMUNICACIONES E INTERRUPTORES DE CIRCUITOS DE ILUMINACIÓN </b></td>                
            </tr>

            <tr>
                <td><b>14.2.1 Deberá situarse a una altura entre 75 y 90 centímetros por encima del nivel del piso toda la toma de electricidad y de comunicaciones, Deberá situarse entre 90 y 110 centímetros por encima del nivel del piso los interruptores de los circuitos de iluminación, según Norma COVENIN 2733-2004.</b> </td>
                <td><input type="radio" name="access_74132" value="si" @if ($orderingAccesibilities->access_74132 == "si") checked @endif></td>
                <td><input type="radio" name="access_74132" value="no" @if ($orderingAccesibilities->access_74132 == "no") checked @endif></td>
                <td><input type="radio" name="access_74132" value="na" @if ($orderingAccesibilities->access_74132 == "na") checked @endif></td>
                
            </tr>
            <tr>
                <td><b>14.3	PLAZAS Y PARQUES.  </b></td>                
            </tr>
            <tr>
                <td>14.3.1 Deberán existir rampas para superar desniveles u obstáculos con proximidad no mayor a 2 metros en las zonas de cominerías de plazas y parques, como se prescriben en la Norma COVENINI 3656.</td>
                <td><input type="radio" name="access_74133" value="si" @if ($orderingAccesibilities->access_74133 == "si") checked @endif></td>
                <td><input type="radio" name="access_74133" value="no" @if ($orderingAccesibilities->access_74133 == "no") checked @endif></td>
                <td><input type="radio" name="access_74133" value="na" @if ($orderingAccesibilities->access_74133 == "na") checked @endif></td>
                
            </tr>
            <tr>
                <td>14.3.2  Deberá existir en las rampas no continuas, juntas que no mayores de 1 centímetro.
                        Deberán colocar barandas en aquellas rampas o escaleras en la cual existe potencial peligro de caída.
                </td>
                <td><input type="radio" name="access_74134" value="si" @if ($orderingAccesibilities->access_74134 == "si") checked @endif></td>
                <td><input type="radio" name="access_74134" value="no" @if ($orderingAccesibilities->access_74134 == "no") checked @endif></td>
                <td><input type="radio" name="access_74134" value="na" @if ($orderingAccesibilities->access_74134 == "na") checked @endif></td>
                
            </tr>
            <tr>
                <td>14.3.3  Deberá tener en los bancos brazos firmes en los extremos, con agarraderas de ancho o diámetro no menor de 3.5 centímetro, según la Norma COVENIN 2733-2004. </td>
                <td><input type="radio" name="access_74141" value="si" @if ($orderingAccesibilities->access_74141 == "si") checked @endif></td>
                <td><input type="radio" name="access_74141" value="no" @if ($orderingAccesibilities->access_74141 == "no") checked @endif></td>
                <td><input type="radio" name="access_74141" value="na" @if ($orderingAccesibilities->access_74141 == "na") checked @endif></td>
                
            </tr>
            <tr>
                <td><b>14.4	CENTROS CULTURALES, DE ENTRETENIMIENTO Y SALA DE ESPECTACULOS PÚBLICOS </b></td>                
            </tr>
            <tr>
                <td><b>14.4.1</b>Deberán reservar y demarcar lugares para la ubicación de personas en sillas de ruedas en los lugares de esparcimientos y recreación cerrados, tales como teatros, cines, auditórium, o en las graderías de instalaciones deportivas de acuerdo a lo especificado en la Norma COVENIN 2733-2004.</td>
                <td><input type="radio" name="access_74142" value="si" @if ($orderingAccesibilities->access_74142 == "si") checked @endif></td>
                <td><input type="radio" name="access_74142" value="no" @if ($orderingAccesibilities->access_74142 == "no") checked @endif></td>
                <td><input type="radio" name="access_74142" value="na" @if ($orderingAccesibilities->access_74142 == "na") checked @endif></td>
            </tr>
            <tr>
                <td><b>14.4.2</b>7.4.16.3.	Deberá ubicar en zonas horizontales a las personas en sillas de ruedas, sin obstruir el tránsito en los pasillos y puertas, y cercas de las entradas o salidas principales, que permita una buena visión hacia el área donde se presenta el evento tal como se muestra en la Norma COVENIN 2733-2004. </td>
                <td><input type="radio" name="access_74143" value="si" @if ($orderingAccesibilities->access_74143 == "si") checked @endif></td>
                <td><input type="radio" name="access_74143" value="no" @if ($orderingAccesibilities->access_74143 == "no") checked @endif></td>
                <td><input type="radio" name="access_74143" value="na" @if ($orderingAccesibilities->access_74143 == "na") checked @endif></td>
            </tr>
            <tr>
                <td><b>15 PICTOGRAMAS</b>Deberá Emplearse pictogramas conforme a la norma lo siguiente:</td>                
            </tr>
            <tr>
                <td>
                    <ul>
                        <li>Persona con discapacidad motora (símbolo internacional de accesibilidad).</li>
                        <li>Persona con discapacidad auditiva.</li>
                        <li>Persona con discapacidad intelectual.</li>
                        <li>Persona con discapacidad visual</li>
                    </ul>
                </td>
                <td><input type="radio" name="pictograma" value="si" @if ($orderingAccesibilities->pictograma == "si") checked @endif></td>
                <td><input type="radio" name="pictograma" value="no" @if ($orderingAccesibilities->pictograma == "no") checked @endif></td>
                <td><input type="radio" name="pictograma" value="na" @if ($orderingAccesibilities->pictograma == "na") checked @endif></td>
            </tr>
        </tbody>
    </table>

</form>