var senacoareports = function () {
    var formCRUD = $('#form-search');

    const columns = [
        { data: 'id', name: 'id', title: 'id' },
        { data: 'identity_card', name: 'identity_card', title: 'Cédula' },
        { data: 'first_name', name: 'first_name', title: 'Nombre' },
        { data: 'last_name', name: 'last_name', title: 'Apellido' },
        {
            data: 'sex', name: 'sex', title: 'Sexo',
            render: function (data, type, row, meta) {
                if (row.sex == 1) {
                    return 'Masculino'
                } else {
                    return 'Femenino'
                }
            }
        },
        {
            data: 'date_of_birth',
            name: 'date_of_birth',
            title: 'Fecha Nac.',
            render: function (date_of_birth) {
                return moment(date_of_birth).format('DD-MM-YYYY')
            }
        },
        {
            data: 'estado',
            name: 'estado',
            title: 'Estado',
            render: function (data, type, row, meta) {
                return row.estado ? row.estado.nombre : ' ';
            }
        },
        { data: 'geographic_location', name: 'geographic_location', title: 'Ubicación' },
        {
            data: 'discapacidad',
            name: 'discapacidad',
            title: 'Discapacidad',
            render: function (data, type, row, meta) {
                console.log(row, row.discapacidad, typeof row.discapacidad)
                if (row.discapacidad && typeof row.discapacidad === 'object' && row.discapacidad.nombre) {
                    return row.discapacidad.nombre;
                } else {
                    return 'Sin discapacidad';
                }
            }
        },
        
        /* { data: 'educationals.level_instruction.name', name: 'educationals.level_instruction.name', title: 'Nivel Educativo' }, */ //queda pendiente
        {
            data: 'date_register',
            name: 'date_register',
            title: 'Fecha Registro',
            render: function (date_register) {
                return moment.utc(date_register).format('DD-MM-YYYY');
            }
        },

        /* {
            data: 'id', name: 'id', title: 'Id',
            render: function (data, type, row, meta) {
                return certificate(data);
            }
        }, */
    ];


    /* event to search */
    $('.search').on('change', function (e) {
        e.preventDefault()
        let estado_id = $('#estado_id').val();
        let tipo_discapacidad_id = $('#tipo_discapacidad_id').val();
        let grado_discapacidad_id = $('#grado_discapacidad_id').val();
        let geographic_location = $('#geographic_location').val();
        let type_interprete_id = $('#type_interprete_id').val();
        let from = $('#from').val();
        let to = $('#to').val();

        const datasearch = {
            estado_id,
            tipo_discapacidad_id,
            grado_discapacidad_id,
            geographic_location,
            type_interprete_id,
            from,
            to
        };

        const cadenaJSON = JSON.stringify(datasearch)

        let url = `filter_search/${encodeURIComponent(cadenaJSON)}`;

        customDatatables({
            element: '#table_interprete',
            columns: columns,
            url: url,
            excel: true
        });

        const element = document.querySelector('#btn_action');

        element.style.display = '';
        element.style.display = 'flex';

    });

    $('#excel_download, #pdf_download').on('click', function (e) {
    e.preventDefault();
    console.log("aca estoy probando", e);

    let validate = $(this).attr('data-validate');

    let estado_id = $('#estado_id').val();
    let tipo_discapacidad_id = $('#tipo_discapacidad_id').val();
    let grado_discapacidad_id = $('#grado_discapacidad_id').val();
    let geographic_location = $('#geographic_location').val();
    let type_interprete_id = $('#type_interprete_id').val();
    let from = $('#from').val();
    let to = $('#to').val();

    console.log(estado_id);

    var base_url = $urlBase + "/admin/senacoa/export";
    var url = base_url + "?estado_id=" + estado_id + "&tipo_discapacidad_id=" + tipo_discapacidad_id + "&grado_discapacidad_id=" + grado_discapacidad_id + "&geographic_location=" + geographic_location + "&type_interprete_id=" + type_interprete_id + "&from=" + from + "&to=" + to + "&validate=" + validate + "&_=" + new Date().getTime();

    console.log("URL generada:", url);

    // Redirige directamente a la URL
    window.location.href = url;
});

    /* event to search */
    $('#btn_clear_filter').on('click', function (e) {
        $('#estado_id').val('');
        $('#tipo_discapacidad_id').val('');
        $('#grado_discapacidad_id').val('');
        $('#geographic_location').val('');
        $('#type_interprete_id').val('');
        $('#from').val('');
        $('#to').val('');
    })


    const customDatatables = ({ element, columns, url, excel = false }) => {
        const dom = excel === true ? 'Bfrtip' : 'frtip'

        $(element).DataTable({
            destroy: true,
            lengthMenu: [[10, 25, 50,], [10, 25, 50]],
            pageLength: 5,

            processing: false,
            serverSide: true,
            stateSave: false,
            responsive: true,
            "ajax": {
                url: url,
                dataSrc: "data",
                beforeSend: function () {
                    $.LoadingOverlay("show");
                }, complete: function () {
                    $.LoadingOverlay("hide");
                },
            },
            language: {
                sProcessing: "Procesando...",
                sLengthMenu: "Mostrar _MENU_ registros",
                sZeroRecords: "No se encontraron resultados",
                sEmptyTable: "Ningún dato disponible en esta tabla",
                sInfo: "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                sInfoEmpty: "Mostrando registros del 0 al 0 de un total de 0 registros",
                sInfoFiltered: "(filtrado de un total de _MAX_ registros)",
                sInfoPostFix: "",
                sSearch: "Buscar:",
                sUrl: "",
                sInfoThousands: ",",
                sLoadingRecords: "Cargando...",
                oPaginate: {
                    sFirst: "Primero",
                    sLast: "Último",
                    sNext: "Siguiente",
                    sPrevious: "Anterior"
                },
                oAria: {
                    sSortAscending: ": Activar para ordenar la columna de manera ascendente",
                    sSortDescending: ": Activar para ordenar la columna de manera descendente"
                }
            },
            columns: columns,
            "bStateSave": true,
            scrollY: "350vh",
            deferRender: true,
            scrollCollapse: true,
            order: [[0, 'desc']],
            drawCallback: function (settings) {
                const api = this.api();
                const info = api.page.info();
                const hasData = info.recordsTotal > 0;
                
                var status = (!hasData) ? 'none' : ''; 
                
                $('#excel_download').css('display', status);
                $('#pdf_download').css('display', status);
            }
        });
    }

    return {

        init: function () {

        }
    };

}();

jQuery(document).ready(function () {
    senacoareports.init();
});