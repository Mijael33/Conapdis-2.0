@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.create') }} {{ trans('cruds.permission.title_singular') }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <form method="POST" id="formCRUD" action="{{ route("admin.permissions.store") }}" enctype="multipart/form-data">
            @csrf
            <div class="alert alert-secondary" role="alert">
                Define el permiso en lenguaje natural y generaremos la clave técnica automáticamente. Si seleccionas varias acciones, crearemos todos los permisos de una vez.
            </div>

            <div class="row">
                <div class="form-group col-md-4">
                    <label for="ux_module">Módulo</label>
                    <input class="form-control" type="text" id="ux_module" placeholder="Ej.: Usuarios, Empresas, Reportes" list="modules_suggestions">
                    <datalist id="modules_suggestions">
                        @if(isset($modules) && is_array($modules))
                            @foreach($modules as $m)
                                <option value="{{ $m }}"></option>
                            @endforeach
                        @endif
                    </datalist>
                    <div class="mt-2">
                        @if(isset($modules) && is_array($modules))
                            @foreach(array_slice($modules, 0, 8) as $m)
                                <button type="button" class="btn btn-light btn-xs module-chip mr-1 mb-1" data-value="{{ $m }}">{{ $m }}</button>
                            @endforeach
                        @endif
                    </div>
                </div>
                <div class="form-group col-md-4">
                    <label for="ux_action">Acción(es)</label>
                    <select class="form-control select2" id="ux_action" multiple style="width:100%" data-no-global-init="1">
                        <option value="access">Acceder</option>
                        <option value="show">Ver</option>
                        <option value="create">Crear</option>
                        <option value="edit">Editar</option>
                        <option value="delete">Eliminar</option>
                        <option value="report">Reportes</option>
                        <option value="export">Exportar</option>
                        <option value="approve">Aprobar</option>
                    </select>
                    <small class="text-muted">Escribe y presiona Enter para agregar acciones personalizadas (minúsculas, números y _)</small>
                </div>
                <div class="form-group col-md-4 d-flex align-items-end">
                    <button type="button" id="ux_apply" class="btn btn-outline-primary w-100">Usar plantilla</button>
                </div>
            </div>

            <div class="form-group">
                <label for="name">Nombre visible (para humanos)</label>
                <input class="form-control" type="text" name="name" id="name" placeholder="Ej.: Usuarios: Crear Usuario">
                <small class="text-muted">Se muestra en selectores y pantallas; libre, legible.</small>
            </div>

            <div class="form-group">
                <div class="d-flex justify-content-between">
                    <label class="required" for="title">Clave técnica (slug)</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="auto_slug" checked>
                        <label class="form-check-label" for="auto_slug">Generar automáticamente</label>
                    </div>
                </div>
                <input class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}" type="text" name="title" id="title" value="{{ old('title', '') }}" required pattern="^[a-z0-9_]+$" title="Solo minúsculas, números y guion bajo (_) sin espacios.">
                @if($errors->has('title'))
                <div class="invalid-feedback">
                    {{ $errors->first('title') }}
                </div>
                @endif
                <small class="text-muted">Ej.: users_create, busine_access, report_export</small>
            </div>

            <input type="hidden" name="guard_name" value="web">
            <div class="form-group">
                <button class="btn btn-light-success font-weight-bold mr-1 mb-1" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
@section('scripts')
<script>
    const url = '{{ route("admin.permissions.index") }}'
    const token = '{{ csrf_token() }}'
    function slugify(str){
        if(!str) return '';
        return str
            .toString()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '') // quitar acentos
            .toLowerCase()
            .replace(/[^a-z0-9\s_]/g,'') // quitar no válidos
            .replace(/[\s]+/g,'_') // espacios a _
            .replace(/__+/g,'_')
            .replace(/^_|_$/g,'');
    }
    // Para escritura manual: permite _ en cualquier posición y no colapsa
    function cleanSlugTyping(str){
        if(!str) return '';
        return str
            .toString()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .replace(/[^a-z0-9_\s]/g,'')
            .replace(/[\s]+/g,'_');
    }
    function humanize(module, action){
        if(!module && !action) return '';
        const map = {access:'Acceso', show:'Ver', create:'Crear', edit:'Editar', delete:'Eliminar', report:'Reportes', export:'Exportar', approve:'Aprobar'};
        const act = map[action] || action;
        if(module && act) return `${module}: ${act}`;
        return module || act;
    }
    function composeSlug(module, action){
        if(module && action){ return `${slugify(module)}_${slugify(action)}`; }
        return slugify(module || action || '');
    }
    const $name = document.getElementById('name');
    const $title = document.getElementById('title');
    const $auto = document.getElementById('auto_slug');
    const $mod = document.getElementById('ux_module');
    const $act = document.getElementById('ux_action');
    const $apply = document.getElementById('ux_apply');

    function maybeUpdateFromName(){
        if(!$auto.checked) return;
        $title.value = slugify($name.value);
    }
    $name.addEventListener('input', maybeUpdateFromName);
    $auto.addEventListener('change', ()=>{
        $title.readOnly = $auto.checked;
        maybeUpdateFromName();
    });
    $title.readOnly = $auto.checked;
    $apply.addEventListener('click', ()=>{
        const module = $mod.value.trim();
        const actions = ($act && ($($act).val() || [])) || [];
        const action = actions[0] || '';
        if(!module && !action) return;
        const h = humanize(module, action);
        const s = composeSlug(module, action);
        if(!$name.value) $name.value = h;
        if($auto.checked) $title.value = s;
    });
    // Module chips quick fill
    document.querySelectorAll('.module-chip').forEach(btn=>{
        btn.addEventListener('click', ()=>{
            const val = btn.getAttribute('data-value') || '';
            if($mod){ $mod.value = val; $mod.focus(); }
        });
    });
    // Sanitize manually typed slug when auto is OFF
    $title.addEventListener('input', ()=>{
        if($auto && !$auto.checked){
            $title.value = cleanSlugTyping($title.value);
        }
    });
</script>
<script>
// Habilitar Select2 con tags igual que en index (usar jQuery ready para ejecutar incluso si DOM ya cargó)
$(function(){
    if(window.jQuery && $.fn.select2){
        const $sel = $('#ux_action');
        if($sel.hasClass('select2-hidden-accessible')){ $sel.select2('destroy'); }
        function sanitize(str){
            return (str||'').toString().toLowerCase()
                .normalize('NFD').replace(/[\u0300-\u036f]/g,'')
                .replace(/[^a-z0-9_\s]/g,'')
                .replace(/[\s]+/g,'_')
                .replace(/_+/g,'_')
                .replace(/^_|_$/g,'');
        }
        $sel.select2({
            tags:true,
            tokenSeparators:[',',';',' '],
            width:'style',
            closeOnSelect:false,
            language:{ noResults: ()=> 'Presiona Enter para agregar' },
            createTag:(params)=>{ const t=sanitize(params.term); return t?{id:t,text:t,newTag:true}:null; },
            insertTag:(data,tag)=>{ if(!data.some(d=>d.id===tag.id)) data.push(tag); }
        });
        $(document).on('keydown', '.select2-container--open .select2-search__field', function(e){
            if(e.key==='Enter'||e.which===13){ e.preventDefault(); const term=this.value; if(!term) return; const t=sanitize(term); if(!t) return; if(!$sel.find(`option[value="${t}"]`).length){ $sel.append(new Option(t,t,true,true)).trigger('change'); } else { const ex=$sel.find(`option[value="${t}"]`)[0]; ex.selected=true; $sel.trigger('change'); } $sel.select2('close'); this.value=''; }
        });
    }
});
    </script>
    <!-- El envío inteligente se maneja en public/js/modules/fiscalizacion/permissions.js (submitHandler) -->
<script src="{{ asset('js/modules/fiscalizacion/permissions.js') }}"></script>
@endsection