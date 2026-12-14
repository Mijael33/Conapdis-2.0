var TableSetting = function () {
    var formCRUDTableSetting = $('#formCRUDTableSetting');

    var validationData = ''
   
    var setJQueryValidate = function (validationData,formCRUD) {
         formCRUDTableSetting.validate({
            doNotHideMessage: true,
            errorElement: 'span',
            errorClass: 'help-block help-block-error',
            focusInvalid: true,
            ignoreTitle: true,
                rules: validationData.rules,
                messages: validationData.messages,
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid').removeClass('is-valid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-valid').removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    if ($(form).valid()) {
                        form.submit();
                    }
                    return false;
                }
            });
    }

    let val = 0

    const btnCertificate = (id, url = "/admin/act-of-compliances/generar/certificado", token, name = "Cert. ABI") => `
    <a   class="btn btn-primary btn-sm click-btn2 certificate-btn" id="certificate-btn-${id}" href="#">${name}</a>
        <input type="hidden" name="_token" value="${token}">
        <input type="hidden" name="_id" value="${id}">
    `

    const btnPdf = (id, url, name = 'Pdf') => `
    <a  class="btn btn-success btn-sm" href="${url}/pdfShow/${id}" target="_blank">
        ${name}
    </a>`

    const btnVer = (id, url) => `
        <a class="btn btn-info btn-sm" href="${url}/${id}">
            <i class="fas fa-eye"></i>
        </a>
    `;

    const btnEditar = (id, url) => `
        <a class="btn btn-warning btn-sm" href="${url}/${id}/edit">
            <i class="fas fa-edit"></i>
        </a>
    `;

    const btnBorrar = (id, url, token) => `
        <form method="POST" action="${url}/${id}" style="display: inline;">
            <input type="hidden" name="_token" value="${token}">
            <input type="hidden" name="_method" value="DELETE">
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Está seguro de eliminar este registro?')">
                <i class="fas fa-trash"></i>
            </button>
        </form>
    `;

    const Crud = (id) => {
        return `
        <div class="btn-group" role="group">
            ${btnBorrar(id, url, token)}
        </div>
        `
    }

    const columns = [
        { data: 'id', name: 'id', title: 'ID' },
        { data: 'nombre_tabla', name: 'nombre_tabla', title: 'Nombre Tabla' },
        {
            data: 'es_principal',
            name: 'es_principal',
            title: '¿Es Principal?',
            className: 'text-center',
            render: function (data, type, row) {
                // Muestra un icono de check verde si es principal, o una equis roja si no
                if (data == 1 || data === true || data === '1') {
                    return '<span title="Principal" style="color: #28a745; font-size: 1.3em;"><i class="fa fa-check-circle"></i> Sí</span>';
                } else {
                    return '<span title="Secundaria" style="color: #dc3545; font-size: 1.3em;"><i class="fa fa-times-circle"></i> No</span>';
                }
            }
        },
        {
            data: 'descripcion', name: 'descripcion', title: 'Descripcion',
            render: function (data, type, row) {
                return data ? (data.length > 50 ? data.substring(0, 50) + '...' : data) : '';
            }
        },
        {
            title: 'Acciones',
            searchable: false,
            data: 'id',
            className: 'text-center',
            render: function (data, type, row) {
                return Crud(data);
            }
        }
    ];

    $('#btn-TableSetting').on('click', function (e) {
        var formCRUD = $('#formCRUDTableSetting');
        validationData = generateValidationData(formCRUD)
        setJQueryValidate(validationData,formCRUD);

        if (formCRUDTableSetting.valid()) {
            e.preventDefault();
            formCRUDTableSetting.ajaxSubmit({
                headers: {
                    'X-CSRF-TOKEN': token
                },
                url: url,
                type: 'POST',
                data: $(this).serialize(),
                success: function (response) {
                    if (response.success) {
                        var data = response.data;
                        successAlert(response)
                        formReset('#' + formCRUDTableSetting.attr('id'));
                    }
                },
                error: function (error) {
                    console.error(error);
                },
                beforeSend: function () {
                    $.LoadingOverlay("show");
                }, 
                complete: function () {
                    $.LoadingOverlay("hide");
                }
            });
        }
    });

    return {
        init: function () {
            var tableEl = $('#tableSettingsTable');
            if (tableEl.length) {
                try {
                    // Destruir tabla existente si existe
                    if ($.fn.DataTable.isDataTable('#tableSettingsTable')) {
                        $('#tableSettingsTable').DataTable().destroy();
                    }
                    
                    // Limpiar el contenido de la tabla
                    tableEl.find('tbody').empty();
                    
                    // Obtener el valor del filtro actual
                    var filtroTipo = $('#filtro_tipo').val() || 'todas';
                    
                    // Crear la tabla y guardar la referencia
                    tableSettingsDataTable = tableEl.DataTable({
                        ajax: {
                            url: typeof url !== 'undefined' ? url : '',
                            data: function(d) {
                                // Agregar el parámetro de filtro a la petición AJAX
                                d.tipo = $('#filtro_tipo').val() || 'todas';
                                return d;
                            },
                            dataSrc: 'data',
                            error: function (xhr, error, thrown) {
                                console.error('Error en AJAX:', error);
                                console.error('Status:', xhr.status);
                                console.error('Response Text:', xhr.responseText);
                                console.error('Detalles:', thrown);
                                
                                // Mostrar error más amigable
                                if (xhr.status === 500) {
                                    console.error('Error del servidor:', xhr.responseText);
                                } else if (xhr.status === 404) {
                                    console.error('URL no encontrada:', url);
                                } else if (error === 'parsererror') {
                                    console.error('Error al parsear JSON. Respuesta del servidor:', xhr.responseText);
                                }
                            }
                        },
                        columns: columns,
                        order: [[2, 'desc'], [1, 'asc']], // Ordenar por "¿Es Principal?" descendente (1 primero), luego por nombre
                        responsive: true,
                        destroy: true,
                        autoWidth: false,
                        deferRender: true,
                        processing: true,
                        serverSide: false,
                        language: {
                            // Configuración en español in-line para DataTables
                            "sProcessing":     "Procesando...",
                            "sLengthMenu":     "Mostrar _MENU_ registros",
                            "sZeroRecords":    "No se encontraron resultados",
                            "sEmptyTable":     "Ningún dato disponible en esta tabla",
                            "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                            "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
                            "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
                            "sInfoPostFix":    "",
                            "sSearch":         "Buscar:",
                            "sUrl":            "",
                            "sInfoThousands":  ",",
                            "sLoadingRecords": "Cargando...",
                            "oPaginate": {
                                "sFirst":    "Primero",
                                "sLast":     "Último",
                                "sNext":     "Siguiente",
                                "sPrevious": "Anterior"
                            },
                            "oAria": {
                                "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                                "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                            }
                        },
                        initComplete: function () {
                            console.log('DataTable inicializada correctamente');
                        },
                        drawCallback: function () {
                            console.log('DataTable redibujada');
                        }
                    });
                } catch (error) {
                    console.error('Error al inicializar DataTable:', error);
                }
            } else {
                console.error('No se encontró la tabla #tableSettingsTable');
            }
        }
    };

}();

// Esperar a que el DOM esté completamente cargado
$(document).ready(function () {
    // Pequeño delay para asegurar que todos los elementos estén listos
    setTimeout(function() {
        try {
            TableSetting.init();
        } catch (error) {
            console.error('Error al inicializar TableSetting:', error);
        }
    }, 100);
});

// También como respaldo
$(window).on('load', function() {
    if (!$.fn.DataTable.isDataTable('#tableSettingsTable')) {
        setTimeout(function() {
            try {
                TableSetting.init();
            } catch (error) {
                console.error('Error al inicializar TableSetting (window.load):', error);
            }
        }, 200);
    }
});
