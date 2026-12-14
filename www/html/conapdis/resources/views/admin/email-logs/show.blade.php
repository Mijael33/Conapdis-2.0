@extends('layout.default')

@section('content')
<div class="card">
    <div class="card-header">
        <strong>Detalle de Correo #{{ $emailLog->id }}</strong>
        <a href="{{ route('admin.email-logs.index') }}" class="btn btn-sm btn-secondary float-end">Volver</a>
    </div>
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">Fecha</dt><dd class="col-sm-9">{{ $emailLog->created_at }}</dd>
            <dt class="col-sm-3">Estado</dt><dd class="col-sm-9">{{ $emailLog->status }}</dd>
            <dt class="col-sm-3">Asunto</dt><dd class="col-sm-9">{{ $emailLog->subject }}</dd>
            <dt class="col-sm-3">Para</dt><dd class="col-sm-9">{{ implode(', ', (array) $emailLog->to) }}</dd>
            @if($emailLog->cc)
                <dt class="col-sm-3">CC</dt><dd class="col-sm-9">{{ implode(', ', (array) $emailLog->cc) }}</dd>
            @endif
            @if($emailLog->bcc)
                <dt class="col-sm-3">BCC</dt><dd class="col-sm-9">{{ implode(', ', (array) $emailLog->bcc) }}</dd>
            @endif
            <dt class="col-sm-3">Usuario</dt><dd class="col-sm-9">{{ optional($emailLog->user)->first_name }} {{ optional($emailLog->user)->last_name }} ({{ optional($emailLog->user)->email }})</dd>
            <dt class="col-sm-3">Módulo</dt><dd class="col-sm-9">{{ optional($emailLog->modulo)->name }}</dd>
            <dt class="col-sm-3">Message-ID</dt><dd class="col-sm-9">{{ $emailLog->message_id }}</dd>
            <dt class="col-sm-3">Transport</dt><dd class="col-sm-9">{{ $emailLog->transport }}</dd>
            @if($emailLog->error)
                <dt class="col-sm-3 text-danger">Error</dt><dd class="col-sm-9 text-danger">{{ $emailLog->error }}</dd>
            @endif
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if (session('resend_password'))
                <div class="alert alert-warning">
                    <strong>Credenciales temporales (solo esta vez):</strong><br>
                    Usuario: <code>{{ session('resend_username') }}</code><br>
                    Clave: <code>{{ session('resend_password') }}</code>
                </div>
            @endif
        </dl>

        @if($emailLog->html_path)
            <a class="btn btn-outline-primary" target="_blank" href="{{ route('admin.email-logs.html', $emailLog) }}">Ver HTML</a>
        @endif

        <hr />
        <h5>Reenviar correo</h5>
        <form method="post" action="{{ route('admin.email-logs.resend', $emailLog) }}" class="row g-3">
            @csrf
            <div class="col-md-6">
                <label class="form-label">Destinatarios (opcional)</label>
                <input type="text" name="to" value="" class="form-control" placeholder="correo1@dominio.com, correo2@dominio.com" />
                <small class="text-muted">Si se deja vacío, se usarán los destinatarios originales.</small>
            </div>
            <div class="col-md-6">
                <label class="form-label">Asunto (opcional)</label>
                <input type="text" name="subject" value="" class="form-control" placeholder="{{ $emailLog->subject }}" />
                <small class="text-muted">Si se deja vacío, se usará el asunto original.</small>
            </div>
            <div class="col-12">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="reset_password" id="reset_password" value="1">
                    <label class="form-check-label" for="reset_password">Reenviar con reset de clave (solo usuarios empresa)</label>
                </div>
                <button type="submit" class="btn btn-warning">Reenviar</button>
                @if(!$emailLog->html_path)
                    <small class="text-muted ms-2">No hay HTML almacenado; se enviará en texto simple.</small>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection
