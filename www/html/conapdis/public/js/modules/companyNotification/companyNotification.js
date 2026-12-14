var CompanyNotification = function () {
    var formCRUDCompanyNotification = $('#formCRUDCompanyNotification');

    var validationData = ''
   
    var setJQueryValidate = function (validationData,formCRUD) {
         formCRUDCompanyNotification.validate({
            doNotHideMessage: true,
            errorElement: 'span',
            errorClass: 'help-block help-block-error',
            focusInvalid: true,
            ignoreTitle: true,
                rules: validationData.rules,
                messages: validationData.messages,
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid').removeClass('is-valid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-valid').removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    if ($(form).valid()) {
                        form.submit();
                    }
                    return false;
                }
            });
    }

    let val = 0

    const btnCertificate = (id, url = "/admin/act-of-compliances/generar/certificado", token, name = "Cert. ABI") => `
    <a   class="btn btn-primary btn-sm click-btn2 certificate-btn" id="certificate-btn-${id}" href="#">${name}</a>
        <input type="hidden" name="_token" value="${token}">
        <input type="hidden" name="_id" value="${id}">
    `

    const btnPdf = (id, url, name = 'Pdf') => `
    <a  class="btn btn-success btn-sm" href="${url}/pdfShow/${id}" target="_blank">
        ${name}
    </a>`
    const btnPdfver = (id, url, name = 'Pdf') => `
    <a  class="btn btn-success btn-sm" href="${url}/pdfShowNotification/${id}" target="_blank">
        ${name}
    </a>`

    const buttonsCrud = (id) => {
        return `
        <div class="btn-group" role="group">
            ${btnPdfver(id, url)}

        </div>
        `
    }

    const Crud = (id) => {
        return `
        <div class="btn-group" role="group">
            ${btnPdfver(id, url)}
        </div>
        `
    }

    const columns = [
        // Oculta ID
        { data: 'id', name: 'id', title: 'ID', visible: false, searchable: false },
        {
            data: 'empresa',
            name: 'empresa.nombre',
            title: 'Empresa',
            defaultContent: '',
            render: function (data, type, row) {
                return (data && data.nombre) ? data.nombre : '';
            }
        },
        {
            data: 'fos_user',
            name: 'fos_user',
            title: 'Usuario Fiscal',
            defaultContent: '',
            render: function (data, type, row) {
                // Asegurar que no falle si no existe la relación y mostrar nombre completo
                const user = data || row.fos_user || row.fosUser || null;
                if (!user) return '';
                const first = user.first_name || user.firstName || '';
                const last = user.last_name || user.lastName || '';
                const fullName = `${first} ${last}`.trim();
                return fullName || '';
            }
        },
        { 
            data: 'created_at', 
            name: 'created_at', 
            title: 'Fecha de Notificación',
            render: function(data, type, row) {
                if (!data) return '';
                const date = new Date(data);
                const day = String(date.getDate()).padStart(2, '0');
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const year = date.getFullYear();
                return `${day}/${month}/${year}`;
            }
        },
        /* { data: 'status', name: 'status', title: 'Status',
            render: function (data, type, row) {
                return (parseInt(row.status) == 1) ? 'Activo' : 'Inactivo';  
            }
        }, */
        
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
    $('#btn-CompanyNotification').on('click', function (e) {
        var formCRUD = $('#formCRUDCompanyNotification');
        validationData = generateValidationData(formCRUD)
        setJQueryValidate(validationData,formCRUD);

        if (formCRUDCompanyNotification.valid()) {

            e.preventDefault();
            formCRUDCompanyNotification.ajaxSubmit({
                headers: {
                    'X-CSRF-TOKEN': token
                },
                url: url,
                type: 'POST',
                data: $(this).serialize(),
                success: function (response) {
                    if (response.success) {
                        var data = response.data;
                        successAlert(response)

                        formReset('#' + formCRUDCompanyNotification.attr('id'));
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

    return {

        init: function () {
            //setJQueryValidate(validationData);
            var table = datatables({
                columns,
                url,
                excel: true
            })

        }
    };

}();

jQuery(document).ready(function () {
    CompanyNotification.init();

});
