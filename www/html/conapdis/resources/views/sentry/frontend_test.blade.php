@extends('layouts.app')

@section('content')
<div class="card mt-4">
  <div class="card-body">
    <h4>Prueba Frontend Sentry</h4>
    <p>Usa los botones para generar eventos y verifica que lleguen a Sentry.</p>
    <div class="mb-3 d-flex flex-wrap gap-2">
      <button type="button" class="btn btn-danger mr-2 mb-2" onclick="triggerFrontendError()">Error (throw)</button>
      <button type="button" class="btn btn-warning mr-2 mb-2" onclick="triggerUnhandledRejection()">Unhandled Rejection</button>
      <button type="button" class="btn btn-info mr-2 mb-2" onclick="triggerConsoleMessage()">Mensaje manual</button>
      <button type="button" class="btn btn-secondary mr-2 mb-2" onclick="setTimeout(()=>{ undefinedFuncionQueNoExiste(); }, 300)">Error async</button>
    </div>
    <ol>
      <li>Abre DevTools (F12) pestaña Network y filtra por <code>envelope</code>.</li>
      <li>Haz click en cualquiera de los botones y comprueba petición a Sentry 200.</li>
      <li>Puedes ejecutar: <code>triggerFrontendError()</code> en consola.</li>
    </ol>
  </div>
</div>
@endsection

@section('scripts')
<script>
    if (window.Sentry) {
        Sentry.captureMessage('Página sentry-frontend-test cargada');
    }
</script>
@endsection
