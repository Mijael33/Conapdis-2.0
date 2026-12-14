@extends('layout.default')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <!-- <div class="col-md-12">
                <a class="btn btn-success btn-large border" style="margin: 10px;" href="{{url($_module_route)}}/create">{{__('Agregar')}}</a>
            </div> -->
        </div>
        <div class="row">
            <div class="col-md-12">
                <table class="display table table-striped table-bordered" style="width:100%">

                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const url = '{{url($_module_route)}}';
    const token = '{{ csrf_token() }}';
    
    console.log(["user_id_fiscal","empresa_id"])

</script>
<script src="{{ asset('js/modules/companyNotification/companyNotification.js') }}"></script>
@endsection


