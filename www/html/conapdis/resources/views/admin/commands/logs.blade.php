@extends('layout.default')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span>Últimos logs de comandos</span>
    <div>
      <a href="{{ route('admin.commands.index') }}" class="btn btn-light btn-sm">Volver</a>
    </div>
  </div>
  <div class="card-body">
    <form method="GET" action="{{ route('admin.commands.logs') }}" class="row g-2 mb-3">
      <div class="col-md-5">
        <label class="form-label small">Comando</label>
        <select name="key" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">(todos)</option>
          @foreach ($commands as $c)
            <option value="{{ $c['key'] }}" {{ ($key ?? '') === $c['key'] ? 'selected' : '' }}>{{ $c['label'] ?? $c['key'] }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label small">Máx. registros</label>
        <input type="number" min="1" max="500" name="limit" value="{{ $limit }}" class="form-control form-control-sm" />
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-primary btn-sm" type="submit">Aplicar</button>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <a href="{{ route('admin.commands.logs', ['key' => $key, 'limit' => $limit]) }}" class="btn btn-outline-secondary btn-sm">Refrescar</a>
      </div>
    </form>

    @if (session('last_run_id'))
      <div class="alert alert-info py-2">
        Última ejecución: <code>{{ session('last_run_signature') }}</code>
        — <a href="{{ route('admin.commands.log', session('last_run_id')) }}">ver log {{ session('last_run_id') }}</a>
      </div>
    @endif

    <div class="table-responsive">
      <table class="table table-sm table-striped align-middle">
        <thead>
          <tr>
            <th style="width: 160px;">Fecha/Hora</th>
            <th>Comando</th>
            <th>Run ID</th>
            <th style="width: 140px;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($items as $it)
            <tr>
              <td><span class="text-muted">{{ $it['time'] }}</span></td>
              <td>
                <div><strong>{{ $it['label'] }}</strong></div>
                <div class="small text-muted"><code>{{ $it['signature'] }}</code></div>
              </td>
              <td><code>{{ $it['runId'] }}</code></td>
              <td>
                <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.commands.log', $it['runId']) }}">Ver</a>
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="copyLink('{{ route('admin.commands.log', $it['runId']) }}', this)">Copiar enlace</button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center text-muted">No hay logs aún.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
  async function copyLink(url, btn){
    try {
      if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(url);
      } else {
        const t = document.createElement('textarea');
        t.value = url; document.body.appendChild(t); t.select();
        document.execCommand('copy'); document.body.removeChild(t);
      }
      if (btn){ const old = btn.textContent; btn.textContent = 'Copiado'; setTimeout(()=> btn.textContent = old, 1500); }
    } catch(e) {}
  }
</script>
@endsection
