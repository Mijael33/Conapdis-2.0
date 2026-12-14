@extends('layout.default')
@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-life-ring"></i> Incidencia #{{ $incidencia->id }}
                <a class="btn btn-light btn-sm float-right" href="{{ route('incidencias.index', request()->query()) }}">← Volver</a>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">Prioridad</dt>
                    <dd class="col-sm-9"><span class="badge badge-{{ $incidencia->prioridad == 1 ? 'danger' : 'info' }}">{{ $incidencia->prioridad }}</span></dd>

                    <dt class="col-sm-3">Categoría</dt>
                    <dd class="col-sm-9">{{ optional($incidencia->categoria)->nombre }}</dd>

                    <dt class="col-sm-3">Estatus</dt>
                    <dd class="col-sm-9">{{ optional($incidencia->estatus)->nombre }}</dd>

                    <dt class="col-sm-3">Sección</dt>
                    <dd class="col-sm-9">{{ $incidencia->seccion_nombre }}</dd>

                    <dt class="col-sm-3">URL</dt>
                    <dd class="col-sm-9">
                        @if($incidencia->url)
                            <a href="{{ $incidencia->url }}" target="_blank" rel="noopener">{{ $incidencia->url }}</a>
                        @else
                            N/D
                        @endif
                    </dd>

                    <dt class="col-sm-3">Descripción</dt>
                    <dd class="col-sm-9" style="white-space: pre-wrap;">{{ $incidencia->descripcion }}</dd>
                </dl>

                @if($incidencia->foto_path)
                    <hr>
                    <div>
                        <strong>Foto:</strong><br>
                        <a href="{{ asset('storage/' . $incidencia->foto_path) }}" target="_blank" rel="noopener">
                            <img src="{{ asset('storage/' . $incidencia->foto_path) }}" style="max-width: 100%; border: 1px solid #ddd;" alt="Foto incidencia">
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header"><i class="far fa-comments"></i> Conversación</div>
            <div class="card-body">
                <style>
                    .chat-row{display:flex;margin-bottom:12px}
                    .chat-left{justify-content:flex-start}
                    .chat-right{justify-content:flex-end}
                    .chat-bubble{max-width:72%;padding:10px 12px;border-radius:12px}
                    .chat-user{font-size:12px;color:#6c757d;margin-bottom:4px}
                    .bubble-reporter{background:#e9f7ef;border:1px solid #b8e0c2}
                    .bubble-admin{background:#e7f0ff;border:1px solid #bfd4ff}
                </style>
                @foreach($incidencia->comentarios as $c)
                    @if(!$c->es_interno)
                        @php $isReporter = (optional($c->user)->id === $incidencia->reporter_user_id); @endphp
                        <div class="chat-row {{ $isReporter ? 'chat-left' : 'chat-right' }}">
                            <div class="chat-bubble {{ $isReporter ? 'bubble-reporter' : 'bubble-admin' }}">
                                <div class="chat-user">
                                    {{ optional($c->user)->username }} · {{ $c->created_at?->format('d/m/Y H:i') }}
                                </div>
                                <div style="white-space: pre-wrap;">{{ $c->mensaje }}</div>
                            </div>
                        </div>
                    @endif
                @endforeach

                @php $cerrada = (bool) optional($incidencia->estatus)->es_final; @endphp
                @if(!$cerrada)
                    <form method="POST" action="{{ route('incidencias.comentarios.store', $incidencia) }}">
                        @csrf
                        <div class="form-group">
                            <label>Agregar comentario</label>
                            <textarea name="mensaje" class="form-control" rows="3" required></textarea>
                        </div>
                        <button class="btn btn-primary" type="submit">Enviar</button>
                    </form>
                @else
                    <div class="alert alert-secondary mb-0">Esta incidencia está cerrada; la conversación también.</div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Seguimiento</div>
            <div class="card-body">
                <p class="mb-1"><strong>Creada:</strong> {{ $incidencia->created_at?->format('d/m/Y H:i') }}</p>
                <p class="mb-1"><strong>Atendida:</strong> {{ $incidencia->atendido_at?->format('d/m/Y H:i') ?? '—' }}</p>
                <p class="mb-0"><strong>Cerrada:</strong> {{ $incidencia->cerrado_at?->format('d/m/Y H:i') ?? '—' }}</p>
                <hr>
                @if(auth()->user()->is_admin)
                    <a class="btn btn-warning" href="{{ route('admin.incidencias.show', $incidencia) }}">
                        <i class="fas fa-tools"></i> Gestionar (Admin)
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
