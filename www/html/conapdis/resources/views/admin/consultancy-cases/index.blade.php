@extends('layout.default')

@section('content')
<div class="card">
    <div class="card-body">
    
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
    
    console.log(["busine_id","guide_inspection_id","user_id","status","observations"])

</script>
<script src="{{ asset('js/modules/consultancy-case/consultancy-case.js') }}"></script>
@endsection


