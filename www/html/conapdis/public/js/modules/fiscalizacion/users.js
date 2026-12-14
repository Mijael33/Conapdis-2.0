var users = function () {
    var formCRUD = $('#formCRUDUsers');

    const validationData = generateValidationData('#formCRUDUsers')


    // Fallback: definir método 'color' si no está presente (por inputs type=color)
    if (typeof $.validator !== 'undefined' && $.validator && $.validator.methods && !$.validator.methods.color) {
        $.validator.addMethod('color', function (value, element) {
            // Acepta vacío si no es requerido o valida formato hex #RGB o #RRGGBB
            return this.optional(element) || /^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/.test(value);
        }, '');
    }
    // Si el generador agregó la regla 'color' para el campo 'colour', eliminarla para evitar dependencia
    try {
        if (validationData && validationData.rules && validationData.rules.colour && validationData.rules.colour.color) {
            delete validationData.rules.colour.color;
        }
    } catch (e) { }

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

    const btnFirma = (id, url, firma) => `
        <a  class="btn btn-success btn-xs" href="${url}/${id}" data-toggle="modal" data-target="#agregarFirmaModal" data-id="${id}" data-firma="${firma}">
            Agregar Firma
        </a>`

    const Crud = (row) => {
        var id = row.id
        return `
        <div class="btn-group" role="group">
            ${btnFirma(id, url, row.signature_path)}
            ${btnVer(id, url)}
            ${btnEditar(id, url)}
            ${btnImpersonate(id)}
            ${btnImpersonateVue(id, row.is_busine)}
            ${btnBorrar(id, url, token)}
            
        </div>
    `
    }

    $('#agregarFirmaModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget) // Button that triggered the modal
        var userId = button.data('id') // Extract info from data-* attributes
        // If necessary, you could also add other data- attributes to customize the modal behavior
        var modal = $(this)
        modal.find('#user_id').val(userId)

        $('#firma_img').html(`<img src="${$urlBase}/storage/uploads/${button.data('firma')}" alt="Firma" style="max-width: 140px;">`);
    })

    $(document).on('click', '.click-btn', function () {
        let val = $(this).attr('id')

    })

    const columns = [
        { data: 'id', name: 'id', title: 'id' },
        { data: 'first_name', name: 'first_name', title: 'Nombre' },
        { data: 'last_name', name: 'last_name', title: 'Apellido' },
        {
            data: 'colour', name: 'colour', title: 'Color',
            render: function (data, type, row) {
                return `<input type="color" value="${data}" disabled>`;
            }
        },
        {
            data: 'signature_path', name: 'signature_path', title: 'Firma',
            render: function (data, type, row) {
                if (data) {
                    return `<img src="${$urlBase}/storage/uploads/${data}" alt="Firma" style="max-width: 100px;">`;
                } else {
                    return `<span class="btn btn-warning btn-xs font-weight-bold btn-pill"> Sin Firma</span>`;
                }
            }
        },
        { data: 'email', name: 'email', title: 'Email' },
        { data: 'cedula', name: 'cedula', title: 'N° Documento' },
        {
            data: 'modulo', name: 'modulo', title: 'Gerencia',
            render: function (data, type, row) {
                if (data) {
                    const getColorClass = (gerencia) => {
                        const colors = {
                            'Administrativa': 'btn-dark',
                            'Fiscalización': 'btn-info',
                            'Registro': 'btn-warning',
                            'Gerencia': 'btn-success',
                            'Gestión': 'btn-primary',
                            /* 'Ventas': 'btn-success',
                            'Marketing': 'btn-dark' */
                        };
                        return colors[gerencia] || 'btn-success';
                    };
                    return `<span class="btn ${getColorClass(data.gerencia)} btn-xs font-weight-bold btn-pill">${data.gerencia}</span>`;
                } else {
                    return 'No Gerencia';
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
                        //Acciones si error
                    }
                });
            }
        })
    });

    return {

        init: function () {
            setJQueryValidate(validationData);
            var table = datatables({
                columns,
                url,
                excel: true
            })


            $('.timepicker').timepicker({
                minuteStep: 1,
                showSeconds: true,
                showMeridian: false,
                snapToStep: true
            });

        }
    };

}();

jQuery(document).ready(function () {
    users.init();

    $(document).on('click', '.click-btn2', function () {
        let val = $(this).attr('id')
        $(`#certificate-btn-${val}`).trigger('click')
    })

});