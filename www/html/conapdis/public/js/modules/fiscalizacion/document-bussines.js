var economicActivies = function () {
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


    const Crud = (id) => {
        return `
        <div class="btn-group" role="group">
            ${btnVer(id, url)}
            ${btnEditar(id, url)}
            ${btnBorrar(id, url, token)}
        </div>
        `
    }

    const columns = [
        { data: 'id', name: 'id', title: 'id' },
        {
            data: 'busine', name: 'busine', title: 'Empresa', className: 'text-center',
            render: function (data, type, row, meta) {
                if (row.busine) {
                    return row.busine.nombre
                } else {
                    return ''
                }

            }
        },
        { data: 'status', name: 'status', title: 'Status' },
        { data: 'registration_date', name: 'registration_date', title: 'Fecha de Registro' },
        {
            data: 'document_requirement', name: 'document_requirement', title: 'Doc. Requerido', className: 'text-center',
            render: function (data, type, row, meta) {
                if (row.document_requirement) {
                    return row.document_requirement.title
                } else {
                    return ''
                }

            }
        },
        {
            data: 'file', name: 'file', title: 'Archivo', className: 'text-center',
            render: function (data, type, row, meta) {
                /* let urlArray = row.file.split('/');;
                let nuevaUrl = urlArray.slice(1).join('/');
                console.log(nuevaUrl, row.file);  */
                if (row.file && row.file.original_url) {
                    return '<a href="' + row.file.original_url + '" target="_blank">Archivo</a>';
                } else {
                    return '';
                }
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
    economicActivies.init();

    $(document).on('click', '.click-btn2', function () {
        let val = $(this).attr('id')
        $(`#certificate-btn-${val}`).trigger('click')
    })

});