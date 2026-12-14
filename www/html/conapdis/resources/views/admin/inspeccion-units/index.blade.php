@extends('layout.default')
@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="dt-buttons">
                    @php use App\Helpers\Utilities; @endphp
                    <!-- @if (Utilities::can('Inspeccion Units: Crear')) -->
                    <a class="btn btn-success btn-large border btn-create-inspeccion-unit" style="margin: 10px;" href="{{url($_module_route)}}/create">{{__('Agregar')}}</a>
                    <!-- @endif -->
                </div>
            </div>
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
</script>
<script src="{{ asset('js/modules/fiscalizacion/inspeccion-units.js') }}"></script>
@endsection