

var interpreter = function () {

    var _wizardEl;
    var _wizardObj;

    const wizardSteps = {
        1: {
            formId: '#formInterprete',
            url: $urlBase + '/wizard/step1/store',
        },
        2: {
            formId: '#formReferences',
            url: $urlBase + '/wizard/step2/store'
        },
        3: {
            formId: '#formEducativos',
            url: $urlBase + '/wizard/step3/store'
        },
        4: {
            formId: '#formCursos',
            url: $urlBase + '/wizard/step4/store'
        },
        5: {
            formId: '#formDesempeno',
            url: $urlBase + '/wizard/step5/store'
        },
        6: {
            formId: '#formLaboral',
            url: $urlBase + '/wizard/step6/store'
        },

        7: {
            formId: '#formComunitaria',
            url: $urlBase + '/wizard/step7/store'
        }
    };

    function validateForm(formId) {
        const form = $(formId);
        const validationData = generateValidationData(formId);
        const isValid = validFormWizard(validationData, form);
        return isValid;
    }

    var validFormWizard = function (validationData, form) {
        form.validate({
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
        });
        return form.valid();
    }
    const submitFormWizardFile = (currentStep, url, formElement, wizard) => { // Cambiado formData a formElement
        $.LoadingOverlay("show");

        const formData = new FormData(formElement); // Crear FormData a partir del elemento del formulario

        return $.ajax({
            headers: { 'X-CSRF-TOKEN': token },
            url,
            data: formData, // Enviar FormData directamente
            type: 'POST',
            contentType: false, // Importante: no establecer contentType
            processData: false, // Importante: no procesar los datos
        })
            .done(response => {
                const success = response.success;

                if (success) {
                    handleSuccess(currentStep, response.data);
                    if (currentStep == 7) {
                        Swal.fire({
                            title: '¡Éxito!',
                            text: 'Tus datos se han guardado correctamente.',
                            icon: 'success',
                            confirmButtonText: 'Ir al inicio de sesión'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = '/login';
                            }
                        });
                    } else {
                        wizard.goTo(wizard.getNewStep());
                    }

                } else {
                    handleError();
                    wizard.goTo(wizard.getNewStep() - 1);
                    return false;
                }
            })
            .fail(() => {
                console.error("Error submitting form");
                handleError();
            })
            .always(() => {
                $.LoadingOverlay("hide");
            });
    };
    const submitFormWizard = (currentStep, url, formData, wizard) => {
        $.LoadingOverlay("show");

        return $.ajax({
            headers: { 'X-CSRF-TOKEN': token },
            url,
            data: $.param(formData),
            type: 'POST',
            contentType: 'application/x-www-form-urlencoded',
        })
            .done(response => {
                const success = response.success;

                if (success) {
                    handleSuccess(currentStep, response.data);
                    if (currentStep == 7) {
                        Swal.fire({
                            title: '¡Éxito!',
                            text: 'Tus datos se han guardado correctamente.',
                            icon: 'success',
                            confirmButtonText: 'Ir al inicio de sesión'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = '/login';
                            }
                        });
                        //wizard.goTo(1);
                    } else {
                        wizard.goTo(wizard.getNewStep());
                    }

                } else {
                    handleError();
                    wizard.goTo(wizard.getNewStep() - 1);
                    return false;
                }


            })
            .fail(() => {
                console.error("Error submitting form");
                handleError();
            })
            .always(() => {
                $.LoadingOverlay("hide");
            });
    };

    const handleSuccess = (currentStep, responseData) => {
        switch (currentStep) {
            case 1:
                $('.gs_interpreter_id').val(responseData.id);
                $('#addReferens').prop('disabled', false);
                $('#id_interpreter').val(responseData.id);
                initTableReferences(responseData.id);
                break;
            case 2:
                initTableEducation(responseData.gs_interpreter_id);
                break;
            case 3:
                initTableCursos(responseData.gs_interpreter_id);
                break;
            case 5:
                $('#id_desenpeno').val(responseData.id);
                break;
            case 6:
                $('#id_laboral').val(responseData.id);
                break;
            case 7:

                $('#id_comunicacion').val(responseData.id);
                break;
        }

        Swal.fire({
            title: "Buen Trabajo!",
            text: "Datos Guardados con Éxito!",
            icon: "success"
        });
    };


    const handleError = () => {

        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Algo ha fallado!"
        });
    };

    const _initWizard = () => {
        _wizardObj = new KTWizard(_wizardEl, {
            startStep: 1,
            clickableSteps: false
        });

        _wizardObj.on('change', function (wizard) {
            const currentStep = wizard.currentStep;
            const stepData = wizardSteps[currentStep];

            if (wizard.getStep() > wizard.getNewStep()) {
                return;
            }

            const interpreterId = $('.gs_interpreter_id').val();
            const hasInterpreterId = interpreterId !== null && String(interpreterId).trim() !== '';

            // En el step 2, si ya existe el intérprete, permitir salto libre
            if (currentStep == 2 && hasInterpreterId) {
                return true;
            }
            // Permitir salto libre sólo a pasos 3 y 4; en el paso 2 exigimos haber creado el intérprete
            if (currentStep == 3 || currentStep == 4) {
                return true;
            }

            // Bloqueo explícito si intenta ir al paso 2 sin tener gs_interpreter_id asignado
            if (currentStep == 2) {
                if (!hasInterpreterId) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Registro incompleto',
                        text: 'Debe guardar los datos del Paso 1 antes de agregar referencias.'
                    });
                    return false;
                }
            }

            if (!validateForm(stepData.formId)) {
                KTUtil.scrollTop();
                return false;
            }
            const formData = getFormDataForStep(currentStep, stepData);

            if (currentStep == 1) {
                console.log(stepData.formId)
                const formElement = document.getElementById('formInterprete');

                var funcWizard = submitFormWizardFile(currentStep, stepData.url, formElement, wizard);
            } else {
                var funcWizard = submitFormWizard(currentStep, stepData.url, formData, wizard);
            }

            KTUtil.scrollTop();

            if (funcWizard.status === 200) {
                return true;
            } else {
                return false;
            }

        });

        _wizardObj.on('submit', function (wizard) {
            const currentStep = wizard.currentStep;
            const stepData = wizardSteps[currentStep];
            const formData = getFormDataForStep(currentStep, stepData);

            var funcWizard = submitFormWizard(currentStep, stepData.url, formData, wizard)



        });


    };


    const getFormDataForStep = (currentStep, stepData) => {

        switch (currentStep) {
            case 1:
            case 8:
            case 9:
            case 11:
                return $(stepData.formId).serializeArray();
            default:

                return $(stepData.formId).serializeArray();
        }
    };

    let val = 0

    const btnCertificate = (id, url = "/admin/act-of-compliances/generar/certificado", token, name = "Cert. ABI") => `
    <a   class="btn btn-primary btn-sm click-btn2 certificate-btn" id="certificate-btn-${id}" href="#">${name}</a>
        <input type="hidden" name="_token" value="${token}">
        <input type="hidden" name="_id" value="${id}">
    `
    const btnInitialInterview = (id, url, name = 'Ent. Inicial') => `
    <a  class="btn btn-success btn-sm" href="${url}/get_initial_interview/${id}" >
        ${name}
    </a>`
    const btnBorrarTemp = (name = 'Borrar') => `
    <a  class="btn btn-danger btn-sm"  id="bt_delete" >
        ${name}
    </a>`

    const Crud = (id) => {
        return `
        <div class="btn-group" role="group">
            ${btnVer(id, url)}
            ${btnEditar(id, url)}
            ${btnBorrar(id, url, token)}
        </div>
        `
    }
    const CrudTemp = (id) => {
        return `
        <div class="btn-group" role="group">
            ${btnBorrarTemp(id)}
        </div>
        `
    }

    var initTableReferences = function (gs_interpreter_id) {
        var urlReference = $urlBase + '/wizard/step2/reference/' + gs_interpreter_id;

        const columnsReference = [
            { data: 'id', name: 'id', title: 'id' },
            { data: 'full_name', name: 'full_name', title: 'Nombre Completo' },
            { data: 'contact', name: 'contact', title: 'Teléfono de Contactocha' },
            { data: 'identity_card', name: 'identity_card', title: 'Cedúla de Identidad' },
            {
                "targets": -1,
                "title": "Acción",
                "data": null,
                render: function (data, type, row, meta) {
                    return '<button id="btEditar" class="btn btn-warning btn-sm green modal-toggle" data-index="' + meta.row + '">Editar</button>' +
                        '<button id="btEliminar" class="btn btn-danger btn-sm" data-index="' + meta.row + '">Eliminar</button>';
                }
            }
        ];

        customDatatables({
            element: '#table-references',
            columns: columnsReference,
            url: urlReference,
            excel: true
        });

        var oTable = $('#table-references').dataTable();

        $('#table-references tbody').on('click', '#btEditar, #btEliminar', function (e) {
            var index = $(this).data('index');
            var data = oTable.DataTable().row(index).data();


            if (this.id == "btEditar") {
                const form = document.getElementById('formReferences');
                populateForm(form, data)

                KTUtil.scrollTop();
            }

            if (this.id == "btEliminar") {
                Swal.fire({
                    title: "Eliminar",
                    text: "Esta seguro que desea Eliminar?",
                    icon: "warning",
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
                            url: $urlBase + "/wizard/step2/reference/delete_reference/" + data.id,

                            success: function (data) {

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

    var initTableEducation = function (gs_interpreter_id) {
        var urlEducation = $urlBase + '/wizard/step3/reference/' + gs_interpreter_id;

        const columnsEducation = [
            { data: 'id', name: 'id', title: 'id' },
            { data: 'name_institution', name: 'name_institution', title: 'Institución que avala el Curso' },
            { data: 'degree_obtained', name: 'degree_obtained', title: 'Título Obtenido' },
            { data: 'level_instruction.name', name: 'levelInstruction.name', title: 'Nivel de Instrucción' },
            {
                "targets": -1,
                "title": "Acción",
                "data": null,
                render: function (data, type, row, meta) {
                    return '<button id="btEditar" class="btn btn-warning btn-sm green modal-toggle" data-index="' + meta.row + '">Editar</button>' +
                        '<button id="btEliminar" class="btn btn-danger btn-sm" data-index="' + meta.row + '">Eliminar</button>';
                }
            }
        ];

        customDatatables({
            element: '#table-education',
            columns: columnsEducation,
            url: urlEducation,
            excel: true
        });

        var oTable = $('#table-education').dataTable();

        $('#table-education tbody').on('click', '#btEditar, #btEliminar', function (e) {
            var index = $(this).data('index');
            var data = oTable.DataTable().row(index).data();


            if (this.id == "btEditar") {
                const form = document.getElementById('formEducativos');
                populateForm(form, data)
                KTUtil.scrollTop();
            }

            if (this.id == "btEliminar") {
                Swal.fire({
                    title: "Eliminar",
                    text: "Esta seguro que desea Eliminar el Registro?",
                    icon: "warning",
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
                            url: $urlBase + "/wizard/step3/reference/delete_education/" + data.id,

                            success: function (data) {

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

    var initTableCursos = function (gs_interpreter_id) {
        var urlCursos = $urlBase + '/wizard/step4/reference/' + gs_interpreter_id;

        const columnsCursos = [
            { data: 'id', name: 'id', title: 'id' },
            { data: 'name', name: 'name', title: 'Nombre del Curso' },
            { data: 'place', name: 'place', title: 'Lugar' },
            {
                "targets": -1,
                "title": "Acción",
                "data": null,
                render: function (data, type, row, meta) {
                    return '<button id="btEditar" class="btn btn-warning btn-sm green modal-toggle" data-index="' + meta.row + '">Editar</button>' +
                        '<button id="btEliminar" class="btn btn-danger btn-sm" data-index="' + meta.row + '">Eliminar</button>';
                }
            }
        ];

        customDatatables({
            element: '#table-cursos',
            columns: columnsCursos,
            url: urlCursos,
            excel: true
        });

        var oTable = $('#table-cursos').dataTable();

        $('#table-cursos tbody').on('click', '#btEditar, #btEliminar', function (e) {
            var index = $(this).data('index');
            var data = oTable.DataTable().row(index).data();


            if (this.id == "btEditar") {
                const form = document.getElementById('formCursos');
                populateForm(form, data)
                $('#institutionId').val(data.id)
                KTUtil.scrollTop();
            }

            if (this.id == "btEliminar") {
                Swal.fire({
                    title: "Eliminar",
                    text: "Esta seguro que desea Eliminar?",
                    icon: "warning",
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
                            url: $urlBase + "/wizard/step4/reference/delete_cursos/" + data.id,

                            success: function (data) {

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

    $('#addReferens, #addEducativo, #addCursos').on('click', function (e) {
        e.preventDefault();
        let isValid = false;
        let url = '';
        let form = '';
        let formIdReset = '';

        var datattr = $(this).attr('data-value');

        switch (datattr) {
            case 'btnReferenc':
                // Verificar que exista el ID del intérprete antes de validar
                const interpreterId = $('.gs_interpreter_id').val();
                if (!interpreterId) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Falta guardar Paso 1',
                        text: 'Guarde el Paso 1 para generar el ID antes de añadir referencias.'
                    });
                    return; // Abortamos
                }
                isValid = validateForm('#formReferences');
                form = $('#formReferences');
                url = $urlBase + '/wizard/step2/reference';
                formIdReset = '#formReferences';
                break;
            case 'btnEducativo':
                isValid = validateForm('#formEducativos');
                form = $('#formEducativos');
                url = $urlBase + '/wizard/step3/reference';
                formIdReset = '#formEducativos';
                break;
            case 'btnCursos':
                isValid = validateForm('#formCursos');
                form = $('#formCursos');
                url = $urlBase + '/wizard/step4/reference';
                formIdReset = '#formCursos';
                break;
        }

        if (isValid) {
            $.LoadingOverlay("show");
            
            // Preparar datos del formulario
            let formData = form.serializeArray();
            
            // Agregar gs_interpreter_id si no está en el formulario
            if (datattr == 'btnReferenc') {
                const interpreterId = $('.gs_interpreter_id').val();
                if (interpreterId) {
                    // Verificar si ya existe en los datos del formulario
                    const hasInterpreterId = formData.some(item => item.name === 'gs_interpreter_id');
                    if (!hasInterpreterId) {
                        formData.push({ name: 'gs_interpreter_id', value: interpreterId });
                    }
                }
            }
            
            $.ajax({
                headers: { 'X-CSRF-TOKEN': token },
                url: url,
                data: $.param(formData),
                type: 'POST',
                contentType: 'application/x-www-form-urlencoded',
            })
                .done(response => {
                    const success = response.success;

                    if (success) {
                        formReset(formIdReset)
                        if (datattr == 'btnReferenc') {
                            // Re-cargar tabla con el id válido
                            initTableReferences(response.data.gs_interpreter_id)
                        }

                        if (datattr == 'btnEducativo') {
                            initTableEducation(response.data.gs_interpreter_id)
                        }

                        if (datattr == 'btnCursos') {
                            initTableCursos(response.data.gs_interpreter_id)
                        }
                    }

                    KTUtil.scrollTop();
                })
                .fail(() => {
                    console.error("Error submitting form");
                    handleError();
                })
                .always(() => {
                    $.LoadingOverlay("hide");
                });
        }
    })

    //CÓDIGO SELECT DEPENDIENTES
    $('#state_id, #municipality_id').on('change', function () {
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

    $('#identity_card, #email').on('blur', function () {
        var campo = $(this).attr('id');
        var valor = $(this).val();

        $.ajax({
            url: '/interpreters/verificar',
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': token },
            data: {
                campo: campo,
                valor: valor
            },
            success: function (response) {
                if (response.existe) {
                    var mensaje = ''
                    if (campo == 'email') {
                        mensaje = 'Este email ' + valor + ' ya se encuentra registrado'
                    } else {
                        mensaje = 'Esta cédula ' + valor + ' ya se encuentra registrada'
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
    });
    $('#contexts_performe').on('change', function () {
        let val = $(this).val()
        const element = document.querySelector('.canalsocial');
        if (val == 'comunicacion_social') {
            element.style.display = '';
            element.style.display = 'block';
        } else {
            element.style.display = '';
            element.style.display = 'none';
        }
    })



    return {

        init: function () {
            console.log(new Date().toISOString().slice(0, 10))
            var fecha = new Date().toISOString().slice(0, 10);
            $('#date_register').val(fecha);

            $('.timepicker').timepicker({
                minuteStep: 1,
                showSeconds: true,
                showMeridian: false,
                snapToStep: true
            });
            const inputDate = document.getElementsByClassName('fecha');
            const today = new Date();
            const formattedDate = today.toISOString().split('T')[0];
            inputDate.value = formattedDate;

            _wizardEl = KTUtil.getById('kt_wizard');
            _formEl = KTUtil.getById('kt_form');

            _initWizard();

        }
    };

}();

jQuery(document).ready(function () {
    // Deshabilitamos el botón de referencias hasta tener ID del intérprete
    $('#addReferens').prop('disabled', true);
    interpreter.init();
});