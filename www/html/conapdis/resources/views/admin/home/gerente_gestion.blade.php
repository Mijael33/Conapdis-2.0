@extends('layout.default')
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css"/>
<link href="{{ asset('css/dashboard/dashboard.css') }}" rel="stylesheet" type="text/css" />
@section('content')
<div class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    @include('admin.partialsDashboard.tarjetas_gestion')
                    <br><br>
                        @include('admin.partialsDashboard.grafica')
                    <br><br>
                    <div class="row">
                        @include('admin.partialsDashboard.resumengestion')
                    </div>
                    <br><br>
                    <div class="row">
                        @include('admin.partialsDashboard.interpretes_registrados')
                    </div>
                    <!-- <div class="row mb-3">
                        @include('admin.partialsDashboard.pcd_certif_and_no_certf')
                    </div>
                        @include('admin.partialsDashboard.tab_certificados') -->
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
        tablaCertificadas = $('#tabla-certificadas').DataTable({
            ajax: {
                url: '/admin/getPcdCertificadas',
                data: { start_date: startDate, end_date: endDate }
            },
            columns: [
                { data: 'fecha_certificacion', name: 'fecha_certificacion', title: 'Fecha Certificación' },
                { data: 'nombres', name: 'nombres', title: 'Nombres' },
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
                { data: 'cedula', name: 'cedula', title: 'Cédula' },

                
            ],
            responsive: true,
            destroy: true // Permite recargar la tabla
        });
    }

        cargarTablas();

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

  // Inicializar la gráfica (sin return de nivel superior)
        (function(){
            var graficaElement = document.getElementById('grafica');
            if (!graficaElement) {
                console.warn('No se encontró el elemento grafica para inicializar el gráfico');
            } else {
                var myChart = echarts.init(graficaElement);

                // Función para cargar y configurar la gráfica
                function loadChart() {
                    $.get('/admin/get_training_request_by_workshop', function(data) {
                        var option = {
                            renderer: 'canvas',
                            useDirtyRect: false,
                            autoResize: true,
                            title: {
                                text: 'Gráfico Formaciones por Taller',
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
                                data: data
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

                // Cargar por primera vez
                loadChart();

                // Redimensionar la gráfica cuando cambie el tamaño de la ventana
                window.addEventListener('resize', function() {
                    myChart.resize();
                });
            }
        })();

        function datagestion() {
            $.get('/admin/get_data_gestion', function(data) {
                
                console.log(data)
                // Llamar a las funciones de contador (si las tienes)
                _contador('atenciones', data.atenciones);
                _contador('formaciones', data.formaciones);
                _contador('interpretes', data.interpretes);
                _contador('ong', data.ong);
            });
        }

        // Cargar la gráfica por primera vez
        loadChart();
        datagestion();

        // Redimensionar la gráfica cuando cambie el tamaño de la ventana
        window.addEventListener('resize', function() {
            myChart.resize(); // Redimensionar la gráfica
        });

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




    function cargarDatosTabla(fechaInicio = null, fechaFin = null) {
        let url = '/admin/get_resumen_gestion'; 

        if (fechaInicio && fechaFin) {
            url += `?from=${fechaInicio}&to=${fechaFin}`;
        }

        fetch(url)
                .then(response => response.json())
                .then(data => {
                    // Verificar que cada elemento existe antes de actualizarlo
                    var braileEl = document.getElementById('braile');
                    if (braileEl) braileEl.textContent = data.alphabetic_systems || 0;
                    
                    var guiaInterpreteEl = document.getElementById('guia_interprete_');
                    if (guiaInterpreteEl) guiaInterpreteEl.textContent = data.trades_performed || 0;
                    
                    var totalMasculinosEl = document.getElementById('total_masculinos_consolidados');
                    if (totalMasculinosEl) totalMasculinosEl.textContent = data.masculinos || 0;
                    
                    var totalFemeninosEl = document.getElementById('total_femeninos_consolidados');
                    if (totalFemeninosEl) totalFemeninosEl.textContent = data.femeninos || 0;
                    
                    var conDiscapacidadEl = document.getElementById('con_discapacidad');
                    if (conDiscapacidadEl) conDiscapacidadEl.textContent = data.con_discapacidad || 0;
                    
                    var sinDiscapacidadEl = document.getElementById('sin_discapacidad');
                    if (sinDiscapacidadEl) sinDiscapacidadEl.textContent = data.sin_discapacidad || 0;
                })
                .catch(error => {
                    console.error('Error al cargar estadísticas:', error);
                });
    }

    const columns = [
        { data: 'id', name: 'id', title: 'id' },
        { data: 'first_name', name: 'first_name', title: 'Nombre' },
        { data: 'last_name', name: 'last_name', title: 'Apellido' },
        { data: 'identity_card', name: 'identity_card', title: 'Cédula' },
        { data: 'email', name: 'email', title: 'Correo' },
        { data: 'type_interpreter.name', name: 'type_interpreter.name', title: 'Tipo de Interprete' },
        { data: 'estado.nombre', name: 'estado.nombre', title: 'Estado' },
        { data: 'municipio.nombre', name: 'municipio.nombre', title: 'Municipio' },
        { data: 'parroquia.nombre', name: 'parroquia.nombre', title: 'Parroquia' },
        {
            title: 'Status',
            searchable: false,
            data: 'approved',
            className: 'text-center',
            render: function (data, type, row) {
                if(data == 0){
                    return '<span class="badge badge-warning">Por Aprobar</span>';
                }
                if(data == 1){
                    return '<span class="badge badge-success">Aprobado</span>';
                }
                if(data == 2){
                    return '<span class="badge badge-danger">Rechazado</span>';
                }
            }
        }
        
    ];

    $(document).ready(function() {
        getInterpretesRegister();
    });
    

    function getInterpretesRegister(fechaInicio = null, fechaFin = null) {
        let url = '/admin/get_interpretes_register'; 
        let element = '#table-interpretes'
        
        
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
            getInterpretesRegister(from, to);
        }

    });

    

    
    /* window.addEventListener('load', function() {
        obtenerEstadisticas(null);
    }); */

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
    

@include('partials.mix_script', ['src' => 'js/dashboard/gerente_gestion.js'])