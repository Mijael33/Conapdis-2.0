var Suplier = function () {
    var formCRUDSuplier = $('#formCRUDSuplier');

    var validationData = ''

    var setJQueryValidate = function (validationData, form) {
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
        { data: 'name', name: 'name', title: 'Nombre' },
        { data: 'rif', name: 'rif', title: 'Rif' },
        { data: 'phone', name: 'phone', title: 'Teléfono' },
        { data: 'email', name: 'email', title: 'Email' },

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
    $('#btn-Suplier').on('click', function (e) {
        var formCRUD = $('#formCRUDSuplier');
        validationData = generateValidationData(formCRUD)
        setJQueryValidate(validationData, formCRUD);

        if (formCRUDSuplier.valid()) {

            e.preventDefault();
            formCRUDSuplier.ajaxSubmit({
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

                        formReset('#' + formCRUDSuplier.attr('id'));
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

    $('#type_rif').change(function () {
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

    $('.supliers').on('change', function () {
        var val = $(this).val();
        var filecombox = $(this).attr('data-value')
        var endpoint = $(this).attr('data-endpoint')

        $.LoadingOverlay("show");
        $.ajax({
            dataType: "json",
            url: url + '/' + endpoint + '/' + val,
            success: function (datos) {

                $('#' + filecombox).empty();
                $('#' + filecombox).append('<option value=" ">Seleccione...</option>');

                for (var i = 0; i < datos.length; i++) {
                    $('#' + filecombox).append('<option value="' + datos[i].id + '">' + datos[i].nombre + '</option>');
                };
                //$('.' + filecombox).val(parseInt(val));
            } //fin de success
        });
        $.LoadingOverlay("hide");
    })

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
    Suplier.init();

});
