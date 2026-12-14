@extends('layout.default')

@section('content')
<div class="container" style="max-width: 1100px;">
   
    <div class="card card-flush shadow-sm border border-primary mb-10">
        <div class="card-header bg-primary text-white text-center py-4">
            <h3 class="mb-0 fw-bold">
                <i class="fas fa-table me-2"></i>
                Agregar Tablas Rápidamente
            </h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.table-settings.bulk-store') }}">
                @csrf
                <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>
                                <div class="form-check form-check-custom form-check-solid">
                                    <input class="form-check-input custom-checkbox" type="checkbox" id="select_all">
                                    <label class="form-check-label" for="select_all" title="Seleccionar/Deseleccionar todas"></label>
                                </div>
                            </th>
                            <th>Tabla de Base de Datos</th>
                            <th>¿Es Principal?</th>
                            <th>Descripción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tables as $table)
                        <tr>
                            <td>
                                <div class="form-check form-check-custom form-check-solid">
                                    <input class="form-check-input checkbox-row custom-checkbox" type="checkbox" name="tables[{{ $table }}][selected]" value="1" id="selected_{{ $table }}">
                                    <label class="form-check-label" for="selected_{{ $table }}"></label>
                                </div>
                            </td>
                            <td>{{ $table }}</td>
                            <td>
                                <span class="switch switch-outline switch-icon switch-info">
                                    <label for="principal_{{ $table }}">
                                        <input type="checkbox" checked="checked" name="tables[{{ $table }}][es_principal]" value="1" id="principal_{{ $table }}"/>
                                        <span></span>
                                    </label>
                                </span>
                            </td>
                            <td>
                                <input type="text" name="tables[{{ $table }}][descripcion]" class="form-control" placeholder="Descripción opcional">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
                <button class="btn btn-primary">Guardar seleccionados</button>
                <a href="{{ route('admin.table-settings.index') }}" class="btn btn-secondary">Volver</a>
            </form>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
    /* Estilos para checkboxes personalizados */
    .custom-checkbox {
        width: 20px !important;
        height: 20px !important;
        cursor: pointer;
        border: 2px solid #E5EAEE !important;
        border-radius: 4px !important;
        transition: all 0.3s ease;
    }
    
    .custom-checkbox:checked {
        background-color: #009EF7 !important;
        border-color: #009EF7 !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='m6 10 3 3 6-6'/%3e%3c/svg%3e") !important;
        background-size: 12px !important;
        background-position: center !important;
        background-repeat: no-repeat !important;
    }
    
    .custom-checkbox:hover {
        border-color: #009EF7 !important;
        box-shadow: 0 0 0 0.2rem rgba(0, 158, 247, 0.25) !important;
    }
    
    .custom-checkbox:focus {
        border-color: #009EF7 !important;
        box-shadow: 0 0 0 0.2rem rgba(0, 158, 247, 0.25) !important;
        outline: none !important;
    }
    
    /* Ajustar el contenedor del checkbox para mejor alineación */
    .form-check-custom {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-height: 40px !important;
    }
</style>
@endsection

@section('scripts')
<script>
    // Función para configurar los eventos de selección múltiple
    function setupCheckboxEvents() {
        // Obtener el checkbox "Seleccionar todo"
        var selectAll = document.getElementById('select_all');
        
        if (!selectAll) {
            return;
        }
        
        // Obtener todos los checkboxes de las filas
        var rowCheckboxes = document.querySelectorAll('.checkbox-row');
        
        if (rowCheckboxes.length === 0) {
            return;
        }
        
        // Evento para el checkbox "Seleccionar todo"
        selectAll.addEventListener('click', function() {
            // Cambiar el estado de todos los checkboxes de filas
            rowCheckboxes.forEach(function(checkbox) {
                checkbox.checked = selectAll.checked;
            });
        });
        
        // Evento para los checkboxes individuales
        rowCheckboxes.forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                // Si se desmarca uno, desmarca el select_all
                if (!this.checked) {
                    selectAll.checked = false;
                } else {
                    // Verificar si todos están marcados
                    var allChecked = true;
                    rowCheckboxes.forEach(function(cb) {
                        if (!cb.checked) {
                            allChecked = false;
                        }
                    });
                    
                    if (allChecked) {
                        selectAll.checked = true;
                    }
                }
            });
        });
    }
    
    // Configurar eventos cuando el DOM esté listo
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', setupCheckboxEvents);
    } else {
        setupCheckboxEvents();
    }
    
    // Respaldo adicional
    window.addEventListener('load', setupCheckboxEvents);
</script>
@endsection

