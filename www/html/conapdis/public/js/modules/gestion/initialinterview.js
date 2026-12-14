

var interview = function () {

    var _wizardEl;
    var _wizardObj;

    const wizardSteps = {
        1: {
            formId: '#formInterview',
            url: $urlBase + '/admin/gestion/familia/initial_interview'
        },
        2: {
            formId: '#formMedical',
            url: $urlBase + '/admin/gestion/familia/medical'
        },
        3: {
            formId: '#formAntecedentes',
            url: $urlBase + '/admin/gestion/familia/etiologica'
        },
        4: {
            formId: '#formSocioFamiliar',
            url: $urlBase + '/admin/gestion/familia/socio_family'
        },
        5: {
            formId: '#formSocioGrupoFamiliar',
            url: $urlBase + '/admin/gestion/familia/family_group'
        },
        6: {
            formId: '#formSocioInstitution',
            url: $urlBase + '/admin/gestion/familia/institution'
        },

        7: {
            formId: '#formSocioEconomico',
            url: $urlBase + '/admin/gestion/familia/socio_economic'
        },
        8: {
            formId: '#formTotales',
            url: $urlBase + '/admin/gestion/familia/socio_economic'
        },
        9: {
            formId: '#formInformeSocial',
            url: $urlBase + '/admin/gestion/familia/social_report'
        },
        10: {
            formId: '#formSocialGrupoFamiliar',
            url: $urlBase + '/admin/gestion/familia/group_family_report'
        },
        11: {
            formId: '#formResult',
            url: $urlBase + '/admin/gestion/familia/result_case'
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

                    wizard.goTo(wizard.getNewStep());


                } else {
                    handleError();
                    wizard.goTo(wizard.getNewStep() - 1);
                    return false;
                }
            })
            .fail(() => {
                console.error("Error submitting form");
                handleError();  // Delegate error handling
            })
            .always(() => {
                $.LoadingOverlay("hide");
            });
    };

    function volverAtras() {
        window.history.back();
    }

    const handleSuccess = (currentStep, responseData) => {
        switch (currentStep) {
            case 1:
                $('.interview_id').val(responseData.id);
                break;
            case 2:
                $('.medical_id').val(responseData.id);
                initTableAntecedente(responseData.gf_interview_id);
                break;
            case 4:
                $('.gfam_socio_family_id').val(responseData.id);
                $('.sociofamily_id').val(responseData.id);

                initTableSocialFamiliGroup(responseData.id)
                initTableInstitution(responseData.id)
                break;
            case 7:
                $('.gf_socioeconomic_id').val(responseData.id);
                $('#gf_socioeconomic_id').val(responseData.id);
                $('#id_socio_economic').val(responseData.id);
                initTableBalance(responseData.id);
                break;
            case 9:
                $('#gf_social_report_id').val(responseData.id);
                $('.gf_social_report_id').val(responseData.id);
                initTableReportGF(responseData.id);
                break;
            case 11:
                setTimeout(() => {
                    volverAtras()
                }, 2500);

                break;
        }
        if (currentStep == 11) {
            Swal.fire({
                icon: "success",
                title: "Buen Trabajo!",
                text: "Datos Guardados con Éxito!",
                showConfirmButton: false,
                timer: 1500
            });
        } else {
            Swal.fire({
                title: "Buen Trabajo!",
                text: "Datos Guardados con Éxito!",
                icon: "success"
            });
        }


    };


    const handleError = () => {
        // Handle error scenario (e.g., show error message)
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

            if (currentStep == 1 || currentStep == 2 || currentStep == 4 || currentStep == 7 || currentStep == 8 || currentStep == 9) {
                if (!validateForm(stepData.formId)) {
                    KTUtil.scrollTop();
                    return false;
                }

                const formData = getFormDataForStep(currentStep, stepData);

                var funcWizard = submitFormWizard(currentStep, stepData.url, formData, wizard);
                /* .done(() => KTUtil.scrollTop())
                .fail(() => KTUtil.scrollTop()); */

                if (funcWizard.status === 200) {
                    return true;
                } else {
                    return false;
                }

            }
        });

        _wizardObj.on('submit', function (wizard) {
            const currentStep = wizard.currentStep;
            const stepData = wizardSteps[currentStep];
            const formData = getFormDataForStep(currentStep, stepData);

            submitFormWizard(currentStep, stepData.url, formData, wizard)
                .done(() => KTUtil.scrollTop())
                .fail(() => KTUtil.scrollTop());
            wizard.setNewStep(1)

        });

        _wizardObj.on('changed', function (wizard) {
            KTUtil.scrollTop();
        });
    };


    const getFormDataForStep = (currentStep, stepData) => {

        switch (currentStep) {
            case 1:
            case 2:
            case 4:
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

    var initTableAntecedente = function (gf_interview_id) {
        var urlAntecedente = $urlBase + '/admin/gestion/familia/etiologica/getData/' + gf_interview_id;

        const columnsAntecedente = [
            { data: 'id', name: 'id', title: 'id' },
            { data: 'review_reporrts', name: 'review_reporrts', title: 'Informe de Revisión' },
            { data: 'date', name: 'date', title: 'Fecha' },
            { data: 'specialist', name: 'specialist', title: 'Especialista' },
            { data: 'institution', name: 'institution', title: 'Institución' },
            { data: 'conclusion', name: 'conclusion', title: 'Conclusiones' },
            { data: 'recommendations', name: 'recommendations', title: 'Recomendaciones' },
            {
                "targets": -1,
                "title": "Acción",
                "data": null,
                render: function (data, type, row, meta) {
                    return '<button id="btEditar" class="btn btn-light-success font-weight-bold mr-1 mb-1 btn-sm modal-toggle" data-index="' + meta.row + '"><i class="fa fa-edit"></i></button>' +
                        '<button id="btEliminar" class="btn btn-light-danger font-weight-bold mr-1 mb-1 btn-sm" data-index="' + meta.row + '"><i class="fa fa-trash"></i></button>';
                }
            }
        ];

        customDatatables({
            element: '#table-antecedentes',
            columns: columnsAntecedente,
            url: urlAntecedente,
            excel: true
        });

        var oTable = $('#table-antecedentes').dataTable();

        $('#table-antecedentes tbody').on('click', '#btEditar, #btEliminar', function (e) {
            var index = $(this).data('index');
            var data = oTable.DataTable().row(index).data();


            if (this.id == "btEditar") {
                const form = document.getElementById('formAntecedentes');
                populateForm(form, data)
                $('#etiological_id').val(data.id)

            }

            if (this.id == "btEliminar") {
                Swal.fire({
                    title: "Eliminar Antecedente",
                    text: "Esta seguro que desea Eliminar el Antecedente?",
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
                            url: $urlBase + "/admin/gestion/familia/etiologica/" + data.id,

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

    var initTableSocialFamiliGroup = function (gfam_socio_family_id) {
        var urlFmailyGroup = $urlBase + '/admin/gestion/familia/family_group/getData/' + gfam_socio_family_id;

        const columnsFamilyGroup = [
            { data: 'id', name: 'id', title: 'id' },
            { data: 'first_name', name: 'first_name', title: 'Nombre' },
            { data: 'last_name', name: 'last_name', title: 'Apellido' },
            { data: 'age', name: 'age', title: 'Edad' },
            { data: 'relationship', name: 'relationship', title: 'Parentesco' },
            { data: 'educational_level', name: 'educational_level', title: 'Nivel Educativo' },
            { data: 'age', name: 'age', title: 'Tipo de Discapacidad',
                render: function (data, type, row, meta) {
                    if (row.discapacidad) {
                        return row.discapacidad.nombre;
                    } else {
                        return 'N/A';
                    }
                }
             },
            {
                "targets": -1,
                "title": "Acción",
                "data": null,
                render: function (data, type, row, meta) {
                    return '<button id="btEditar" class="btn btn-light-success font-weight-bold mr-1 mb-1 btn-sm modal-toggle" data-index="' + meta.row + '"><i class="fa fa-edit"></i></button>' +
                        '<button id="btEliminar" class="btn btn-light-danger font-weight-bold mr-1 mb-1 btn-sm" data-index="' + meta.row + '"><i class="fa fa-trash"></i></button>';
                }
            }
        ];

        customDatatables({
            element: '#table-familygroup',
            columns: columnsFamilyGroup,
            url: urlFmailyGroup,
            excel: true
        });

        var oTable = $('#table-familygroup').dataTable();

        $('#table-familygroup tbody').on('click', '#btEditar, #btEliminar', function (e) {
            var index = $(this).data('index');
            var data = oTable.DataTable().row(index).data();


            if (this.id == "btEditar") {
                console.log(data, 'por aqui estoy')
                const form = document.getElementById('formSocioGrupoFamiliar');
                populateForm(form, data)
                // Obtener el checkbox
                const checkbox = document.getElementById('has_discapacity_family_group');
                const element = document.querySelector('#five_disc');
                // Establecer el estado del checkbox basado en valorBD
                if (data.tipo_discapacidad_id) {
                    checkbox.checked = true;
                    element.style.display = '';
                    element.style.display = 'flex';
                } else {
                    checkbox.checked = false;
                    element.style.display = '';
                    element.style.display = 'none';
                }

                $('#socioGrupoFamilyId').val(data.id)
                var selectElement = document.getElementById('tipo_discapacidad_id_family');

                // Itera sobre las opciones del select y selecciona la que coincide con el valor de la base de datos
                for (var i = 0; i < selectElement.options.length; i++) {
                    if (selectElement.options[i].value == data.tipo_discapacidad_id) {
                        selectElement.selectedIndex = i;
                        break; // Detiene el bucle una vez que se encuentra la coincidencia
                    }
                }

            }

            if (this.id == "btEliminar") {
                Swal.fire({
                    title: "Eliminar Miembro del Grupo Familiar",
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
                            url: $urlBase + "/admin/gestion/familia/family_group/" + data.id,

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

    var initTableInstitution = function (gfam_socio_family_id) {
        var urlInstitution = $urlBase + '/admin/gestion/familia/institution/getData/' + gfam_socio_family_id;

        const columnsInstitution = [
            { data: 'id', name: 'id', title: 'id' },
            { data: 'name', name: 'name', title: 'Institución / Comunidad' },
            { data: 'contact_person', name: 'contact_person', title: 'Persona de Contacto' },
            { data: 'post', name: 'post', title: 'Cargo' },
            { data: 'phone_number', name: 'phone_number', title: 'Teléfono' },
            { data: 'email', name: 'email', title: 'Email' },
            {
                "targets": -1,
                "title": "Acción",
                "data": null,
                render: function (data, type, row, meta) {
                    return '<button id="btEditar" class="btn btn-light-success font-weight-bold mr-1 mb-1 btn-sm modal-toggle" data-index="' + meta.row + '"><i class="fa fa-edit"></i></button>' +
                        '<button id="btEliminar" class="btn btn-light-danger font-weight-bold mr-1 mb-1 btn-sm" data-index="' + meta.row + '"><i class="fa fa-trash"></i></button>';
                }
            }
        ];

        customDatatables({
            element: '#table-institution',
            columns: columnsInstitution,
            url: urlInstitution,
            excel: true
        });

        var oTable = $('#table-institution').dataTable();

        $('#table-institution tbody').on('click', '#btEditar, #btEliminar', function (e) {
            var index = $(this).data('index');
            var data = oTable.DataTable().row(index).data();
            if (this.id == "btEditar") {
                const form = document.getElementById('formSocioInstitution');
                populateForm(form, data)

                $('#institutionId').val(data.id)
                $('#state_id_gf').val(data.estado_id).trigger('change');
                var filecombox1 = $("#state_id_gf").attr('data-value')
                var endpoint1 = $("#state_id_gf").attr('data-endpoint')
                console.log(filecombox1, endpoint1)
                console.log(data)


                var filecombox2 = $(".municipality_id").attr('data-value')
                var endpoint2 = $(".municipality_id").attr('data-endpoint')



                $.LoadingOverlay("show");
                var d1 = fillComboBoxEdit(data.estado_id, filecombox1, endpoint1, data.municipio);
                var d2 = fillComboBoxEdit(data.municipio, filecombox2, endpoint2, data.parroquia);

                $.when(d1, d2).then(function (data, textStatus, jqXHR) {
                    $.LoadingOverlay("hide");
                });

            }

            if (this.id == "btEliminar") {
                Swal.fire({
                    title: "Eliminar Institución",
                    text: "Esta seguro que desea Eliminar la Institución?",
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
                            url: $urlBase + "/admin/gestion/familia/institution/" + data.id,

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

    var initTableBalance = function (gf_socioeconomic_id) {
        var urlBalance = $urlBase + '/admin/gestion/familia/balance/getData/' + gf_socioeconomic_id;

        const columnsBalance = [
            { data: 'id', name: 'id', title: 'id' },
            { data: 'gf_socioeconomic_id', name: 'review_reporrts', title: 'Informe de Revisión', visible: false },
            {
                data: 'type_balance', name: 'type_balance', title: 'Ingreso / Egreso',
                render: function (data, type, row, meta) {
                    if (row.type_balance == 'income') {
                        return '<span class="label label-primary label-inline mr-2">Ingreso</span>'
                    } else {
                        return '<span class="label label-danger label-inline mr-2">Egreso</span>'
                    }
                }
            },
            {
                data: 'type_origin', name: 'type_origin', title: 'Orígen',
                render: function (data, type, row, meta) {
                    console.log(row)
                    if (row.type_origin == 'padre') {
                        return '<span class="label label-primary label-inline mr-2">Padre</span>'
                    } else if (row.type_origin == 'madre') {
                        return '<span class="label label-success label-inline mr-2">Madre</span>'
                    } else {
                        return '<span class="label label-danger label-inline mr-2">Otros</span>'
                    }
                }
            },
            { data: 'description', name: 'description', title: 'Descripción' },
            { data: 'monthly', name: 'monthly', title: 'Monto' },
            {
                "targets": -1,
                "title": "Acción",
                "data": null,
                render: function (data, type, row, meta) {
                    return '<button id="btEditar" class="btn btn-light-success font-weight-bold mr-1 mb-1 btn-sm modal-toggle" data-index="' + meta.row + '"><i class="fa fa-edit"></i></button>' +
                        '<button id="btEliminar" class="btn btn-light-danger font-weight-bold mr-1 mb-1 btn-sm" data-index="' + meta.row + '"><i class="fa fa-trash"></i></button>';
                }
            }
        ];

        datatableBalance({
            element: '#tableBalance',
            columns: columnsBalance,
            url: urlBalance,
            excel: true
        });


        var oTable = $('#tableBalance').dataTable();

        $('#tableBalance tbody').on('click', '#btEditar, #btEliminar', function (e) {
            var index = $(this).data('index');
            var data = oTable.DataTable().row(index).data();


            if (this.id == "btEditar") {
                const form = document.getElementById('formBalance');
                populateForm(form, data)
                $('#id_balance').val(data.id)

            }

            if (this.id == "btEliminar") {
                Swal.fire({
                    title: "Eliminar Antecedente",
                    text: "Esta seguro que desea Eliminar el Antecedente?",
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
                            url: $urlBase + "/admin/gestion/familia/balance/" + data.id,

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

    var initTableReportGF = function (gf_social_report_id) {
        var urlFmailyGroupReport = $urlBase + '/admin/gestion/familia/group_family_report/getData/' + gf_social_report_id;

        const columnsFamilyGroupReport = [
            { data: 'id', name: 'id', title: 'id' },
            { data: 'first_name', name: 'first_name', title: 'Nombre' },
            { data: 'last_name', name: 'last_name', title: 'Nombre' },
            { data: 'age', name: 'age', title: 'Edad' },
            { data: 'relationship', name: 'relationship', title: 'Parentesco' },
            { data: 'occupation', name: 'occupation', title: 'Ocupación' },
            {
                "targets": -1,
                "title": "Acción",
                "data": null,
                render: function (data, type, row, meta) {
                    return '<button id="btEditar" class="btn btn-light-success font-weight-bold mr-1 mb-1 btn-sm modal-toggle" data-index="' + meta.row + '"><i class="fa fa-edit"></i></button>' +
                        '<button id="btEliminar" class="btn btn-light-danger font-weight-bold mr-1 mb-1 btn-sm" data-index="' + meta.row + '"><i class="fa fa-trash"></i></button>';
                }
            }
        ];

        customDatatables({
            element: '#table-familygroupReport',
            columns: columnsFamilyGroupReport,
            url: urlFmailyGroupReport,
            excel: true
        });

        var oTable = $('#table-familygroupReport').dataTable();

        $('#table-familygroupReport tbody').on('click', '#btEditar, #btEliminar', function (e) {
            var index = $(this).data('index');
            var data = oTable.DataTable().row(index).data();


            if (this.id == "btEditar") {
                const form = document.getElementById('formSocialGrupoFamiliar');
                populateForm(form, data)
                $('#socialGrupoFamilyId').val(data.id)

            }

            if (this.id == "btEliminar") {
                Swal.fire({
                    title: "Eliminar Miembro del Grupo Familiar",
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
                            url: $urlBase + "/admin/gestion/familia/group_family_report/" + data.id,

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

    const datatableBalance = ({ element, columns, url, excel = false }) => {
        const dom = excel === true ? 'Bfrtip' : 'frtip'

        $(element).DataTable({
            destroy: true,
            lengthMenu: [[10, 25, 50,], [10, 25, 50]],
            pageLength: 5,
            dom: 'Blfrtpi',
            buttons: [

                { extend: 'pdf', className: 'btn green btn-outline' },
                { extend: 'excel', className: 'btn yellow btn-outline ' },
                { extend: 'csv', className: 'btn purple btn-outline ' }
            ],
            processing: false,
            serverSide: true,
            stateSave: false,
            responsive: true,
            "ajax": {
                url: url,
                dataSrc: "data",
                beforeSend: function () {
                    $.LoadingOverlay("show");
                }, complete: function (response) {
                    $.LoadingOverlay("hide");
                    const totalIngresos = response.responseJSON.income;
                    const totalEgresos = response.responseJSON.expense;
                    $('#total_income').val(totalIngresos.toFixed(2));
                    $('#total_expense').val(totalEgresos.toFixed(2));
                },
            },
            language: {
                sProcessing: "Procesando...",
                sLengthMenu: "Mostrar _MENU_ registros",
                sZeroRecords: "No se encontraron resultados",
                sEmptyTable: "Ningún dato disponible en esta tabla",
                sInfo: "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                sInfoEmpty: "Mostrando registros del 0 al 0 de un total de 0 registros",
                sInfoFiltered: "(filtrado de un total de _MAX_ registros)",
                sInfoPostFix: "",
                sSearch: "Buscar:",
                sUrl: "",
                sInfoThousands: ",",
                sLoadingRecords: "Cargando...",
                oPaginate: {
                    sFirst: "Primero",
                    sLast: "Último",
                    sNext: "Siguiente",
                    sPrevious: "Anterior"
                },
                oAria: {
                    sSortAscending: ": Activar para ordenar la columna de manera ascendente",
                    sSortDescending: ": Activar para ordenar la columna de manera descendente"
                }
            },
            columns: columns,
            "bStateSave": true,
            scrollY: "350vh",
            deferRender: true,
            scrollCollapse: true,
            order: [[0, 'desc']],

        });
    }

    $('#addAntecendents, #addfamilygroup, #addinstituion, #addBalance, #addfamilygroupReport').on('click', function (e) {
        e.preventDefault();
        let isValid = false;
        let url = '';
        let form = '';
        let formIdReset = '';

        var datattr = $(this).attr('data-value');

        switch (datattr) {
            case 'btnantec':
                isValid = validateForm('#formAntecedentes');
                form = $('#formAntecedentes');
                url = $urlBase + '/admin/gestion/familia/etiologica';
                formIdReset = '#formAntecedentes';
                break;
            case 'btnfamilygroup':
                isValid = validateForm('#formSocioGrupoFamiliar');
                form = $('#formSocioGrupoFamiliar');
                url = $urlBase + '/admin/gestion/familia/family_group';
                formIdReset = '#formSocioGrupoFamiliar';
                break;
            case 'btninstituion':
                isValid = validateForm('#formSocioInstitution');
                form = $('#formSocioInstitution');
                url = $urlBase + '/admin/gestion/familia/institution';
                formIdReset = '#formSocioInstitution';
                break;
            case 'btnBalance':
                isValid = validateForm('#formBalance');
                form = $('#formBalance');
                url = $urlBase + '/admin/gestion/familia/balance';
                formIdReset = '#formBalance';
                break;
            case 'btnfamilygroupReport':
                isValid = validateForm('#formSocialGrupoFamiliar');
                form = $('#formSocialGrupoFamiliar');
                url = $urlBase + '/admin/gestion/familia/group_family_report';
                formIdReset = '#formSocialGrupoFamiliar';
                break;

        }

        if (isValid) {
            $.LoadingOverlay("show");
            $.ajax({
                headers: { 'X-CSRF-TOKEN': token },
                url: url,
                data: $.param(form.serializeArray()),
                type: 'POST',
                contentType: 'application/x-www-form-urlencoded',
            })
                .done(response => {
                    const success = response.success;

                    if (success) {
                        formReset(formIdReset)
                        if (datattr == 'btnantec') {
                            initTableAntecedente(response.data.gf_interview_id)
                        }

                        if (datattr == 'btnfamilygroup') {
                            initTableSocialFamiliGroup(response.data.gfam_socio_family_id)
                        }

                        if (datattr == 'btninstituion') {
                            initTableInstitution(response.data.gfam_socio_family_id)
                        }

                        if (datattr == 'btnBalance') {

                            initTableBalance(response.data.gf_socioeconomic_id)
                        }

                        if (datattr == 'btnfamilygroupReport') {
                            initTableReportGF(response.data.gf_social_report_id)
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
    $('#state_id,#municipality_id,.specific').on('change', function () {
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
                $('#' + filecombox).append('<option value=" ">Seleccione...</option>');
                for (var i = 0; i < datos.length; i++) {
                    $('#' + filecombox).append('<option value="' + datos[i].id + '">' + datos[i].nombre + '</option>');
                };
                $('.' + filecombox).val(parseInt(val));
            } //fin de success
        });
        $.LoadingOverlay("hide");
    })



    $('#btnAddEspecialista').on('click', function () {
        var form = $('#form-especialista');

        $.LoadingOverlay("show");
        $.ajax({
            headers: { 'X-CSRF-TOKEN': token },
            data: $.param(form.serializeArray()),
            type: 'POST',
            contentType: 'application/x-www-form-urlencoded',
            url: $urlBase + '/admin/gestion/familia/result_case/store_temp',
            success: function (resp) {
                if (resp.success) {
                    $.LoadingOverlay("hide");
                    $('#mCRUDTerapista').modal('hide');
                }
            },
            error: function (xhr, status, error) {
                handleError();
            }
        });
        $.LoadingOverlay("hide");
    });



    return {

        init: function () {

            $('.timepicker').timepicker({
                minuteStep: 1,
                showSeconds: true,
                showMeridian: false,
                snapToStep: true
            });
            const inputDate = document.getElementById('evaluation_date');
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
    interview.init();
});

function comboBoxEspecialista(role) {

    $.LoadingOverlay("show");
    $.ajax({
        dataType: "json",
        url: $urlBase + '/admin/gestion/familia/result_case/user_for_role/' + role,
        success: function (datos) {
            $('#assigned_to_user_id').empty();
            $('#assigned_to_user_id').append('<option value=" ">Seleccione...</option>');
            for (var i = 0; i < datos.length; i++) {
                $('#assigned_to_user_id').append('<option value="' + datos[i].id + '">' + datos[i].first_name + ' ' + datos[i].last_name + '</option>');
            };
        },
        error: function (xhr, status, error) {
            handleError();
        }
    });
    $.LoadingOverlay("hide");
}

