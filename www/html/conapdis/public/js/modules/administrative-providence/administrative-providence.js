var AdministrativeProvidence = function () {
    var formCRUDAdministrativeProvidence = $('#formCRUDAdministrativeProvidence');

    var validationData = ''

    var setJQueryValidate = function (validationData, formCRUD) {
        formCRUDAdministrativeProvidence.validate({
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
    // Fallback local para mostrar errores si no existe una utilidad global errorAlert
    function errorAlert(message) {
        if (typeof Swal !== 'undefined' && Swal.fire) {
            Swal.fire({
                title: 'Error',
                text: message || 'Ocurrió un error',
                icon: 'error',
                confirmButtonText: 'Aceptar'
            });
        } else {
            alert(message || 'Ocurrió un error');
        }
    }
    console.log('roleuser', roleuser);
    const btnApprovedProvidence = (id, url, name = "Aprobar") => {
        if (typeof roleuser !== 'undefined' && roleuser === 'presidenta') {
            return `
            <a   class="btn btn-info btn-xs click-btn2 certificate-btn"  href="#">${name}</a>
            <input type="hidden" name="_token" value="${token}">
            <input type="hidden" name="_id" value="${id}">
            `;
        } else {
            return '';
        }
    }

    const btnPdf = (id, url, name = 'Ver Pdf') => `
    <a  class="btn btn-primary btn-xs" href="${url}/pdfShow/${id}" target="_blank">
        ${name}
    </a>`
    const btnApproved = (id, url, name = 'Providencia Enviada') => `
    <a  class="btn btn-warning btn-xs">
        ${name}
    </a>`

    // Botón informativo sin acciones para roles sin permiso
    const btnNoAction = (name = 'Solo Presidenta') => `
    <button type="button" class="btn btn-default btn-xs" disabled title="Acción disponible solo para presidenta">
        ${name}
    </button>`

    const Crud = (id, row) => {
        // Mostrar botón "Aprobar" solo si existe busine y el rol es presidenta
        const approvedProvidenceBtn = (row && row.busine && typeof roleuser !== 'undefined' && roleuser === 'presidenta') ? btnApprovedProvidence(id, url) : '';
        return `
        <div class="btn-group" role="group">
            ${approvedProvidenceBtn}
            ${btnBorrar(id, url, token)}
        </div>
        `;
    }
    const CrudApproved = (id, row) => {
        console.log('row', row);
        // Mostrar botón de "Providencia Enviada" solo si existe la empresa (row.busine) y el rol es presidenta
        const approvedBtn = (row && row.busine && typeof roleuser !== 'undefined' && roleuser === 'presidenta') ? btnApproved(id, url) : '';
        return `
        <div class="btn-group" role="group">
            ${approvedBtn}
            ${btnPdf(id, url)}
        </div>
        `;
    }

    const columns = [
        // Oculta ID
        { data: 'id', name: 'id', title: 'ID', visible: false, searchable: false },
        {
            data: 'user', name: 'user', title: 'Fiscal Asignado',
            render: function (data, type, row) {
                if (row.user) {
                    return row.user.username;
                } else {
                    return 'N/A';
                }


            }
        },
        {
            data: 'status', name: 'status', title: 'Status',
            render: function (data, type, row) {
                if (row.status == 1) {
                    return '<span class="btn btn-success btn-xs">Aprobada</span>';
                } else {
                    return '<span class="btn btn-warning btn-xs">Pendiente</span>';
                }


            }
        },

        {
            data: 'busine', name: 'busine', title: 'Empresa',
            render: function (data, type, row) {
                if (row.busine) {
                    return row.busine.nombre;
                } else {
                    return 'N/A';
                }


            }
        },
        {
            title: 'Acciones',
            searchable: false,
            data: 'id',
            className: 'text-center',
            render: function (data, type, row) {
                if (row.status == 1) {
                    return CrudApproved(data,row);
                } else {
                    // Solo permitir acciones (Crud) al rol 'presidenta'
                    if (typeof roleuser !== 'undefined' && roleuser === 'presidenta') {
                        return Crud(data,row);
                    }
                    return `
                        <div class="btn-group" role="group">
                            ${btnNoAction()}
                        </div>
                    `;
                }


            }
        }
    ];
    $('#btn-AdministrativeProvidence').on('click', function (e) {
        var formCRUD = $('#formCRUDAdministrativeProvidence');
        validationData = generateValidationData(formCRUD)
        setJQueryValidate(validationData, formCRUD);

        if (formCRUDAdministrativeProvidence.valid()) {

            e.preventDefault();
            formCRUDAdministrativeProvidence.ajaxSubmit({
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

                        formReset('#' + formCRUDAdministrativeProvidence.attr('id'));
                    }

                },
                error: function (error) {
                    console.error(error);
                },
                beforeSend: function () {
                    $.LoadingOverlay("show");
                }, complete: function () {
                    $.LoadingOverlay("hide");
                }
            });
        }
    });

    $(document).on('click', '.certificate-btn', function (e) {

        e.preventDefault();

        Swal.fire({
            title: '¿Está seguro de aprobar esta Providencia?',
            text: "Este proceso NO podrá se revertido",
            showCancelButton: true,
            confirmButtonText: 'Sí, aprobar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: $urlBase + `/admin/administrative-providences/approved_providences`,
                    type: 'GET',
                    data: {
                        'id': $('input[name=_id]').val(),
                        '_token': $('input[name=_token]').val(),
                    },
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    success: function (response) {
                        if (response.success) {
                            datatables({ columns, url, excel: true })
                            Swal.fire({
                                title: response.message,
                                showDenyButton: false,
                                showCancelButton: false,
                                confirmButtonText: "Aceptar",
                                denyButtonText: `Don't save`
                            }).then((result) => {
                          
                            });
                        } else {
                            errorAlert(response.message);
                        }
                    },
                    error: function (error) {
                        console.error(error);
                        errorAlert('Error al generar el certificado.');
                    },
                    beforeSend: function () {
                        $.LoadingOverlay("show");
                    }, complete: function () {
                        $.LoadingOverlay("hide");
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

        }
    };

}();

jQuery(document).ready(function () {
    AdministrativeProvidence.init();

});
