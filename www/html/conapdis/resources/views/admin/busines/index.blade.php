@extends('layout.default')
@section('content')
<style>
    .float-right {
        float: right;
    }
    /* Legend styles */
    .action-legend {
        border: 1px solid #e9ecef;
        border-radius: .75rem;
        background: #ffffff;
        padding: 1rem 1.25rem;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
    }
    .action-legend .legend-title {
        font-weight: 600;
        font-size: .95rem;
        margin-bottom: .75rem;
        color: #344054;
        display: flex;
        align-items: center;
        gap: .5rem;
    }
    .action-legend .legend-title i {
        color: #667085;
        font-size: 1rem;
    }
    .legend-item {
        display: flex;
        align-items: center;
        gap: .6rem;
        border: 1px dashed transparent;
        border-radius: .5rem;
        padding: .45rem .6rem;
        transition: background-color .2s ease, border-color .2s ease;
    }
    .legend-item:hover {
        background-color: #f8fafc;
        border-color: #eef2f7;
    }
    .legend-item .legend-text strong {
        display: block;
        font-size: .9rem;
        color: #1f2937;
    }
    .legend-item .legend-text span {
        display: block;
        font-size: .8rem;
        color: #6b7280;
        line-height: 1.2;
    }
    .legend-item .btn[disabled],
    .legend-item .badge.disabled-sample {
        pointer-events: none !important;
        opacity: 1 !important;
        cursor: default !important;
    }
    /* Tighten xs buttons a bit if available */
    .legend-item .btn.btn-xs {
        padding: .25rem .4rem;
        font-size: .75rem;
        line-height: 1;
        border-radius: .25rem;
    }
    @media (max-width: 575.98px) {
        .action-legend { padding: .75rem .75rem; }
        .legend-item { padding: .4rem .5rem; }
    }
</style>
<div class="card">
    <div class="card-body" style="width: 100%;">
        <div class="row">
            <div class="col-md-12">
                <!-- <div class="dt-buttons">
                    <a class="btn btn-success btn-large border" style="margin: 10px;" href="{{url($_module_route)}}/create">{{__('Agregar')}}</a>
                </div> -->
            </div>
        </div>
        <!-- Legend of action buttons -->
        <div class="row">
            <div class="col-12">
                <div class="action-legend mb-3">
                    <div class="legend-title">
                        <i class="fa fa-info-circle" aria-hidden="true"></i>
                        <span>Leyenda de acciones</span>
                    </div>
                    <div class="row">
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-2">
                            <div class="legend-item">
                                <button type="button" class="btn btn-primary btn-xs" disabled aria-label="Ver">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </button>
                                <div class="legend-text">
                                    <strong>Ver</strong>
                                    <span>Abre la vista detallada del registro.</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-2">
                            <div class="legend-item">
                                <button type="button" class="btn btn-warning btn-xs" disabled aria-label="Documentos">
                                    <i class="fa fa-file" aria-hidden="true"></i>
                                </button>
                                <div class="legend-text">
                                    <strong>Documentos</strong>
                                    <span>Accede a los documentos asociados.</span>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-2">
                            <div class="legend-item">
                                <button type="button" class="btn btn-primary btn-xs" disabled aria-label="Certificado ABI">
                                    <i class="fa fa-certificate" aria-hidden="true"></i>
                                </button>
                                <div class="legend-text">
                                    <strong>Cert. ABI</strong>
                                    <span>Genera y envía el certificado de cumplimiento.</span>
                                </div>
                            </div>
                        </div> -->
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-2">
                            <div class="legend-item">
                                <button type="button" class="btn btn-info btn-xs" disabled aria-label="Notificar">
                                    <i class="fa fa-bell" aria-hidden="true"></i>
                                </button>
                                <div class="legend-text">
                                    <strong>Notificar</strong>
                                    <span>Envía una notificación a la empresa.</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-2">
                            <div class="legend-item">
                                <button type="button" class="btn btn-danger btn-xs" disabled aria-label="Cierre temporal (botón)">
                                    <i class="fa fa-ban" aria-hidden="true"></i>
                                </button>
                                <div class="legend-text">
                                    <strong>Cierre temporal</strong>
                                    <span>Marca la empresa como cierre temporal y notifica.</span>
                                </div>
                            </div>
                        </div>
                        {{-- Oculto: Solo la empresa puede editar desde Vue
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-2">
                            <div class="legend-item">
                                <button type="button" class="btn btn-info btn-xs" disabled aria-label="Editar">
                                    <i class="fa fa-edit" aria-hidden="true"></i>
                                </button>
                                <div class="legend-text">
                                    <strong>Editar</strong>
                                    <span>Abre el formulario para modificar el registro.</span>
                                </div>
                            </div>
                        </div>
                        --}}
                        {{-- Oculto: No se permite eliminar desde admin
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-2">
                            <div class="legend-item">
                                <button type="button" class="btn btn-danger btn-xs" disabled aria-label="Eliminar">
                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                </button>
                                <div class="legend-text">
                                    <strong>Eliminar</strong>
                                    <span>Elimina el registro de forma permanente.</span>
                                </div>
                            </div>
                        </div>
                        --}}
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-2">
                            <div class="legend-item">
                                <span class="badge badge-success disabled-sample" aria-label="Notificada">
                                    <i class="fa fa-check-circle" aria-hidden="true"></i> 
                                </span>
                                <div class="legend-text">
                                    <strong>Estado: Notificada</strong>
                                    <span>Indica que ya se envió la notificación.</span>
                                </div>
                            </div>
                        </div>
                     
                    </div>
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
<script src="{{ asset('js/modules/fiscalizacion/busines.js') }}"></script>
@endsection