// admin.asignarespecialista.js
// Código JavaScript extraído de index.blade.php para la gestión de asignación de especialistas con FullCalendar

const url = window._module_route || '';
const token = window._csrf_token || '';
let calendar;

// Función para obtener los eventos de asignaciones
function fetchSpecialistEvents(fetchInfo, successCallback, failureCallback) {
    axios.get('/admin/gestion/familia/attendances/get_specialist_events?gf_result_case_id=' + (window._gf_result_case_id || ''))
        .then(function(response) {
            // Mapear eventos para mejor visualización
            const events = response.data.map(function(ev) {
                // Lógica para mostrar hora con AM/PM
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
                return {
                    ...ev,
                    title: hourLabel,
                    display: 'block',
                    className: 'fc-event-main',
                    extendedProps: {
                        especialista_nombre: ev.especialista_nombre || ''
                    }
                };
            });
            successCallback(events);
        })
        .catch(function(error) {
            failureCallback(error);
        });
}

document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        selectable: true,
        events: fetchSpecialistEvents,
        eventContent: function(arg) {
            // Solo mostrar la hora
            return { html: `<span>${arg.event.title}</span>` };
        },
        eventDidMount: function(info) {
            if (info.event.extendedProps && info.event.extendedProps.especialista_nombre) {
                // Usar tooltip de Bootstrap 4
                info.el.setAttribute('data-toggle', 'tooltip');
                info.el.setAttribute('data-placement', 'top');
                info.el.setAttribute('title', info.event.extendedProps.especialista_nombre);
                // Inicializar el tooltip (requiere jQuery y Bootstrap JS)
                $(info.el).tooltip({
                    container: 'body',
                    trigger: 'hover',
                    template: '<div class="tooltip bs-tooltip-top" role="tooltip"><div class="arrow"></div><div class="tooltip-inner bg-primary text-white font-weight-bold"></div></div>'
                });
            }
        },
        dateClick: function(info) {
            var dateInput = document.getElementById('date');
            if (dateInput) dateInput.value = info.dateStr;
            $('#modal_tipo_especialidad').val('');
            $('#assigned_to_user_id').html('<option value="">Seleccione...</option>');
            $('#hour_specialist').val('');
            $('#modalAgendarEspecialista').modal('show');
        },
        eventClick: function(info) {
            // Cargar datos del evento en la modal para edición
            var event = info.event;
            var props = event.extendedProps;
            // Fecha
            $('#date').val(event.startStr.split('T')[0]);
            // Hora
            if (event.startStr.split('T')[1]) {
                let h = event.startStr.split('T')[1].substring(0,5);
                $('#hour_specialist').val(h);
            }
            // Especialidad
            if (props.specialist) {
                $('#modal_tipo_especialidad').val(props.specialist || props.especialidad);
            }
            // Especialista
            if (props.especialista) {
                // Si el select ya tiene la opción, seleccionarla
                if ($('#assigned_to_user_id option[value="'+props.especialista+'"]').length) {
                    $('#assigned_to_user_id').val(props.especialista);
                } else {
                    // Si no, agregarla y seleccionarla
                    $('#assigned_to_user_id').append('<option value="'+props.especialista+'">'+(props.especialista_nombre||'Especialista')+'</option>');
                    $('#assigned_to_user_id').val(props.especialista);
                }
            }
            // Otros campos ocultos si aplica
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
            // Mostrar modal
            $('#modalAgendarEspecialista').modal('show');
            // Prevenir navegación
            info.jsEvent.preventDefault();
        }
    });
    calendar.render();
});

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
                // Recargar eventos del calendario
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
