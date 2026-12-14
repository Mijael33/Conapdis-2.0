var attendanceIndex = function () {

    const Informe = (id, url, name = 'Inf. Integral') => `
    <a class="btn btn-primary btn-xs" href="${url}/pdfShow/${id}" target="_blank" data-toggle="tooltip" title="${name}" aria-label="${name}">
        <i class="fas fa-file-pdf"></i>
    </a>`

    const btnInitialInterview = (id, url, name = 'Ent. Inicial') => `
    <a class="btn btn-success btn-xs" href="${url}/get_initial_interview/${id}" data-toggle="tooltip" title="${name}" aria-label="${name}">
        <i class="fas fa-comments"></i>
    </a>`
    const asignSpecialist = (id, url, name = 'Asignar Especialista') => `
    <a class="btn btn-secondary btn-xs" href="${url}/get_asigned_specialist/${id}" data-toggle="tooltip" title="${name}" aria-label="${name}">
        <i class="fas fa-user-md"></i>
    </a>`

    const btnCloseTemp = (id, url, name = 'Proponer Cierre de Caso') => `
    <button type="button" class="btn btn-success btn-xs case-close-temp-btn" data-id="${id}" data-toggle="tooltip" title="${name}" aria-label="${name}">
        <i class="fas fa-lock"></i>
    </button>`

    const btnClose = (id, url, name = 'Cerrar Caso') => `
    <button type="button" class="btn btn-success btn-xs case-close-btn" data-id="${id}" data-toggle="tooltip" title="${name}" aria-label="${name}">
        <i class="fas fa-lock"></i>
    </button>`

    /* const Crud = (id, pcd_id,row) => {console.log(row)
        return `
        <div class="btn-group" role="group">
        ${btnVer(id, url)}
        ${btnEditar(id, url)}
        ${roleuser === 'trabajo_social' ? btnInitialInterview(id, url) : ''}
        ${Informe(pcd_id, url)}
        ${roleuser === 'coordinador_familia' ? btnClose(id, url) : ''}
        ${btnBorrar(id, url, token)}
        
        </div>
    `;
    } */
    const Crud = (id, pcd_id, row) => {
        // Si el registro está cerrado mostrar solo ver
        var actions = [];
        actions.push(btnVer(id, url));
        actions.push(btnEditar(id, url));
        // Entrevista inicial para trabajo_social
        if (roleuser === 'trabajo_social') {
            actions.push(btnInitialInterview(id, url));
        }
        // Informe
        if (pcd_id) {
            actions.push(Informe(pcd_id, url));
        }
        // Asignar especialista si aplica
        if (row.pcd && row.pcd.resultcase) {
            actions.push(asignSpecialist(id, url));
        }
        // Proponer cierre / cerrar caso según rol y estado
        if (roleuser === 'coordinador_familia' && row.pcd && row.pcd.interview && row.status == 'abierto') {
            actions.push(btnCloseTemp(id, url));
        }
        if (roleuser === 'gerencia_gestion' && row.pcd && row.pcd.interview && row.status == 'abordado') {
            actions.push(btnClose(id, url));
        }
        // Borrar
        if (btnBorrar(id, url, token)) {
            actions.push(btnBorrar(id, url, token));
        }

        return `<div class="action-group" style="display:flex; gap:.35rem; justify-content:center; align-items:center;">${actions.join('')}</div>`;
    };
    const CrudClose = (id, pcd_id) => {
        return `
        <div class="action-group" style="display:flex; gap:.35rem; justify-content:center; align-items:center;">
            ${btnVer(id, url)}
        </div>
        `
    }
    const CrudBasic = (id,row) => {
        return `
        <div class="action-group" style="display:flex; gap:.35rem; justify-content:center; align-items:center;">
            ${btnVer(id, url)}
            ${btnEditar(id, url)}
            ${roleuser === 'coordinador_familia' ? btnCloseTemp(id, url) : ''}
            ${roleuser === 'gerencia_gestion' ? btnClose(id, url) : ''}
            ${btnBorrar(id, url, token)}
        </div>
        `
    }



    const columns = [
        { data: 'id', name: 'id', title: 'id' },
        {
            data: 'pcd',
            title: 'pcd_advice_id',
            visible: false,
            render: function (data, type, row) {
                return (row.pcd) ? row.pcd.id : 0
            }
        },
        //{ data: 'pcd.id', name: 'pcd.id', title: 'pcd_advice_id', visible: true },
        { data: 'first_name', name: 'first_name', title: 'Nombre' },
        { data: 'last_name', name: 'last_name', title: 'Apellido' },
        { data: 'birthdate', name: 'birthdate', title: 'Fecha de Nac.' },
        { data: 'identity_card', name: 'identity_card', title: 'Cédula' },
        { data: 'phone_number', name: 'phone_number', title: 'Teléfono' },
        {
            data: 'is_family', name: 'is_family', title: 'Es Familiar?',
            render: function (data, type, row) {
                return (row.is_family == 1) ? '<span class="badge badge-pill badge-success">Personal</span>' : '<span class="badge badge-pill badge-primary">Familiar</span>';
            }
        },
        {
            data: 'status', name: 'status', title: 'Status',
            render: function (data, type, row) {
                if (row.status === 'abordado') {
                    return '<span class="badge badge-pill badge-info">Pendiente por aprobación</span>';
                } else if (row.status === 'cerrado') {
                    return '<span class="badge badge-pill badge-warning">cerrado</span>';
                } else if (row.status === 'abierto') {
                    return '<span class="badge badge-pill badge-primary">abierto</span>';
                } else {
                    return '<span class="badge badge-pill badge-secondary">' + row.status + '</span>';
                }
            }
        },
        {
            title: 'Acciones',
            searchable: false,
            data: 'id',
            className: 'text-center',
            render: function (data, type, row) {   
                 
                if (row.status == 'cerrado') {
                    return CrudClose(data)
                } else {
                    var id = data;
                    var pcd_id = (row.pcd) ? row.pcd.id : 0
                    if (row.pcd) {
                        return Crud(id, pcd_id,row);
                    } else {
                        return CrudBasic(id,row);
                    }
                }
            }
        }
    ];

    $(document).on('click', '.case-close-temp-btn', function (e) {
        let dataid = $(this).data('id');
        Swal.fire({
            title: 'Proponer Cierre de Caso',
            showDenyButton: true,
            showCancelButton: false,
            confirmButtonText: "Aceptar",
            denyButtonText: `Denegar`,
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'attendances/close_case_temp/' + dataid,
                    type: 'GET',
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Notificación',
                                text: 'Caso pasado aprobación para su cierre con Éxito.',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            });

                            datatables({ columns, url, excel: true })
                        }

                    }
                });
            }
        });
    })
    $(document).on('click', '.case-close-btn', function (e) {
        let dataid = $(this).data('id');
        Swal.fire({
            title: 'Aprobar Cierre de Caso',
            showDenyButton: true,
            showCancelButton: false,
            confirmButtonText: "Aceptar",
            denyButtonText: `Denegar`,
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'attendances/close_case/' + dataid,
                    type: 'GET',
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Notificación',
                                text: 'Cierre aprobado con Éxito.',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            });

                            datatables({ columns, url, excel: true })
                        }

                    }
                });
            }
        });
    })
    return {

        init: function () {

            var table = datatables({
                columns,
                url,
                excel: true
            })


        }
    };

}();

jQuery(document).ready(function () {
    attendanceIndex.init();
    // Inicializar tooltips si bootstrap tooltip está disponible
    try {
        if (typeof $.fn.tooltip === 'function') {
            $('[data-toggle="tooltip"]').tooltip({ container: 'body' });
        }
    } catch (e) {
        // silencioso
    }

});