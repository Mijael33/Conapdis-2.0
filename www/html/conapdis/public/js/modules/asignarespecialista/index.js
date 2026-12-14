// public/js/modules/asignarespecialista/index.js
// JavaScript para la vista de asignar especialista (conapdis)

// Colores para cada tipo de especialidad
const SPECIALIST_COLORS = {
    psicopedagogia: '#568fc4ff', // azul
    docente_regular: '#38a169', // verde
    terapista_de_lenguaje: '#d69e2e', // amarillo
    terapista_ocupacional: '#805ad5', // morado
    psicologia: '#a01d79ff', // rojo
    medico: '#319795', // teal
    terapia_de_lenguaje: '#ed8936' // naranja
};

window.addEventListener('DOMContentLoaded', function() {
    const url = window._module_route || '';
    const token = window._csrf_token || '';
    let calendar;

    // Función para obtener los eventos de asignaciones
    function fetchSpecialistEvents(fetchInfo, successCallback, failureCallback) {
        axios.get('/admin/gestion/familia/attendances/get_specialist_events?gf_result_case_id=' + (window._gf_result_case_id || ''))
            .then(function(response) {
                const events = response.data.map(function(ev) {
                    let hour = ev.start ? ev.start.split('T')[1] : '';
                    let hourLabel = '';
                    if (hour) {
                        let [h, m] = hour.split(':');
                        h = parseInt(h);
                        if (h >= 8 && h < 12) {
                            hourLabel = `${h.toString().padStart(2, '0')}:${m} am`;
                        } else {
                            let displayH = h > 12 ? h - 12 : h;
                            hourLabel = `${displayH.toString().padStart(2, '0')}:${m} pm`;
                        }
                    }
                    // Determinar color según especialidad
                    let bgColor = SPECIALIST_COLORS[ev.specialist] ;
                    return {
                        ...ev,
                        title: hourLabel,
                        display: 'block',
                        className: 'fc-event-main',
                        backgroundColor: bgColor,
                        borderColor: bgColor,
                        extendedProps: {
                            especialista_nombre: ev.especialista_nombre || '',
                            specialist: ev.specialist
                        }
                    };
                });
                successCallback(events);
            })
            .catch(function(error) {
                failureCallback(error);
            });
    }

    var calendarEl = document.getElementById('calendar');
    if (calendarEl) {
        calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'es',
            selectable: true,
            events: fetchSpecialistEvents,
            eventContent: function(arg) {
                // Solo mostrar la hora, sin color inline (el color lo aplica FullCalendar)
                return { html: `<span>${arg.event.title}</span>` };
            },
            eventDidMount: function(info) {
                // Aplicar color dinámico sobre el elemento visual del evento
                var bg = info.event.backgroundColor;
                if (bg) {
                    // Para dayGrid, el contenido está en .fc-event-main
                    var main = info.el.querySelector('.fc-event-main');
                    if (main) {
                        main.style.background = bg;
                        main.style.borderColor = bg;
                    } else {
                        // fallback para otros tipos de vista
                        info.el.style.background = bg;
                        info.el.style.borderColor = bg;
                    }
                }
                if (info.event.extendedProps && info.event.extendedProps.especialista_nombre) {
                    info.el.setAttribute('title', info.event.extendedProps.especialista_nombre);
                }
            },
            dateClick: function(info) {
                var today = new Date();
                today.setHours(0,0,0,0);
                var clicked = new Date(info.dateStr + 'T00:00:00');
                clicked.setHours(0,0,0,0);
                if (clicked < today) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Fecha inválida',
                        text: 'No se puede agendar en fechas pasadas.',
                        confirmButtonColor: '#3182ce',
                    });
                    return;
                }
                var dateInput = document.getElementById('date');
                if (dateInput) dateInput.value = info.dateStr;
                $('#modal_tipo_especialidad').val('');
                $('#assigned_to_user_id').html('<option value="">Seleccione...</option>');
                $('#hour_specialist').val('');
                $('#modalAgendarEspecialista').modal('show');
            },
            eventClick: function(info) {
                var event = info.event;
                var props = event.extendedProps;
                $('#date').val(event.startStr.split('T')[0]);
                if (event.startStr.split('T')[1]) {
                    let h = event.startStr.split('T')[1].substring(0,5);
                    $('#hour_specialist').val(h);
                }
                if (props.specialist) {
                    $('#modal_tipo_especialidad').val(props.specialist || props.especialidad);
                }
                if (props.especialista) {
                    if ($('#assigned_to_user_id option[value="'+props.especialista+'"]').length) {
                        $('#assigned_to_user_id').val(props.especialista);
                    } else {
                        $('#assigned_to_user_id').append('<option value="'+props.especialista+'">'+(props.especialista_nombre||'Especialista')+'</option>');
                        $('#assigned_to_user_id').val(props.especialista);
                    }
                }
                if (event.id) {
                    $('input[name="id"]').val(event.id);
                }
                if (props.gfam_pcd_advice_id) {
                    $('#gfam_pcd_advice_id_et').val(props.gfam_pcd_advice_id);
                }
                if (props.gf_result_case_id) {
                    $('input[name="gf_result_case_id"]').val(props.gf_result_case_id);
                }
                if (props.is_attention) {
                    $('input[name="is_attention"]').val(props.is_attention);
                }
                var eventDate = new Date(event.startStr.split('T')[0] + 'T00:00:00');
                var today = new Date();
                today.setHours(0,0,0,0);
                eventDate.setHours(0,0,0,0);
                if (eventDate < today) {
                    $('#form-agendar-especialista button[type="submit"]').prop('disabled', true).text('No disponible');
                } else {
                    $('#form-agendar-especialista button[type="submit"]').prop('disabled', false).text('Agendar');
                }
                $('#modalAgendarEspecialista').modal('show');
                info.jsEvent.preventDefault();
            }
        });
        calendar.render();
    }

    // Cargar especialistas según especialidad seleccionada en el modal
    $(document).on('change', '#modal_tipo_especialidad', function() {
        var role = $(this).val();
        if (!role) {
            $('#assigned_to_user_id').html('<option value="">Seleccione...</option>');
            return;
        }
        $.LoadingOverlay && $.LoadingOverlay("show");
        $.ajax({
            dataType: "json",
            url: '/admin/gestion/familia/result_case/user_for_role/' + encodeURIComponent(role),
            success: function (datos) {
                $('#assigned_to_user_id').empty();
                $('#assigned_to_user_id').append('<option value="">Seleccione...</option>');
                for (var i = 0; i < datos.length; i++) {
                    $('#assigned_to_user_id').append('<option value="' + datos[i].id + '">' + datos[i].first_name + ' ' + datos[i].last_name + '</option>');
                }
            },
            error: function (xhr, status, error) {
                alert('Error al cargar especialistas.');
            },
            complete: function() {
                $.LoadingOverlay && $.LoadingOverlay("hide");
            }
        });
    });

    // Guardar asignación de especialista por AJAX
    $(document).on('submit', '#form-agendar-especialista', function(e) {
        e.preventDefault();
        var form = $(this);
        var formData = form.serialize();
        $.LoadingOverlay && $.LoadingOverlay("show");
        $.ajax({
            url: '/admin/gestion/familia/attendances/save_asigned_specialist',
            method: 'POST',
            data: formData + '&_token=' + token,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: response.message,
                        confirmButtonColor: '#3182ce',
                    });
                    $('#modalAgendarEspecialista').modal('hide');
                    if (calendar) {
                        calendar.refetchEvents();
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message,
                    });
                }
            },
            error: function(xhr) {
                let msg = 'Error inesperado.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: msg,
                });
            },
            complete: function() {
                $.LoadingOverlay && $.LoadingOverlay("hide");
            }
        });
    });

    // Cerrar modal correctamente en acciones de cierre
    $(document).on('click', '[data-dismiss="modal"], .close-modal', function() {
        $('#modalAgendarEspecialista').modal('hide');
    });
});
