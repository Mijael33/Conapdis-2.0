var trainigrequestreports = function () {
    var formCRUD = $('#form-search');

    const certificate = (id) => {
        return `
        <div class="btn-group" role="group"> 
            <a  class="btn btn-warning btn-sm" href="certificates/${id}">
                Certificados
            </a>
        </div>
        `
    }



    const columns = [
        { data: 'id', name: 'id', title: 'id' },
        { data: 'first_name', name: 'first_name', title: 'Nombre' },
        { data: 'last_name', name: 'last_name', title: 'Apellido' },
        { data: 'workshop.description', name: 'workshop.description', title: 'Taller' },
        { data: 'identity_card', name: 'identity_card', title: 'Cédula' },
        { data: 'age', name: 'age', title: 'Edad' },
        /* {
            data: 'id', name: 'id', title: 'Id',
            render: function (data, type, row, meta) {
                return certificate(data);
            }
        }, */
    ];

    $(document).on('click', '#approved', function (e) {
        let dataid = $('#approved').attr('data-id');
        $('#gform_training_request_id').val(dataid)// se alimenta el input que guardará el id de la solicitud
        $('#mCRUDApproved').modal('show');

    });
    /* save response request */
    $('.search').on('change', function (e) {
        e.preventDefault()
        let estado_id = $('#estado_id').val();
        let tipo_discapacidad_id = $('#tipo_discapacidad_id').val();
        let grado_discapacidad_id = $('#grado_discapacidad_id').val();
        let sex_id = $('#sexo_id').val();
        let workshop_id = $('#workshop_id').val();

        const datasearch = {
            estado_id,
            tipo_discapacidad_id,
            grado_discapacidad_id,
            sex_id,
            workshop_id
        };

        const cadenaJSON = JSON.stringify(datasearch)

        let url = `filter_search/${encodeURIComponent(cadenaJSON)}`;

        customDatatables({
            element: '#table_',
            columns: columns,
            url: url,
            excel: true
        });

        const element = document.querySelector('#btn_action');

        element.style.display = '';
        element.style.display = 'flex';

    });

    $('#btn_excel_download,#btn_pdf_download').on('click', function (e) {

        let validate = $(this).attr('data-validate');

        let estado_id = $('#estado_id').val();
        let tipo_discapacidad_id = $('#tipo_discapacidad_id').val();
        let grado_discapacidad_id = $('#grado_discapacidad_id').val();
        let sexo_id = $('#sexo_id').val();
        let workshop_id = $('#workshop_id').val();

        var base_url = $urlBase + "/admin/gestion/formacion/trainingrequest/export";

        var url = base_url + "?estado_id=" + estado_id + "&tipo_discapacidad_id=" + tipo_discapacidad_id + "&grado_discapacidad_id=" + grado_discapacidad_id + "&sex_id=" + sexo_id + "&workshop_id=" + workshop_id + "&validate=" + validate;

        let link = document.createElement('a');
        link.href = url;
        link.download = 'Asistencias.xlsx';

        $('#downloadExcel').attr('href', url);

        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

    });

    $('#btn_certificate').on('click', function (e) {
        let estado_id = $('#estado_id').val();
        let tipo_discapacidad_id = $('#tipo_discapacidad_id').val();
        let grado_discapacidad_id = $('#grado_discapacidad_id').val();
        let sexo_id = $('#sexo_id').val();
        let workshop_id = $('#workshop_id').val();

        const datasearch = {
            estado_id,
            tipo_discapacidad_id,
            grado_discapacidad_id,
            sexo_id,
            workshop_id
        };

        const cadenaJSON = JSON.stringify(datasearch)

        let url = `certificates/${encodeURIComponent(cadenaJSON)}`;
        $.ajax({
            url: url, // Reemplaza con la ruta a tu controlador
            type: 'GET',
            success: function (response) {
                let link = document.createElement('a');
                link.href = url;
                link.download = 'Asistencias.xlsx';

                $('#downloadExcel').attr('href', url);

                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                // Aquí procesas la respuesta del servidor
                console.log(response); // Por ejemplo, puedes mostrar los datos en un elemento HTML
            },
            error: function (error) {
                console.log(error);
            }
        });
    });

    $('.btn_clear_filter').on('click', function (e) {
        $('#estado_id').val('');
        $('#tipo_discapacidad_id').val('');
        $('#grado_discapacidad_id').val('');
        $('#sexo_id').val('');
        $('#workshop_id').val('');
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
                
                $('#btn_excel_download').css('display', status);
                $('#btn_pdf_download').css('display', status);
            }
        });
    }

    return {

        init: function () {

        }
    };

}();

jQuery(document).ready(function () {
    trainigrequestreports.init();
});