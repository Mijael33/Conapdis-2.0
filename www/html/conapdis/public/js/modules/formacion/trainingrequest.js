var trainigrequest = function () {
    var formCRUDVaid = $('#form-approved');

    var formCRUDValidate = $('#form-validateCertificate');

    var checkboxModel = []

    var attendanceData = [];

      var validationData = ''

    var setJQueryValidate = function (validationData, form) {
        // Verificar que form esté definido y sea un elemento válido
        if (!form) {
            console.warn('setJQueryValidate: form no está definido');
            return;
        }
        
        var $form = $(form);
        
        // Verificar que el formulario exista en el DOM y tenga el método validate
        if (!$form.length) {
            console.warn('setJQueryValidate: el formulario no existe en el DOM');
            return;
        }
        
        // Verificar que jQuery Validate esté disponible
        if (typeof $.fn.validate !== 'function') {
            console.warn('setJQueryValidate: jQuery Validate no está disponible');
            return;
        }
        
        var rules = (validationData && validationData.rules) ? validationData.rules : {};
        var messages = (validationData && validationData.messages) ? validationData.messages : {};
        
        try {
            $form.validate({
            doNotHideMessage: true,
            errorElement: 'span',
            errorClass: 'help-block help-block-error',
            focusInvalid: true,
            ignoreTitle: true,
            rules: rules,
            messages: messages,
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
        } catch (e) {
            console.error('Error al inicializar validación del formulario:', e);
        }
    }

    let val = 0

    const columns = [
        { data: 'id', name: 'id', title: 'id' },
        { data: 'proposed_date', name: 'proposed_date', title: 'Fecha',
            render: function (data, type, row) {
                return moment(data).format('DD/MM/YYYY');
            }
         },
        { data: 'busine.nombre', name: 'busine.nombre', title: 'Empresa' },
        { data: 'proposed_date', name: 'proposed_date', title: 'Taller',
            render: function (data, type, row) {
          
                return ( row.workshop.coordination_workshop && row.workshop.coordination_workshop.description) ? row.workshop.coordination_workshop.description : 'No Asignado';
            }
        
        },
        { data: 'responsible', name: 'responsible', title: 'Responsable' },
        { data: 'number_of_participants', name: 'number_of_participants', title: 'Cantidad', className: 'text-center',
            render: function (data, type, row) {
                if (row.invited_people_number == null) {
                    return row.number_of_participants;
                }else{
                    return row.number_of_participants + row.invited_people_number;
                }

                
            }
         },
        {
            data: 'zona', name: 'zona', title: 'Cert. Aprobados', className: 'text-center',
            render: function (data, type, row, meta) {
                let contador = 0;

                row.attendances.forEach(attendance => {
                    if (attendance.download === 1) {
                        contador++;
                    }
                });

                return '<button type="button" class="btn btn-light-primary btn-xs">' + contador + ' / ' + row.attendances.length + '</button>';

            }
        },
        {
            data: 'status', name: 'status', title: 'Status', className: 'text-center', visible: (roleuser != 'administracion'),
            render: function (data, type, row, meta) {

                if (row.status == 'Pendiente') {
                    /* if (row.payment_proccesed == 0) {
                        return '<button type="button" class="btn btn-light-danger btn-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="Debe ser aprobado el pago por Administración">Por Confirmar</button>';                    
                    } else { */
                         return '<button type="button" class="btn btn-light-warning btn-xs"  data-id="' + row.id + '" data-address="' + row.address + '" data-hour="' + row.start_time + '" data-fecha="' + row.proposed_date + '" id="approved">' + row.status + '</button>';           
                   // }
                   
                } else if (row.status == 'Aceptada') {
                    return '<button type="button" class="btn btn-light-success btn-xs">' + row.status + '</button>';
                } else if (row.status == 'Pago Pendiente') {
                    return '<button type="button" class="btn btn-light-info btn-xs">' + row.status + '</button>';
                }
                 else {
                    return '<button type="button" class="btn btn-light-danger btn-xs">' + row.status + '</button>';
                }

              
            }
        },
        {
            data: 'zona', name: 'zona', title: 'Aprobar Certificados', className: 'text-center', visible: (roleuser != 'administracion'),
            render: function (data, type, row, meta) {

                if (row.available_download == 0 && row.status == 'Aceptada')
                    return '<button type="button" class="btn btn-light-primary btn-xs" data-id="' + row.id + '"  id="validateCertificate">Por Aprobar</button>';
                else if (row.available_download == 1 && row.status == 'Aceptada')
                    return '<button type="button" class="btn btn-light-success btn-xs" data-id="' + row.id + '" id="validateCertificate">Aprobados</button>';
                else
                    return '<button type="button" class="btn btn-light-danger btn-xs">No Aplica</button>';

            }
        },
        {
            data: 'zona', name: 'status', title: 'Aprobar Pago', className: 'text-center', visible: (roleuser == 'administracion'),
            render: function (data, type, row, meta) {
                if (row.status == 'Pendiente')
                    if (row.payment_proccesed == 0) {
                        return '<button type="button" class="btn btn-light-warning btn-xs"  data-id="' + row.id + '" id="paymentapproved">Pendiente</button>';
                    } else {
                        return '<button type="button" class="btn btn-light-success btn-xs">Aprobado</button>';
                    }
                else
                    return '<button type="button" class="btn btn-light-success btn-xs">Aprobado</button>';

            }
        },
    ];
    $(document).on('click', '#paymentapproved', function () {
        let dataid = $(this).attr('data-id');
        Swal.fire({
            title: 'Aprobar Pago',
            showDenyButton: true,
            showCancelButton: false,
            confirmButtonText: "Aceptar",
            denyButtonText: `Denegar`
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'trainingrequest/approved_payment/' + dataid,
                    type: 'GET',
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Aprobar Pago',
                                text: 'Pago Aprobado con Éxito.',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            });
                            $('.table').DataTable().destroy();
                            $('.table').empty();
                            datatables({ columns, url, excel: true })
                        }

                    }
                });
            }
        });
    })

    $(document).on('click', '#approved', function (e) {
        let dataid = $(this).attr('data-id');
        let date = $(this).attr('data-fecha');
        let hour = $(this).attr('data-hour');
        let address = $(this).attr('data-address');
        $('#confirmation_date').val(date)
        $('#time').val(hour)
        $('#place').val(address)

        $.ajax({
            url: 'trainingrequest/get_requirement_training_request_by_id/' + dataid,
            type: 'GET',
            success: function (data) {
                const todosLosRequisitos = data.requerimientos;
                const requisitosSeleccionados = data.requerimientosSeleccionados.map(item => item.gform_requirement_id);

                actualizarVista(todosLosRequisitos, requisitosSeleccionados);
            }
        });

        $('#gform_training_request_id').val(dataid)// se alimenta el input que guardará el id de la solicitud
        $('#mCRUDApproved').modal('show');

    });
    function actualizarVista(todosLosRequisitos, requisitosSeleccionados) {
        // Obtener el contenedor donde se mostrarán los checkboxes
        const contenedorCheckboxes = document.getElementById('contenedor-checkboxes'); // Ajusta el ID según tu HTML

        // Limpiar el contenedor antes de agregar nuevos checkboxes
        contenedorCheckboxes.innerHTML = '';

        // Crear los checkboxes y marcar los seleccionados
        todosLosRequisitos.forEach(requerimiento => {
            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = 'requerimientos[]';
            checkbox.value = requerimiento.id;
            checkbox.checked = requisitosSeleccionados.includes(requerimiento.id);
            checkbox.classList.add('custom-checkbox');
            checkbox.disabled = true;

            const label = document.createElement('label');
            label.textContent = requerimiento.name;

            contenedorCheckboxes.appendChild(checkbox);
            contenedorCheckboxes.appendChild(label);

        });
    }
    /* save response request */
    $('#btnApproved').on('click', function (e) {
        var formCRUD = $('#form-approved');
        validationData = generateValidationData(formCRUD)
        setJQueryValidate(validationData, formCRUD);
        if (formCRUDVaid.valid()) {
            e.preventDefault();
            formCRUDVaid.ajaxSubmit({
                headers: {
                    'X-CSRF-TOKEN': token
                },
                url: url,
                type: 'POST',
                data: $(this).serialize(),
                success: function (response) {
                    if (response.success) {
                        var data = response.data;
                        Swal.fire({
                            title: 'Aprobar Solicitud',
                            text: 'Registro Procesado con Éxito.',
                            icon: 'success',
                            confirmButtonText: 'Aceptar'
                        });
                        formReset('#form-approved');
                        $('#mCRUDApproved').modal('hide');
                        $('.table').DataTable().destroy();
                        $('.table').empty();
                        datatables({ columns, url, excel: true })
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
    $(document).on('click', '#validateCertificate', function (e) {
        let dataid = $(this).attr('data-id');
        $('#gform_training_request').val(dataid)// se alimenta el input que guardará el id de la solicitud
        $.ajax({
            url: 'trainingrequest/get_attendences_by_training_request/' + dataid,
            type: 'GET',
            success: function (data) {
                let tableHTML = '<table class="table"><thead><tr><th>Nombre</th><th>Apellido</th><th>Cédula</th><th>Aprobar</th></tr></thead><tbody>';


                $.each(data, function (index, attendance) {

                    tableHTML += '<tr>';
                    tableHTML += '<td>' + attendance.first_name + '</td>';
                    tableHTML += '<td>' + attendance.last_name + '</td>';
                    tableHTML += '<td>' + attendance.identity_card + '</td>';
                    tableHTML += '<td style="text-align:center">';
                    tableHTML += '<label class="checkbox checkbox-lg checkbox-light-success checkbox-inline flex-shrink-0 m-0 mx-4">';
                    tableHTML += '<input name="approvedCertificate[]" type="checkbox"  onchange="getIds(' + attendance.id + ')" data-attendance-id="' + attendance.id + '"';
                    if (attendance.download === 1) {
                        tableHTML += ' checked';
                    }
                    tableHTML += '>';
                    tableHTML += '<span></span>';
                    tableHTML += '</label>';
                    tableHTML += '</td>';
                    tableHTML += '</tr>';

                    //se crea un array de objetos de todos los registros como vienen de la DB
                    attendanceData.push({
                        id: attendance.id,
                        checked: (attendance.download === 1) ? true : false
                    });
                });

                tableHTML += '</tbody></table>';
                $('#resultado').empty().html(tableHTML);
                if (data.length > 0) {
                    $('#mCRUDValidateCertificate').modal('show');
                } else {
                    Swal.fire({
                        title: 'Aviso',
                        text: 'Esta Formación NO posee asistencias registradas.',
                        icon: 'warning',
                        confirmButtonText: 'Aceptar'
                    });
                }
            }
        });
    });
    //actualiza el valor checked de los registros de attendances
    getIds = function (id) {
        const attendanceObj = attendanceData.find(obj => obj.id === id);
        attendanceObj.checked = !attendanceObj.checked;
    }

    $('#btnValidateCertificate').on('click', function (e) {
        sendDataToToServer(attendanceData, e)
    });

    function sendDataToToServer(data, e) {
        e.preventDefault();
        formCRUDValidate.ajaxSubmit({
            headers: {
                'X-CSRF-TOKEN': token
            },
            url: 'trainingrequest/validate_certificate',
            type: 'POST',
            data: { attendances: data },
            success: function (response) {
                if (response.success) {
                    var data = response.data;
                    Swal.fire({
                        title: 'Aprobar Certificados',
                        text: 'Registro Procesado con Éxito.',
                        icon: 'success',
                        confirmButtonText: 'Aceptar'
                    });
                    $('#mCRUDValidateCertificate').modal('hide');
                        $('.table').DataTable().destroy();
                        $('.table').empty();
                    datatables({ columns, url, excel: true })
                    attendanceData = []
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

    return {

        init: function () {
            // No llamar a setJQueryValidate sin form aquí, se llamará cuando sea necesario
            // setJQueryValidate(validationData); // Comentado porque requiere un form específico
            var table = datatables({
                columns,
                url,
                excel: true
            })
            $('.timepicker').timepicker({
                minuteStep: 1,
                showSeconds: true,
                showMeridian: false,
                snapToStep: true
            });

        }
    };

}();

jQuery(document).ready(function () {
    trainigrequest.init();

    $(document).on('click', '.click-btn2', function () {
        let val = $(this).attr('id')
        $(`#certificate-btn-${val}`).trigger('click')
    })

    // Cierre de modal por botón (header y footer)
    $(document).on('click', '#mCRUDApproved .close, #mCRUDApproved .btn-light-danger', function () {
     
        $('#mCRUDApproved').modal('hide');

    });
      $(document).on('click', '#mCRUDApproved .close, #mCRUDApproved .btn-light-danger', function () {
     
        $('#mCRUDApproved').modal('hide');

    });
    $(document).on('click', '#mCRUDValidateCertificate .close, #mCRUDValidateCertificate .btn-light-danger', function () {

        $('#mCRUDValidateCertificate').modal('hide');

    });

    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))

});