
var SanctioningTicket = function () {
    var formCRUDSanctioningTicket = $('#formCRUDSanctioningTicket');

    var validationData = ''

    // Rol: se espera disponible como variable global roleSlug desde la vista
    const isPresidenta = () => {
        try {
            return (typeof roleSlug !== 'undefined') && (String(roleSlug).toLowerCase() === 'presidenta');
        } catch (e) { return false; }
    };

    var setJQueryValidate = function (validationData, formCRUD) {
        formCRUDSanctioningTicket.validate({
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


    const btnPdf = (id, url, name = 'Ver Boleta') => `
    <a  class="btn btn-info btn-xs" href="${url}/pdfShowBallot1/${id}" target="_blank">
        ${name}
    </a>`
    const btnPdf2 = (id, url, name = 'Ver Boleta') => `
    <a  class="btn btn-success btn-xs" href="${url}/pdfShowBallot2/${id}" target="_blank" title="Ver PDF Boleta" >
        <i class="fa fa-file-pdf"></i> 
    </a>`
    const aprobar = (id, url, name = 'Aprobar Boleta') => `
    <button type="button" class="btn btn-info btn-xs btn-aprobar-boleta " data-id="${id}" title="Aprobar Boleta" >
       <i class="fa fa-check"></i>
    </button>
    `
    const cancelar = (id, url, name = 'Cancelar Boleta') => `
    <button type="button" class="btn btn-danger btn-xs btn-cancelar-boleta " data-id="${id}" title="Cancelar Boleta" >
        <i class="fa fa-times"></i>
    </button>
    `

    // Helper para verificar rol. Se espera la variable global `roleSlug` desde la vista
    // (ya definida arriba). Usamos esa variable para determinar si el usuario es presidenta.

    const Crud = (id) => {
        return `
        <div class="btn-group" role="group">
            ${btnPdf(id, url)}
        </div>
        `
    }
    const verObservacion = (id, observacion, name = 'Ver Observación') => `
    <button type="button" 
            class="btn btn-warning btn-xs btn-ver-observacion" 
            data-id="${id}" 
            data-observacion="${observacion || 'Sin observación'}" 
            title="Ver Observación" >
        <i class="fa fa-eye"></i>
    </button>
    `

    const Crud2 = (id, row) => {
        const parts = [btnPdf2(id, url)];
        if (isPresidenta()) {
            parts.push(aprobar(id, url));
            parts.push(cancelar(id, url));
        }
        // Add observation button if status is annulled
        if (row && row.status === 'annulled' && row.description_approval) {
            parts.push(verObservacion(id, row.description_approval));
        }
        return `
        <div class="btn-group" role="group">
            ${parts.join('\n')}
        </div>
        `
    }

    const columns = [
        // Oculta ID (sigue disponible para ordenar y usar en acciones)
        { data: 'id', name: 'id', title: 'ID', visible: false, searchable: false },
        {
            data: 'fos_user', name: 'fos_user', title: 'Fiscal',
            render: function (data, type, row) {
                if (row.fos_user) {
                    return row.fos_user.first_name + ' ' + row.fos_user.last_name
                } else {
                    return ''
                }
            }
        },
        {
            data: 'empresa', name: 'empresa', title: 'Empresa',
            render: function (data, type, row) {
                if (row.empresa) {
                    return row.empresa.nombre
                } else {
                    return ''
                }
            }
        },
        { data: 'ticket_type', name: 'ticket_type', title: 'N° de Boleta' },
        {
            data: 'status', name: 'status', title: 'Status',
            render: function (data, type, row) {
                // Normalizar el valor
                const status = (row.status || '').toLowerCase();
                const map = {
                    'pending': { cls: 'badge-warning', text: 'Pendiente' },
                    'paid': { cls: 'badge-success', text: 'Boleta Pagada' },
                    'approved': { cls: 'badge-primary', text: 'Aprobada' },
                    'annulled': { cls: 'badge-danger', text: 'Anulada' },
                    'cancel': { cls: 'badge-secondary', text: 'Cancelada' }
                };
                if (map[status]) {
                    return '<span class="badge ' + map[status].cls + '">' + map[status].text + '</span>';
                }
                // Fallback genérico si aparece algún otro estado
                if (status) {
                    return '<span class="badge badge-light">' + status + '</span>';
                }
                return '';
            }
        },
        {
            data: 'current_date', name: 'current_date', title: 'Fecha', className: 'text-center',
            render: function (data, type, row, meta) {
                return moment(row.current_date).format("DD-MM-YYYY");
            }
        },
        {
            title: 'Acciones',
            searchable: false,
            data: 'id',
            className: 'text-center',
            render: function (data, type, row) {
                if (row.ticket_type == 'boleta 1')
                    return Crud(data);
                else
                    return Crud2(data, row); // Pasar toda la fila para verificar el estado y la descripción
            }
        }
    ];
    $('#btn-SanctioningTicket').on('click', function (e) {
        var formCRUD = $('#formCRUDSanctioningTicket');
        validationData = generateValidationData(formCRUD)
        setJQueryValidate(validationData, formCRUD);

        if (formCRUDSanctioningTicket.valid()) {

            e.preventDefault();
            formCRUDSanctioningTicket.ajaxSubmit({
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

                        formReset('#' + formCRUDSanctioningTicket.attr('id'));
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

    $('#tab-boleta2').on('click', function () {
        const urlBoleta2 = url + '?ticket_type=boleta 2';
        datatablestTwo({
            columns: columns,
            url: urlBoleta2,
            excel: true
        });
    });

    const datatablestTwo = ({ columns, url, excel = false }) => {

        const dom = excel === true ? 'Bfrtip' : 'frtip'
        $('.table_2').DataTable({
            destroy: true,
            lengthMenu: [[10, 25, 50,], [10, 25, 50]],
            pageLength: 10,
            dom: 'Blfrtpi',
            buttons: [

                { extend: 'pdf', className: 'btn green btn-outline' },
                { extend: 'excel', className: 'btn yellow btn-outline ' },
                { extend: 'csv', className: 'btn purple btn-outline ' }
            ],
            processing: false,
            serverSide: true,
            stateSave: false,
            responsive: true,
            "ajax": {
                url: url,
                dataSrc: "data",
                beforeSend: function () {
                    /* $.LoadingOverlaySetup({
                        background      : "rgba(0, 0, 0, 0.5)",
                        image           : $urlBase + "/assets/img/CF-02.png",
                        imageAnimation  : "1.5s fadein",      
                    }); */
                    $.LoadingOverlay("show");
                }, complete: function () {
                    $.LoadingOverlay("hide");
                },
            },
            language: {
                sProcessing: "Procesando...",
                sLengthMenu: "Mostrar _MENU_ registros",
                sZeroRecords: "No se encontraron resultados",
                sEmptyTable: "Ningún dato disponible en esta tabla",
                sInfo: "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                sInfoEmpty: "Mostrando registros del 0 al 0 de un total de 0 registros",
                sInfoFiltered: "(filtrado de un total de _MAX_ registros)",
                sInfoPostFix: "",
                sSearch: "Buscar:",
                sUrl: "",
                sInfoThousands: ",",
                sLoadingRecords: "Cargando...",
                oPaginate: {
                    sFirst: "Primero",
                    sLast: "Último",
                    sNext: "Siguiente",
                    sPrevious: "Anterior"
                },
                oAria: {
                    sSortAscending: ": Activar para ordenar la columna de manera ascendente",
                    sSortDescending: ": Activar para ordenar la columna de manera descendente"
                }
            },
            columns: columns,
            "bStateSave": true,
            scrollY: "350vh",
            deferRender: true,
            scrollCollapse: true,
            order: [[0, 'desc']],

        });
    }

    // Modal para Cancelar Boleta (se muestra al hacer clic en el botón Cancelar)
    function ensureAprobarModal() {
        if ($('#aprobarBoletaModal').length === 0) {
            $('body').append(`
                <div class="modal fade" id="aprobarBoletaModal" tabindex="-1" role="dialog" aria-labelledby="aprobarBoletaModalLabel" aria-hidden="true">
                  <div class="modal-dialog" role="document">
                    <div class="modal-content">
                      <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="aprobarBoletaModalLabel">Cancelar Boleta 2</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                        <form id="aprobarBoletaForm">
                          <input type="hidden" id="aprobar_boleta_id" name="id" />
                          <div class="form-group">
                            <label for="aprobar_boleta_desc">Motivo de la Cancelación</label>
                            <textarea class="form-control" id="aprobar_boleta_desc" name="description_approval" rows="3" required></textarea>
                          </div>
                        </form>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary close-modal-cancel" data-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-danger" id="aprobarBoletaSubmit">Confirmar Cancelación</button>
                      </div>
                    </div>
                  </div>
                </div>
            `);
        }
    }

    // Evento para mostrar el modal de cancelación al hacer click en "Aprobar Boleta"
    $(document).on('click', '.btn-aprobar-boleta', function () {
        if (!isPresidenta()) return; // Solo presidenta puede abrir modal
        const id = $(this).data('id');
        Swal.fire({
            title: '¿Está seguro de aprobar la boleta?',
            text: "Esta acción no se puede deshacer.",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, aprobar',
            cancelButtonText: 'No'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url + '/aprobar/' + id,
                    type: 'POST',
                    data: {
                        _token: token
                    },
                    beforeSend: function () {
                        $.LoadingOverlay("show");
                    },
                    success: function (response) {
                        $('.table_2').DataTable().ajax.reload();
                        Swal.fire('Boleta', response.mensaje);
                    },
                    error: function (xhr) {
                        Swal.fire('Error', 'Ocurrió un error al aprobar la boleta.', 'error');
                    },
                    complete: function () {
                        $.LoadingOverlay("hide");
                    }
                });
            }
        });
    });

    // Evento para mostrar el modal de aprobación al hacer click en "Cancelar Boleta"
    $(document).on('click', '.btn-cancelar-boleta', function () {
        if (!isPresidenta()) return; // Solo presidenta puede abrir modal
        ensureAprobarModal();
        const id = $(this).data('id');
        $('#aprobar_boleta_id').val(id);
        $('#aprobar_boleta_desc').val('');
        $('#aprobarBoletaModal').modal('show');
    });

    // Cerrar modal al hacer clic en .close-modal-cancel
    $(document).on('click', '.close-modal-cancel', function () {
        $('#aprobarBoletaModal').modal('hide');
    });

    // Evento para enviar la cancelación por AJAX
    $(document).on('click', '#aprobarBoletaSubmit', function () {
        const id = $('#aprobar_boleta_id').val();
        const descripcion = $('#aprobar_boleta_desc').val();
        if (!descripcion) {
            alert('Debe ingresar una descripción.');
            return;
        }
        $.ajax({
            url: url + '/cancelar/' + id,
            type: 'POST',
            data: {
                descripcion: descripcion,
                _token: token
            },
            beforeSend: function () {
                $.LoadingOverlay("show");
            },
            success: function (response) {
                $('#aprobarBoletaModal').modal('hide');
                $('.table_2').DataTable().ajax.reload();
                alertSuccess(response);
            },
            error: function (xhr) {
                alert('Ocurrió un error al cancelar la boleta.');
            },
            complete: function () {
                $.LoadingOverlay("hide");
            }
        });
    });

    function alertSuccess(response) {
        Swal.fire({
            title: response.mensaje,
            showDenyButton: false,
            showCancelButton: false,
            confirmButtonText: "Aceptar",
            denyButtonText: `Don't save`
        }).then((result) => {

        });
    }

    // Evento para mostrar la observación al hacer clic en el botón de ver observación
    $(document).on('click', '.btn-ver-observacion', function () {
        const observacion = $(this).data('observacion');
        Swal.fire({
            title: 'Observación de Anulación',
            text: observacion,
            icon: 'info',
            confirmButtonText: 'Cerrar',
            confirmButtonColor: '#3085d6',
        });
    });

    return {

        init: function () {
            //setJQueryValidate(validationData);
            var table = datatables({
                columns,
                url,
                excel: true
            })

        },
        loadBoleta2: function () {
            // Llama a datatablestTwo para la tabla de boleta 2
            const urlBoleta2 = url + '?ticket_type=boleta 2';
            datatablestTwo({
                columns: columns,
                url: urlBoleta2,
                excel: true
            });
        }
    };

}();

jQuery(document).ready(function () {
    SanctioningTicket.init();
    // Inicializar tooltips de Bootstrap
    $('body').tooltip({
        selector: '[data-toggle="tooltip"]'
    });
});
