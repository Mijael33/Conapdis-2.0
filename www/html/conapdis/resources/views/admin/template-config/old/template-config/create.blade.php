@extends('layout.default')
<style>
  i{
    margin-right: 1rem;
    color: #fff !important
  }
  #sqlModalLabel{
    color: #fff !important;
    font-weight: bold;
  }
  ._back{
    font-size: x-large;
    font-weight: 600;
    color: #ffffff;
    background: #ffa800 !important;
  }
</style>
@section('content')
<div class="card">
    <div class="card-header _back">
         Crear nuevo reporte dinámico
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        @include('admin.template-config._form', [
            'action' => route('admin.reportes.store'),
            'method' => 'POST',
            'reporte' => null,
            'modulos' => $modulos,
            'tablasPrincipales' => $tablasPrincipales,
            'camposPorTabla' => $camposPorTabla,
            'relaciones' => $relaciones,
        ])
    </div>
</div>
@endsection
@section('scripts')
<!-- jQuery UI para drag & drop -->
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<!-- Bootstrap Icons para los íconos -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<!-- Bootstrap 5 JS Bundle (para acordeón y componentes dinámicos) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script>
    window.tablas = @json($tablasPrincipales);
    // Las demás variables se cargan desde _form.blade.php para evitar duplicación
</script>
<script src="{{ asset('js/reporte-crud.js') }}?v=1"></script>
<style>
  /* Mejor visual para los JOINs y relaciones */
  .join-badge {
    display: inline-flex;
    align-items: center;
    background: #6f42c1;
    color: #fff;
    border-radius: 2rem;
    padding: 0.35em 1em 0.35em 0.75em;
    margin: 0.25em 0.5em 0.25em 0;
    font-size: 1rem;
    font-weight: 500;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    transition: background 0.2s;
  }
  .join-badge .bi {
    margin-right: 0.5em;
    font-size: 1.1em;
  }
  .join-badge .join-type {
    background: #fff;
    color: #6f42c1;
    border-radius: 1rem;
    padding: 0.1em 0.7em;
    margin-left: 0.7em;
    font-size: 0.95em;
    font-weight: 600;
    box-shadow: 0 1px 2px rgba(0,0,0,0.04);
  }
  .joins-container {
    margin: 1.5em 0 1em 0;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
  }
</style>
<script>
// Renderiza los JOINs activos de forma moderna y elimina duplicados visuales
function renderJoins(joinList) {
    const container = document.getElementById('joins-container');
    if (!container) return;
    container.innerHTML = '';
    joinList.forEach(j => {
        const badge = document.createElement('span');
        badge.className = 'join-badge';
        badge.innerHTML = `<i class="bi bi-diagram-3"></i> ${j.tabla}
            <span class="join-type">${j.tipo || 'LEFT JOIN'}</span>`;
        container.appendChild(badge);
    });
}
// Llama esto desde tu JS principal cuando cambien los JOINs
window.renderJoins = renderJoins;
// Ejemplo de uso inicial (ajusta según tu lógica):
document.addEventListener('DOMContentLoaded', function() {
    if(window.relaciones && Array.isArray(window.relaciones)) {
        renderJoins(window.relaciones.map(r => ({ tabla: r.tabla, tipo: r.tipo })));
    }
});
</script>
@endsection
