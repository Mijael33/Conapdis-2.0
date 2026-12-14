@extends('layout.default')
@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="dt-buttons">
                    <a class="btn btn-success btn-large border" style="margin: 10px;" href="{{url($_module_route)}}/create">{{__('Agregar')}}</a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-light border" role="alert">
                    <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                        <div class="mb-2 mb-sm-0">
                            <strong>Generador rápido</strong> — Crea varios permisos para un módulo sin preocuparte por slugs.
                        </div>
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <input type="text" id="perm_module" class="form-control form-control-sm mr-2" placeholder="Módulo (p.ej. Usuarios)" style="width:240px;" list="modules_suggestions">
                            <datalist id="modules_suggestions">
                                @if(isset($modules) && is_array($modules))
                                    @foreach($modules as $m)
                                        <option value="{{ $m }}"></option>
                                    @endforeach
                                @endif
                            </datalist>
                            <select id="perm_actions" class="form-control form-control-sm mr-2 select2" multiple style="width:320px;">
                            <option value="access">Acceder</option>
                            <option value="show">Ver</option>
                            <option value="create">Crear</option>
                            <option value="edit">Editar</option>
                            <option value="delete">Eliminar</option>
                            <option value="report">Reportes</option>
                            <option value="export">Exportar</option>
                            <option value="approve">Aprobar</option>
                            </select>
                            <small class="text-muted d-block" style="max-width:260px;">También puedes escribir acciones personalizadas (minúsculas, números y _), separa con Enter.</small>
                            <button id="perm_bulk_btn" class="btn btn-primary btn-sm">Crear</button>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center justify-content-start">
                        <div class="mb-2">
                            <small class="text-muted">Sugerencias de módulo:</small>
                            <div id="module_chips" class="mt-1">
                                @if(isset($modules) && is_array($modules))
                                    @foreach(array_slice($modules, 0, 8) as $m)
                                        <button type="button" class="btn btn-light btn-sm module-chip mr-1 mb-1" data-value="{{ $m }}">{{ $m }}</button>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <table class="display table table-striped table-bordered" style="width:100%">

                </table>
            </div>
        </div>
    </div>
</div>

@endsection
@section('scripts')
<script>
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
    document.addEventListener('DOMContentLoaded', function(){
        // Inicializar Select2 con tags para permitir acciones personalizadas
        if (window.jQuery && $.fn.select2) {
            // Fallback: popular opciones por defecto si no existen
            const defaults = [
                {id:'access', text:'Acceder'},
                {id:'show', text:'Ver'},
                {id:'create', text:'Crear'},
                {id:'edit', text:'Editar'},
                {id:'delete', text:'Eliminar'},
                {id:'report', text:'Reportes'},
                {id:'export', text:'Exportar'},
                {id:'approve', text:'Aprobar'}
            ];
            const $actionsSel = $('#perm_actions');
            // Si ya fue inicializado globalmente (main.js), destruir para reconfigurar con tags
            if ($actionsSel.hasClass('select2-hidden-accessible')) {
                $actionsSel.select2('destroy');
            }
            if ($actionsSel.find('option').length === 0) {
                defaults.forEach(d=> $actionsSel.append(new Option(d.text, d.id, false, false)));
            }
            function sanitize(str){
                return (str || '').toString().toLowerCase()
                    .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                    .replace(/[^a-z0-9_\s]/g,'')
                    .replace(/[\s]+/g,'_')
                    .replace(/_+/g,'_')
                    .replace(/^_|_$/g,'');
            }
            $actionsSel.select2({
                tags: true,
                tokenSeparators: [',',';',' '],
                width: 'style',
                placeholder: 'Selecciona o escribe acciones…',
                minimumInputLength: 0,
                closeOnSelect: false,
                selectOnClose: true,
                language: {
                    noResults: function(){ return 'Presiona Enter para agregar'; }
                },
                createTag: function (params) {
                    let term = sanitize(params.term);
                    if (!term) return null;
                    return { id: term, text: term, newTag: true };
                },
                insertTag: function (data, tag) {
                    // Evitar duplicados y garantizar que la etiqueta aparezca
                    const exists = data.some(d => (d.id||'') === tag.id);
                    if (!exists) { data.push(tag); }
                }
            }).on('select2:select', function (e) {
                // Sanitizar al vuelo la acción agregada
                const data = e.params.data;
                if (data && data.id) {
                    const clean = sanitize(data.id);
                    if (clean !== data.id) {
                        // Reemplazar opción por la saneada
                        const $sel = $('#perm_actions');
                        // Remover la actual y agregar limpia
                        $sel.find(`option[value="${data.id}"]`).remove();
                        const newOption = new Option(clean, clean, true, true);
                        $sel.append(newOption).trigger('change');
                    }
                }
            }).on('select2:open', function(){
                // Mostrar resultados aun sin teclear
                const search = document.querySelector('.select2-container--open .select2-search__field');
                if (search) { search.focus(); }
            });

            // Fallback adicional: crear tag con Enter aunque no haya resultado seleccionado
            function addTagFromInput(inputEl){
                const term = sanitize(inputEl.value);
                if(!term) return false;
                const $sel = $('#perm_actions');
                if(!$sel.find(`option[value="${term}"]`).length){
                    const opt = new Option(term, term, true, true);
                    $sel.append(opt).trigger('change');
                } else {
                    const existing = $sel.find(`option[value="${term}"]`)[0];
                    existing.selected = true;
                    $sel.trigger('change');
                }
                $sel.select2('close');
                inputEl.value = '';
                return true;
            }

            $(document).on('keydown', '.select2-container--open .select2-search__field', function(e){
                if(e.key === 'Enter' || e.which === 13 || e.keyCode === 13){
                    e.preventDefault();
                    addTagFromInput(this);
                }
            });

            // Algunos navegadores ignoran keydown – capturar también en keyup/keypress
            $(document).on('keyup keypress', '.select2-container--open .select2-search__field', function(e){
                if(e.type === 'keypress' && (e.which === 13 || e.keyCode === 13)){
                    e.preventDefault();
                }
                if(e.type === 'keyup' && (e.which === 13 || e.keyCode === 13)){
                    addTagFromInput(this);
                }
            });
        }
        const $btn = document.getElementById('perm_bulk_btn');
        if($btn){
            $btn.addEventListener('click', function(){
                const module = document.getElementById('perm_module').value.trim();
                const select = document.getElementById('perm_actions');
                const actions = Array.from(select.selectedOptions).map(o=>o.value);
                if(!module || actions.length===0){
                    Swal.fire({icon:'warning', text:'Indica módulo y selecciona al menos una acción.'});
                    return;
                }
                fetch(`${url}/bulk`, {
                    method:'POST',
                    headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': token },
                    body: JSON.stringify({ module, actions })
                }).then(r=>r.json()).then(j=>{
                    if(j && j.ok){
                        Swal.fire({icon:'success', text:'Permisos creados.'});
                        $('.table').DataTable().ajax.reload(null, false);
                    }else{
                        Swal.fire({icon:'error', text:'No se pudo crear.'});
                    }
                }).catch(()=> Swal.fire({icon:'error', text:'Error de red.'}));
            });
        }

        // Quick chips fill-in
        document.querySelectorAll('.module-chip').forEach(btn=>{
            btn.addEventListener('click', ()=>{
                const val = btn.getAttribute('data-value') || '';
                const input = document.getElementById('perm_module');
                if(input){ input.value = val; input.focus(); }
            });
        });

    // (Filtrado por módulo removido a solicitud del usuario)
    });
</script>
<script src="{{ asset('js/modules/fiscalizacion/permissions.js') }}"></script>
@endsection