var guideinspection = function () {
    var formCRUD = $('#formCRUD');
    const validationData = generateValidationData('#formCRUD')

    var setJQueryValidate = function (validationData) {
        formCRUD.validate({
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

    let val = 0

    const btnGuia = (id, url = "/admin/building-inspections", name = 'Guía de Inspección', btnClass = 'btn-success') => `
    <a  class="btn ${btnClass} btn-xs" href="${url}/${id}">
        ${name}
    </a>`
    const btnPdf = (id, url = "/admin/building-inspections", name = 'Pdf') => `
    <a  class="btn btn-warning btn-xs" href="/admin/building-inspections/pdfShow/${id}" target="_blank">
        ${name}
    </a>`
    const btnBoleta = (id, url = "/admin/ordering-ballots.showNew", name = 'Boleta Ordenamiento') => `
    <a  class="btn btn-primary btn-xs" href="${url}/${id}" target="_blank">
        ${name}
    </a>`

    const btnVerActa = (id, url = "/admin/act-of-compliances", name = 'Ver Acta') => `
    <a  class="btn btn-danger btn-xs" href="/admin/act-of-compliances/pdfShow/${id}" target="_blank">
        ${name}
    </a>`

    const buttonsCrud = (data) => {
        return `
        <div class="btn-group" role="group">
            ${btnVer(id, url)}
            ${btnEditar(id, url)}
            ${btnPdf(id, url)}
            ${btnCertificate(id, url)}
            ${btnBorrar(id, url, token)}

        </div>
        `
    }
    const Crud = (data) => {
        // Mostrar solo el botón de "Pasado a Consultoría" si existe la relación consultancy_cases y tiene elementos
        if (data.consultancy_cases && Array.isArray(data.consultancy_cases) && data.consultancy_cases.length > 0) {
            return `
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-warning btn-xs" disabled>Pasado a Consultoría</button>
                </div>
            `;
        }
        if (data.is_temporal_closure == 1) {
            return `<button type="button" class="btn btn-danger btn-xs ml-2" disabled>Cierre Temporal</button>`;
        }

        let buttons = '';
        // Si la relación providences está vacía o no existe, mostrar botón deshabilitado
        // Evaluar las providencias: si alguna tiene status == 0 se muestra el botón de espera.
        const providences = data.providences;
        const hasProvidences = Array.isArray(providences) && providences.length > 0;
        const hasPendingProvidence = hasProvidences && providences.some(p => p && (p.status === 0 || p.status === '0'));

        if (!hasProvidences || hasPendingProvidence) {
            // No hay providencias o existe al menos una en estado pendiente (status 0)
            buttons += `<button type="button" class="btn btn-warning btn-xs" disabled>En espera de providencia</button>`;
        } else if (data.guide_inspection) {
            // Si existe la guía, usar clase info y texto "Ver Guía de Inspección"
            buttons += btnGuia(data.id, url, 'Ver Guía de Inspección', 'btn-info');
            buttons += btnPdf(data.guide_inspection.id, url);
        } else {
            // No hay guía pero las providencias están aprobadas, permitir crear guía
            buttons += btnGuia(data.id, url);
        }

        return `
            <div class="btn-group" role="group">
            ${buttons}
            </div>
        `;
    };
    const columns = [
        // Oculta ID
        { data: 'id', name: 'id', title: 'ID', visible: false, searchable: false },
        { data: 'nombre', name: 'nombre', title: 'Nombre Compañia' },
        { data: 'rif', name: 'rif', title: 'Rif' },
        { data: 'telefono1', name: 'telefono1', title: 'Teléfono' },
        {
            data: 'company_types', name: 'company_types', title: 'Tipo de Compañia',
            render: function (data, type, row, meta) {
                if (row.company_types) {
                    return row.company_types.nombre
                } else {
                    return ''
                }

            }
        },
        {
            data: 'economic_activity', name: 'economic_activity', title: 'Actividad Económica',
            render: function (data, type, row, meta) {
                if (row.economic_activity) {
                    return row.economic_activity.nombre
                } else {
                    return ''
                }

            }
        },
        {
            data: 'economic_sectors', name: 'economic_sectors', title: 'Sectores Económicos',
            render: function (data, type, row, meta) {
                if (row.economic_sectors) {
                    return row.economic_sectors.nombre
                } else {
                    return ''
                }

            }
        },
        {
            data: 'guide_inspection', name: 'guide_inspection', title: 'Correlativo',
            render: function (data, type, row, meta) {
                if (row.guide_inspection) {
                    return row.guide_inspection.nomenclature
                } else {
                    return ''
                }

            }
        },
        {
            title: 'Acciones',
            searchable: false,
            data: 'id',
            className: 'text-center',
            render: function (data, type, row) {
                return Crud(row);
            }
        }
    ];

    $(document).on('click', '.certificate-btn', function (e) {
        e.preventDefault();
        e.preventDefault();
        $this = $(this);
        Swal.fire({
            title: '¿Generar Certificado ABI?',
            text: "Esta seguro de generar el Certificado",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí',
            cancelButtonText: 'No'
        }).then((result) => {

            if (result.value) {
                $.ajax({
                    url: "/admin/act-of-compliances/generar/certificado",
                    data: {
                        'id': $('input[name=_id]').val(),
                        '_token': $('input[name=_token]').val(),
                    },
                    method: "GET",
                    success: function (response) {

                        if (response.success) {
                            Swal.fire({
                                title: response.message,
                                showClass: {
                                    popup: `
                                animate__animated
                                animate__fadeInUp
                                animate__faster
                                `
                                },
                                hideClass: {
                                    popup: `
                                animate__animated
                                animate__fadeOutDown
                                animate__faster
                                `
                                }
                            });
                            datatables({ columns, url, excel: true })
                        } else {
                            Swal.fire({
                                icon: "error",
                                text: response.message,
                                customClass: {
                                    popup: 'custom-swal-popup'
                                }
                            });
                        }
                    },
                    error: function () {
                        //Acciones si error
                    }
                });
            }
        })
    });

    $(document).on('click', '#act-cumplimiento', function () {
        let busineId = $(this).attr('data-id');

        Swal.fire({
            title: "Acta de Cumplimiento",
            text: "¿Está seguro que la empresa cumple con todos los requisitos para generarle el acta de cumplimiento?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, generar acta',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/admin/building-inspections/acta-cumplimiento/generar-acta",
                    data: {
                        'busine_id': busineId,
                        '_token': $('input[name=_token]').val(),
                    },
                    method: "GET",
                    success: function (response) {
                        if (response == 1) {
                            Swal.fire({
                                title: "No existe expediente",
                                text: "No existe expediente asociado a la empresa",
                                icon: "warning",
                            });
                        } else if (response == 2) {
                            Swal.fire({
                                title: "No existe guía de inspección",
                                text: "No existe guía de inspección asociada a la empresa",
                                icon: "warning",
                            });
                        } else {
                            Swal.fire({
                                title: "¡Éxito!",
                                text: "Acta de cumplimiento fue generada con éxito",
                                icon: "success",
                            }).then(() => {
                                // Recargar la tabla después de generar el acta
                                datatables({ columns, url, excel: true });
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            title: "Error",
                            text: "Ocurrió un error al generar el acta de cumplimiento",
                            icon: "error",
                        });
                    }
                });
            }
        });
    });

    return {

        init: function () {
            //setJQueryValidate(validationData);
            var table = datatables({
                columns,
                url,
                excel: true
            })
            $('.ejecutivos').val(0);
            $('.empleados').val(0);
            $('.obreros').val(0);

        }
    };

}();

jQuery(document).ready(function () {
    guideinspection.init();

    $(document).on('click', '.click-btn2', function () {
        let val = $(this).attr('id')
        $(`#certificate-btn-${val}`).trigger('click')
    })

});


