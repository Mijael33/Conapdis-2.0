@extends('layout.default')
@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                @if(Utilities::roleConect()->slug === 'presidenta')
                <div class="mb-3">
                    <button id="firmarMasivo" class="btn btn-success" disabled>
                        <i class="fas fa-signature"></i> Firmar Seleccionados
                    </button>
                </div>
                @endif
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <table id="datatable_abi" class="display table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th></th>
                            <th>ID</th>
                            <th>Empresa</th>
                            <th>Fiscal</th>
                            <th>Fecha Certificado</th>
                            <th>Fecha de Vencimiento</th>
                            <th>N° Certificado</th>
                            <th>Estatus</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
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
<script src="{{ asset('js/modules/fiscalizacion/certificate-abis.js') }}"></script>
@endsection