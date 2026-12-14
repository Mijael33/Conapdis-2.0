@extends('layout.default')
@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-tools"></i> Incidencia #{{ $incidencia->id }}</span>
                <a class="btn btn-light" href="{{ route('admin.incidencias.index', request()->query()) }}"><i class="fas fa-arrow-left"></i> Volver</a>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">Usuario</dt>
                    <dd class="col-sm-9">{{ optional($incidencia->reporter)->username }}</dd>

                    <dt class="col-sm-3">Empresa (usuario)</dt>
                    <dd class="col-sm-9">{{ optional($incidencia->reporterEmpresa)->nombre ?? '—' }}</dd>

                    <dt class="col-sm-3">Gerencia</dt>
                    <dd class="col-sm-9">{{ $incidencia->reporter_gerencia ?? '—' }}</dd>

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
                    .bubble-interno{background:#f9f9f9;border:1px dashed #bbb}
                </style>
                @foreach($incidencia->comentarios as $c)
                    @php $isReporter = (optional($c->user)->id === $incidencia->reporter_user_id); @endphp
                    <div class="chat-row {{ $isReporter ? 'chat-left' : 'chat-right' }}">
                        <div class="chat-bubble {{ $c->es_interno ? 'bubble-interno' : ($isReporter ? 'bubble-reporter' : 'bubble-admin') }}">
                            <div class="chat-user">
                                {{ optional($c->user)->username }} · {{ $c->created_at?->format('d/m/Y H:i') }}
                                @if($c->es_interno)
                                    <span class="badge badge-secondary">Interno</span>
                                @endif
                            </div>
                            <div style="white-space: pre-wrap;">{{ $c->mensaje }}</div>
                        </div>
                    </div>
                @endforeach

                @php $cerrada = (bool) optional($incidencia->estatus)->es_final; @endphp
                @if(!$cerrada)
                    <form method="POST" action="{{ route('admin.incidencias.comentarios.store', $incidencia) }}">
                        @csrf
                        <div class="form-group">
                            <label>Agregar comentario</label>
                            <textarea name="mensaje" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="form-group form-check">
                            <input type="checkbox" name="es_interno" value="1" class="form-check-input" id="es_interno">
                            <label class="form-check-label" for="es_interno">Comentario interno (solo informática)</label>
                        </div>
                        <button class="btn btn-primary" type="submit">Guardar</button>
                    </form>
                @else
                    <div class="alert alert-secondary mb-0">Incidencia cerrada; la conversación también.</div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Gestión</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.incidencias.update', $incidencia) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Categoría</label>
                        <select name="categoria_id" class="form-control" required>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id }}" {{ (string)$incidencia->categoria_id === (string)$cat->id ? 'selected' : '' }}>
                                    {{ $cat->nombre }}{{ $cat->es_error ? ' (Error)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Estatus</label>
                        <select name="estatus_id" class="form-control" required>
                            @foreach($estatuses as $st)
                                <option value="{{ $st->id }}" {{ (string)$incidencia->estatus_id === (string)$st->id ? 'selected' : '' }}>{{ $st->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Prioridad</label>
                        <select name="prioridad" class="form-control" required>
                            <option value="1" {{ (string)$incidencia->prioridad === '1' ? 'selected' : '' }}>1 - Crítica</option>
                            <option value="2" {{ (string)$incidencia->prioridad === '2' ? 'selected' : '' }}>2 - Alta</option>
                            <option value="3" {{ (string)$incidencia->prioridad === '3' ? 'selected' : '' }}>3 - Media</option>
                            <option value="4" {{ (string)$incidencia->prioridad === '4' ? 'selected' : '' }}>4 - Baja</option>
                        </select>
                        <small class="form-text text-muted">Los errores deberían mantenerse en 1 (Crítica).</small>
                    </div>

                    <div class="form-group">
                        <label>Módulo/Gerencia afectada (opcional)</label>
                        @php $meta = (array) ($incidencia->meta ?? []); @endphp
                        <select name="afectado_modulo_id" class="form-control">
                            <option value="">—</option>
                            @foreach($modulos as $m)
                                <option value="{{ $m->id }}" {{ (string)($meta['afectado_modulo_id'] ?? '') === (string)$m->id ? 'selected' : '' }}>
                                    {{ $m->name }} ({{ $m->gerencia }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button class="btn btn-success" type="submit"><i class="fas fa-save"></i> Guardar cambios</button>
                </form>

                <hr>
                <p class="mb-1"><strong>Creada:</strong> {{ $incidencia->created_at?->format('d/m/Y H:i') }}</p>
                <p class="mb-1"><strong>Atendida:</strong> {{ $incidencia->atendido_at?->format('d/m/Y H:i') ?? '—' }}</p>
                <p class="mb-0"><strong>Cerrada:</strong> {{ $incidencia->cerrado_at?->format('d/m/Y H:i') ?? '—' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
