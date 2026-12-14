@extends('layout.default')

@section('content')
<div class="card">
    <div class="card-header">
        <strong>Historial de Correos</strong>
    </div>
    <div class="card-body">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        <div class="mb-3">
            <span class="badge bg-secondary">Enviando: {{ $counts['sending'] }}</span>
            <span class="badge bg-success">Enviados: {{ $counts['sent'] }}</span>
            <span class="badge bg-danger">Fallidos: {{ $counts['failed'] }}</span>
        </div>
        <form method="get" class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label">Buscar</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="RIF, email, usuario, asunto, destinatario..." />
            </div>
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="status" class="form-control">
                    <option value="">-- Todos --</option>
                    @foreach(['sending','sent','failed'] as $st)
                        <option value="{{ $st }}" {{ request('status')===$st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Módulo/Gerencia</label>
                <select name="modulo_id" class="form-control">
                    <option value="">-- Todos --</option>
                    @foreach($modulos as $m)
                        <option value="{{ $m->id }}" {{ (string)request('modulo_id')===(string)$m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Desde</label>
                <input type="date" name="from" value="{{ request('from') }}" class="form-control" />
            </div>
            <div class="col-md-2">
                <label class="form-label">Hasta</label>
                <input type="date" name="to" value="{{ request('to') }}" class="form-control" />
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100" type="submit">Filtrar</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Asunto</th>
                        <th>Para</th>
                        <th>Módulo</th>
                        <th>Usuario</th>
                        <th>&nbsp;</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->id }}</td>
                            <td>{{ $log->created_at }}</td>
                            <td>
                                @if($log->status==='sent')
                                    <span class="badge bg-success">Enviado</span>
                                @elseif($log->status==='failed')
                                    <span class="badge bg-danger">Fallido</span>
                                @else
                                    <span class="badge bg-secondary">Enviando</span>
                                @endif
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($log->subject, 80) }}</td>
                            <td>
                                @php $to = is_array($log->to) ? $log->to : json_decode($log->to,true); @endphp
                                {{ $to ? implode(', ', $to) : '' }}
                            </td>
                            <td>{{ optional($log->modulo)->name }}</td>
                            <td>{{ optional($log->user)->first_name }} {{ optional($log->user)->last_name }}</td>
                            <td>
                                <a class="btn btn-xs btn-primary" href="{{ route('admin.email-logs.show', $log) }}">Ver</a>
                                @if($log->status === 'failed')
                                    <form method="post" action="{{ route('admin.email-logs.resend', $log) }}" data-resend-form>
                                        @csrf
                                        <button type="submit" class="btn btn-xs btn-warning">Reenviar</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8">Sin registros</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center overflow-auto">
            {{ $logs->onEachSide(1)->links() }}
        </div>
    </div>
</div>

<!-- Modal de confirmación para Reenviar -->
<div class="modal fade" id="resendConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar reenvío</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                ¿Deseas reenviar este correo a los mismos destinatarios?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" id="resendConfirmBtn" class="btn btn-warning">Reenviar</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
        var modalEl = document.getElementById('resendConfirmModal');
        var resendBtn = document.getElementById('resendConfirmBtn');
        var pendingForm = null;
        var bootstrapModal = null;
        try {
                // Requiere Bootstrap 5 JS presente en el layout
                bootstrapModal = modalEl ? new bootstrap.Modal(modalEl) : null;
        } catch (e) {
                bootstrapModal = null;
        }

        document.querySelectorAll('form[data-resend-form]')?.forEach(function (form) {
                form.addEventListener('submit', function (e) {
                        e.preventDefault();
                        pendingForm = form;
                        if (bootstrapModal) {
                                bootstrapModal.show();
                        } else {
                                if (confirm('¿Reenviar este correo a los mismos destinatarios?')) {
                                        pendingForm.submit();
                                }
                        }
                });
        });

        if (resendBtn) {
                resendBtn.addEventListener('click', function () {
                        if (pendingForm) {
                                pendingForm.submit();
                        }
                });
        }
});
</script>
@endsection
