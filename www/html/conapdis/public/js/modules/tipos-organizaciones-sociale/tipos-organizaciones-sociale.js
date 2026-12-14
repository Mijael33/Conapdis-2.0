var TiposOrganizacionesSociale = function () {
    var formCRUDTiposOrganizacionesSociale = $('#formCRUDTiposOrganizacionesSociale');

    var validationData = ''
   
    var setJQueryValidate = function (validationData,formCRUD) {
         formCRUDTiposOrganizacionesSociale.validate({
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

    const buttonsCrud = (id) => {
        return `
        <div class="btn-group" role="group">
            ${btnVer(id, url)}
            ${btnEditar(id, url)}
            ${btnPdf(id, url)}
            ${btnCertificate(id, url)}
            ${btnBorrar(id, url, token)}

        </div>
        `
    }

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
        { data: 'id', name: 'id', title: 'id' },
        { data: 'nombre', name: 'nombre', title: 'Nombre' },
        { data: 'status', name: 'status', title: 'Status',
            render: function (data, type, row) {
                return (parseInt(row.status) == 1) ? 'Activo' : 'Inactivo';  
            }
        },
        {
            data: 'campo', name: 'campo', title: 'Fecha Fin', className: 'text-center',
            render: function (data, type, row, meta) {
                return moment(row.campo).format("DD-MM-YYYY");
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
    $('#btn-TiposOrganizacionesSociale').on('click', function (e) {
        var formCRUD = $('#formCRUDTiposOrganizacionesSociale');
        validationData = generateValidationData(formCRUD)
        setJQueryValidate(validationData,formCRUD);

        if (formCRUDTiposOrganizacionesSociale.valid()) {

            e.preventDefault();
            formCRUDTiposOrganizacionesSociale.ajaxSubmit({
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

                        formReset('#' + formCRUDTiposOrganizacionesSociale.attr('id'));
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
    TiposOrganizacionesSociale.init();

});
