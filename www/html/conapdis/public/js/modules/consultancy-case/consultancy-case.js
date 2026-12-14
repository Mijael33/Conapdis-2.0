var ConsultancyCase = function () {
    var formCRUDConsultancyCase = $('#formCRUDConsultancyCase');

    var validationData = ''

    var setJQueryValidate = function (validationData, formCRUD) {
        formCRUDConsultancyCase.validate({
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

    const btnCertificate = (id, url = "/admin/act-of-compliances/generar/certificado", token, name = "Cert. ABI") => `
    <a   class="btn btn-primary btn-sm click-btn2 certificate-btn" id="certificate-btn-${id}" href="#">${name}</a>
        <input type="hidden" name="_token" value="${token}">
        <input type="hidden" name="_id" value="${id}">
    `

    const btnPdf = (id, url, name = 'Pdf') => `
    <a  class="btn btn-success btn-sm" href="${url}/pdfShow/${id}" target="_blank">
        ${name}
    </a>`
    const btnEditar = (id, url, name = 'Ver Detalles') => `
    <a  class="btn btn-warning btn-xs" href="${url}/${id}/edit">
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
            ${btnEditar(id, url)}
        </div>
        `
    }

    const columns = [
        { data: 'id', name: 'id', title: 'id' },
        {
            data: 'busine', name: 'busine', title: 'Empresa', className: 'text-center',
            render: function (data, type, row) {
                return row.busine ? row.busine.nombre : '';
            }
        },
        { data: 'guide_inspection_id', name: 'guide_inspection_id', title: 'Guía de Inspección', className: 'text-center', },
        {
            data: 'status', name: 'status', title: 'Status',
            render: function (data, type, row) {
                // Validación y visualización personalizada para status
                let statusText = '';
                let statusClass = '';
                switch (String(row.status).toLowerCase()) {
                    case 'pendiente':
                    case '0':
                        statusText = 'Pendiente';
                        statusClass = 'badge badge-warning';
                        break;
                    case 'en proceso':
                    case '2':
                        statusText = 'En Proceso';
                        statusClass = 'badge badge-info';
                        break;
                    case 'activo':
                    case '1':
                        statusText = 'Activo';
                        statusClass = 'badge badge-success';
                        break;
                    case 'inactivo':
                    case '3':
                        statusText = 'Inactivo';
                        statusClass = 'badge badge-secondary';
                        break;
                    default:
                        statusText = row.status;
                        statusClass = 'badge badge-dark';
                }
                return `<span class="${statusClass}">${statusText}</span>`;
            }
        },
        {
            data: 'created_at', name: 'created_at', title: 'Fecha', className: 'text-center',
            render: function (data, type, row, meta) {
                return moment(row.created_at).format("DD-MM-YYYY");
            }
        },
        { data: 'observations', name: 'observations', title: 'Observaciones' },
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
    $('#btn-ConsultancyCase').on('click', function (e) {
        var formCRUD = $('#formCRUDConsultancyCase');
        validationData = generateValidationData(formCRUD)
        setJQueryValidate(validationData, formCRUD);

        if (formCRUDConsultancyCase.valid()) {

            e.preventDefault();
            formCRUDConsultancyCase.ajaxSubmit({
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

                        formReset('#' + formCRUDConsultancyCase.attr('id'));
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
    ConsultancyCase.init();

});
