@extends('layout.default')

@section('content')
<div class="card">
    <div class="card-header">
        {{ trans('cruds.payment.title') }}
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <table id="datatable_payments" class="display table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Módulo</th>
                            <th>Monto</th>
                            <th>Estado</th>
                            <th>Concepto</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Método de Pago</th>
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
@parent
<script>
    // Definir variables globales necesarias
    const url = '{{ route("admin.payments.index") }}';
    const token = '{{ csrf_token() }}';
    const userRole = '{{ Utilities::roleConect()->slug }}';
</script>
<script src="{{ asset('js/modules/admin/payments.js') }}"></script>
@endsection 