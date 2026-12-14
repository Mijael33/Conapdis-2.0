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
         Editar reporte dinámico
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        @include('admin.template-config._form', [
            'action' => route('admin.reportes.update', $reporte->id),
            'method' => 'PUT',
            'reporte' => $reporte,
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
@endsection
