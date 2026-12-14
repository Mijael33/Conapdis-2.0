var ong = function () {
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

    let currentTab = 1; // Inicialmente en el primer tab

    function showTab(tab) {
        $('a[href="#kt_tab_pane_' + tab + '"]').tab('show');
        currentTab = tab;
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
                                title: 'Registro ONG',
                                text: 'ONG Registrada con Éxito',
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

            // Verificar que exista el ID de la ONG antes de validar
            const ongId = $('.ong_id').val();
            if (!ongId) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Falta guardar Paso 1',
                    text: 'Guarde el Paso 1 para generar el ID antes de añadir el responsable.'
                });
                return; // Abortamos
            }

            if (formResponsible.valid()) {
                e.preventDefault();
                
                // Preparar datos del formulario
                let formData = formResponsible.serializeArray();
                
                // Agregar ong_id si no está en el formulario
                const hasOngId = formData.some(item => item.name === 'ong_id');
                if (!hasOngId && ongId) {
                    formData.push({ name: 'ong_id', value: ongId });
                }
                
                formResponsible.ajaxSubmit({
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    url: url + '/store_tab_responsible',
                    type: 'POST',
                    data: $.param(formData),
                    success: function (response) {
                        console.log(response)
                        initTableBeneficiary(response.data.ong_id)
                        if (response.success) {
                            Swal.fire({
                                title: 'Responsable ONG',
                                text: 'Datos guardados Correctamente',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            });

                            habilitarTab('tab-beneficiary')
                            showTab(3)
                        }
                    },
                    error: function (error) {
                        console.error(error);
                        if (error.responseJSON && error.responseJSON.message) {
                            Swal.fire({
                                title: 'Error',
                                text: error.responseJSON.message,
                                icon: 'error'
                            });
                        }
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
                //$('.' + filecombox).val(parseInt(val));
            } //fin de success
        });
        $.LoadingOverlay("hide");
    })
    $('#rif').on('blur', function () {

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
            Swal.fire({
                title: "Advertencia!",
                text: 'El Rif es Obligatorio',
                icon: "warning",
                customClass: {
                    icon: 'centered-icon' // Clase para el icono
                }
            });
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
        
        var url = help_id ? '/ong/help/' + help_id : '/ong/add_help';
        var type = help_id ? 'PUT' : 'POST';
        var data = {
            tipo_ayuda_tecnica_id: tipo_ayuda_tecnica_id,
            ong_id: ong_id
        };
        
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

        // Eliminar caracteres no numéricos y el prefijo anterior
        rifField.val(rifField.val().replace(/[^0-9]/g, '').replace(/^[A-Za-z]-/, ''));

        if (selectedType === '4') { // Ejemplo: 1 es el ID para Jurídico
            rifField.val('V-' + rifField.val());
        } else if (selectedType === '5') { // Ejemplo: 2 es el ID para Natural
            rifField.val('J-' + rifField.val());
        } else if (selectedType === '6') { // Ejemplo: 3 es el ID para otro tipo
            rifField.val('G-' + rifField.val());
        } else if (selectedType === '7') { // Ejemplo: 3 es el ID para otro tipo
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
                    console.log(response.data)
                    if (response.data == null) {
                        Swal.fire({
                            title: "Advertencia!",
                            html: 'El Beneficiario que está ingresando no está <strong>CERTIFICADO</strong> en nuestro sistema, por favor dirigirse a la oficina de Conapdis a tramitar ese proceso.', // <-- Usa 'html' en lugar de 'text'
                        });

                        $('#' + campo).val('');
                    } else {
                        const form = document.getElementById('formBeneficiary');
                        const data = response.data
                        populateForm(form, data)
                        //populateForm_franco('#formBeneficiary',response.data)
                    }
                }
            });
        }

    });


    return {

        init: function () {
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


        }
    };

}();

jQuery(document).ready(function () {
    ong.init();
});

