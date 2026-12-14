@extends('layout.default')
@section('content')
<div class="card">

    <div class="card-body">
        <div class="row">
            @if(Utilities::roleConect()->slug == 'gerente_fiscalizacion' || Utilities::roleConect()->slug == 'coord_nac_fiscalizacion')
            <div class="col-md-12">
                <div class="dt-buttons">
                    <a class="btn btn-success btn-large border" style="margin: 10px;" href="{{url($_module_route)}}/create">{{__('Agregar')}}</a>
                </div>
            </div>
            @endif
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
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
    const userRole = '{{ Utilities::roleConect()->slug }}'
</script>
<script src="{{ asset('js/modules/fiscalizacion/document-requirements.js') }}"></script>
@endsection