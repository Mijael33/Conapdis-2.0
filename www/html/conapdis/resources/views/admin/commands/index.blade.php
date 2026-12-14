@extends('layout.default')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span>Ejecutar comandos</span>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.commands.logs') }}" class="btn btn-light btn-sm">Ver últimos logs</a>
      @if (session('last_run_id'))
        <a href="{{ route('admin.commands.log', session('last_run_id')) }}" class="btn btn-outline-primary btn-sm">Último log</a>
      @endif
    </div>
  </div>
  <div class="card-body">
    @if (session('status'))
      <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if (session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Botón "Ejecutar todos" removido por solicitud: no es factible -->

    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>Comando</th>
            <th>Firma</th>
            <th>Opciones por defecto</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($commands as $cmd)
            <tr>
              <td>
                <strong>{{ $cmd['label'] ?? $cmd['key'] }}</strong>
                @if(!empty($cmd['help']))
                  <div class="text-muted small">{{ $cmd['help'] }}</div>
                @endif
                @php $flags = $cmd['flags'] ?? []; @endphp
                @if (!empty($flags))
                  <div class="mt-2">
                    <div class="fw-bold small">Flags disponibles</div>
                    <ul class="small mb-0">
                      @foreach ($flags as $flag)
                        <li>
                          <code>{{ $flag['name'] }}</code>
                          <span class="text-muted">({{ $flag['type'] ?? 'texto' }}, por defecto {{ $flag['default'] ?? '-' }})</span>
                          <div class="text-muted">{{ $flag['description'] ?? '' }}</div>
                          @if(!empty($flag['example']))
                            <button type="button" class="btn btn-outline-primary btn-sm ms-1" style="padding:.15rem .5rem; font-size:.8rem;" title="Copiar e insertar en la caja de opciones" onclick="copyAndInsertFlag('{{ $cmd['key'] }}','{{ addslashes($flag['example']) }}', this)">Copiar ejemplo</button>
                          @endif
                        </li>
                      @endforeach
                    </ul>
                  </div>
                @endif
              </td>
              <td><code>{{ $cmd['signature'] }}</code></td>
              <td>
                @php $opts = $cmd['default_options'] ?? []; @endphp
                @if (empty($opts))
                  <span class="text-muted">(sin opciones)</span>
                @else
                  <ul class="mb-0">
                    @foreach ($opts as $k => $v)
                      <li><code>{{ $k }}={{ $v }}</code></li>
                    @endforeach
                  </ul>
                @endif
              </td>
              <td style="min-width:260px;">
                <form method="POST" action="{{ route('admin.commands.run', $cmd['key']) }}">
                  @csrf
                  <details>
                    <summary class="mb-1">Opciones avanzadas</summary>
                    <div class="mb-2">
                      <label class="form-label small">Flags (uno por línea, formato key=value o --key=value; admite solo texto)</label>
                      <textarea id="opts_{{ $cmd['key'] }}" name="options_text" class="form-control form-control-sm" rows="3" placeholder="--send-emails=1&#10;--only-missing=1"></textarea>
                      @if (!empty($flags))
                        @php
                          $examples = collect($flags)->pluck('example')->filter()->implode("\n");
                        @endphp
                        @if($examples !== '')
                          <div class="mt-1">
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="fillExamples('{{ $cmd['key'] }}', `{{ $examples }}`)">Insertar ejemplos</button>
                          </div>
                        @endif
                      @endif
                    </div>
                  </details>
                  <button type="submit" class="btn btn-success btn-sm">Ejecutar</button>
                  <a href="{{ route('admin.commands.logs', ['key' => $cmd['key']]) }}" class="btn btn-light btn-sm ms-1">Últimos logs</a>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" class="text-center text-muted">No hay comandos configurados</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="alert alert-info mt-3">
      Puedes ver los logs de cada ejecución en <code>storage/app/command-ui/&lt;runId&gt;.log</code> o usando la ruta <code>/admin/commands/log/&lt;runId&gt;</code>.
    </div>
  </div>
</div>
@endsection

<script>
  function fillExamples(key, text) {
    const ta = document.getElementById('opts_' + key);
    if (!ta) return;
    const prefix = ta.value && !ta.value.endsWith('\n') ? '\n' : '';
    ta.value = (ta.value || '') + prefix + text;
    ta.focus();
  }

  async function copyAndInsertFlag(key, example, btn) {
    const ta = document.getElementById('opts_' + key);
    if (ta) {
      const hasContent = ta.value && ta.value.trim().length > 0;
      ta.value = hasContent ? (ta.value + '\n' + example) : example;
      ta.focus();
    }
    try {
      if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(example);
      } else {
        // Fallback para HTTP o navegadores antiguos
        const tmp = document.createElement('textarea');
        tmp.value = example; document.body.appendChild(tmp);
        tmp.select(); document.execCommand('copy');
        document.body.removeChild(tmp);
      }
      if (btn) {
        const original = btn.textContent;
        btn.textContent = 'Copiado';
        setTimeout(() => btn.textContent = original, 1500);
      }
    } catch (e) {
      // Silencioso: si falla, al menos quedó insertado en el textarea
    }
  }
</script>
