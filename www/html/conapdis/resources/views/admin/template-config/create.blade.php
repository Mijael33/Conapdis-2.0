@extends('layout.default')

@section('title', 'Crear Nuevo Reporte')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="bi bi-plus-circle me-2"></i>Crear Nuevo Reporte
                    </h4>
                    <a href="{{ route('admin.reportes.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Volver a Reportes
                    </a>
                </div>
                <div class="card-body">
                    @if(request()->has('type'))
                        @if(request('type') === 'sql')
                            @include('admin.template-config._form-sql', [
                                'action' => route('admin.reportes.store'),
                                'method' => 'POST',
                                'reporte' => null,
                                'modulos' => $modulos ?? []
                            ])
                        @else
                            @include('admin.template-config._form-visual', [
                                'action' => route('admin.reportes.store'),
                                'method' => 'POST',
                                'reporte' => null,
                                'modulos' => $modulos ?? [],
                                'tablasPrincipales' => $tablasPrincipales ?? [],
                                'camposPorTabla' => $camposPorTabla ?? [],
                                'relaciones' => $relaciones ?? []
                            ])
                        @endif
                    @else
                        <div class="text-center py-5">
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Tipo de reporte no especificado. 
                                <a href="{{ route('admin.reportes.index') }}" class="alert-link">Volver a la lista</a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

