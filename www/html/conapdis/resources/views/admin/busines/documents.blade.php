@extends('layout.default')
@section('content')
    <style>
        .buttons-copy{
            display:none;
        }
        .buttons-csv{
            display:none;
        }
        .buttons-excel{
            display:none;
        }
        .buttons-pdf{
            display:none;
        }
        .buttons-print{
            display:none;
        }
        .buttons-collection{
            display:none;
        }
        #overlay {
            position: fixed;
            display: none;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0,0,0,0.5);
            z-index: 2;
            cursor: pointer;
    }

    #text{
    position: absolute;
    top: 50%;
    left: 50%;
    font-size: 50px;
    color: white;
    transform: translate(-50%,-50%);
    -ms-transform: translate(-50%,-50%);
    }

    #loading{
    width: 100px;
    height: 100px;
    border: 1px solid #000;
    animation-name: girarb;
    animation-duration: 50s;
    animation-iteration-count: infinite;
    animation-timing-function: linear;
    display: inline-block;
    }
    @keyframes girarb {
        from{
            transform:rotate(0deg);
        }to{
            transform:rotate(360deg);
        }
    }
    </style>
    <div class="card">
        <div class="card-header">
            Documentos de {{ trans('cruds.busine.title_singular') }} 
        </div>

        <div class="card-body">
                <div class="container-fluid">
                    <h4>Empresa:<b>{{ $busine->nombre }}</b><br><br> Rif: <b>{{ $busine->type_rif }}-{{ $busine->rif }}</b></h4>
                </div>
                <br>
            <div class="table-responsive">

                <a class="btn buttons-html5 btn-danger float-right" href="{{ route('admin.busines.index') }}" style="border-radius:20px;"><span>Regresar</span></a>

                <br><br><br>
            
                <!-- <a class="btn buttons-html5 btn-success float-right" id="aprobar" href="#"><span>Cambiar Status</span></a> -->

                <br><br><br>
                
                <table class=" table table-bordered table-striped table-hover datatable" id="example">
                        <thead>
                            <tr>
                                <th width="10"></th>
                                <th  class="text-center">Nombre del Documento</th>
                                <th  class="text-center">Estado</th>
                                <th  class="text-center">Archivo</th>
                                <th  class="text-center">Fecha de Registro</th>
                                <!-- <th  class="text-center">Acción</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($documentsReq as $row)
                                @php 
                                    $documentFile = $row->docBusineGet($busine->id);
                                @endphp
                                @if(isset($documentFile->file))
                                    <tr data-entry-id="{{ $documentFile->id }}">
                                            <td></td>
                                        
                                            <td>
                                                
                                                {{ $row->title }} 
                                            
                                            </td>
                                            <td class="text-center">
                                            
                                                @if(isset($documentFile))
                                                    @if($documentFile->status == 'pending')
                                                        <span class="btn-sm badge badge-warning">Pendiente</span>
                                                    @elseif($documentFile->status == 'approved')
                                                        <span class="btn-sm badge badge-success">Aprobado</span>
                                                    @elseif($documentFile->status == 'refused')
                                                        <span class="btn-sm badge badge-dark">Rechazado</span>
                                                    @endif 
                                                @else
                                                    <span class="btn-sm badge badge-danger">No Cargado</span>
                                                @endif 
                                            
                                            </td>                                
                                            <td>
                                                @if(isset($documentFile->file))
                                                    <a href="{{ $documentFile->file->getUrl() }}" target="_blank">
                                                        {{ trans('global.view_file') }}
                                                    </a>
                                                    <img src="{{ $documentFile->file->getUrl() }}" alt="" width="90">
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if(isset($documentFile->file))
                                                    {{ $documentFile->registration_date }}
                                                @endif
                                            </td>
                                            <!-- <td class="text-center">
                                                @if(isset($documentFile))
                                                    @if($documentFile->status == 'pending')
                                                        <button type="button" class="btn btn-success btn-xs status button" id="{{ $row->id }}" data-busine="{{ $busine_id }}" data-status="approved">Aprobar</button>
                                                    @elseif($documentFile->status == 'approved' || $documentFile->status ==  'pending')
                                                        <button type="button" class="btn btn-danger btn-xs status button_rf" id="{{ $row->id }}" data-busine="{{ $busine_id }}" data-status="refused">Rechazar</button>
                                                    @endif
                                                @endif 
                                            </td> -->
                                    
                                    </tr>
                                @endif 
                            @endforeach
                        </tbody>
                    </table>
                </div>
        </div>
    </div>
    <div id="overlay" onclick="off()">
        <div id="text">
            <img id="loading" src="{{ asset('assets/wizard/img/conapdis_circular.png') }}"  class="transformed" style="border:none;width:70px;height:70px"/>
        </div>
    </div>
    <div class="modal fade" id="refusedModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Rechazar Documento</h5>
                <button type="button"  class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="#" id="formRefused">
                    <div class="row">
                        <input type="hidden" id="id" name="id">
                        <input type="hidden" id="busine_id" name="busine_id">
                        <input type="hidden" id="status" name="status">
                    </div>
                @csrf
                    <div class="form-group">
                        <label for="exampleFormControlTextarea1">Motivo del Rechazo</label>
                        <textarea class="form-control" name="motivo" ></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="refused">Rechazar</button>
                <button type="button" class="btn btn-secondary cerrar" data-dismiss="modal">Cerrar</button>
            </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
@parent
<script>
$(document).ready(function(){
   
    var table = $('#example');
    var oTable = table.DataTable();
  $(".button").click(function(){
    
    if($(this).attr('data-status') == 'approved'){
        var status = 'Aprobar';
    }else{
        var status = 'Rechazar';
    }

    swal({
        title: ""+status+" Documento",
        text: "{{ trans('global.areYouSureStatus') }}",
        icon: "warning",
        buttons: {
            confirm : {text:'Aceptar',className:'sweet-warning'},
            cancel : 'Cancelar'
        },
        dangerMode: true,
    })
    .then((willDelete) => {
        if (willDelete) {
            document.getElementById("overlay").style.display = "block";
            $.ajax({
            headers: {'x-csrf-token': _token},
            method: 'POST',
            url: '/admin/busines-documents-status',
            data: { id: $(this).attr('id'), busine_id: $(this).attr('data-busine'), status: $(this).attr('data-status') }})
            .done(function () {
                document.getElementById("overlay").style.display = "none"; 
                location.reload() 
            })
            
        } 
    });    
  });
    $(".button_rf").click(function(){
            $('#refusedModal').modal('toggle')
            $('#id').val($(this).attr('id'))
            $('#busine_id').val($(this).attr('data-busine'))
            $('#status').val( $(this).attr('data-status'))  
    });

    $('#refused').on('click',function(){
        rechazar();
    })

    var rechazar = function(){
        let url = $urlBase + '/admin/busines/requests/changeStatus';
        let	formAction = $("#formRefused");
        formAction.ajaxSubmit({
            headers: {
                'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
            },
            url: url,
            type: 'POST',
            beforeSubmit: function (formData, jqForm, options) {
                $.LoadingOverlaySetup({
                    background      : "rgba(0, 0, 0, 0.5)",
                    image           : $urlBase + "/assets/wizard/img/conapdis_circular.png",
                    imageAnimation  : "1.5s fadein",      
                });
                $.LoadingOverlay("show");
    
            },
            success: function (responseText, statusText, xhr, $form) {
                if(responseText.success){
                    $('#refusedModal').modal('hide')
                    location.reload() 
                }else{
    
                }
    
            },complete: function(){
                $.LoadingOverlay("hide");
            }
        });
    }

  $('#aprobar').on('click', function(){
    var data = table.DataTable();
    
    var ids = $.map(oTable.rows({ selected: true }).nodes(), function (entry) {

        return $(entry).data('entry-id')

    });
    

    if (ids.length === 0) {
        swal("{{ trans('global.datatables.zero_selected') }}", {
            icon: "warning",
        });
        return
    }

    swal({
        title: "Cambiar Status",
        text: "{{ trans('global.areYouSureStatus') }}",
        icon: "warning",
        buttons: {
            confirm : {text:'Aceptar',className:'sweet-warning'},
            cancel : 'Cancelar'
        },
        dangerMode: true,
    })
    .then((willDelete) => {

        if (willDelete) {
            document.getElementById("overlay").style.display = "block";
            $.ajax({
          headers: {'x-csrf-token': _token},
          method: 'POST',
          url: "{{ route('admin.busines.changeStatus.massive') }}",
          data: { ids: ids, _method: 'POST' }})
          .done(function () { 
            document.getElementById("overlay").style.display = "none"; 
            location.reload() 
        })
            
        } 
    });
  });

});
</script>
<script src="{{ asset('assets/wizard/js/jquery.form.min.js') }}"></script>
<script src="{{ asset('assets/wizard/js/loadingoverlay.min.js') }}"></script>
@endsection