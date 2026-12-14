var inspection_request = function () {
    var formCRUD = $('#formInspector');

    const validationData = generateValidationData('#formInspector')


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

    const btnPdf = (id, url, name = 'Ver PDF') => `
    <a  class="btn btn-primary btn-xs" href="${url}/pdfShow/${id}" target="_blank">
        ${name}
    </a>`

    const asignedInspector = (id, name = 'Asignar Fiscal', hasInspector = false) => {
        // Verificar si el usuario es un inspector
        if (userRole === 'inspector') {
            return '';
        }
        
        if (hasInspector) {
            return `
            <a class="btn btn-info btn-xs" id="viewInspector" data-val="${id}">
                Ver Fiscal
            </a>`;
        }
        
        return `
        <a class="btn btn-success btn-xs" id="asignedInspector" data-val="${id}">
            ${name}
        </a>`;
    }

    const Crud = (id, row) => {
        let buttons = `
        <div class="btn-group" role="group">
            ${asignedInspector(id, 'Asignar Fiscal', row.inspector ? true : false)}
            ${btnPdf(id, url)}`;
            
        // Solo mostrar botones de editar y borrar si el usuario NO es un inspector
        /* if (userRole !== 'inspector') {
            buttons += `
            ${btnEditar(id, url)}
            ${btnBorrar(id, url, token)}`;
        } */
        
        buttons += `
        </div>`;
        
        return buttons;
    }

    const columns = [
        // Oculta ID
        { data: 'id', name: 'id', title: 'ID', visible: false, searchable: false },
        {
            data: 'bussine', name: 'bussine.nombre', title: 'Empresa', className: 'text-center',
            searchable: true,
            render: function (data, type, row, meta) {
                if (row.bussine) {
                    return row.bussine.nombre
                } else {
                    return ''
                }
            }
        },
        {
            data: 'inspector', name: 'inspector.user.first_name', title: 'Fiscal', className: 'text-center',
            searchable: true,
            render: function (data, type, row, meta) {
                if (row.inspector && row.inspector.user) {
                    return row.inspector.user.first_name + ' ' + row.inspector.user.last_name
                } else {
                    return 'No asignado'
                }
            }
        },
        {
            data: 'inspection_unit', name: 'inspection_unit.name', title: 'Unidad de Inspección',
            searchable: true,
            render: function (data, type, row, meta) {
                if (row.inspection_unit) {
                    return row.inspection_unit.name
                } else {
                    return ''
                }

            }
        },
        {
            data: 'country', name: 'country.nombre', title: 'País',
            searchable: true,
            render: function (data, type, row, meta) {
                if (row.country) {
                    return row.country.nombre
                } else {
                    return ''
                }

            }
        },
        {
            data: 'state', name: 'state.nombre', title: 'Estado',
            searchable: true,
            render: function (data, type, row, meta) {
                if (row.state) {
                    return row.state.nombre
                } else {
                    return ''
                }

            }
        },
        {
            data: 'municipality', name: 'municipality.nombre', title: 'Municipio',
            searchable: true,
            render: function (data, type, row, meta) {
                if (row.municipality) {
                    return row.municipality.nombre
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
                return Crud(data, row);
            }
        }
    ];

    $(document).on('click', '#asignedInspector', function (e) {
        let inspection_id = $(this).attr('data-val')
        $('#inspection_request_id').val(inspection_id)
        $('#modalInspector').modal('show');
    })

    $(document).on('click', '#viewInspector', function (e) {
        let inspection_id = $(this).attr('data-val')
        $.LoadingOverlay("show");
        $.ajax({
            url: url + '/getUserEdit',
            type: 'GET',
            data: { inspection_id: inspection_id },
            success: function(response) {
                if (response) {
                    $('#modalViewInspector').modal('show');
                    $('#inspection_id').val(inspection_id);
                    $('#inspectorName').text(response.first_name + ' ' + response.last_name);
                    $('#inspectorEmail').text(response.email);
                    $('#inspectorPhone').text(response.phone || 'No disponible');
                    $('#inspectorState').text(response.state ? response.state.nombre : 'No disponible');
                    $('#inspectorMunicipality').text(response.municipality ? response.municipality.nombre : 'No disponible');
                }
            },
            complete: function() {
                $.LoadingOverlay("hide");
            }
        });
    })

    // Evento para cerrar la modal modalViewInspector desde JS
    $(document).on('click', '.close-modal-inspector', function (e) {
        $('#modalViewInspector').modal('hide');
    });

    $(document).on('click', '.closeInspector', function (e) {
        $('#modalInspector').modal('hide');
    })

    //CÓDIGO SELECT DEPENDIENTES
    $('#state_id').on('change', function () {
        var val = $(this).val();
        var filecombox = $(this).attr('data-value')
        var endpoint = $(this).attr('data-endpoint')

        $.LoadingOverlay("show");
        $.ajax({
            dataType: "json",
            url: url + '/' + endpoint + '/' + val,
            success: function (datos) {

                if (datos.length == 0) {

                }
                $('#' + filecombox).empty();
                $('#' + filecombox).append('<option value="">Seleccione...</option>');
                for (var i = 0; i < datos.length; i++) {
                    $('#' + filecombox).append('<option value="' + datos[i].id + '">' + datos[i].nombre + '</option>');
                };
            } //fin de success
        });
        $.LoadingOverlay("hide");
    })

    $('#municipality_id').on('change', function (e) {
        var state_id = $('#state_id').val();
        var municipality_id = $('#municipality_id').val();
        var filecombox = $(this).attr('data-value')
        var endpoint = $(this).attr('data-endpoint')
        var dataToSend = {
            state: state_id,
            municipality: municipality_id,
            // Agrega más valores según sea necesario
        };
        $.LoadingOverlay("show");
        $.ajax({
            dataType: "json",
            url: url + '/' + endpoint, // Quita el 'val' del URL
            data: dataToSend,
            type: 'POST', // O 'GET' si es necesario
            headers: {
                'X-CSRF-TOKEN': token
            },
            success: function (datos) {

                $('#' + filecombox).empty();
                $('#' + filecombox).append('<option value="">Seleccione...</option>');
                for (var i = 0; i < datos.length; i++) {
                    $('#' + filecombox).append('<option value="' + datos[i].id + '">' + datos[i].first_name + '</option>');
                };
            }

        });
        $.LoadingOverlay("hide");
    });

    /* save asigned inspector */
    $('.asigned-inspector').on('click', function (e) {
        if (formCRUD.valid()) {
            e.preventDefault();
            formCRUD.ajaxSubmit({
                headers: {
                    'X-CSRF-TOKEN': token
                },
                url: url + '/save_inspector',
                type: 'POST',
                data: $(this).serialize(),
                success: function (response) {
                    if (response.success) {
                        var data = response.data;
                        Swal.fire({
                            title: 'Asignación de Fiscal',
                            text: 'El Registro ha sido Procesado con Éxito, a la espera de ser aprobado.',
                            confirmButtonText: 'Aceptar'
                        });
                        $('#modalInspector').modal('hide');
                        $('#state_id').val('')
                        $('#municipality_id').val('')
                        $('#user_id').val('')
                        datatables({ columns, url, excel: true })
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

    $(document).on('click', '#removeInspector', function (e) {
        let inspection_id = $('#inspection_id').val();
        Swal.fire({
            title: '¿Estás seguro?',
            text: "¿Deseas quitar la asignación del fiscal?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, quitar asignación',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.LoadingOverlay("show");
                $.ajax({
                    url: url + '/removeInspector',
                    type: 'POST',
                    data: { 
                        inspection_id: inspection_id,
                        _token: token 
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire(
                                '¡Eliminado!',
                                'La asignación ha sido eliminada.',
                                'success'
                            );
                            $('#modalViewInspector').modal('hide');
                            datatables({ columns, url, excel: true });
                        }
                    },
                    complete: function() {
                        $.LoadingOverlay("hide");
                    }
                });
            }
        });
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
    inspection_request.init();

    $(document).on('click', '.click-btn2', function () {
        let val = $(this).attr('id')
        $(`#certificate-btn-${val}`).trigger('click')
    })

});