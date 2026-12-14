var attentions = function () {
    let currentTab = 1; // Inicialmente en el primer tab
    var setJQueryValidate = function (formId, validationData) {
        formId.validate({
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

    $('.btnSaveAttentions').on('click', function (e) {
        const formId = $('#' + $(this).closest('form').attr('id'))
        if (!formId) {
            console.error('No form found for this button.');
            return;
        }
        const validationData = generateValidationData(formId);
        setJQueryValidate(formId, validationData);
        if ($(formId).valid()) {
            e.preventDefault();
            submitFormData(formId);
        }
    });

    function submitFormData(formId) {
        formId.ajaxSubmit({
            headers: {
                'X-CSRF-TOKEN': token
            },
            url: url,
            type: 'POST',
            data: $(this).serialize(),
            success: function (response) {
                if (response.success) {
                    var data = response.data;
                    $('.gf_action_plan_id').val(data.id)
                    formReset(formId);
                    Swal.fire({
                        title: 'Registro',
                        text: 'Registro Procesado con Éxito.',
                        icon: 'success',
                        confirmButtonText: 'Aceptar'
                    });
                    console.log(currentTab)
                    if (currentTab == 1) {
                        showTab(2)
                    } else {
                        goBack()
                        datatables({
                            columns,
                            url,
                            excel: true
                        })
                    }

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

    function showTab(tab) {
        $('a[href="#kt_tab_pane_' + tab + '"]').tab('show');
        currentTab = tab;
    }
    function goBack() {
        history.back();
    }

    const btnActionPlan = (id, url, name = 'Atención') => `
    <a  class="btn btn-success btn-xs" href="${url}/action_plan/${id}" >
        ${name}
    </a>`

    const Informe = (id, url, name = 'Informe') => `
    <a  class="btn btn-warning btn-xs" href="${url}/pdfShow/${id}" target="_blank">
        ${name}
    </a>`

    const Crud = (id) => {
        return `
        <div class="btn-group" role="group">    
            ${btnActionPlan(id, url)}
            ${Informe(id, url)}
        </div>
        `
    }
    const CrudTemp = (id) => {
        return `
        <div class="btn-group" role="group">    
            ${btnActionPlan(id, url)}
        </div>
        `
    }
    const Crudview = (id) => {
        return `
        <div class="btn-group" role="group">    
            ${Informe(id, url)}
        </div>
        `
    }



    const columns = [
        { data: 'id', name: 'id', title: 'id' },
        { data: 'first_name', name: 'first_name', title: 'Nombre' },
        { data: 'last_name', name: 'last_name', title: 'Apellido' },
        { data: 'birthdate', name: 'birthdate', title: 'Fecha de Nac.' },
        { data: 'identity_card', name: 'identity_card', title: 'Cédula' },
        { data: 'phone_number', name: 'phone_number', title: 'Teléfono' },
        {
            data: 'status', name: 'status', title: 'Status',

            render: function (data, type, row) {

                return (row.status == 'abierto') ? '<span class="badge badge-pill badge-primary">' + row.status + '</span>' : '<span class="badge badge-pill badge-warning">Cerrado</span>';
            }
        },
        {
            title: 'Acciones',
            searchable: false,
            data: 'id',
            className: 'text-center',
            render: function (data, type, row) {
                if (row.status == 'abierto') {
                    if (row.have_plan && row.assigned_to_user_id == user_id)
                        return Crud(data);
                    else
                        return CrudTemp(data);
                } else {
                    return Crudview(data);
                }


            }
        }
    ];

    return {
        init: function () {
            var table = datatables({
                columns,
                url,
                excel: true
            })
        }
    };

}();

jQuery(document).ready(function () {
    attentions.init();

    $(document).on('click', '.click-btn2', function () {
        let val = $(this).attr('id')
        $(`#certificate-btn-${val}`).trigger('click')
    })

});