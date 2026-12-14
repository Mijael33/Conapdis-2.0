var act_of_compliances = function () {
    var formCRUDacta = $('#formCRUDacta');
    const validationData = generateValidationData('#formCRUDacta');
    let selectedIds = [];

    var setJQueryValidate = function (validationData) {
        formCRUDacta.validate({
            doNotHideMessage: true,
            errorElement: 'span',
            errorClass: 'help-block help-block-error',
            focusInvalid: true,
            ignoreTitle: true,
            rules: validationData.rules,
            messages: validationData.messages,
            highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid').removeClass('is-valid');
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).addClass('is-valid').removeClass('is-invalid');
            },
            submitHandler: function (form) {
                if ($(form).valid()) {
                    form.submit();
                }
                return false;
            }
        });
    }

    const firmar = (id, name = 'Firmar ABI') => `
        <a class="btn btn-success btn-xs" id="firmarabi" data-val="${id}">
            ${name}
        </a>`;

    const btnPdf = (id, url, name = 'Pdf') => `
        <a class="btn btn-info btn-xs" href="${url}/pdfShow/${id}" target="_blank">
            ${name}
        </a>`;

    const btnBorrar = (id, url, token) => `
        <a class="btn btn-danger btn-xs" id="delete" data-val="${id}">
            Borrar
        </a>`;

    const buttonsCrud = (id, row) => {
        let buttons = '';
        
        if (row.status === 'created' && userRole === 'presidenta') {
            buttons += firmar(id);
            buttons += btnPdf(id, url);
            buttons += btnBorrar(id, url, token);
        }
        if (row.status === 'created' && userRole !== 'presidenta') {
            buttons += btnPdf(id, url);
        }
        
  
        
        return `
        <div class="btn-group" role="group">
            ${buttons}
        </div>
        `;
    }

    const Crud = (id) => {
        return `
        <div class="btn-group" role="group">
            ${btnPdf(id, url)}
        </div>
        `;
    }

    const columns = [
        {
            data: null,
            defaultContent: '',
            orderable: false,
            searchable: false,
            className: 'select-checkbox',
            width: '30px',
        },
        // Oculta la columna ID del listado (se mantiene para ordenar y acciones)
        { data: 'id', name: 'id', title: 'ID', visible: false, searchable: false },
        {
            data: 'busine', name: 'busine', title: 'Empresa', className: 'text-center',
            render: function (data, type, row) {
                return row.busine ? row.busine.nombre : '';
            }
        },
        { data: 'user_id_inspector.username', name: 'user_id_inspector.username', title: 'Fiscal' },
        { data: 'date_certificate', name: 'date_certificate', title: 'Fecha Certificado' },
        { data: 'due_date', name: 'due_date', title: 'Fecha de Vencimiento' },
        { data: 'number_certificate', name: 'number_certificate', title: 'N° Certificado' },
        {
            data: 'status', name: 'status', title: 'Estatus', className: 'text-center',
            render: function (data, type, row) {
                let statusText = '';
                let statusClass = '';
                
                switch(row.status) {
                    case 'created':
                        statusText = 'Creada';
                        statusClass = 'btn-info';
                        break;
                    case 'to_signed':
                        statusText = 'Por Firmar';
                        statusClass = 'btn-warning';
                        break;
                    case 'signed':
                        statusText = 'Firmado';
                        statusClass = 'btn-success';
                        break;
                    case 'defeated':
                        statusText = 'Cancelada';
                        statusClass = 'btn-danger';
                        break;
                    default:
                        statusText = row.status;
                        statusClass = 'btn-secondary';
                }
                
                return `<span class="btn ${statusClass} btn-xs font-weight-bold btn-pill">${statusText}</span>`;
            }
        },
        {
            title: 'Acciones',
            searchable: false,
            data: 'id',
            className: 'text-center',
            render: function (data, type, row) {
                if (row.status === 'created') {
                    return buttonsCrud(data, row);
                } else {
                    return Crud(data);
                }
            }
        }
    ];

    return {
        init: function () {
            setJQueryValidate(validationData);
            
            var table = $('#datatable_abi').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: url,
                    type: 'GET',
                    data: function(d) {
                        d._token = token;
                    }
                },
                columns: columns,
                select: userRole === 'presidenta' ? {
                    style: 'multi',
                    selector: 'td:first-child'
                } : false,
                order: [[1, 'desc']],
                pageLength: 10,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json'
                },
                drawCallback: function() {
                    // Reinicializar el estado de selección
                    selectedIds = [];
                    if (userRole === 'presidenta') {
                        $('#firmarMasivo').prop('disabled', true);
                        // Habilitar todos los botones de firma individual
                        $('.btn-success.btn-xs').prop('disabled', false);
                    }
                }
            });

            // Solo agregamos los manejadores de eventos si el usuario es presidenta
            if (userRole === 'presidenta') {
                // Manejamos la selección de filas
                table.on('select deselect', function() {
                    selectedIds = table.rows({ selected: true }).data().pluck('id').toArray();
                    $('#firmarMasivo').prop('disabled', selectedIds.length === 0);
                    
                    // Si hay más de una fila seleccionada, deshabilitar botones individuales
                    if (selectedIds.length > 1) {
                        $('.btn-success.btn-xs').prop('disabled', true);
                    } else {
                        $('.btn-success.btn-xs').prop('disabled', false);
                    }
                });

                // Inicializamos el estado del botón
                $('#firmarMasivo').prop('disabled', true);

                // Manejador para firma masiva
                $(document).on('click', '#firmarMasivo', function() {
                    if (selectedIds.length === 0) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Atención',
                            text: 'Debe seleccionar al menos un certificado para firmar'
                        });
                        return;
                    }

                    Swal.fire({
                        title: 'Firmar Certificados',
                        text: `¿Está seguro de firmar ${selectedIds.length} certificado(s)?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Sí, firmar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: "/admin/certificate-abis/firmar/certificado/masivo",
                                data: {
                                    'ids': selectedIds,
                                    '_token': token
                                },
                                method: "POST",
                                success: function(response) {
                                    if (response == 1) {
                                        Swal.fire({
                                            icon: "success",
                                            text: "Certificados firmados con éxito"
                                        });
                                        table.ajax.reload();
                                        selectedIds = [];
                                        $('#firmarMasivo').prop('disabled', true);
                                    } else if (response == 2) {
                                        Swal.fire({
                                            icon: "warning",
                                            text: "No existe guía de inspección asociada a alguna de las empresas"
                                        });
                                    } else {
                                        Swal.fire({
                                            icon: "warning",
                                            text: "No existe alguna de las empresas"
                                        });
                                    }
                                },
                                error: function() {
                                    Swal.fire({
                                        icon: "error",
                                        text: "Ocurrió un error al procesar la solicitud"
                                    });
                                }
                            });
                        }
                    });
                });
            }

            // Manejador para firma individual
            $(document).on('click', '#firmarabi', function (e) {
                let id = $(this).attr('data-val');
                Swal.fire({
                    title: "Firmar Certificado",
                    text: "¿Está seguro de firmar el certificado?",
                    showDenyButton: true,
                    confirmButtonText: 'Si',
                    denyButtonText: 'No',
                    buttons: {
                        confirm: { text: 'Aceptar', className: 'sweet-warning' },
                        cancel: 'Cancelar'
                    },
                    dangerMode: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "/admin/certificate-abis/firmar/certificado",
                            data: {
                                'id': id,
                                '_token': token
                            },
                            method: "POST",
                            success: function (response) {
                                if (response == 1) {
                                    Swal.fire("Certificado Generado con éxito", {
                                        icon: "success",
                                    });
                                    table.ajax.reload();
                                } else if (response == 2) {
                                    Swal.fire("No existe guía de inspección asociada a la empresa", {
                                        icon: "warning",
                                    });
                                } else {
                                    Swal.fire("No existe la empresa", {
                                        icon: "warning",
                                    });
                                }
                            },
                            error: function () {
                                Swal.fire({
                                    icon: "error",
                                    text: "Ocurrió un error al procesar la solicitud"
                                });
                            }
                        });
                    }
                });
            });
        }
    };
}();

jQuery(document).ready(function () {
    act_of_compliances.init();

    $(document).on('click', '.click-btn2', function () {
        let val = $(this).attr('id')
        $(`#certificate-btn-${val}`).trigger('click')
    })

});