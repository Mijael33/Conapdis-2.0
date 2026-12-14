var ong = function () {
    // Agregar estilos CSS para validación
    var validationStyles = `
        <style>
            .is-invalid {
                border-color: #dc3545 !important;
                box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
            }
            .is-valid {
                border-color: #28a745 !important;
                box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25) !important;
            }
            .help-block-error {
                color: #dc3545 !important;
                font-size: 0.875rem !important;
                margin-top: 0.25rem !important;
                display: block !important;
            }
            .form-group.has-error .form-control {
                border-color: #dc3545 !important;
            }
        </style>
    `;
    $('head').append(validationStyles);
    
    var formCRUD = ''
    var formCRUDattendance = $('#form-ong');
    var formResponsible = $('#form-responsible');
    var formCRUDBeneficiary = $('#formBeneficiary');
    var formCRUDDocumentation = $('#form-documentation');


    var validationData = ''


    var setJQueryValidate = function (validationData) {
        formCRUDattendance.validate({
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

    var rifVerificarTimer = null;
    var rifVerificarXhr = null;

    function puedeValidarRif() {
        var $rif = $('#rif');
        if (!$rif.length) {
            return false;
        }
        if ($rif.is('[readonly]') || $rif.is(':disabled')) {
            return false;
        }
        if (typeof metodo !== 'undefined' && metodo !== 'save') {
            return false;
        }
        return true;
    }

    function rifEstaCompleto(valor) {
        return /^[A-Za-z]-\d{8,9}$/.test((valor || '').trim());
    }

    function mostrarRifDuplicado(valor) {
        Swal.fire({
            title: 'Advertencia!',
            text: 'Este rif ' + valor + ' ya se encuentra registrado',
            icon: 'warning'
        });
        $('#rif').val('').removeData('rif-prefix');
    }

    function verificarRifDuplicado(valor) {
        if (!puedeValidarRif()) {
            return;
        }
        valor = (valor || '').trim();
        if (!rifEstaCompleto(valor)) {
            return;
        }

        if (rifVerificarXhr && rifVerificarXhr.readyState !== 4) {
            rifVerificarXhr.abort();
        }

        rifVerificarXhr = $.ajax({
            url: '/ong/verificar',
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': token },
            data: {
                campo: 'rif',
                valor: valor,
                exclude_id: $('#id').val() || ''
            },
            success: function (response) {
                if (response.existe) {
                    mostrarRifDuplicado(valor);
                }
            },
            error: function (_xhr, status) {
                if (status === 'abort') {
                    return;
                }
            }
        });
    }

    // Proteger el campo RIF en modo edición/solo lectura
    $('#rif').on('blur.ongGuard', function (e) {
        if (!puedeValidarRif()) {
            e.stopImmediatePropagation();
            return false;
        }
    });

    let currentTab = 1; // Inicialmente en el primer tab

    function showTab(tab) {
        console.log('Intentando mostrar tab:', tab);
        
        // Remover clase active de todos los tabs
        $('.nav-tabs .nav-link').removeClass('active');
        $('.tab-pane').removeClass('show active');
        
        // Activar el tab específico
        $('a[href="#kt_tab_pane_' + tab + '"]').addClass('active').tab('show');
        $('#kt_tab_pane_' + tab).addClass('show active');
        
        currentTab = tab;
        console.log('Tab actual:', currentTab, 'Tab solicitado:', tab);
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
                        console.log('Respuesta del servidor:', response);
                        if (response.success) {
                            var data = response.data;
                            habilitarTab('tab-responsible')
                            
                            $('#id').val(data.id)
                            $('.ong_id').val(data.id)
                            $('#razon_social_ong').val(data.name)

                            Swal.fire({
                                title: 'Registro ONG',
                                text: 'ONG Registrada con Éxito',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    showTab(2)
                                }
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: 'Error al guardar la ONG',
                                icon: 'error',
                                confirmButtonText: 'Aceptar'
                            });
                        }

                    },
                    error: function (error) {
                        console.error('Error en la petición:', error);
                        Swal.fire({
                            title: 'Error',
                            text: 'Error al guardar la ONG',
                            icon: 'error',
                            confirmButtonText: 'Aceptar'
                        });
                    },
                    beforeSend: function () {
                        $.LoadingOverlay("show");
                    }, complete: function () {
                        $.LoadingOverlay("hide");
                    }
                });
            } else {
                console.log('Formulario no válido');
            }

        }

    });

    $('#btnSaveResponsibleOng').on('click', function (e) {
        if (metodo == 'show') {
            habilitarTab('tab-helps')
            showTab(4)
        } else {
            formCRUD = $('#form-responsible');
            validationData = generateValidationData(formCRUD)
            setJQueryValidate(validationData);

            if (formResponsible.valid()) {
                e.preventDefault();
                formResponsible.ajaxSubmit({
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    url: url + '/store_tab_responsible',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function (response) {
                        console.log('Respuesta del servidor:', response)
                        if (response.success) {
                            Swal.fire({
                                title: 'Responsable ONG',
                                text: 'Datos guardados Correctamente',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    habilitarTab('tab-helps')
                                    showTab(3)
                                }
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: 'Error al guardar el responsable',
                                icon: 'error',
                                confirmButtonText: 'Aceptar'
                            });
                        }
                    },
                    error: function (error) {
                        console.error('Error en la petición:', error);
                        Swal.fire({
                            title: 'Error',
                            text: 'Error al guardar el responsable',
                            icon: 'error',
                            confirmButtonText: 'Aceptar'
                        });
                    },
                    beforeSend: function () {
                        $.LoadingOverlay("show");
                    }, complete: function () {
                        $.LoadingOverlay("hide");
                    }
                });
            } else {
                console.log('Formulario no válido');
            }
        }

    });





    /* save code quotes */
    $('#addBeneficiary').on('click', function (e) {
        e.preventDefault();
        
        // Verificar que estamos en el tab correcto (beneficiarios)
        if (!$('#kt_tab_pane_4').hasClass('active')) {
            console.error('No estamos en el tab de beneficiarios');
            return;
        }
        
        // Verificar que el ong_id esté establecido
        var ongId = $('.ong_id').val() || $('#ong_id').val();
        if (!ongId) {
            Swal.fire({
                title: 'Error',
                text: 'No se encontró el ID de la ONG. Por favor, complete primero el registro de la ONG.',
                icon: 'error',
                confirmButtonText: 'Entendido'
            });
            return;
        }
        
        // Establecer el ong_id en el formulario si no está
        if (!$('#formBeneficiary input[name="ong_id"]').val()) {
            $('#formBeneficiary input[name="ong_id"]').val(ongId);
        }
        
        // Validar formulario manualmente
        var isValid = true;
        var requiredFields = $('#formBeneficiary input[required], #formBeneficiary select[required]');
        var firstInvalidField = null;
        
        requiredFields.each(function() {
            var field = $(this);
            var value = field.val();
            
            if (!value || value.trim() === '') {
                field.addClass('is-invalid').removeClass('is-valid');
                isValid = false;
                if (!firstInvalidField) {
                    firstInvalidField = field;
                }
            } else {
                field.addClass('is-valid').removeClass('is-invalid');
            }
        });
        
        // Validar email si existe
        var emailField = $('#formBeneficiary input[name="email"]');
        if (emailField.length && emailField.val()) {
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailField.val())) {
                emailField.addClass('is-invalid').removeClass('is-valid');
                isValid = false;
                if (!firstInvalidField) {
                    firstInvalidField = emailField;
                }
            }
        }
        
        if (isValid) {
            // Asegurar que estamos capturando el formulario correcto
            var beneficiaryForm = $('#kt_tab_pane_4 #formBeneficiary');
            if (beneficiaryForm.length === 0) {
                console.error('Formulario de beneficiario no encontrado');
                return;
            }
            
            // Log de los datos que se van a enviar
            var formData = beneficiaryForm.serialize();
            var formArray = beneficiaryForm.serializeArray();
            console.log('Datos del formulario a enviar:', formData);
            console.log('Datos del formulario como objeto:', formArray);
            console.log('ONG ID:', ongId);
            
            // Verificar que estamos en el formulario correcto
            console.log('Formulario actual:', beneficiaryForm.length);
            console.log('Campos del formulario:', beneficiaryForm.find('input[name="identity_card"]').length);
            
            beneficiaryForm.ajaxSubmit({
                headers: {
                    'X-CSRF-TOKEN': token
                },
                url: url + '/store_tab_beneficiary',
                type: 'POST',
                data: formData,
                success: function (response) {
                    console.log('Respuesta del servidor:', response);
                    initTableBeneficiary(response.data.ong_id)
                    $("#btn-neneficiary-next").prop("disabled", false);
                    if (response.success) {
                        formReset('#kt_tab_pane_4 #formBeneficiary');
                        Swal.fire({
                            title: 'Registro Beneficiario',
                            text: 'Datos Guardados Correctamente',
                            icon: 'success',
                            confirmButtonText: 'Aceptar'
                        });
                    }
                },
                error: function (error) {
                    console.error('Error en la petición:', error);
                    console.error('Respuesta del servidor:', error.responseText);
                    Swal.fire({
                        title: 'Error',
                        text: 'Error al guardar el beneficiario',
                        icon: 'error',
                        confirmButtonText: 'Aceptar'
                    });
                },
                beforeSend: function () {
                    $.LoadingOverlay("show");
                }, complete: function () {
                    $.LoadingOverlay("hide");
                }
            });
        } else {
            // Mostrar mensaje de error si el formulario no es válido
            Swal.fire({
                title: 'Campos Requeridos',
                text: 'Por favor complete todos los campos obligatorios marcados en rojo',
                icon: 'warning',
                confirmButtonText: 'Entendido'
            });
            
            // Hacer scroll al primer campo con error
            if (firstInvalidField) {
                $('html, body').animate({
                    scrollTop: firstInvalidField.offset().top - 100
                }, 500);
                firstInvalidField.focus();
            }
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
                                window.location.href = '/login';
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
                //$('.' + filecombox).val(parseInt(val));
            } //fin de success
        });
        $.LoadingOverlay("hide");
    })
    $('#rif')
        .off('input.rifVerificar blur.rifVerificar')
        .on('input.rifVerificar', function () {
            if (!puedeValidarRif()) {
                return;
            }
            clearTimeout(rifVerificarTimer);
            rifVerificarTimer = setTimeout(function () {
                var valorActual = $('#rif').val().trim();
                if (rifEstaCompleto(valorActual)) {
                    verificarRifDuplicado(valorActual);
                }
            }, 450);
        })
        .on('blur.rifVerificar', function () {
            if (!puedeValidarRif()) {
                return;
            }
            var valor = $(this).val().trim();
            clearTimeout(rifVerificarTimer);
            if (valor) {
                verificarRifDuplicado(valor);
            } else if (typeof metodo !== 'undefined' && metodo === 'save') {
                Swal.fire({
                    title: 'Advertencia!',
                    text: 'El Rif es Obligatorio',
                    icon: 'warning',
                    customClass: {
                        icon: 'centered-icon'
                    }
                });
            }
        });
    $('#addhelp').on('change', function () {
        var specific_id = $('#addhelp').val();
        var ong_id = $('#ong_id4').val();
        const selectedOption = $(this).find('option:selected');
        const help_id = selectedOption.data('specific');
        if (specific_id && ong_id && help_id) {
            $.LoadingOverlay("show");
            $.ajax({
                url: '/ong/add_help',
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': token },
                data: {
                    specific_id: specific_id,
                    help_id: help_id,
                    ong_id: ong_id
                },
                success: function (response) {
                    if (response.success) {
                        $("#btn-documentation-next").prop("disabled", false);
                        initTableHelps(response.data.ong_id)
                        llenarselect(response.data.ong_id)
                    }
                }
            });
            $.LoadingOverlay("hide");
        }

    })

    // Función para guardar ayuda técnica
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
        
        var url = help_id ? '/ong/help/' + help_id : '/ong/add_help';
        var type = help_id ? 'PUT' : 'POST';
        var data = {
            tipo_ayuda_tecnica_id: tipo_ayuda_tecnica_id,
            ong_id: ong_id
        };
        console.log(url, type, data)
        $.ajax({
            url: url,
            type: type,
            headers: { 'X-CSRF-TOKEN': token },
            data: data,
            success: function (response) {
                console.log('Respuesta guardar:', response);
                if (response.success) {
                    // Limpiar formulario
                    $('#help_edit_id').val('');
                    $('#addhelp').val('');
                    $('#btnSaveHelp').text('Guardar Ayuda Técnica');
                    
                    // Mensaje de éxito
                    var mensaje = help_id ? "Ayuda técnica actualizada correctamente." : "Ayuda técnica guardada correctamente.";
                    Swal.fire("Guardado", mensaje, "success");
                    
                    // Habilitar siguiente paso
                    $("#btn-documentation-next").prop("disabled", false);
                    
                    // Recargar tabla y select
                    initTableHelps(response.data.ong_id);
                    llenarselect(response.data.ong_id);
                } else {
                    Swal.fire("Error", "No se pudo guardar la ayuda técnica.", "error");
                }
            },
            error: function(xhr, status, error) {
                console.error('Error al guardar:', error);
                Swal.fire("Error", "Ocurrió un error al guardar la ayuda técnica.", "error");
            },
            complete: function() {
                $.LoadingOverlay("hide");
            }
        });
    });
    function llenarselect(ong_id) {
        console.log('Llenando select con ong_id:', ong_id);
        $.LoadingOverlay("show");
        $.ajax({
            dataType: "json",
            url: url + '/get_help_by_ong_select/' + ong_id,
            success: function (datos) {
                console.log('Datos recibidos:', datos);
                $('#technical_help_id').empty();
                $('#technical_help_id').append('<option value="">Seleccione...</option>');
                for (var i = 0; i < datos.length; i++) {
                    $('#technical_help_id').append('<option value="' + datos[i].id + '">' + datos[i].valor + '</option>');
                };
            },
            error: function(xhr, status, error) {
                console.error('Error al cargar datos:', error);
                console.error('Respuesta del servidor:', xhr.responseText);
            }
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

                            success: function (response) {

                                if (response.data.length == 0) {
                                    $(".continuenext").prop("disabled", true);
                                }
                                oTable.DataTable().row(index).remove().draw();
                            },
                            error: function (data) {
                                console.log('Error:', data);
                            }
                        });
                    }
                });



            }
        });

    }
    var initTableHelps = function (ong_id) {
        var helps = url + '/get_help_by_ong/' + ong_id;
        console.log(helps)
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

        // Destruir la tabla si ya existe para evitar duplicados
        if ($.fn.DataTable.isDataTable('#table-help')) {
            $('#table-help').DataTable().destroy();
        }

        // Limpiar el contenido de la tabla
        $('#table-help').empty();

        // Inicializar la tabla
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
                // Asignar eventos después de que se dibuje la tabla
                setTimeout(function() {
                    asignarEventosHelp();
                }, 100);
            }
        });

        return table;
    }

    // Función para asignar eventos a los botones de editar y eliminar
    function asignarEventosHelp() {
        console.log('Asignando eventos a botones help...');
        
        // Evento eliminar - usar delegación de eventos
        $(document).off('click', '.btn-delete-help').on('click', '.btn-delete-help', function (e) {
            e.preventDefault();
            e.stopPropagation();
            
            var id = $(this).data('id');
            console.log('Eliminando help con ID:', id);
            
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
                            console.log('Respuesta eliminar:', response);
                            if (response.success) {
                                // Recargar la tabla
                                $('#table-help').DataTable().ajax.reload();
                                Swal.fire("Eliminado", "El registro ha sido eliminado.", "success");
                            } else {
                                Swal.fire("Error", "No se pudo eliminar el registro.", "error");
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error al eliminar:', error);
                            Swal.fire("Error", "Ocurrió un error al eliminar el registro.", "error");
                        }
                    });
                }
            });
        });

        // Evento editar - usar delegación de eventos
        $(document).off('click', '.btn-edit-help').on('click', '.btn-edit-help', function (e) {
            e.preventDefault();
            e.stopPropagation();
            
            var id = $(this).data('id');
            console.log('Editando help con ID:', id);
            
            $.ajax({
                url: '/ong/help/' + id,
                type: 'GET',
                success: function (response) {
                    console.log('Respuesta editar:', response);
                    if (response.data) {
                        $('#addhelp').val(response.data.tipo_ayuda_tecnica_id).trigger('change');
                        $('#help_edit_id').val(response.data.id);
                        
                        // Cambiar el texto del botón para indicar que está en modo edición
                        $('#btnSaveHelp').text('Actualizar Ayuda Técnica');
                        
                        Swal.fire("Cargado", "Datos cargados para edición.", "info");
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error al cargar datos:', error);
                    Swal.fire("Error", "No se pudieron cargar los datos para editar.", "error");
                }
            });
        });
    }

    // Al cargar por primera vez la página, asignar los eventos (por si la tabla ya está renderizada)
    $(document).ready(function () {
        asignarEventosHelp();
    });
    $('.continuenext').on('click', function () {
        var numberTab = $(this).attr('data-numbertab');
        var tab = $(this).attr('data-tab');
        console.log(numberTab, tab)
        habilitarTab(tab)
        showTab(numberTab)
        
        // Si vamos al tab de beneficiarios, asegurar que el ong_id esté establecido
        if (numberTab == 4) {
            var ongId = $('.ong_id').val() || $('#ong_id').val();
            if (ongId) {
                $('#formBeneficiary input[name="ong_id"]').val(ongId);
                console.log('ONG ID establecido en formulario de beneficiario:', ongId);
            }
        }
        
        // Si vamos al tab de herramientas, inicializar la tabla de ayudas
        if (numberTab == 3) {
            var ongId = $('.ong_id').val() || $('#ong_id').val();
            if (ongId && metodo != 'save') {
                initTableHelps(ongId);
                console.log('Tabla de ayudas inicializada para ONG ID:', ongId);
            }
        }
        
        if (metodo != 'save') {
            initTableHelps(id_ong)
        }
    })

    function habilitarTab(idTab) {
        console.log('Habilitando tab:', idTab);
        $(`#${idTab} a`).removeClass('disabled');
        console.log('Tab habilitado:', idTab);
    }

    // Función para manejar el cambio de tipo de RIF (mejorada para proteger el prefijo)
    (function() {
        function prefixForType(type) {
            switch (type) {
                case '4': return 'V-'; // Jurídico
                case '5': return 'J-'; // Natural
                case '6': return 'G-'; // Gobierno
                case '7': return 'J-'; // Extranjero
                default:  return '';
            }
        }

        function setCaretTo(input, pos) {
            try {
                input.setSelectionRange(pos, pos);
                input.focus();
            } catch (e) { }
        }

        function formatRifValue(prefix, digits) {
            digits = digits.replace(/[^0-9]/g, '');
            if (digits.length <= 8) {
                return prefix + digits;
            }
            var main = digits.slice(0, 8);
            var verifier = digits.slice(8, 9);
            return prefix + main + (verifier ? '-' + verifier : '');
        }

        function setRifPrefix(prefix) {
            var $rif = $('#rif');
            var rawValue = $rif.val();
            if (prefix) {
                var digits = rawValue.replace(new RegExp('^' + prefix, 'i'), '').replace(/[^0-9]/g, '');
                $rif.val(formatRifValue(prefix, digits));
                $rif.data('rif-prefix', prefix);
                setCaretTo($rif[0], $rif.val().length);
            } else {
                var digits = rawValue.replace(/^[A-Za-z]-/i, '').replace(/[^0-9]/g, '');
                $rif.val(digits);
                $rif.removeData('rif-prefix');
            }
        }

        // Cambio al seleccionar tipo de RIF
        $('#type_rif_id').off('change.rifPrefix').on('change.rifPrefix', function () {
            var selectedType = $(this).val();
            var prefix = prefixForType(selectedType);
            setRifPrefix(prefix);
        });

        // Evitar que el usuario borre o posicione el cursor dentro del prefijo
        var $rif = $('#rif');

        $rif.off('.protectPrefix').on('keydown.protectPrefix', function (e) {
            var prefix = $(this).data('rif-prefix') || '';
            if (!prefix) return; // sin prefijo, comportamiento normal

            var input = this;
            var selStart = input.selectionStart;
            var selEnd = input.selectionEnd;

            // Evitar backspace o delete que afecten el prefijo
            if ((e.key === 'Backspace' && selStart <= prefix.length) ||
                (e.key === 'Delete' && selStart < prefix.length)) {
                e.preventDefault();
                setCaretTo(input, prefix.length);
                return;
            }

            // Evitar mover el cursor a la izquierda dentro del prefijo
            if (e.key === 'ArrowLeft' && selStart <= prefix.length) {
                e.preventDefault();
                setCaretTo(input, prefix.length);
                return;
            }

            // Evitar selección que incluya el prefijo con Shift+ArrowLeft
            if ((e.key === 'ArrowLeft' || e.key === 'ArrowUp') && (e.shiftKey) && selStart <= prefix.length) {
                e.preventDefault();
                setCaretTo(input, prefix.length);
                return;
            }

            // Permitimos otras teclas; la validación final se hace en input/paste
        }).on('input.protectPrefix paste.protectPrefix', function (e) {
            var $this = $(this);
            var prefix = $this.data('rif-prefix') || '';
            if (!prefix) return;

            var v = $this.val();
            var digits = v.replace(new RegExp('^' + prefix, 'i'), '').replace(/[^0-9]/g, '');
            $this.val(formatRifValue(prefix, digits));

            // Colocar caret al final del valor formateado o después del prefijo
            var input = $this[0];
            var pos = input.selectionStart;
            if (pos < prefix.length) {
                pos = prefix.length;
            }
            setCaretTo(input, pos);
        }).on('click.protectPrefix mouseup.protectPrefix focus.protectPrefix', function () {
            var input = this;
            var prefix = $(this).data('rif-prefix') || '';
            if (!prefix) return;
            // si el usuario hace clic dentro del prefijo, mover caret al final del prefijo
            setTimeout(function () {
                if (input.selectionStart < prefix.length) {
                    setCaretTo(input, prefix.length);
                }
            }, 0);
        });

    })();
    // Validación de email del beneficiario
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

    // Validación de cédula del beneficiario
     $('#identity_card_benef').on('blur', function () {

        var campo = 'cedula'//$(this).attr('name');
        var valor = $(this).val();
        if (valor) {
            $.LoadingOverlay("show");
            $.ajax({
                url: '/ong/verificar_identity_card_pcd',
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': token },
                data: {
                    campo: campo,
                    valor: valor
                },
                success: function (response) {
                    console.log(response.data)
                    $.LoadingOverlay("hide");
                    if (response.data == null) {
                        Swal.fire({
                            title: "Advertencia!",
                            html: 'El Beneficiario que está ingresando no está <strong>CERTIFICADO</strong> en nuestro sistema, por favor dirigirse a la oficina de Conapdis a tramitar ese proceso.', // <-- Usa 'html' en lugar de 'text'
                        });

                        $('#' + campo).val('');
                        // Limpiar formulario cuando no está certificado
                        limpiarFormularioBeneficiario();
                        
                        // Forzar validación de jQuery Validate
                        if (formCRUDBeneficiary.length > 0) {
                            formCRUDBeneficiary.valid();
                        }

                    } else {
                        //const form = document.getElementById('formBeneficiary');
                        const persona = response.data
                        //populateForm(form, data)
                         
                        //populateForm_franco('#formBeneficiary',response.data)

                        // Llenar los campos del formulario
                        $('#formBeneficiary input[name="first_name"]').val(persona.first_name || '').trigger('blur');
                        $('#formBeneficiary input[name="last_name"]').val(persona.last_name || '').trigger('blur');
                        $('#formBeneficiary select[name="sex_id"]').val(persona.sex_id || '').trigger('change').trigger('blur');
                        $('#formBeneficiary input[name="email"]').val(persona.email || '').trigger('blur');
                        $('#formBeneficiary input[name="birthdate"]').val(persona.birthdate || '').trigger('blur');
                        $('#formBeneficiary input[name="phone_1"]').val(persona.phone_1 || '').trigger('blur');
                        $('#formBeneficiary input[name="phone_2"]').val(persona.phone_2 || '').trigger('blur');
                        $('#formBeneficiary input[name="certificate_number"]').val(persona.certificate_number || '').trigger('blur');
                        
                        // Forzar validación de jQuery Validate
                        if (formCRUDBeneficiary.length > 0) {
                            formCRUDBeneficiary.valid();
                        }

                        $.LoadingOverlay("hide");
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error en la búsqueda por cédula:', error);
                    $.LoadingOverlay("hide");
                    
                    Swal.fire({
                        title: "Error!",
                        text: 'Error al verificar la cédula. Por favor, intente nuevamente.',
                        icon: "error",
                        confirmButtonText: 'Entendido'
                    });
                    
                    // Limpiar formulario en caso de error
                    limpiarFormularioBeneficiario();
                }
            });
        }

    });
    

    // Función para limpiar todos los campos del formulario de beneficiario
    function limpiarFormularioBeneficiario() {
        // Limpiar todos los campos de texto
        $('#formBeneficiary input[type="text"]').val('');
        $('#formBeneficiary input[type="email"]').val('');
        $('#formBeneficiary input[type="number"]').val('');
        $('#formBeneficiary input[type="date"]').val('');
        
        // Limpiar selects
        $('#formBeneficiary select').val('').trigger('change');
        
        // Limpiar campos específicos por nombre
        $('#formBeneficiary input[name="identity_card"]').val('');
        $('#formBeneficiary input[name="first_name"]').val('');
        $('#formBeneficiary input[name="last_name"]').val('');
        $('#formBeneficiary input[name="email"]').val('');
        $('#formBeneficiary input[name="birthdate"]').val('');
        $('#formBeneficiary input[name="phone_1"]').val('');
        $('#formBeneficiary input[name="phone_2"]').val('');
        $('#formBeneficiary input[name="certificate_number"]').val('');
        $('#formBeneficiary select[name="sex_id"]').val('').trigger('change');
        $('#formBeneficiary select[name="tipo_discapacidad_general_id"]').val('').trigger('change');
        $('#formBeneficiary select[name="technical_help_id"]').val('').trigger('change');
        
        // Limpiar clases de validación
        $('#formBeneficiary input, #formBeneficiary select').removeClass('is-invalid is-valid');
        $('#formBeneficiary .help-block-error').remove();
        
    }

    // Validación en tiempo real para campos requeridos del formulario de beneficiario
    $('#formBeneficiary input[required], #formBeneficiary select[required]').on('blur', function() {
        var field = $(this);
        var value = field.val();
        
        if (!value || value.trim() === '') {
            field.addClass('is-invalid').removeClass('is-valid');
            // Agregar mensaje de error si no existe
            if (!field.next('.help-block-error').length) {
                field.after('<span class="help-block help-block-error">Este campo es requerido</span>');
            }
        } else {
            field.addClass('is-valid').removeClass('is-invalid');
            field.next('.help-block-error').remove();
        }
    });

    // Validación en tiempo real para campos de email
    $('#formBeneficiary input[type="email"]').on('blur', function() {
        var field = $(this);
        var value = field.val();
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (value && !emailRegex.test(value)) {
            field.addClass('is-invalid').removeClass('is-valid');
            if (!field.next('.help-block-error').length) {
                field.after('<span class="help-block help-block-error">Ingrese un email válido</span>');
            }
        } else if (value) {
            field.addClass('is-valid').removeClass('is-invalid');
            field.next('.help-block-error').remove();
        }
    });

    // Validación en tiempo real para campos numéricos
    $('#formBeneficiary input[type="number"]').on('blur', function() {
        var field = $(this);
        var value = field.val();
        
        if (value && isNaN(value)) {
            field.addClass('is-invalid').removeClass('is-valid');
            if (!field.next('.help-block-error').length) {
                field.after('<span class="help-block help-block-error">Ingrese un número válido</span>');
            }
        } else if (value) {
            field.addClass('is-valid').removeClass('is-invalid');
            field.next('.help-block-error').remove();
        }
    });






    return {

        init: function () {
            // Verificar que los elementos del DOM existan
            
            
            // Verificar que los tabs existan
            for (let i = 1; i <= 5; i++) {
                console.log(`Tab ${i} existe:`, $(`#kt_tab_pane_${i}`).length);
            }
            //codigo para mostrar el texto de los botones
            if (metodo == 'edit') {
                $('.setup_ong').text('Actualizar')
            } else if (metodo == 'show') {
                $('.setup_ong').text('Siguiente')
            } else {
                $('.setup_ong').text('Guardar')
            }

            var filecombox1 = $(".estado_id").attr('data-value')
            var endpoint1 = $(".estado_id").attr('data-endpoint')
            var municipio = $(".estado_id").attr('data-municipio')

            var filecombox2 = $(".municipio_id").attr('data-value')
            var endpoint2 = $(".municipio_id").attr('data-endpoint')
            var parroquia = $(".municipio_id").attr('data-parroquia')


            $.LoadingOverlay("show");
            var d1 = fillComboBoxEdit($(".estado_id").val(), filecombox1, endpoint1, municipio);
            var d2 = fillComboBoxEdit(municipio, filecombox2, endpoint2, parroquia);

            $.when(d1, d2).then(function (data, textStatus, jqXHR) {
                $.LoadingOverlay("hide");
            });


            const form = document.getElementById('form-attendances');
            //populateForm(form, data);

            $('.timepicker').timepicker({
                minuteStep: 1,
                showSeconds: true,
                showMeridian: false,
                snapToStep: true
            });

            $('.select2').select2({
                allowClear: true,
            });

            // Verificar estado inicial de los tabs
        
            $('.nav-tabs .nav-link').each(function(index) {
                console.log(`Tab ${index + 1}:`, $(this).hasClass('disabled'), $(this).hasClass('active'));
            });

            // Configurar validación para el formulario de beneficiario
            if (formCRUDBeneficiary.length > 0) {
                var validationDataBeneficiary = generateValidationData(formCRUDBeneficiary);
                formCRUDBeneficiary.validate({
                    doNotHideMessage: true,
                    errorElement: 'span',
                    errorClass: 'help-block help-block-error',
                    focusInvalid: true,
                    ignoreTitle: true,
                    rules: validationDataBeneficiary.rules,
                    messages: validationDataBeneficiary.messages,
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
                console.log('Validación del formulario de beneficiario configurada');
            }


        }
    };

}();

jQuery(document).ready(function () {
    ong.init();
});

    // Mostrar/ocultar campo Gaceta Oficial según tipo de RIF (6 => Gobierno)
    function toggleOfficialGazette() {
        var val = $('#type_rif_id').val();
        if (val === '6') {
            $('#official_gazette_group').removeClass('d-none');
            $('#took').addClass('d-none');
            $('#folio').addClass('d-none');

        } else {
            $('#official_gazette_group').addClass('d-none');
            $('#took').removeClass('d-none');
            $('#folio').removeClass('d-none');
            // limpiar valor cuando se oculta
            $('#official_gazette').val('');
        }
    }

    // Vincular evento de cambio y ejecutar al cargar
    $('#type_rif_id').off('change.toggleGazette').on('change.toggleGazette', function () {
        toggleOfficialGazette();
    });

    // Ejecutar al cargar la página para ajustar el estado inicial
    $(document).ready(function () {
        toggleOfficialGazette();
    });

