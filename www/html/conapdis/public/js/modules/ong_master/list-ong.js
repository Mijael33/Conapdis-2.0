var ong = function () {
    var formCRUD = ''
    var formCRUDattendance = $('#form-ong');
    var formResponsible = $('#form-responsible');
    var formCRUDBeneficiary = $('#formBeneficiary');
    var formCRUDDocumentation = $('#form-documentation');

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


    /* const Crud = (id) => {
        return `
        <div class="btn-group" role="group">
            ${btnVer(id, url)}
            ${btnEditar(id, url)}
            ${btnBorrar(id, url, token)}
        </div>
        `
    } */
    const Crud = (id) => {
        return `
        <div class="btn-group" role="group">
            ${btnVer(id, url)}
            ${btnBorrar(id, url, token)}
        </div>
        `
    }


    $('#btnSaveOng').on('click', function (e) {
        if (metodo == 'show') {
            habilitarTab('tab-responsible')
            showTab(2)
        } else {
            formCRUD = $('#form-ong');
            validationData = generateValidationData(formCRUD)
            setJQueryValidate(validationData);

            if (formCRUDattendance.valid()) {
                e.preventDefault();
                formCRUDattendance.ajaxSubmit({
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    url: url,
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function (response) {
                        if (response.success) {
                            var data = response.data;
                            habilitarTab('tab-responsible')
                            showTab(2)
                            $('#id').val(data.id)
                            $('.ong_id').val(data.id)
                            $('#razon_social_ong').val(data.name)

                            Swal.fire({
                                title: 'Registro Organizaciones Sociales',
                                text: 'Organizaciones Sociales Actualizada con Éxito',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            });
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
        }
    });


    $('#btnSaveResponsibleOng').on('click', function (e) {
        if (metodo == 'show') {
            habilitarTab('tab-beneficiary')
            initTableBeneficiary(id_ong)
            showTab(3)
        } else {
            formCRUD = $('#form-responsible');
            validationData = generateValidationData(formCRUD)
            setJQueryValidate(validationData);
        }

    });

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
                        console.log(response)
                        initTableBeneficiary(response.data.ong_id)
                        if (response.success) {
                            Swal.fire({
                                title: 'Responsable Organizaciones Sociales',
                                text: 'Datos guardados Correctamente',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            });

                            habilitarTab('tab-helps')
                            showTab(3)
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
        })
    });

    /* save code quotes */
    $('#addBeneficiary').on('click', function (e) {
        if (formCRUDBeneficiary.valid()) {
            e.preventDefault();
            formCRUDBeneficiary.ajaxSubmit({
                headers: {
                    'X-CSRF-TOKEN': token
                },
                url: url + '/store_tab_beneficiary',
                type: 'POST',
                data: $(this).serialize(),
                success: function (response) {
                    initTableBeneficiary(response.data.ong_id)
                    $("#btn-neneficiary-next").prop("disabled", false);
                    if (response.success) {
                        formReset('#' + formCRUDBeneficiary.attr('id'));
                        Swal.fire({
                            title: 'Registro Beneficiario',
                            text: 'Datos Guardados Correctamente',
                            icon: 'success',
                            confirmButtonText: 'Aceptar'
                        });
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

    /* save code documentation ong */
    $('#btnSaveDocumentation').on('click', function (e) {
        if (formCRUDDocumentation.valid()) {
            e.preventDefault();
            formCRUDDocumentation.ajaxSubmit({
                headers: {
                    'X-CSRF-TOKEN': token
                },
                url: url + '/store_tab_documentation',
                type: 'POST',
                data: $(this).serialize(),
                success: function (response) {
                    if (response.success) {
                        formReset('#' + formCRUDDocumentation.attr('id'));

                        Swal.fire({
                            title: 'Registro de Documentos',
                            showDenyButton: false,
                            showCancelButton: false,
                            confirmButtonText: "Aceptar",
                            denyButtonText: `Don't save`
                        }).then((result) => {
                            if (result.isConfirmed) {
                                formReset('#form-ong');
                                showTab(1)
                            }
                        });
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
    $('.ong').on('change', function () {
        var val = $(this).val();
        var filecombox = $(this).attr('data-value')
        var endpoint = $(this).attr('data-endpoint')

        $.LoadingOverlay("show");
        $.ajax({
            dataType: "json",
            url: url + '/' + endpoint + '/' + val,
            success: function (datos) {

                $('.' + filecombox).empty();
                $('.' + filecombox).append('<option value=" ">Seleccione...</option>');

                for (var i = 0; i < datos.length; i++) {
                    $('.' + filecombox).append('<option value="' + datos[i].id + '">' + datos[i].nombre + '</option>');
                };
            } //fin de success
        });
        $.LoadingOverlay("hide");
    })
    $('#rif').on('blur', function () {
        // No ejecutar validaciones si el campo es solo lectura o está deshabilitado
        if ($(this).is('[readonly]') || $(this).is(':disabled')) {
            return;
        }
        // En modo edición/visualización no validar RIF ni limpiar el campo
        if (typeof metodo !== 'undefined' && metodo !== 'save') {
            return;
        }

        var campo = $(this).attr('id');
        var valor = $(this).val();
        if (valor) {
            $.ajax({
                url: '/ong/verificar',
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': token },
                data: {
                    campo: campo,
                    valor: valor
                },
                success: function (response) {
                    if (response.existe) {
                        var mensaje = ''
                        if (campo == 'rif') {
                            mensaje = 'Este rif ' + valor + ' ya se encuentra registrado'
                        }

                        Swal.fire({
                            title: "Advertencia!",
                            text: mensaje,
                            icon: "warning"
                        });

                        $('#' + campo).val('');
                    }
                }
            });
        } else {
            // Solo advertir si estamos en creación (metodo == 'save') y el campo es editable
            if (!(typeof metodo !== 'undefined' && metodo !== 'save')) {
                Swal.fire({
                    title: "Advertencia!",
                    text: 'El Rif es Obligatorio',
                    icon: "warning",
                    customClass: {
                        icon: 'centered-icon' // Clase para el icono
                    }
                });
            }
        }

    });
    $('#btnSaveHelp').on('click', function () {  
        var tipo_ayuda_tecnica_id = $('#addhelp').val();
        var ong_id = $('.ong_id').val();
        var help_id = $('#help_edit_id').val();
        
        if (!tipo_ayuda_tecnica_id) {
            Swal.fire("Advertencia", "Debe seleccionar un tipo de ayuda técnica.", "warning");
            return;
        }
        
        if (!ong_id) {
            Swal.fire("Advertencia", "No se encontró el ID de la ONG.", "warning");
            return;
        }
        
        $.LoadingOverlay("show");
        
        var urlHelp = help_id ? '/ong/help/' + help_id : '/ong/add_help';
        var type = help_id ? 'PUT' : 'POST';
        var data = {
            tipo_ayuda_tecnica_id: tipo_ayuda_tecnica_id,
            ong_id: ong_id
        };
        
        $.ajax({
            url: urlHelp,
            type: type,
            headers: { 'X-CSRF-TOKEN': token },
            data: data,
            success: function (response) {
                if (response.success) {
                    $('#help_edit_id').val('');
                    $('#addhelp').val('');
                    $('#btnSaveHelp').text('Guardar Ayuda Técnica');
                    var mensaje = help_id ? "Ayuda técnica actualizada correctamente." : "Ayuda técnica guardada correctamente.";
                    Swal.fire("Guardado", mensaje, "success");
                    $("#btn-documentation-next").prop("disabled", false);
                    initTableHelps(response.data.ong_id);
                    llenarselect(response.data.ong_id);
                } else {
                    Swal.fire("Error", "No se pudo guardar la ayuda técnica.", "error");
                }
            },
            error: function(xhr, status, error) {
                Swal.fire("Error", "Ocurrió un error al guardar la ayuda técnica.", "error");
            },
            complete: function() {
                $.LoadingOverlay("hide");
            }
        });
    });
    function llenarselect(ong_id) {
        $.LoadingOverlay("show");
        $.ajax({
            dataType: "json",
            url: url + '/get_help_by_ong_select/' + ong_id,
            success: function (datos) {
                $('#technical_help_id').empty();
                $('#technical_help_id').append('<option value=" ">Seleccione...</option>');
                for (var i = 0; i < datos.length; i++) {
                    $('#technical_help_id').append('<option value="' + datos[i].id + '">' + datos[i].valor + '</option>');
                };
            } //fin de success
        });
        $.LoadingOverlay("hide");
    }
    var initTableBeneficiary = function (ong_id) {

        var urlBeneficiary = url + '/get_beneficiary_ong/' + ong_id;


        const columns = [

            { data: 'id', name: 'id', title: 'id' },
            { data: 'first_name', name: 'first_name', title: 'Nombre' },
            { data: 'last_name', name: 'last_name', title: 'Apellido' },
            { data: 'birthdate', name: 'birthdate', title: 'Fecha de Nacimiento' },
            { data: 'certificate_number', name: 'certificate_number', title: 'N° Certificado' },
            {
                "targets": -1,
                "title": "Acción",
                "data": null,
                visible: (metodo != 'show'),

                render: function (data, type, row, meta) {
                    return '<button id="btEliminar" class="btn btn-light-danger font-weight-bold mr-1 mb-1 btn-sm" data-index="' + meta.row + '"><i class="fa fa-trash"></i></button>';
                }
            }
        ];

        customDatatables({
            element: '#table-beneficiary',
            columns: columns,
            url: urlBeneficiary,
            excel: true
        });

        var oTable = $('#table-beneficiary').dataTable();

        $('#table-beneficiary tbody').on('click', '#btEditar, #btEliminar', function (e) {
            var index = $(this).data('index');
            var data = oTable.DataTable().row(index).data();

            if (this.id == "btEliminar") {
                Swal.fire({
                    title: "Eliminar Beneficiario",
                    text: "Esta seguro que desea Eliminar al Beneficiario?",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Si, Eliminar!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': token
                            },
                            type: "DELETE",
                            url: url + "/delete_beneficiary/" + data.id,
                            success: function () {
                                // Remover la fila eliminada
                                oTable.DataTable().row(index).remove().draw();
                            },
                            error: function () {
                                Swal.fire({ icon: 'error', text: 'No se pudo eliminar el beneficiario.' });
                            }
                        });
                    }
                });
            }
        });
    };

    var initTableHelps = function (ong_id) {
        var helps = url + '/get_help_by_ong/' + ong_id;

        const columns = [
            { data: 'id', name: 'id', title: 'id' },
            { data: 'valor', name: 'valor', title: 'Herramientas y Dispositivo Técnico' },
            { data: 'tipo_ayuda_tecnica_id', name: 'tipo_ayuda_tecnica_id', title: 'tipo_ayuda_tecnica_id', visible: false },
            {
                data: null,
                title: 'Acciones',
                orderable: false,
                searchable: false,
                render: function (data, type, row, meta) {
                    return `
                        <button class="btn btn-warning btn-sm btn-edit-help" data-id="${row.id}" type="button" title="Editar">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button class="btn btn-danger btn-sm btn-delete-help" data-id="${row.id}" type="button" title="Eliminar">
                            <i class="fa fa-trash"></i>
                        </button>
                    `;
                }
            }
        ];
        if ($.fn.DataTable.isDataTable('#table-help')) {
            $('#table-help').DataTable().destroy();
        }
        $('#table-help').empty();
        var table = $('#table-help').DataTable({
            processing: true,
            serverSide: false,
            ajax: {
                url: helps,
                type: 'GET',
                dataSrc: ''
            },
            columns: columns,
            responsive: true,
            language: {
                url: '/js/datatables-es.json'
            },
            drawCallback: function() {
                setTimeout(function() {
                    asignarEventosHelp();
                }, 100);
            }
        });
        return table;
    }
    function asignarEventosHelp() {
        $(document).off('click', '.btn-delete-help').on('click', '.btn-delete-help', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var id = $(this).data('id');
            Swal.fire({
                title: "Eliminar Ayuda Técnica",
                text: "¿Está seguro que desea eliminar este registro?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/ong/help/' + id,
                        type: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': token },
                        success: function (response) {
                            if (response.success) {
                                $('#table-help').DataTable().ajax.reload();
                                Swal.fire("Eliminado", "El registro ha sido eliminado.", "success");
                            } else {
                                Swal.fire("Error", "No se pudo eliminar el registro.", "error");
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire("Error", "Ocurrió un error al eliminar el registro.", "error");
                        }
                    });
                }
            });
        });
        $(document).off('click', '.btn-edit-help').on('click', '.btn-edit-help', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var id = $(this).data('id');
            $.ajax({
                url: '/ong/help/' + id,
                type: 'GET',
                success: function (response) {
                    if (response.data) {
                        $('#addhelp').val(response.data.tipo_ayuda_tecnica_id).trigger('change');
                        $('#help_edit_id').val(response.data.id);
                        $('#btnSaveHelp').text('Actualizar Ayuda Técnica');
                        Swal.fire("Cargado", "Datos cargados para edición.", "info");
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire("Error", "No se pudieron cargar los datos para editar.", "error");
                }
            });
        });
    }
    $(document).ready(function () {
        asignarEventosHelp();
    });
    $('.continuenext').on('click', function () {
        var numberTab = $(this).attr('data-numbertab');
        var tab = $(this).attr('data-tab');
        habilitarTab(tab)
        showTab(numberTab)
        if (metodo != 'save') {
            initTableHelps(id_ong)
        }
    })
    function habilitarTab(idTab) {
        $(`#${idTab} a`).removeClass('disabled');
    }
    $('#type_rif_id').change(function () {
        var selectedType = $(this).val();
        var rifField = $('#rif');
        rifField.val(rifField.val().replace(/[^0-9]/g, '').replace(/^[A-Za-z]-/, ''));
        if (selectedType === '4') {
            rifField.val('V-' + rifField.val());
        } else if (selectedType === '5') {
            rifField.val('J-' + rifField.val());
        } else if (selectedType === '6') {
            rifField.val('G-' + rifField.val());
        } else if (selectedType === '7') {
            rifField.val('J-' + rifField.val());
        }
    });
    $('#email_beneficiary').on('blur', function () {
        var campo = $(this).attr('id');
        var valor = $(this).val();
        if (valor) {
            $.ajax({
                url: '/ong/verificar_beneficiary',
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': token },
                data: {
                    campo: campo,
                    valor: valor
                },
                success: function (response) {
                    if (response.existe) {
                        Swal.fire({
                            title: "Advertencia!",
                            text: 'Este Email ' + valor + ' ya se encuentra registrado',
                        });
                        $('#' + campo).val('');
                    }
                }
            });
        }
    });
    $('#identity_card_benef').on('blur', function () {
        var campo = $(this).attr('id');
        var valor = $(this).val();
        if (valor) {
            $.ajax({
                url: '/ong/verificar_identity_card_pcd',
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': token },
                data: {
                    campo: campo,
                    valor: valor
                },
                success: function (response) {
                    if (response.data == null) {
                        Swal.fire({
                            title: "Advertencia!",
                            html: 'El Beneficiario que está ingresando no está <strong>CERTIFICADO</strong> en nuestro sistema, por favor dirigirse a la oficina de Conapdis a tramitar ese proceso.',
                        });
                        $('#' + campo).val('');
                    } else {
                        const form = document.getElementById('formBeneficiary');
                        const data = response.data
                        populateForm(form, data)
                    }
                }
            });
        }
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
    ong.init();

    $(document).on('click', '.click-btn2', function () {
        let val = $(this).attr('id')
        $(`#certificate-btn-${val}`).trigger('click')
    })

});