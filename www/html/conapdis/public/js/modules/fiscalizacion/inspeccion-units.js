var inspection_units = function () {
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
        let html = '<div class="btn-group" role="group">';
        if (typeof canPermissionSlug === 'function') {
            if (canPermissionSlug(['inspeccion_unit_show'])) html += btnVer(id, url);
            if (canPermissionSlug(['inspeccion_unit_edit'])) html += btnEditar(id, url);
            if (canPermissionSlug(['inspeccion_unit_delete'])) html += btnBorrar(id, url, token);
        } else {
            html += btnVer(id, url) + btnEditar(id, url) + btnBorrar(id, url, token);
        }
        html += '</div>';
        return html;
    }

    const columns = [
        // Oculta ID
        { data: 'id', name: 'id', title: 'ID', visible: false, searchable: false },
        { data: 'name', name: 'name', title: 'Nombre' },
        { data: 'providence_administrative', name: 'providence_administrative', title: 'Providencia Administrativa' },
        { data: 'providence_date', name: 'providence_date', title: 'Fecha de Providencia' },
        { data: 'coordinator_name', name: 'coordinator_name', title: 'Nombre Coordinador' },
        { data: 'type_unit', name: 'type_unit', title: 'Tipo de Unidad' },
        { data: 'country.nombre', name: 'country.nombre', title: 'País' },
        { data: 'state.nombre', name: 'state.nombre', title: 'Estado' },
        { 
            data: 'municipality', 
            name: 'municipality', 
            title: 'Municipio',
            render: function(data, type, row) {
                return row.municipality ? row.municipality.nombre : '-';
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
    inspection_units.init();

    $(document).on('click', '.click-btn2', function () {
        let val = $(this).attr('id')
        $(`#certificate-btn-${val}`).trigger('click')
    })

});