var CoordinationModule = function () {
    var formCRUDCoordinationModule = $('#formCRUDCoordinationModule');

    var validationData = ''
   
    var setJQueryValidate = function (validationData,formCRUD) {
         formCRUDCoordinationModule.validate({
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

    const btnVer = (id, url) => `
        <a class="btn btn-info btn-xs" href="${url}/${id}">
            <i class="fas fa-eye"></i>
        </a>
    `;

    const btnEditar = (id, url) => `
        <a class="btn btn-warning btn-xs" href="${url}/${id}/edit">
            <i class="fas fa-edit"></i>
        </a>
    `;

    const btnBorrar = (id, url, token) => `
        <form method="POST" action="${url}/${id}" style="display: inline;">
            <input type="hidden" name="_token" value="${token}">
            <input type="hidden" name="_method" value="DELETE">
            <button type="submit" style="border-radius: 0px 5px 5px 0px;" class="btn btn-danger btn-xs" onclick="return confirm('¿Está seguro de eliminar este registro?')">
                <i class="fas fa-trash"></i>
            </button>
        </form>
    `;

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
        { data: 'id', name: 'id', title: 'ID' },
        {
            title: 'Coordinación',
            data: 'name',
            name: 'name',
            className: 'text-center',
        },
        {
            title: 'Slug',
            data: 'slug',
            name: 'slug',
            className: 'text-center',
        },
        {
            title: 'Módulo',
            data: 'modulo.name',
            name: 'modulo.name',
            className: 'text-center',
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

    $('#btn-CoordinationModule').on('click', function (e) {
        var formCRUD = $('#formCRUDCoordinationModule');
        validationData = generateValidationData(formCRUD)
        setJQueryValidate(validationData,formCRUD);

        if (formCRUDCoordinationModule.valid()) {
            e.preventDefault();
            formCRUDCoordinationModule.ajaxSubmit({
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
                        formReset('#' + formCRUDCoordinationModule.attr('id'));
                    }
                },
                error: function (error) {
                    console.error(error);
                },
                beforeSend: function () {
                    $.LoadingOverlay("show");
                }, 
                complete: function () {
                    $.LoadingOverlay("hide");
                }
            });
        }
    });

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
    CoordinationModule.init();
});
