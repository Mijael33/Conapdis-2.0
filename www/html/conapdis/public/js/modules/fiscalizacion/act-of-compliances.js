var act_of_compliances = function () {
    var formCRUDacta = $('#formCRUDacta');

    const validationData = generateValidationData('#formCRUDacta')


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

    let val = 0

    const btnCertificate = (id, url = "/admin/act-of-compliances/generar/certificado", token, name = "Cert. ABI") => `
    <a   class="btn btn-primary btn-xs click-btn2 certificate-btn" id="certificate-btn-${id}" href="#">${name}</a>
        <input type="hidden" name="_token" value="${token}">
        <input type="hidden" name="_id" value="${id}">
    `

    const btnPdf = (id, url, name = 'Pdf') => `
    <a  class="btn btn-success btn-xs" href="${url}/pdfShow/${id}" target="_blank">
        ${name}
    </a>`

    const btnVerPdf = (id, url, name = 'Ver PDF') => `
    <a  class="btn btn-primary btn-xs" href="${url}/pdfShow/${id}" target="_blank">
        ${name}
    </a>`

    const buttonsCrud = (id) => {
        return `
        <div class="btn-group" role="group">
            ${btnVerPdf(id, url)}
            ${btnCertificate(id, url)}
        </div>
        `
    }
    const Crud = (id) => {
        return `
        <div class="btn-group" role="group">
            ${btnVerPdf(id, url)}
        </div>
        `
    }

    const columns = [
        // Oculta ID
        { data: 'id', name: 'id', title: 'ID', visible: false, searchable: false },
        { data: 'num_acta', name: 'num_acta', title: 'N° Acta' },
        { data: 'date', name: 'date', title: 'Fecha' },
        { data: 'hour', name: 'hour', title: 'Hora' },
        {
            title: 'Nombre de la Empresa',
            data: 'busine',
            name: 'busine.nombre',
            render: function (data, type, row) {
                if (row.busine && row.busine.nombre) {
                    return row.busine.nombre;
                } else {
                    return 'No hay empresa asociada';
                }
            }
        },
        {
            title: 'Expediente',
            data: 'expedient',
            name: 'expedient.num_expedient',
            render: function (data, type, row) {
                if (row.expedient) {
                    return row.expedient.num_expedient;
                } else {
                    return 'No hay expediente asociado';
                }
            }
        },
        {
            title: 'N° de Guía',
            data: 'guide',
            name: 'guide.num_guia',
            render: function (data, type, row) {
                if (row.guide) {
                    return row.guide.num_guia;
                } else {
                    return 'No hay guía asociada';
                }
            }
        },
        {
            title: 'Acciones',
            searchable: false,
            data: 'id',
            className: 'text-center',
            render: function (data, type, row) {
                if (!row.certtificado_abi) {
                    return buttonsCrud(data);
                } else {
                    return Crud(data);
                }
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
                           
                            });
                            datatables({ columns, url, excel: true })
                        } else {
                            Swal.fire({
                                icon: "error",
                                text: 'Error al generar el Certificado',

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
    act_of_compliances.init();

    $(document).on('click', '.click-btn2', function () {
        let val = $(this).attr('id')
        $(`#certificate-btn-${val}`).trigger('click')
    })

});