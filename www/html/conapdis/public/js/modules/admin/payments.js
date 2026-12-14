var payments = function () {
    var formCRUD = $('#formCRUD');

    const validationData = generateValidationData('#formCRUD');

    const btnVer = (id, url) => `
        <a class="btn btn-info btn-xs" href="${url}/${id}">
            Ver
        </a>`;

    const btnAceptarPago = (id, url) => `
        <a class="btn btn-success btn-xs accept-payment" data-id="${id}" href="javascript:void(0)">
            Aceptar Pago
        </a>`;

    const btnEditar = (id, url) => `
        <a class="btn btn-primary btn-xs" href="${url}/${id}/edit">
            Editar
        </a>`;

    const btnBorrar = (id, url, token) => `
        <a class="btn btn-danger btn-xs" id="delete" data-val="${id}">
            Borrar
        </a>`;

    const buttonsCrud = (id, status) => {
        let buttons = `
        <div class="btn-group" role="group">
            `;
        
        if (status === 'pending') {
            buttons += btnAceptarPago(id, url);
        }else{
            buttons += '<span class="badge badge-primary">Pago Procesado</span>';
        }
        
        buttons += `</div>`;
        
        return buttons;
    }
        /* ${btnVer(id, url)} */
    const columns = [
        { data: 'id', name: 'id', title: 'ID' },
        { 
            data: 'module',
            name: 'module.name',
            title: 'Gerencia',
            render: function(data) {
                return data ? data.name : 'No especificado';
            }
        },
        { 
            data: 'amount',
            name: 'amount',
            title: 'Monto',
            render: function(data) {
                return new Intl.NumberFormat('es-VE', {
                    style: 'currency',
                    currency: 'VES'
                }).format(data);
            }
        },
        {
            data: 'payable_type_simple',
            name: 'payable_type_simple',
            title: 'Pago Relacionado a:',
            render: function(data) {
                if (!data) return '';
                if (data === 'SanctioningTicket') {
                    return '<span class="badge badge-primary">Boleta Sansonatoria</span>';
                }
                if (data === 'GformTrainingRequest') {
                    return '<span class="badge badge-success">Solicitud de Formación</span>';
                }
                return '';
            }
        },
        { 
            data: 'status',
            name: 'status',
            title: 'Estado',
            render: function(data) {
                const statusClasses = {
                    'pending': 'warning',
                    'processing': 'info',
                    'paid': 'success'
                };
                const statusText = {
                    'pending': 'Pendiente',
                    'processing': 'Procesando',
                    'paid': 'Pagado'
                };
                return `<span class="badge badge-${statusClasses[data]}">${statusText[data]}</span>`;
            }
        },
        { data: 'concept', name: 'concept', title: 'Concepto' },
        /* { 
            data: full_name,
            name: 'full_name',
            title: 'Nombre',
            render: function(data) {
                return `${data.first_name} ${data.last_name}`;
            }
        }, */
        { data: 'email', name: 'email', title: 'Email' },
        { data: 'phone', name: 'phone', title: 'Teléfono' },
        { data: 'method_payment', name: 'method_payment', title: 'Método de Pago' },
        {
            title: 'Acciones',
            searchable: false,
            data: null,
            className: 'text-center',
            render: function(data) {
                return buttonsCrud(data.id, data.status);
            }
        }
    ];

    var setJQueryValidate = function (validationData) {
        if (!formCRUD.length) return;
        
        formCRUD.validate({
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

    return {
        init: function () {
            if (typeof datatables === 'undefined') {
                console.error('La función datatables no está definida');
                return;
            }

            if (typeof url === 'undefined') {
                console.error('La variable url no está definida');
                return;
            }

            if (typeof token === 'undefined') {
                console.error('La variable token no está definida');
                return;
            }

            setJQueryValidate(validationData);
            
            var table = datatables({
                columns,
                url,
                excel: true
            });

            // Manejar el clic en el botón de aceptar pago
            $(document).on('click', '.accept-payment', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "¿Deseas aceptar este pago?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, aceptar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `${url}/${id}/accept`,
                            type: 'POST',
                            data: {
                                _token: token
                            },
                            success: function(response) {
                                Swal.fire(
                                    '¡Aceptado!',
                                    'El pago ha sido aceptado.',
                                    'success'
                                ).then(() => {
                                    var table = $('#datatable_payments').DataTable();
                                    table.ajax.reload();
                                });
                            },
                            error: function() {
                                Swal.fire(
                                    'Error',
                                    'Ha ocurrido un error al procesar el pago.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });
        }
    };
}();

jQuery(document).ready(function () {
    payments.init();
}); 