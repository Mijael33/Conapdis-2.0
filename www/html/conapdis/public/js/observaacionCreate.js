function addItemRow ()
{
          var formInvoice = $( '#formInvoice' );
          var d = new Date();
          var strDate = d.getFullYear() + "/" + (d.getMonth()+1) + "/" + d.getDate();

          if(true){
            var id                  = 0;
            var date_observation    = strDate;
            var observation         = $( "#observation").val();
            var guide_inspection_id = $( "#guide_inspectionId").val();
            var table               = $( '#dtTable' ).DataTable();
            var rowNode             = table

                .row.add( {
                    id: id,
                    date_observation: date_observation,
                    observation: observation,
                } ).draw()
                .node();

                
                limpiar();
                generateString();   
          }
}

var generateString = function ()
{
        //vaciar input
        $( '#observationJson' ).val('');

        var data = $.map( $( '#dtTable' ).DataTable().rows().data(), function ( item )
        {
            return {

                id: item.id,
                date_observation: item.date_observation,
                observation: item.observation,
                guide_inspection_id: item.guide_inspection_id
            };
        } );



        if ( data.length <= 0 )
        {
            bootbox.alert( "You must add at least one item." );
        } else{
            $( '#observationJson' ).val( JSON.stringify( data ) );
        }

        limpiar();
        $( "#exampleModal" ).modal('hide');
        return data;

}

var limpiar = function ()
{
 /*  $( "#date_observation" ).val('').change();
  $( "#observation" ).val('').change(); */
    $('#motivos_suspension').val('').change();
    $('#observaciones_suspension').val('').change();
    $('#fecha_suspension').val('').change();
    $('#hora_suspension').val('').change();
  
  return 1;
}

function save(){

    var d = new Date();
    var strDate = d.getFullYear() + "/" + (d.getMonth()+1) + "/" + d.getDate();

    var obs = $('#observation').val();

    /* if(obs.length == 0){
        bootbox.alert( "El campo observación no puede estar vacio" );
    }else{ */
        $.ajax({
            url: "/admin/building-inspections/observaciones/saveObservacion",
            data: {
                'date_observation'          : strDate,
                'observation'               : $( "#observation").val(),
                'guide_inspection_id'       : $( "#guide_inspectionId").val(),
                'user_id'                   : $('#user_id').val(),
                'motivos_suspension'        : $('#motivos_suspension').val(),
                'observaciones_suspension'  : $('#observaciones_suspension').val(),
                'fecha_suspension'          : $('#fecha_suspension').val(),
                'hora_suspension'           : $('#hora_suspension').val(),
                '_token': token_,
            },
            method: "POST",
            success: function(response) {
                if(response)
                {
                    successAlert(response)
                    limpiar();
                   /*  $( "#exampleModal" ).modal('hide');
                    initDataTableObs(); */
                    
                }
            },
            error: function () {
                //Acciones si error
            }
        });
   // }
};

function update(){

    var d = new Date();
    var strDate = d.getFullYear() + "/" + (d.getMonth()+1) + "/" + d.getDate();

    var obs = $('#observation').val();

    /* if(obs.length == 0){
        bootbox.alert( "El campo observación no puede estar vacio" );
    }else{ */
        $.ajax({
            url: "/admin/building-inspections/observaciones/saveObservacion",
            data: {
                'date_observation'          : strDate,
                'guide_inspection_id'       : $( "#guide_inspectionId").val(),
                'user_id'                   : $('#user_id').val(),
                'observation'               : $("#observation").val(),
                'observation_id'            : $("#observation_id").val(),
                'motivos_suspension'        : $('#motivos_suspension').val(),
                'observaciones_suspension'  : $('#observaciones_suspension').val(),
                'fecha_suspension'          : $('#fecha_suspension').val(),
                'hora_suspension'           : $('#hora_suspension').val(),
                '_token': token_,
            },
            method: "POST",
            success: function(response) {
                if(response)
                {
                    successAlert(response)
                    limpiar();
                /*     $( "#exampleModal" ).modal('hide');
                    initDataTableObs(); */
                    
                }
            },
            error: function () {
                //Acciones si error
            }
        });
    //}
};

function successAlert(response) {
    Swal.fire({
        title: 'Registro Procesado con Éxito',
        icon: "success",
        showDenyButton: false,
        showCancelButton: false,
        confirmButtonText: "Aceptar",
        denyButtonText: `Don't save`
    }).then((result) => {
        if (result.isConfirmed) {
            back()
        }
    });
}


    function initDataTableObs() {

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
                 /*  '<button type="button" class="btn btn-danger btn-xs" id="btEliminar">' +
                  '<i class="fa fa-trash"></i>' +
                  '</button>' + */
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
                    'id': data.id,
                    '_token': $( 'meta[name="csrf-token"]' ).attr( 'content' ),
                },
                method: "POST",
                success: function(response) {
                    if(response)
                    {
                        initDataTableObs();
                        
                    }
                },
                error: function () {
                    //Acciones si error
                }
            });
            
        }

    }

    //initDataTableObs();

function openModal(){
  limpiar();
  $('#addRow').show('');
    $('#addRow1').hide('');
  $( "#exampleModal" ).modal('show');
};

function closeModal(){
  limpiar();
  $( "#exampleModal" ).modal('hide');
};
