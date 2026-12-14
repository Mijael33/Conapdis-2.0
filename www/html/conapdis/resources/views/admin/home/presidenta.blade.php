@extends('layout.default')
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css"/>
<link href="{{ asset('css/dashboard/dashboard.css') }}" rel="stylesheet" type="text/css" />
@section('content')
<div class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    @include('admin.partialsDashboard.tarjetas')
                    <br><br>
                        @include('admin.partialsDashboard.grafica')
                    <br><br>
                    <div class="row">
                        @include('admin.partialsDashboard.mapa')
                    </div>
                    <div class="row">
                        @include('admin.partialsDashboard.resumenpcd')
                    </div>
                    <br><br>
                    <div class="row">
                        @include('admin.partialsDashboard.empresas_registradas')
                    </div>
                    <div class="row mb-3">
                        @include('admin.partialsDashboard.pcd_certif_and_no_certf')
                    </div>
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="certificadas-tab" data-toggle="tab" href="#certificadas" role="tab" aria-controls="certificadas" aria-selected="true">PCD Certificadas</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="no-certificadas-tab" data-toggle="tab" href="#no-certificadas" role="tab" aria-controls="no-certificadas" aria-selected="false">PCD Registradas (No Certificadas)</a>
                            </li>
                        </ul>

                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="certificadas" role="tabpanel" aria-labelledby="certificadas-tab">
                                <div class="mb-3">
                                    <button id="descargar-certificadas" class="btn btn-success mt-5 mb-5">PCD Certificados</button>
                                </div>
                                <table id="tablacertificadas" class="table table-bordered">
                                </table>
                            </div>
                            <div class="tab-pane fade" id="no-certificadas" role="tabpanel" aria-labelledby="no-certificadas-tab">
                                <div class="mb-3">
                                    <button id="descargar-no-certificadas" class="btn btn-success mt-5 mb-5">PCD No Certificados</button>
                                </div>
                                <table id="tabla-no-certificadas" class="table table-bordered">
                                </table>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@parent
<script src="https://cdn.jsdelivr.net/npm/echarts@5/dist/echarts.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/1.9.3/countUp.min.js"></script>
<script src="https://code.highcharts.com/maps/highmaps.js"></script>
<script src="https://code.highcharts.com/maps/modules/exporting.js"></script>
<script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

<script>
    $('#kt_datetimepicker_1').datetimepicker();

    // Verificar que el elemento existe antes de agregar el event listener
    var sheetjsexportElement = document.getElementById("sheetjsexport");
    if (sheetjsexportElement) {
        sheetjsexportElement.addEventListener('click', function() {
            var tableResumenElement = document.getElementById("table-resumen");
            if (tableResumenElement) {
                var wb = XLSX.utils.table_to_book(tableResumenElement);
                XLSX.writeFile(wb, "Resumen.xlsx");
            } else {
                console.warn('No se encontró el elemento table-resumen para exportar');
            }
        });
    }

    $(document).ready(function() {
    let tablaCertificadas;
    let tablaNoCertificadas;

    function cargarTablas(startDate = null, endDate = null) {
        tablaCertificadas = $('#tablacertificadas').DataTable({
            ajax: {
                url: '/admin/getPcdCertificadas',
                data: { start_date: startDate, end_date: endDate }
            },
            columns: [
                { data: 'fech_certf', name: 'fech_certf', title: 'Fecha Certificación' },
                { data: 'nombres', name: 'nombres', title: 'Nombres' },
                { data: 'apellidos', name: 'apellidos', title: 'Apellidos' },
                { data: 'cedula', name: 'cedula', title: 'Cédula' },
                
            ],
            responsive: true,
            destroy: true // Permite recargar la tabla
        });

        tablaNoCertificadas = $('#tabla-no-certificadas').DataTable({
            ajax: {
                url: '/admin/getPcdNoCertificadas',
                data: { start_date: startDate, end_date: endDate }
            },
            columns: [
                { data: 'fecha_registro', name: 'fecha_registro', title: 'Fecha Registro' },
                { data: 'nombres', name: 'nombres', title: 'Nombres' },
                { data: 'apellidos', name: 'apellidos', title: 'Apellidos' },
                { data: 'cedula', name: 'cedula', title: 'Cédula' },

                
            ],
            responsive: true,
            destroy: true // Permite recargar la tabla
        });
    }

    function obtenerPrimerYUltimoDiaDelMesActual() {
        const ahora = new Date();
        const primerDia = new Date(ahora.getFullYear(), ahora.getMonth(), 1);
        const ultimoDia = new Date(ahora.getFullYear(), ahora.getMonth() + 1, 0);
        
        return {
            primerDia: formatearFecha(primerDia),
            ultimoDia: formatearFecha(ultimoDia),
        };
        
    }

    function formatearFecha(fecha) {
        const anio = fecha.getFullYear();
        const mes = String(fecha.getMonth() + 1).padStart(2, '0'); // Añade 1 al mes porque empieza en 0
        const dia = String(fecha.getDate()).padStart(2, '0');
        return `${anio}-${mes}-${dia}`;
    }
        
        var fecha_actual = obtenerPrimerYUltimoDiaDelMesActual();
        
        cargarTablas(fecha_actual.primerDia, fecha_actual.ultimoDia);
        

        $('#filtrar_tabs').on('click', function() {

            const startDate = $('#start_date').val();
            const endDate = $('#end_date').val();
            
            if(startDate && endDate){
                cargarTablas(startDate, endDate);
            }
            
        });
    });
    
    // Verificar que el elemento existe antes de inicializar CountUp
    var contadorElement = document.getElementById('contador');
    if (contadorElement) {
        const contador = new CountUp('contador', 0, 12345, 0, 2.5, {
            useEasing: true,
            useGrouping: true
        });
        contador.start();
    }

  // Inicializar la gráfica (envolver en IIFE para permitir return seguro)
        (function(){
        var graficaElement = document.getElementById('grafica');
        if (!graficaElement) {
            console.warn('No se encontró el elemento grafica para inicializar el gráfico');
            return;
        }
        var myChart = echarts.init(graficaElement);

        // Función para cargar y configurar la gráfica
        function loadChart() {
            $.get('/admin/getPersonRegister', function(data) {
                var option = {
                    renderer: 'canvas',
                    useDirtyRect: false,
                    autoResize: true,
                    title: {
                        text: 'Gráfico PCD Caracterizados',
                        left: 'center'
                    },
                    legend: {
                        top: 'bottom'
                    },
                    toolbox: {
                        show: true,
                        feature: {
                            mark: { show: true },
                            dataView: { show: true, readOnly: false },
                            restore: { show: true },
                            saveAsImage: { show: true }
                        }
                    },
                    series: [{
                        type: 'pie',
                        data: [
                            { name: 'Total', value: data.totalregistradas },
                            { name: 'Masculinos', value: data.masculinos },
                            { name: 'Femeninos', value: data.femeninos },
                            { name: 'Embarazadas', value: data.embarazadas },
                            { name: 'Encamados', value: data.encamados },
                            { name: 'Calificadas', value: data.calificadas },
                            { name: 'No Calificadas', value: data.nocalificadas },
                            { name: 'Certificadas', value: data.certificadas }
                        ]
                    }]
                };
                myChart.setOption(option);

                // Llamar a las funciones de contador (si las tienes)
                _contador('total', data.totalregistradas);
                _contador('masculino', data.masculinos);
                _contador('femenino', data.femeninos);
                _contador('certificado', data.certificadas);
            });
        }

        // Cargar la gráfica por primera vez
        loadChart();

        // Redimensionar la gráfica cuando cambie el tamaño de la ventana
        window.addEventListener('resize', function() {
            myChart.resize(); // Redimensionar la gráfica
        });
        })();

    function _contador(id, value) {
        var element = document.getElementById(id);
        if (element) {
            $('#' + id).text(value);
            const contador = new CountUp(id, 0, value, 0, 2.5, {
                useEasing: true,
                useGrouping: true
            });
            contador.start();
        }
    }

    (async () => {

        const topology = await fetch(
            '/ve-all.topo.json'
        ).then(response => response.json());


        const data = [
            ['ve-3609', 10],
            ['ve-dp', 25],
            ['ve-ne', 17],
            ['ve-su', 19],
            ['ve-da', 10],
            ['ve-bo', 7],
            ['ve-ap', 4],
            ['ve-ba', 6],
            ['ve-me', 14],
            ['ve-ta', 20],
            ['ve-tr', 21],
            ['ve-zu', 24],
            ['ve-co', 9],
            ['ve-po', 18],
            ['ve-ca', 8],
            ['ve-la', 13],
            ['ve-ya', 23],
            ['ve-fa', 11],
            ['ve-am', 2],
            ['ve-an', 3],
            ['ve-ar', 5],
            ['ve-213', 22],
            ['ve-df', 1],
            ['ve-gu', 12],
            ['ve-mi', 15],
            ['ve-mo', 16]
        ];

        // Create the chart
        Highcharts.mapChart('container', {
            chart: {
                map: topology
            },

            title: {
                text: ''
            },

            subtitle: {
                text: 'Venezuela'
            },

            mapNavigation: {
                enabled: true,
            },
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 500
                    },
                    chartOptions: {
                        title: {
                            style: {
                                fontSize: '10px'
                            }
                        },
                        legend: {
                            enabled: false
                        }
                    }
                }]
            },
            colorAxis: {
                min: 10, // El valor mínimo de tus datos
                max: 36, // El valor máximo de tus datos
                type: 'linear', // Puedes usar 'logarithmic' si tus datos lo requieren
                minColor: '#E0F2F7', // Color para el valor mínimo
                maxColor: '#0B5394' // Color para el valor máximo
            },

            series: [{
                data: data,
                name: 'Estado',
                states: {
                    hover: {
                        color: '#9f1010'
                    }
                },
                dataLabels: {
                    enabled: true,
                    format: '{point.name}'
                },
                point: {
                    events: {
                        click: function() {
                            const estadoCodigo = this.value;
                            obtenerEstadisticas(estadoCodigo);
                            fetch(`/admin/getPersonasDiscapacitadas/${estadoCodigo}`) // Realiza la petición AJAX
                                .then(response => response.json())
                                .then(data => {

                                    const tablaBody = document.querySelector('#estadisticas tbody');
                                    tablaBody.innerHTML = ''; // Limpia la tabla antes de insertar nuevos datos

                                    if (data.length === 0) {
                                        const fila = document.createElement('tr');
                                        fila.innerHTML = '<td colspan="2" class="text-center">No hay datos disponibles.</td>';
                                        tablaBody.appendChild(fila);
                                    } else {
                                        data.forEach(item => {
                                            const fila = document.createElement('tr');
                                            fila.innerHTML = `
                                            <td>${item.nombre}</td>
                                            <td>${item.total}</td>
                                        `;
                                            tablaBody.appendChild(fila);
                                        });
                                    }

                                })
                                .catch(error => {
                                    console.error('Error al obtener estadísticas:', error);
                                });
                        }
                    }
                }
            }]
        });

    })();


    function obtenerEstadisticas(estado_id) {
        if (estado_id) {
            var ruta = fetch(`/admin/getCertificadosPorEstado/${estado_id}`);
        } else {
            var ruta = fetch('/admin/getCertificadosPorEstado');
        }

        ruta.then(response => response.json())
            .then(data => {
                const tablaBody = document.querySelector('#estadisticas tbody');
                tablaBody.innerHTML = '';

                if (data.length === 0) {
                    const fila = document.createElement('tr');
                    fila.innerHTML = '<td colspan="2" class="text-center">No hay datos disponibles.</td>';
                    tablaBody.appendChild(fila);
                } else {
                    data.forEach(item => {
                        const fila = document.createElement('tr');
                        fila.innerHTML = `
                        <td>${item.nombre}</td>
                        <td>${item.total}</td>
                    `;
                        tablaBody.appendChild(fila);
                    });
                }
            })
            .catch(error => {
                console.error('Error al obtener estadísticas:', error);
            });
    }

    function cargarDatosTabla(fechaInicio = null, fechaFin = null) {
        let url = '/admin/getrEstadisticasGenerales'; 

        if (fechaInicio && fechaFin) {
            url += `?from=${fechaInicio}&to=${fechaFin}`;
        }

        fetch(url)
                .then(response => response.json())
                .then(data => {
                    // Verificar que cada elemento existe antes de actualizarlo
                    var totalCertificadasEl = document.getElementById('total_certificadas');
                    if (totalCertificadasEl) totalCertificadasEl.textContent = data.total_certificadas || 0;
                    
                    var totalMasculinosEl = document.getElementById('total_masculinos');
                    if (totalMasculinosEl) totalMasculinosEl.textContent = data.total_masculinos || 0;
                    
                    var totalFemeninosEl = document.getElementById('total_femeninos');
                    if (totalFemeninosEl) totalFemeninosEl.textContent = data.total_femeninos || 0;
                    
                    var total018El = document.getElementById('total_0_18');
                    if (total018El) total018El.textContent = data.total_0_18 || 0;
                    
                    var total1950El = document.getElementById('total_19_50');
                    if (total1950El) total1950El.textContent = data.total_19_50 || 0;
                    
                    var totalMas50El = document.getElementById('total_mas_50');
                    if (totalMas50El) totalMas50El.textContent = data.total_mas_50 || 0;
                })
                .catch(error => {
                    console.error('Error al cargar estadísticas:', error);
                });
    }

    const columns = [
        { data: 'id', name: 'id', title: 'id' },
        { data: 'nombre', name: 'nombre', title: 'Nombre' },
        { data: 'rif', name: 'rif', title: 'Rif' },
        { data: 'estado', name: 'estado', title: 'Estado' },
        {
            title: 'Status',
            searchable: false,
            data: 'status',
            className: 'text-center',
            render: function (data, type, row) {
                if(data == 'Empresa Inactiva'){
                    return '<span class="badge badge-warning">Empresa Inactiva</span>';
                }
                if(data == 'Empresa Activa'){
                    return '<span class="badge badge-success">Empresa Activa</span>';
                }
                if(data == 'Eliminada'){
                    return '<span class="badge badge-danger">Empresa Eliminada</span>';
                }
            }
        },
        { data: 'tipo_empresa', name: 'tipo_empresa', title: 'Tipo Empresa' },
        { data: 'objeto_empresa', name: 'objeto_empresa', title: 'Objeto Empresa' },
        { data: 'actividad_economica', name: 'actividad_economica', title: 'Actividad Económica' },
        { data: 'telefono1', name: 'telefono1', title: 'Teléfono1' },
        { data: 'telefono2', name: 'telefono2', title: 'Teléfono2' },
        { data: 'telefono3', name: 'telefono3', title: 'Teléfono3' },
        { data: 'correo_electronico', name: 'correo_electronico', title: 'Correo Electrónico' },
        { data: 'fecha_reg', name: 'fecha_reg', title: 'Fecha Registro' },
        
    ];

    $(document).ready(function() {
        getEmpresasRegister();
    });
    

    function getEmpresasRegister(fechaInicio = null, fechaFin = null) {
        let url = '/admin/getEmpresasRegister'; 
        let element = '#table-empresas'
        
        
        if (fechaInicio && fechaFin) {
            url += `?from=${fechaInicio}&to=${fechaFin}`;
        }

        $(element).DataTable({
            destroy: true,
            ajax: url,
            columns: columns,
            responsive: true,
            dom: 'Bfrtip', // Agrega 'B' para habilitar los botones
            buttons: [
                'excelHtml5',
                'pdfHtml5'
            ]
        });
    }

    $("#filtrar").on('click', function(){
        var from = $("#from").val(); 
        var to = $("#to").val();
        console.log(from, to)

        if (from && to) {
            cargarDatosTabla(from, to);
        }

    });

    $("#filtrar_empresa").on('click', function(){
        var from = $("#from_empresa").val(); 
        var to = $("#to_empresa").val();
        

        if (from && to) {
            getEmpresasRegister(from, to);
        }

    });

    

    
    window.addEventListener('load', function() {
        obtenerEstadisticas(null);
    });

    window.addEventListener('load', function() {
        cargarDatosTabla();
    });

    

    $('#descargar-certificadas').on('click', function() {
        descargarExcel('/admin/getPcdCertificadas', 'certificadas');
    });

    $('#descargar-no-certificadas').on('click', function() {
        descargarExcel('/admin/getPcdNoCertificadas', 'no_certificadas');
    });

    function descargarExcel(url, filename) {
        const startDate = $('#start_date').val();
        const endDate = $('#end_date').val();

        $.ajax({
            url: url,
            data: { start_date: startDate, end_date: endDate },
            success: function(response) {
                const datos = response.data;
                const libro = XLSX.utils.book_new();
                const hoja = XLSX.utils.json_to_sheet(datos);
                XLSX.utils.book_append_sheet(libro, hoja, 'Datos');
                XLSX.writeFile(libro, `${filename}.xlsx`);
            }
        });
    }
    

</script>
@endsection
