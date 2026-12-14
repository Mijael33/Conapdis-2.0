var senacoa = function () {

    const approved = (id, url, name = 'Aprobar') => `
    <a  class="btn btn-light-success btn-xs change_status" href="#" data-value="approved"  data-id="${id}">
        ${name}
    </a>`
    const denegar = (id, url, name = 'Rechazar') => `
    <a  class="btn btn-light-danger btn-xs change_status" href="#" data-value="deny"  data-id="${id}">
        ${name}
    </a>`
    const cv = (id, url, name = 'CV') => `
    <a  class="btn btn-light-warning btn-xs" href="${url}/pdf_cv/${id}" target="_blank">
        ${name}
    </a>`
    const rechazado = (id, url, name = 'Rechazado') => `
    <spam  class="btn btn-danger btn-xs">
        ${name}
    </spam>`
    const aprobado = (id, url, name = 'Aprobado') => `
    <a  class="btn btn-light-info btn-xs">
        ${name}
    </a>`

    const buttonsCrud = (id) => {
        return `
        <div class="btn-group" role="group">
            ${approved(id, url)}
            ${denegar(id, url)}
            ${cv(id, url)}
        </div>
        `
    }
    const buttonsDeny = (id) => {
        return `
        <div class="btn-group" role="group">
            ${rechazado(id, url)}
        </div>
        `
    }
    const buttonsApproved = (id) => {
        return `
        <div class="btn-group" role="group">
            ${aprobado(id, url)}
            ${cv(id, url)}
        </div>
        `
    }

    const columns = [{
        data: 'id',
        name: 'id',
        title: 'ID'
    },
    {
        data: 'created_at',
        name: 'created_at',
        title: 'Fecha',
        render: function (created_at) {
            return moment(created_at).format('DD-MM-YYYY')
        }
    },
    {
        data: 'first_name',
        name: 'first_name',
        title: 'Nombre'
    },
    {
        data: 'last_name',
        name: 'last_name',
        title: 'Apellido'
    },
    {
        data: 'identity_card',
        name: 'identity_card',
        title: 'Cédula'
    },
    {
        data: 'type_interpreter.name',
        name: 'type_interpreter.name',
        title: 'Tipo de Interprete'
    },
    {
        data: 'email',
        name: 'email',
        title: 'Correo electrónico'
    },
    {
        title: 'Acciones',
        'searchable': false,
        data: 'id',
        className: 'text-center',
        render: function (data, type, row) {
            if (row.approved == 1) {
                return buttonsApproved(row.id)
            } else if (row.approved == 2) {
                return buttonsDeny()
            } else {
                return buttonsCrud(row.id)
            }
        }

    }
    ]

    $(document).on('click', '.change_status', function (e) {
        let dataid = $(this).attr('data-id');
        let val = $(this).attr('data-value');
        console.log(val)
        Swal.fire({
            title: '¿Estás seguro?',
            text: "Esta acción no se puede deshacer",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí',
            cancelButtonText: 'No'
        }).then((result) => {
            let geturl = ''
            let title = ''
            if (val == 'approved') {
                geturl = 'senacoa/approved_interpreter/' + dataid
                title = 'Aprobar Interprete'
            } else {
                geturl = 'senacoa/deny_interpreter/' + dataid
                title = 'Rechazar Interprete'
            }
            if (result.value) {
                $.ajax({
                    url: geturl,
                    type: 'GET',
                    success: function (data) {
                        if (data.success) {
                            Swal.fire({
                                title: title,
                                text: 'Registro Procesado con Éxito.',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            });
                        }
                        datatables({ columns, url, excel: true })
                    }
                });
            }
        })


        /*  
       */
    });


    return {

        init: function () {
            // setJQueryValidate(validationData);
            var table = datatables({
                columns,
                url,
                excel: true
            })

        }
    };

}();

jQuery(document).ready(function () {
    senacoa.init();

    /*     $(document).on('click', '.approved_interpreter', function () {
    
            let val = $(this).val('value')
            alert(val)
            $(`#certificate-btn-${val}`).trigger('click')
        }) */

});







