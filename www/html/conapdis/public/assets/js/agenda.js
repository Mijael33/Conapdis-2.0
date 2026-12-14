var agenda = function () {

    $(".select2")

        .select2()

        .on('select2:select', function () {

            $(this).trigger('blur');

        });



    $("#formCRUD").validate({

        event: "blur",

        rules: {

            'name': "required",

            'status_id': "required",

            'tag_id': "required",

            'assigned_to_id': "required",

            'description': "required"

        },

        messages: {

            'name': "required",

            'status_id': "required",

            'tag_id': "required",

            'assigned_to_id': "required",

            'description': "required"

        },

        debug: true,

        errorElement: "label",

        submitHandler: function (form) {

            var data = $('#formCRUD').serialize();

            //console.log(data);

            $.ajax({

                type: "post",

                url: $urlBase + "/admin/tasks/tasks-save",

                data: data,

                success: function (data) {

                    swal(data.message1, data.message2, "success");

                    $('#mCRUD').modal('hide');

                    $('#calendar').fullCalendar('refetchEvents');

                    resetForm('#formCRUD');

                },

                error: function (data) {

                    console.log('Error:', data);

                }

            });

        }



    });

    var createCalendar = function (id = null, center_id = null) {

        $('#calendar').fullCalendar('destroy');

        $('#calendar').fullCalendar({

            header: {
                left: 'prev,next today',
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
            events: function (start, end, timezone, callback) {
                startM = moment(start).format('DD-MM-YYYY ');
                // endM   = moment(end).format('DD-MM-YYYY');
                $.ajax({
                    url: $urlBase + "/admin/tasks-get",
                    dataType: 'json',
                    success: function (doc) {
                        var events = [];
                        //var color = '';

                        $.each(doc, function (i, ele) {

                            events.push({
                                title: ele.name,
                                description: ele.description,
                                start: ele.due_date,
                                color: ele.colour,
                                textColor: '#ffffff',
                                id: ele.id,

                            });
                        });
                        //console.log("esto es event", events)
                        callback(events);
                    }
                });
            },

            dayClick: function (date, jsEvent, view) {
                //console.log('dayClick', jsEvent, view, date, date.format("DD-MM-YYYY HH:mm:ss"));
                var date_string = date.format("YYYY-MM-DD");

                resetForm('#formCRUD');

                $('#due_date').val("" + date_string + "");

                abrirModal();
            },

            eventClick: function (calEvent, jsEvent, view) {
                //console.log('eventClick', calEvent, jsEvent, view )

                $.ajax({
                    data: {
                        id: 1,
                    },
                    url: $urlBase + "/admin/tasks-show/" + calEvent.id,
                    dataType: 'json',

                    success: function (doc) {
                        resetForm('#formCRUD');

                        PopulateForm("#mCRUD", doc.list);

                        var date_string = moment(doc.list.due_date).format("YYYY-MM-DD");

                        console.log(doc.list.is_inspection);
                        /*  if(doc.list.is_inspection == 1){
                             $('#is_inspection').attr('checked', true);
                             $('#busines').show('slow');
                         }else{
                             $('#is_inspection').attr('checked', false);
                             $('#busines').hide('hide');
                         } */


                        var newdate = doc.list.due_date.split("-").reverse().join("-");

                        $('#due_date').val("" + date_string + "");

                        //Cargar select Multiples

                        var selectedValues = new Array();

                        $.each(doc.list.tags, function (i, e) {
                            selectedValues[i] = e.id;

                        });

                        $.each($("#tags"), function () {
                            $(this).select2('val', [selectedValues]);
                        });

                        // Cambiar el título del modal para indicar que es edición
                        $('.modal-title').text('Editar Tarea');

                        $('#mCRUD').modal('show');
                    }
                });
            },



            eventRender: function (event, element) {
                element.append("<span  class='eliminar fa fa-trash' style='color:#fff' onclick='eliminar(" + event.id + ")'></span>");
                element.find(".eliminar").click(function () {
                    $('#calendar').fullCalendar('removeEvents', event.id);
                });
                element.bind('mousedown', function (e) {
                    if (e.which == 3) {

                    }


                    $('#task_id').val(event.id);
                    //$('#mCRUD').modal('show');
                });

            },

            eventDrop: function (event, delta, revertFunc) {
                //console.log('eventDrop',event, delta, revertFunc)
                editDrop(event);
            },
        });

    };



    function editDrop(event) {

        var data = {
            'id': event.id,
            'due_date': event.start.format('YYYY-MM-DD'),
            '_token': $('#token').val()
        };

        $.ajax({
            type: "GET",
            url: $urlBase + "/admin/tasks-update",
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



    eliminar = function (id) {

        swal({

            title: "Eliminar Task",

            text: "Esta seguro que desea Eliminar el task?",

            icon: "warning",

            buttons: true,

            dangerMode: true,

        })

            .then((willDelete) => {

                if (willDelete) {

                    $.ajax({

                        type: "get",

                        url: $urlBase + "/admin/tasks-delete",

                        data: { 'id': id },

                        success: function (data) {

                            swal("Task", "Eliminado correctamente", "success");

                            $('#mCRUD').modal('hide');

                            $('#calendar').fullCalendar('refetchEvents');

                            resetForm('#formCRUD');

                        },

                        error: function (data) {

                            console.log('Error:', data);

                        }

                    });

                } else {

                    $('#calendar').fullCalendar('refetchEvents');

                }

            });



    }



    function abrirModal() {

        //resetForm('#formCRUD');

        // Limpiar el campo ID para asegurar que es una nueva tarea
        $('#id').val('');

        $('#name').removeClass('error');

        $('#description').removeClass('error');

        $('#status_id').removeClass('error');

        $('#tag_id').removeClass('error');

        $('#assigned_to_id').removeClass('error');

        $('#is_inspection').attr('checked', false);

        $('#busines').hide();

        //$('#assigned_to_id').val('');
        $("#tags option:selected").prop("selected", false);
        //$('#assigned_to_id').val(null).trigger('change');
        $('#tags').val(null).trigger('change');


        $('#name-error').html('');

        $('#status_id-error').html('');

        $('#tag_id-error').html('');

        $('#assigned_to_id-error').html('');

        $('#description-error').html('');

        // Destruir select2 existentes antes de reinicializar (solo si están inicializados)
        $('.select2').each(function () {
            if ($(this).hasClass('select2-hidden-accessible')) {
                $(this).select2('destroy');
            }
        });

        // Inicializar select2 para todos los selects
        $('.select2').select2();

        // Cambiar el título del modal para indicar que es creación
        $('.modal-title').text('Crear Tarea');

        $('#mCRUD').modal('show');

    }



    $('.cerrar').on('click', function () {

        $('#mCRUD').modal('hide');

        resetForm('#formCRUD');

        // Asegurar que el ID se limpia al cerrar
        $('#id').val('');

    });



    function resetForm(form) {

        $(form)[0].reset();

    }

    function getTaskByUser(id) {
        $.ajax({
            type: "get",
            url: $urlBase + "/admin/get-task-rol",
            data: { 'assigned_to_id': id },

            success: function (data) {
                $("#task_tag_id").empty();

                $("#task_tag_id").append('<option value="0">Seleccione</option>');
                $.each(data.list, function (id, value) {
                    $("#task_tag_id").append('<option value="' + id + '">' + value + '</option>');
                });


                $("#task_tag_id").val($('#task_tag').val()).trigger('change');
            },
            error: function (data) {
                console.log('Error:', data);
            }

        });
    }

    var PopulateForm = function (frm, data) {

        $.each(data, function (key, value) {

            var $ctrl = $('[name=' + key + ']', frm);

            if (value != null) {

                //value = value.trim();

            }

            //console.log(value, $ctrl.attr("id"));

            switch ($ctrl.attr("type")) {

                case "file":

                    //$ctrl.val(value);

                    break;

                case "text":

                case "hidden":

                case "email":

                case "tel":

                    $ctrl.val(value);

                    break;

                case "date":

                    var d = new Date(value);

                    //$ctrl.val( d.getFullYear() + '-' + ( d.getMonth() + 1 ) + '-' + d.getDate() );

                    break;

                case "radio": case "checkbox":

                    $ctrl.each(function () {

                        if ($(this).attr('value') == value) { $(this).attr("checked", value); }

                    });

                    break;

                case "select":



                    $('#' + $ctrl.attr("id")).val(value).trigger('change');



                    break;

                default:

                    $ctrl.val(value).trigger('change');
                //$ctrl.val( value );

            }

        });
    };


    return {
        init: function () {
            createCalendar($('#user_id').html(), null);
        }
    };
}();



jQuery(document).ready(function () {

    agenda.init();

    /* $('#due_date').datetimepicker({
        locale: 'es',
        autoclose: true,
        //daysOfWeekDisabled: [0, 6],
        today: true
    }); */
    $("#due_date").datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        todayHighlight: true,
        language: 'es'
    });

    // Manejar el checkbox is_inspection para mostrar/ocultar busines
    $(document).on('change', '#is_inspection', function () {
        if ($(this).prop('checked')) {
            $('#busines').show('slow', function () {
                // Destruir y reinicializar select2 después de mostrar el elemento
                if ($('#busine_id').hasClass('select2-hidden-accessible')) {
                    $('#busine_id').select2('destroy');
                }
                $('#busine_id').select2();
            });
        } else {
            $('#busines').hide('slow');
            $('#busine_id').val(null).trigger('change');
        }
    });


});

