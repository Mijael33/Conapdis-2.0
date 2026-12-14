var attendance = function () {
    var formCRUDattendance = $('#form-attendances');
    var formAdvisory = $('#form-advisory');
    var formCRUDQuote = $('#form-cita');


    const validationData = generateValidationData('#formCRUDacta')


    var setJQueryValidate = function (validationData) {
        formCRUDattendance.validate({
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

    let currentTab = 1; // Inicialmente en el primer tab

    function showTab(tab) {
        $('a[href="#kt_tab_pane_' + tab + '"]').tab('show');
        currentTab = tab;
    }
    //CÓDIGO SELECT DEPENDIENTES

    $('.estado_id, .municipio_id').on('change', function () {
        fillComboBox(this);
    });


    $('#btnSaveAttendacnce').on('click', function (e) {
        if (metodo == 'show') {
            showTab(2)
        } else {
            if (formCRUDattendance.valid()) {
                e.preventDefault();
                formCRUDattendance.ajaxSubmit({
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    url: url,
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function (response) {
                        if (response.success) {
                            var data = response.data;
                            showTab(2)
                            //$('#id').val(data.id);
                            $('#gfam_attendance_id').val(data.id)
                            var available = $('#have_a_disability_advisory').val()   // variable para verificar si en el step 2 marcaron quu si tenia discapacidad

                            if (available == 1) {
                                const elements = document.querySelectorAll('.disability_advisory');
                                const require = document.querySelectorAll('.addrequiredspecific');

                                elements.forEach(element => {
                                    element.style.display = '';
                                    element.style.display = 'block';
                                    element.required = true;
                                });
                                require.forEach(ele => {
                                    ele.required = true;
                                });
                            }

                            if (data.is_family == 1) {
                                const formAdvisory = document.getElementById('form-advisory');
                                //populateForm(formAdvisory, response.data);
                            }

                            Swal.fire({
                                title: 'Formato de Asitencia',
                                text: 'Asistencia guardada correctamente',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            });
                            var filecombox3 = $("#estado_id_pcd").attr('data-value')
                            var endpoint3 = $("#estado_id_pcd").attr('data-endpoint')
                            var municipio3 = $("#estado_id_pcd").attr('data-municipio')

                            var filecombox4 = $("#municipio_id_pcd").attr('data-value')
                            var endpoint4 = $("#municipio_id_pcd").attr('data-endpoint')
                            var parroquia4 = $("#municipio_id_pcd").attr('data-parroquia')
                            var d3 = fillComboBoxEdit($("#estado_id_pcd").val(), filecombox3, endpoint3, municipio3);
                            var d4 = fillComboBoxEdit(municipio3, filecombox4, endpoint4, parroquia4);

                            $.when(d3, d4).then(function (data, textStatus, jqXHR) {

                            });

                            formReset('#' + formCRUDattendance.attr('id'));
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
        }
    });

    $('#btnSaveAdvisory').on('click', function (e) {
        if (metodo == 'show') {
            initFullCalendar($('#gfam_pcd_advices_id_cita').val());
            showTab(3)
        } else {
            if (formAdvisory.valid()) {
                e.preventDefault();
                formAdvisory.ajaxSubmit({
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    url: url,
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function (response) {
                        if (response.success) {
                            var data = response.data;
                            $('#gfam_pcd_advices_id_cita').val(data.id)
                            formReset('#' + formCRUDattendance.attr('id'));
                            initFullCalendar(data.id);
                            Swal.fire({
                                title: 'Formato de PCD',
                                text: 'Datos de PCD guardados correctamente',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            });
                            showTab(3)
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
        }

    });

    window.tabClick = function () {
        initFullCalendar(id_pcd_advise);
    }

    /* save code quotes */
    $('#btnSaveCita').on('click', function (e) {
        if (formCRUDQuote.valid()) {
            e.preventDefault();
            formCRUDQuote.ajaxSubmit({
                headers: {
                    'X-CSRF-TOKEN': token
                },
                url: url,
                type: 'POST',
                data: $(this).serialize(),
                success: function (response) {
                    if (response.success) {
                        var data = response.data;
                        //formReset('#' + formCRUDattendance.attr('id'));
                        $('#kt_calendar').fullCalendar('destroy');
                        initFullCalendar($('#gfam_pcd_advices_id_cita').val());

                        Swal.fire({
                            title: 'Asignar Cita',
                            text: 'Cita Guardada Correctamente',
                            icon: 'success',
                            confirmButtonText: 'Aceptar'
                        });


                        $('#mCRUDCita').modal('hide');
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

    function initFullCalendar(id) {
        $('#kt_calendar').fullCalendar({
            header: {
                left: 'anterior,siguiente today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth, month,agendaWeek,agendaDay'
            },
            locale: 'es',
            monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
            monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
            dayNames: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
            dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
            buttonIcons: true,
            weekNumbers: true,
            navLinks: true,
            editable: true,
            eventLimit: true,
            dayMaxEvents: true,
            businessHours: true,
            selectable: true,
            contentHeight: 'auto',
            events: function (start, end, timezone, callback) {
                startM = moment(start).format('DD-MM-YYYY ');
                // endM   = moment(end).format('DD-MM-YYYY');
                $.ajax({
                    url: $urlBase + "/admin/gestion/familia/get_schedule_apoinments_by_pcd/" + id,
                    dataType: 'json',
                    success: function (doc) {

                        var events = [];

                        $.each(doc, function (i, ele) {

                            events.push({
                                title: ele.title,
                                description: ele.type_appoinment,
                                start: ele.date,
                                color: '#8950fc',
                                textColor: '#fff',
                                id: ele.id,
                                pcd_id: ele.gfam_pcd_advices_id,
                                social_worker: ele.social_worker_id,
                                hour: ele.hour


                            });
                        });
                        //console.log("esto es event", events)
                        callback(events);
                    }
                });
            },
            dayClick: function (date, jsEvent, view) {
                if (metodo == 'edit') {
                    var date_string = date.format("YYYY-MM-DD");
                    $('#date_quotes').val("" + date_string + "");
                    abrirModal();
                }

            },
            eventClick: function (calEvent, jsEvent, view) {
                if (metodo == 'edit') {
                    $('#id_quote').val(calEvent.id);
                    $('#title').val(calEvent.title);
                    $('#type_appoinment').val(calEvent.description);
                    $('#date_quotes').val(calEvent.start.format('YYYY-MM-DD'));
                    $('#gfam_pcd_advices_id_cita').val(calEvent.pcd_id);
                    $('#social_worker_id').val(calEvent.social_worker);
                    $('#hour_quotes').val(calEvent.hour);

                    $('#mCRUDCita').modal('show');
                }
            },
            eventRender: function (event, element) {
                if (metodo != 'show') {
                    element.append("<span  class='eliminar fa fa-trash' style='color:#fff' onclick='eliminar(" + event.id + ")'></span>");
                    element.find(".eliminar").click(function () {
                        $('#kt_calendar').fullCalendar('removeEvents', event.id);
                    });
                }

                element.bind('mousedown', function (e) {
                    if (e.which == 3) {

                    }
                    //$('#task_id').val(event.id);

                });

            },
            eventDrop: function (event, delta, revertFunc) {
                editDrop(event);
            },
        });
        /* setTimeout(function () {
            $('#kt_calendar').fullCalendar('render');
        }, 100); */
    }

    function abrirModal() {
        $('#title').val('');
        $('#type_appoinment').val('');
        $('#date').val('');
        $('#gfam_pcd_advices_id').val(null).trigger('change');
        $('#mCRUDCita').modal('show');
    }
    $(document).on('click', '#mCRUDCita .close, #mCRUDCita .btn-light-danger', function () {
     
        $('#mCRUDCita').modal('hide');

    });
    function editDrop(event) {

        var data = {
            'id': event.id,
            'date': event.start.format('YYYY-MM-DD'),
            'title': event.title,
            'type_appoinment': event.type_appoinment,
            'gfam_pcd_advices_id': event.pcd_id,
        };

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': token
            },
            type: "PATCH",
            url: $urlBase + "/admin/gestion/familia/attendances/" + event.id,
            data: data,
            success: function (data) {
                swal(data.message1, data.message2, "success");
                $('#calendar').fullCalendar('refetchEvents');
                resetForm('#formCRUD');
            },
            error: function (data) {
                console.log('Error:', data);
            }
        });

    }

    $('.specific,.specific_pcd').on('change', function () {
        var val = $(this).val();
        var tab = $(this).attr('data-tab')

        var filecombox = $(this).attr('data-value')
        var endpoint = $(this).attr('data-endpoint')

        $.LoadingOverlay("show");
        $.ajax({
            dataType: "json",
            url: url + '/' + endpoint + '/' + val,
            success: function (datos) {

                if (datos.length == 0) {

                }
                $('.' + filecombox).empty();
                $('.' + filecombox).append('<option value=" ">Seleccione...</option>');
                for (var i = 0; i < datos.length; i++) {
                    $('.' + filecombox).append('<option value="' + datos[i].id + '">' + datos[i].nombre + '</option>');
                };
                $('.' + filecombox).val(parseInt(val));
            } //fin de success
        });
        $.LoadingOverlay("hide");
    })


    return {

        init: function () {
            //codigo para mostrar el texto de los botones
            if (metodo == 'edit') {
                $('#btnSaveAttendacnce').text('Actualizar')
                $('#btnSaveAdvisory').text('Actualizar');
            } else if (metodo == 'show') {
                $('#btnSaveAttendacnce').text('Siguiente')
                $('#btnSaveAdvisory').text('Siguiente');
            } else {
                $('#btnSaveAttendacnce').text('Guardar')
                $('#btnSaveAdvisory').text('Guardar');
            }

            var filecombox1 = $(".estado_id").attr('data-value')
            var endpoint1 = $(".estado_id").attr('data-endpoint')
            var municipio = $(".estado_id").attr('data-municipio')

            var filecombox2 = $(".municipio_id").attr('data-value')
            var endpoint2 = $(".municipio_id").attr('data-endpoint')
            var parroquia = $(".municipio_id").attr('data-parroquia')



            $.LoadingOverlay("show");
            var d1 = fillComboBoxEdit($(".estado_id").val(), filecombox1, endpoint1, municipio);
            var d2 = fillComboBoxEdit(municipio, filecombox2, endpoint2, parroquia);

            $.when(d1, d2).then(function (data, textStatus, jqXHR) {
                $.LoadingOverlay("hide");
            });
            setJQueryValidate(validationData);

            var data = {
                'first_name': 'jose francisco',
                'last_name': 'sanchez',
                'birthdate': '12-01-1970',
                'age_for_attention': 50,
                'identity_card': 10456879,
                'have_a_disability': 1,
                'tipo_discapacidad_general_id': 4,
                'grado_discapacidad_id': 2,
                'sexo_id': '1',
                'relatioship': 'hermano',
                'estado_id': 15,
                'municipio_id': 194,
                'parroquia_id': 1016,
                'geographic_location': 'rural',
                'date_of_request': '02-08-2024',
                'phone_number': '04124569874',
                'email': 'josefrancisco@gmail.com',
                'referred_by': 'jose lopez',
                'is_family': 1,
                'indicate': 'señas',
                'require_interpreter': 1,
                'addres': 'San francisco de yare. qda seca',
            }
            const form = document.getElementById('form-attendances');
            //populateForm(form, data);

            $('.timepicker').timepicker({
                minuteStep: 1,
                showSeconds: true,
                showMeridian: false,
                snapToStep: true
            });

            $('.select2').select2({
                allowClear: true,
            });


        }
    };

}();

jQuery(document).ready(function () {
    attendance.init();

});

function eliminar(id) {

    swal({
        title: "Eliminar Cita",
        text: "Esta seguro que desea Eliminar la Cita?",
        buttons: true,
        dangerMode: true,
    })
        .then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    type: "DELETE",
                    url: $urlBase + "/admin/gestion/familia/attendances/destroy/" + id,
                    data: { _method: 'DELETE' },
                    success: function (data) {
                        swal("Cita", "Eliminada correctamente", "success");

                        $('#kt_calendar').fullCalendar('refetchEvents');

                    },
                    error: function (data) {
                        console.log('Error:', data);
                    }
                });
            } else {
                $('#kt_calendar').fullCalendar('refetchEvents');
            }

        });
}
