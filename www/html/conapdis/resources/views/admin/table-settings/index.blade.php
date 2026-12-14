@extends('layout.default')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row mb-2">
            <div class="col-md-6 d-flex align-items-center">
                <a class="btn btn-success btn-large border me-2" href="{{url($_module_route)}}/create">{{__('Agregar')}}</a>
                <a class="btn btn-info btn-large border" href="{{ route('admin.table-settings.edit-bulk') }}">Edición Masiva</a>
            </div>
            <div class="col-md-6 text-end">
                <form method="GET" action="" id="filtroForm" class="d-inline-block">
                    <label for="filtro_tipo" class="form-label fw-bold me-2 ">Filtrar:</label>
                    <select id="filtro_tipo" name="tipo" class="form-select w-auto d-inline-block form-control">
                        <option value="todas" {{ request('tipo','todas')=='todas' ? 'selected' : '' }}>Todas</option>
                        <option value="principal" {{ request('tipo','principal')=='principal' ? 'selected' : '' }}>Tablas principales</option>
                        <option value="secundaria" {{ request('tipo')=='secundaria' ? 'selected' : '' }}>Tablas secundarias</option>
                    </select>
                </form>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="table-container">
                    <table id="tableSettingsTable" class="display table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre Tabla</th>
                                <th>¿Es Principal?</th>
                                <th>Descripción</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- El contenido será llenado por DataTables JS --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    /* Asegurar que la tabla se renderice correctamente */
    #tableSettingsTable {
        width: 100% !important;
        table-layout: auto;
    }
    
    #tableSettingsTable th,
    #tableSettingsTable td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    /* Asegurar que DataTables se inicialice correctamente */
    .dataTables_wrapper {
        width: 100%;
        margin: 0 auto;
    }
    
    /* Estilos para el contenedor de la tabla */
    .table-container {
        overflow-x: auto;
        width: 100%;
    }
</style>
@endsection

@section('scripts')
<script>
    // Variables globales para tableSetting.js
    var url = '{{url($_module_route)}}';
    var token = '{{ csrf_token() }}';
    
    // Variable global para la tabla
    var tableSettingsDataTable;
    
    // Filtro por tipo - recargar tabla en lugar de enviar formulario
    document.getElementById('filtro_tipo').addEventListener('change', function() {
        if (tableSettingsDataTable) {
            tableSettingsDataTable.ajax.reload();
        }
    });
    
    // Manejar errores de Service Workers (Uppy)
    window.addEventListener('error', function(e) {
        if (e.message && e.message.includes('message channel closed')) {
            // Silenciar este error específico
            e.preventDefault();
            return false;
        }
    });
    
    // Manejar promesas rechazadas no capturadas
    window.addEventListener('unhandledrejection', function(e) {
        if (e.reason && e.reason.message && e.reason.message.includes('message channel closed')) {
            // Silenciar este error específico
            e.preventDefault();
            return false;
        }
    });
</script>
<script src="{{ asset('js/modules/tableSetting/tableSetting.js') }}"></script>
@endsection


