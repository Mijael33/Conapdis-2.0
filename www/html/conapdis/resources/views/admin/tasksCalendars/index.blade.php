@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('cruds.tasksCalendar.title') }}
    </div>

    <div class="card-body">
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.1.0/fullcalendar.min.css" />
        <div id="calendar"></div>

    </div>
</div>



@include('admin.tasksCalendars.modal')

@endsection

@section('scripts')
@parent
<script src='https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.17.1/moment.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.1.0/fullcalendar.min.js'></script>
<script src="{{ asset('assets/plugins/js/sweetalert.min.js/') }}"></script>
<script src="{{ asset('assets/js/jquery.validate.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/jquery.form.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/bootbox.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('assets/js/agenda.js')}}"></script>
<script>
    $('#is_inspection').on('change', function(){
        if( $(this).prop('checked') ) {
            $('#busines').show('slow', function() {
                // Reinicializar select2 después de mostrar el elemento
                $('#busine_id').select2();
            });
        }else{
            $('#busines').hide('hide');
            $('#busine_id').val(null).trigger('change');
        }
    });
</script>

@stop