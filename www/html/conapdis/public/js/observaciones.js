


    function initDataTable  () {

        var table = $('#dtTable');
        
        var oTable = table.dataTable({
            destroy: true,
            "loadingMessage": 'Cargando...',
            "ajax": {
                url: "/admin/building-inspections/observaciones/getObservaciones/" + $('#guide_inspectionId').val(),
                "dataSrc": "list",
            },
           
            "columns": [
            {
                "data": "id",
                "title": "ID",
                "visible": true,
                "width": "20p%",
            },
            {
                "data": "date_observation",
                "title": "Fecha",
                "visible": true,
                "width": "40%",
                "render": function(data, type, row) {
                    if (data) {
                        var date = new Date(data);
                        var day = date.getDate().toString().padStart(2, '0');
                        var month = (date.getMonth() + 1).toString().padStart(2, '0');
                        var year = date.getFullYear().toString().slice(-4);
                        return day + '/' + month + '/' + year;
                    }
                    return '-';
                }
            },
            {
                "data": "observation",
                "title": "Observación",
                "visible": true,
                "width": "40px",
            },
                {
                  "targets": -1,
                  "title": "Acción",
                  "data": null,
                  "className" : "",
                  "width": "110px",
                  "defaultContent": '<div class="text-center">' +
                  '<button type="button" class="btn btn-primary btn-xs  modal-toggle" id="btEditar" style="margin">' +
                  '<i class="fa fa-edit"></i>' +
                  '</button>' +
                  '<button type="button" class="btn btn-danger btn-xs" id="btEliminar">' +
                  '<i class="fa fa-trash"></i>' +
                  '</button>' +
                  '</div>',
              }

              ],
              

            "bStateSave": true, // save datatable state(pagination, sort, etc) in cookie.
            select: "single",
            scrollY: "350vh",
            deferRender: true,
            scrollCollapse: true,
            responsive: false,
           
            //"ordering": false, disable column ordering
            //"paging": false, disable pagination
            "order": [
            /*[0, 'asc']*/
            ],
            "lengthMenu": [
            [5, 10, 15, 20, -1],
                    [5, 10, 15, 20, "All"] // change per page values here
                    ],
            // set the initial value
            "pageLength": 10,
        });

        $('#table_tools > li > a.tool-action').on('click', function () {
            var action = $(this).attr('data-action');
            oTable.DataTable().button(action).trigger();
        });

        $('#dtTable tbody').on('click', '#btEditar, #btEliminar', function () {
            var data = oTable.DataTable().row($(this).parents('tr')).data();

            if (this.id == "btEditar") {
                editar(data);
                $('.title').text('Actualizar Participante')
                $('#btSaveCompetitor').val('Actualizar')
                $('#btSaveCompetitor').css('width','90px')
            } //fin de btEditar

            if (this.id == "btEliminar") {
                eliminar(data);
                var table = $( '#dtTable' ).DataTable();

                var d = table.row( $( this ).parents( 'tr' ) ).data();
                table.row( $( this ).parents( 'tr' ) ).remove().draw();  
                generateString();       

            }
        });

        function editar(data){           
            $('#observation').val(data.observation);
            $('#observation_id').val(data.id);
            $('#addRow').hide('');
            $('#addRow1').show('');
            $('#exampleModal').modal('show');
            
        }

        function eliminar(data){           
            $.ajax({
                url: "/admin/building-inspections/observaciones/eliminarObservacion",
                data: {
                    'id'                  : data.id,
                    '_token': $( 'meta[name="csrf-token"]' ).attr( 'content' ),
                },
                method: "POST",
                success: function(response) {
                    if(response)
                    {
                        initDataTable();
                        
                    }
                },
                error: function () {
                    //Acciones si error
                }
            });
            
        }

    }

    //initDataTable();

