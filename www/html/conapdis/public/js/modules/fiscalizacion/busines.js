
var busines = function () {
    var formCRUDBussines = $('#formCRUDBussines');
    const validationData = generateValidationData('#formCRUDBussines')

    var setJQueryValidate = function (validationData) {
        formCRUDBussines.validate({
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

    /* const btnCertificate = (id, url, name = 'Cert. ABI') => `
    <a  class="btn btn-primary btn-sm btn-certificate"  data-id="${id}">
        ${name}
    </a>`; */
    /* const btnCertificate = (id, url = "/admin/act-of-compliances/generar/certificado", token = '', name = "Cert. ABI") => `
    <button type="button" class="btn btn-primary btn-xs click-btn2 certificate-btn" data-id="${id}" data-token="${token}" data-toggle="tooltip" title="${name}" aria-label="${name}">
        <i class="fa fa-certificate"></i>
    </button>` */

    const btnPdf = (id, url, name = 'Pdf') => `
    <a class="btn btn-success btn-xs" href="${url}/pdfShow/${id}" target="_blank" data-toggle="tooltip" title="${name}" aria-label="${name}">
        <i class="fa fa-file-pdf"></i>
    </a>`

    const btnVer = (id, url = "/admin/busines", name = 'Ver') => `
    <a class="btn btn-xs btn-primary" href="${url}/${id}" data-toggle="tooltip" title="${name}" aria-label="${name}">
        <i class="fa fa-eye"></i>
    </a>`

    const btnEditar = (id, url = "/admin/busines", name = 'Editar') => `
    <a class="btn btn-xs btn-info" href="${url}/${id}/edit" data-toggle="tooltip" title="${name}" aria-label="${name}">
        <i class="fa fa-edit"></i>
    </a>`

    const btnBorrar = (id, url = "/admin/busines", token, name = 'Eliminar') => `
    <button type="button" class="btn btn-xs btn-danger delete-btn" data-id="${id}" data-token="${token}" data-toggle="tooltip" title="${name}" aria-label="${name}">
        <i class="fa fa-trash"></i>
    </button>`

    const btnDocumentos = (id, url = "/admin/busines-documents", name = 'Documentos') => `
    <a class="btn btn-xs btn-warning" href="${url}/${id}" data-toggle="tooltip" title="${name}" aria-label="${name}">
        <i class="fa fa-file"></i>
    </a>`

    const btnNotificar = (id, url = "/admin/busines/notificar", name = 'Enviar Notificación') => `
    <button type="button" class="btn btn-xs btn-info notify-btn" data-id="${id}" data-toggle="tooltip" title="${name}" aria-label="${name}">
        <i class="fa fa-bell"></i>
    </button>`;

    const badgeNotificado = () => `
        <span class="badge badge-success">Notificada</span>`;


    const btnCierreTemporal = (id, token = '', name = 'Cierre Temporal') => `
        <button type="button" class="btn btn-danger btn-xs cierre-temporal-btn" data-id="${id}" data-token="${token}" data-toggle="tooltip" title="${name}" aria-label="${name}">
            <i class="fa fa-ban"></i>
        </button>`;

    const badgeCierreTemporal = () => `
        <span class="badge badge-danger">Cierre Temporal</span>`;

    const Crud = (data) => {
        // Si la empresa tiene cierre temporal, solo mostrar badge y sin acciones
        if (typeof data.is_temporal_closure !== 'undefined' && data.is_temporal_closure == 1) {
            return `<span class="badge badge-danger" style="font-size:1rem;padding:.55em 1.2em;display:inline-flex;align-items:center;"><i class="fa fa-ban text-white mr-2"></i> Cierre Temporal</span>`;
        }

        // Construir botones de acciones visibles (sin dropdown)
        // usamos el token global si está disponible
        var globalToken = (typeof token !== 'undefined') ? token : '';

        var actions = [];
        // Ver
        actions.push(btnVer(data.id));
        // Documentos (solo si tiene documentos)
        if (data.document_bussines && data.document_bussines.length > 0) {
            actions.push(btnDocumentos(data.id));
        }
        // Certificado
        //actions.push(btnCertificate(data.id, "/admin/act-of-compliances/generar/certificado", globalToken));
        // Notificar (mostrar según bandera)
        if (data.is_notify == 2) {
            actions.push(btnNotificar(data.id));
        } else if (data.is_notify == 1) {
            actions.push(`<span class="badge badge-success" style="margin-left:.3rem"><i class="fa fa-check-circle"></i></span>`);
        }
        // Cierre temporal
        actions.push(btnCierreTemporal(data.id, globalToken));
        // Editar y borrar si aplica (puedes ajustar permisos aquí)
        // actions.push(btnEditar(data.id)); // Oculto: Solo la empresa puede editar desde Vue
        // actions.push(btnBorrar(data.id, "/admin/busines", globalToken)); // Oculto: No se permite eliminar desde admin

        return `<div class="action-group" style="display:flex; gap:.45rem; justify-content:center; align-items:center;">${actions.join('')}</div>`;
    }

    const columns = [
        // Oculta ID
        { data: 'id', name: 'id', title: 'ID', visible: false, searchable: false },
        { data: 'nombre', name: 'nombre', title: 'Nombre Compañia' },
        { data: 'rif', name: 'rif', title: 'Rif' },
        { data: 'objeto_empresa', name: 'objeto_empresa', title: 'Comercial Designado' },
        { data: 'correo_electronico_responsable_aplicacion', name: 'correo_electronico_responsable_aplicacion', title: 'Email de la Empresa' },
        { data: 'nombres_representante_legal', name: 'nombres_representante_legal', title: 'Nombres RL' },
        { data: 'apellidos_representante_legal', name: 'apellidos_representante_legal', title: 'Apellidos RL' },
        { data: 'telefono1', name: 'telefono1', title: 'Teléfono' },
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
        const $btn = $(this);
        const id = $btn.data('id');
        const _token = $btn.data('token') || $('meta[name="csrf-token"]').attr('content') || '';
        Swal.fire({
            title: '¿Generar Certificado ABI?',
            text: "¿Está seguro de generar el Certificado?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí',
            cancelButtonText: 'No'
        }).then((result) => {
            if (result.isConfirmed || result.value) {
                $.ajax({
                    url: "/admin/act-of-compliances/generar/certificado",
                    data: {
                        id: id,
                        _token: _token,
                    },
                    method: "GET",
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                icon: "success",
                                text: response.message,
                                customClass: {
                                    popup: 'custom-swal-popup'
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
                        Swal.fire('Error', 'Ocurrió un error al generar el certificado.', 'error');
                    }
                });
            }
        })
    });

    $(document).on('click', '.notify-btn', function (e) {
        e.preventDefault();
        const id = $(this).data('id');
        Swal.fire({
            title: '¿Enviar notificación?',
            text: "¿Desea notificar a la empresa?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, notificar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/admin/busines/notificar/${id}`,
                    type: 'POST',
                    data: {
                        _token: token
                    },
                    success: function (response) {
                        Swal.fire('¡Notificado!', 'La empresa ha sido notificada.', 'success');
                        datatables({ columns, url, excel: true });
                    },
                    error: function () {
                        Swal.fire('Error', 'No se pudo notificar la empresa.', 'error');
                    }
                });
            }
        });
    });

    // Manejador para el botón de eliminar
    $(document).on('click', '.delete-btn', function (e) {
        e.preventDefault();
        const id = $(this).data('id');
        let token = $(this).data('token');

        // Fallback al token del meta si no viene en el data-attr
        if (!token || token === '' || typeof token === 'undefined') {
            token = $('meta[name="csrf-token"]').attr('content') || '';
        }

        if (!id) {
            Swal.fire({
                title: 'Error',
                text: 'No se pudo identificar el registro a eliminar.',
                icon: 'error'
            });
            return;
        }

        Swal.fire({
            title: '¿Está seguro?',
            text: "Esta acción no se puede deshacer",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                if (!id || (typeof id === 'string' && id.trim() === '') || isNaN(id)) {
                    Swal.fire({
                        title: 'ID inválido',
                        text: 'No se pudo determinar el registro a eliminar.',
                        icon: 'error'
                    });
                    return;
                }
                var finalUrl = `${(typeof url !== 'undefined' && url) ? url : '/admin/busines'}/${encodeURIComponent(id)}`;
                $.ajax({
                    url: finalUrl,
                    type: 'POST',
                    data: {
                        _token: token,
                        _method: 'DELETE'
                    },
                    success: function () {
                        Swal.fire({
                            title: '¡Eliminado!',
                            text: 'El registro ha sido eliminado correctamente',
                            icon: 'success'
                        }).then(() => {
                            datatables({ columns, url, excel: true });
                        });
                    },
                    error: function () {
                        Swal.fire({
                            title: 'Error',
                            text: 'Ocurrió un error al eliminar el registro',
                            icon: 'error'
                        });
                    }
                });
            }
        });
    });
// --- Lógica de cierre temporal (botón inline) ---
$(document).on('click', '.cierre-temporal-btn', function (e) {
    e.preventDefault();
    var busineId = $(this).data('id');
    var token = $(this).data('token') || $('meta[name="csrf-token"]').attr('content') || '';
    var $btn = $(this);
    Swal.fire({
        title: '¿Está seguro?',
        text: '¿Desea marcar la empresa como Cierre Temporal? Se notificará y enviará el acta.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, confirmar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/admin/building-inspections/update-temporal-closure',
                type: 'POST',
                data: {
                    busine_id: busineId,
                    is_temporal_closure: 1,
                    _token: token
                },
                success: function (response) {
                    if (response.success) {
                        // Reemplazar el contenedor de acciones por el badge de cierre temporal
                        $btn.closest('.action-group').replaceWith('<span class="badge badge-danger" style="font-size:1rem;padding:.55em 1.2em;display:inline-flex;align-items:center;"><i class="fa fa-ban text-white mr-2"></i> Cierre Temporal</span>');
                        Swal.fire({
                            icon: 'success',
                            title: 'Cierre temporal activado',
                            text: 'La empresa ha sido marcada como cierre temporal y se ha enviado el acta.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        datatables({ columns, url, excel: true });
                    }
                },
                error: function () {
                    Swal.fire('Error', 'Error al actualizar el estado de cierre temporal.', 'error');
                }
            });
        }
    });
});

/* // Mostrar el botón si ya está activo al cargar
$(document).ready(function() {
    if ($('#is_temporal_closure').is(':checked')) {
        if ($('#btn-cierre-temporal').length === 0) {
            $("#is_temporal_closure").closest('.card-body').append('<button id="btn-cierre-temporal" class="btn btn-danger btn-sm mt-3" disabled>Cierre Temporal</button>');
        }
    }
}); */
// --- Fin lógica cierre temporal ---
    return {

        init: function () {
            setJQueryValidate(validationData);
            var table = datatables({
                columns,
                url,
                excel: true
            })

        }
    };

}();

jQuery(document).ready(function () {
    busines.init();

    // Inicializar tooltips si bootstrap tooltip está disponible
    try {
        if (typeof $.fn.tooltip === 'function') {
            $('[data-toggle="tooltip"]').tooltip({ container: 'body' });
        }
    } catch (e) {
        // silencioso si no está disponible
    }

});


