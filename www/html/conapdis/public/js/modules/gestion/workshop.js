 
var workshop = function () {
    var formContent = $('#formContent');

    const validationData = generateValidationData('#formContent')

    const btnContentWorshop = (id, url, name = 'Contenido del Taller') => `
    
    <a  class="btn btn-success btn-xs" href="${url}/${id}/content_workshop">
        ${name}
    </a>`

    var setJQueryValidate = function (validationData) {
        formContent.validate({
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

    const Crud = (id) => {
        return `
        <div class="btn-group" role="group">
            ${btnVer(id, url)}
            ${btnEditar(id, url)}
            ${btnContentWorshop(id, url)}
            ${btnBorrar(id, url, token)}
 
        </div>
        `
    }

    const columns = [
        { data: 'id', name: 'id', title: 'id' },
        { data: 'description', name: 'description', title: 'Descripción',
            render: function (data, type, row) {
                if(row.coordination_workshop){
                    return `<span class="text-primary">${row.coordination_workshop.description}</span>`;
                }
                return `<span class="text-primary">${data}</span>`;
            }
        },
        { data: 'description', name: 'description', title: 'Coordinación',
            render: function (data, type, row) {
                if(row.coordination_module){
                    return `<span class="text-primary">${row.coordination_module.slug}</span>`;
                }
                return `<span class="text-primary">${data}</span>`;
            }
        },
        {
            data: 'status', name: 'status', title: 'Status',
            render: function (data, type, row) {
                return (row.status == 'activo') ? '<span class="badge badge-pill badge-primary">ACTIVO</span>' : '<span class="badge badge-pill badge-warning">INACTIVO</span>';
            }
        },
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


    $('#btnSaveContent').on('click', function (e) {

        if (formContent.valid()) {
            e.preventDefault();

            //editor_content.getData()

            formContent.ajaxSubmit({
                headers: {
                    'X-CSRF-TOKEN': token
                },
                url: url + '/store_content',
                type: 'POST',
                data: $(this).serialize(),
                success: function (response) {
                    if (response.success) {
                        var data = response.data;

                        initTableContent(response.data.workshop_id)

                        $('#module').val('');
                        $('#hours').val('');
                        $('#objetive').val('');
                        editor_content.setData(' ');

                        Swal.fire({
                            title: 'Contenido',
                            text: 'Contenido Guardado Correctamente',
                            icon: 'success',
                            confirmButtonText: 'Aceptar'
                        });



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
   // Llenar el selector de workshops al cambiar el módulo de coordinación

    // Guardar los talleres cargados para acceso rápido
    let loadedWorkshops = [];

    $('.coordination_module_id').on('change', function() {
        var moduleId = $(this).val();
        var $workshopSelect = $('#coordination_workshop_id');
        $workshopSelect.empty();
        $workshopSelect.append('<option value="">Seleccionar Taller</option>');
        loadedWorkshops = [];
        if (moduleId) {
            $.ajax({
                url: $urlBase + '/admin/gestion/formacion/get-workshops/' + moduleId,
                type: 'GET',
                success: function(data) {
                    loadedWorkshops = data;
                    if (data && data.length > 0) {
                        data.forEach(function(item) {
                            $workshopSelect.append('<option value="' + item.id + '">' + item.description + '</option>');
                        });
                    }
                },
                error: function(xhr) {
                    console.error('Error al obtener talleres:', xhr);
                }
            });
        }
    });

    // Al seleccionar un taller, obtener el campo horas y ejecutar una función
    $('#coordination_workshop_id').on('change', function() {
        var selectedId = $(this).val();
        var selectedWorkshop = loadedWorkshops.find(function(item) {
            return item.id == selectedId;
        });
        if (selectedWorkshop) {
            // Aquí puedes ejecutar la función que desees con selectedWorkshop.hours
            console.log('Horas del taller seleccionado:', selectedWorkshop.hours);
            //Nota : en esta seccion se realizará la lógica para calcular el monto por participante a traves del baremo de gestion
            $('#amount_by_participant').val(selectedWorkshop.hours);
            // Por ejemplo, puedes llamar a una función:
            // calcularMontoPorParticipante(selectedWorkshop.hours);
        }
    });


    return {


        init: function () {
            if (typeof obj_id !== 'undefined' && obj_id > 0) {
                console.log(obj_id, 'aquí');
                initTableContent(obj_id);
            }

            setJQueryValidate(validationData);

            var table = datatables({
                columns,
                url,
                excel: true
            })

            //demos();            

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
    workshop.init();
});


function eliminar(id) {

    swal({
        title: "Eliminar Cita",
        text: "Esta seguro que desea Eliminar la Cita?",
        icon: "warning",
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

function initTableContent(workshop_id) {
    var urlContent = $urlBase + '/admin/gestion/formacion/workshop/getData/' + workshop_id;

    const columnsContent = [
        { data: 'id', name: 'id', title: 'id' },
        { data: 'module', name: 'module', title: 'Módulo' },
        { data: 'objetive', name: 'objetive', title: 'Objetivo' },
        { data: 'hours', name: 'hours', title: 'Horas' },
        { data: 'content', name: 'content', title: 'Contenido' },
        {
            "targets": -1,
            "title": "Acción",
            "data": null,
            render: function (data, type, row, meta) {
                return '<button id="btEditar" class="btn btn-light-success font-weight-bold mr-1 mb-1 btn-sm modal-toggle" data-index="' + meta.row + '"><i class="fa fa-edit"></i></button>' +
                    '<button id="btEliminar" class="btn btn-light-danger font-weight-bold mr-1 mb-1 btn-sm" data-index="' + meta.row + '"><i class="fa fa-trash"></i></button>';
            }
        }
    ];

    customDatatables({
        element: '#table-content',
        columns: columnsContent,
        url: urlContent,
        excel: true
    });

    var oTable = $('#table-content').dataTable();

    $('#table-content tbody').on('click', '#btEditar, #btEliminar', function (e) {
        var index = $(this).data('index');
        var data = oTable.DataTable().row(index).data();


        if (this.id == "btEditar") {
            const form = document.getElementById('formContent');
            populateForm(form, data)
            editor_content.setData(data.content)
            KTUtil.scrollTop();
        }

        if (this.id == "btEliminar") {
            Swal.fire({
                title: "Eliminar Contenido ",
                text: "Esta seguro que desea Eliminar el Contenido?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si, Eliminar!"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': token
                        },
                        type: "GET",
                        url: $urlBase + "/admin/gestion/formacion/delete_content_workshop/" + data.id,

                        success: function (data) {

                            oTable.DataTable().row(index).remove().draw();
                        },
                        error: function (data) {
                            console.log('Error:', data);
                        }
                    });
                }
            });
        }
    });

}