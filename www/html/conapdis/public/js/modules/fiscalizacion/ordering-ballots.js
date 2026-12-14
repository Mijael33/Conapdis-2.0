var ordering_ballots = function () {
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



    const btnPdf = (id, url, name = 'Pdf') => `
    <a  class="btn btn-success btn-xs" href="${url}/pdfShow/${id}" target="_blank">
        ${name}
    </a>`

    const buttonsCrud = (id, row) => {
        const pdfBtn = (row && row.guide) ? btnPdf(id, url) : '';
        return `
        <div class="btn-group" role="group">       
            ${pdfBtn}
           

        </div>
        `
    }
    const Crud = (id) => {
        return `
        <div class="btn-group" role="group">
         
        </div>
        `
    }

    const columns = [
        // Oculta ID
        { data: 'id', name: 'id', title: 'ID', visible: false, searchable: false },
        { data: 'num_boleta', name: 'num_boleta', title: 'N° Boleta' },
        {
            title: 'Empresa',
            searchable: false,
            data: 'busine',
            render: function (data, type, row) {
                if (row.busine) {
                    return row.busine.nombre;
                } else {
                    return 'No hay empresa asociada';
                }
            }
        },
        {
            title: 'N° Empresa',
            searchable: false,
            data: 'busine',
            render: function (data, type, row) {
                if (row.busine) {
                    return row.busine.id;
                } else {
                    return 'No hay empresa asociada';
                }
            }
        },
        { data: 'date', name: 'date', title: 'Fecha' },
        { data: 'hour', name: 'hour', title: 'Hora' },
        {
            title: 'Expediente',
            searchable: false,
            data: 'expedient',
            render: function (data, type, row) {
                if (row.expedient) {
                    return row.expedient.num_expedient;
                } else {
                    return 'No hay guía asociada';
                }
            }
        },
        {
            title: 'N° de Guía',
            searchable: false,
            data: 'guide',
            render: function (data, type, row) {

                if (row.guide) {
                    return row.guide.id;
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
                    return buttonsCrud(data,row);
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
    ordering_ballots.init();

    $(document).on('click', '.click-btn2', function () {
        let val = $(this).attr('id')
        $(`#certificate-btn-${val}`).trigger('click')
    })

});