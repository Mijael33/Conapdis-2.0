@extends('layout.default')
@section('content')
<div class="ofertas-hero mb-4">
        <h1 class="display-6 fw-bold mb-1"><i class="fa fa-briefcase me-2"></i>Ofertas laborales</h1>
        <div class="text-muted">Explora y filtra oportunidades publicadas recientemente</div>
    </div>

    <!-- Filtros -->
    <div class="card filter-card mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="estado_id" class="form-label">Estado</label>
                        <select id="estado_id" class="form-control">
                            <option value="">Seleccione un estado</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="municipio_id" class="form-label">Municipio</label>
                        <select id="municipio_id" class="form-control">
                            <option value="">Seleccione un municipio</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="parroquia_id" class="form-label">Parroquia</label>
                        <select id="parroquia_id" class="form-control">
                            <option value="">Seleccione una parroquia</option>
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    <div class="input-group shadow-sm">
                        <span class="input-group-text bg-white"><i class="fa fa-search"></i></span>
                        <input type="text" id="search" class="form-control" placeholder="Buscar por cargo, empresa o profesión...">
                        <button class="btn btn-primary" type="button" id="btn-search">Buscar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de ofertas -->
    <div class="row">
        <div class="col-12">
            @if(!empty($cvCompleteness) && !$cvCompleteness['is_complete'])
                <div class="alert alert-warning d-flex align-items-start gap-2" role="alert" aria-live="polite">
                    <i class="fa fa-circle-exclamation mt-1" aria-hidden="true"></i>
                    <div>
                        <div class="fw-bold">Tu currículum está incompleto ({{ $cvCompleteness['percent'] }}%).</div>
                        <div class="small">Para postularte debes completar tu CV. Te falta:
                            <ul class="mb-1 mt-1 ps-4">
                                @foreach($cvCompleteness['missing'] as $m)
                                    <li>{{ $m }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <a href="{{ route('admin.pcd_cv.index') }}" class="btn btn-sm btn-primary"><i class="fa fa-id-card me-1" aria-hidden="true"></i> Completar mi CV</a>
                    </div>
                </div>
            @endif
            
            <!-- Modal accesible: CV incompleto -->
            <div class="modal fade" id="cvIncompleteModal" tabindex="-1" aria-labelledby="cvIncompleteLabel" aria-hidden="true" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="cvIncompleteLabel"><i class="fa fa-circle-exclamation text-warning me-2" aria-hidden="true"></i>Tu CV está incompleto</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-2">Para postularte debes completar tu CV. Te falta:</p>
                            <ul id="cvIncompleteList" class="mb-3 ps-4"></ul>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="cvIncompleteSuppress">
                                <label class="form-check-label" for="cvIncompleteSuppress">No volver a mostrar hoy</label>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('admin.pcd_cv.index') }}" class="btn btn-primary"><i class="fa fa-id-card me-1" aria-hidden="true"></i> Completar mi CV</a>
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Entendido</button>
                        </div>
                    </div>
                </div>
            </div>
            <div id="ofertas-container" class="ofertas-grid">
                <!-- Aquí se cargarán las ofertas dinámicamente -->
            </div>
            <div id="loading" class="text-center d-none mt-3">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Cargando...</span>
                </div>
            </div>
            <div id="no-results" class="alert alert-info d-none mt-3">
                No se encontraron ofertas laborales con los criterios seleccionados.
            </div>
        </div>
    </div>
@endsection

@section('styles')
<style>
        .ofertas-hero {
            background: linear-gradient(180deg, #f6f9ff 0%, #ffffff 100%);
            border: 1px solid #eef2f7;
            border-radius: 12px;
            padding: 20px;
        }
        .filter-card { border: 1px solid #eef2f7; border-radius: 12px; }
        .ofertas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
        }
        .oferta-card {
            border: 1px solid #eef2f7;
            border-radius: 12px;
            padding: 16px;
            background: #fff;
            box-shadow: 0 1px 2px rgba(0,0,0,.04);
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
            cursor: pointer;
            height: 100%;
        }
        .oferta-card.postulado { cursor: default; opacity: .95; }
    .oferta-card .badge-postulado { background:#0d6efd;color:#fff;border-radius:999px;padding:.2rem .5rem;font-weight:700; font-size: .75rem; }
        .oferta-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,.08);
            border-color: #dbe7fb;
        }
        .oferta-card h3 { color: #111827; margin-bottom: 2px; font-weight: 700; font-size: 1.05rem; }
        .oferta-card .empresa { color: #64748b; font-weight: 600; }
        .chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
        .chip { background: #f8fafc; border: 1px solid #e8eef6; border-radius: 999px; padding: 6px 10px; font-size: .82rem; color: #334155; }
    .badge-status { border-radius: 999px; font-weight: 600; font-size: .72rem; padding: .2rem .45rem; }
        .me-1 { margin-right: .25rem; }
        .me-2 { margin-right: .5rem; }
    /* Fallback mínimo para mostrar modal si no está el JS de Bootstrap */
    .modal.show { display: block; }
    .modal-backdrop.custom { position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 1040; }
    .badge-postulado { background:#0d6efd;color:#fff;border-radius:999px;padding:.2rem .5rem;font-weight:700; font-size:.75rem }
    .badge-post-status { border-radius:999px;padding:.2rem .5rem;font-weight:700; font-size:.72rem }
    /* Contenedor de badges responsivo y accesible */
    .badge-row { display:flex; flex-wrap:wrap; gap:.25rem; align-items:center; justify-content:flex-end; max-width: 60%; }
    @media (max-width: 576px) { .badge-row { max-width: 100%; margin-top:.25rem } }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Variables globales
        let currentPage = 1;
        let loading = false;
        let hasMorePages = true;
        let searchTimeout = null;
        
        // Elementos del DOM
        const estadoSelect = document.getElementById('estado_id');
        const municipioSelect = document.getElementById('municipio_id');
        const parroquiaSelect = document.getElementById('parroquia_id');
        const searchInput = document.getElementById('search');
        const btnSearch = document.getElementById('btn-search');
        const ofertasContainer = document.getElementById('ofertas-container');
        const loadingElement = document.getElementById('loading');
        const noResultsElement = document.getElementById('no-results');
        
        // Cargar estados al iniciar
        loadEstados();
        
        // Cargar ofertas iniciales
        loadOfertas();

        // Bonus UX: Modal accesible si el CV está incompleto, con supresión por 24h
        try {
            const cvData = @json($cvCompleteness ?? null);
            const MODAL_ID = 'cvIncompleteModal';
            const SUPPRESS_KEY = 'cv_incomplete_seen_until';
            const now = Date.now();
            const suppressUntil = parseInt(localStorage.getItem(SUPPRESS_KEY) || '0', 10);
            if (cvData && cvData.is_complete === false && now > suppressUntil) {
                const list = document.getElementById('cvIncompleteList');
                if (list) {
                    list.innerHTML = '';
                    (cvData.missing || []).forEach(item => {
                        const li = document.createElement('li');
                        li.textContent = item;
                        list.appendChild(li);
                    });
                }
                openModal(MODAL_ID);
            }
        } catch (e) {}
        
        // Event listeners
        estadoSelect.addEventListener('change', function() {
            loadMunicipios(this.value);
            resetFilters();
        });
        
        municipioSelect.addEventListener('change', function() {
            loadParroquias(this.value);
            resetFilters();
        });
        
        parroquiaSelect.addEventListener('change', resetFilters);
        
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(resetFilters, 500);
        });
        
        btnSearch.addEventListener('click', resetFilters);
        
        // Scroll infinito
        window.addEventListener('scroll', function() {
            if (loading || !hasMorePages) return;
            
            const {scrollTop, scrollHeight, clientHeight} = document.documentElement;
            
            if (scrollTop + clientHeight >= scrollHeight - 100) {
                currentPage++;
                loadOfertas();
            }
        });
        
        // Funciones
        function loadEstados() {
            fetch('{{ route("admin.ofertas.estados") }}')
                .then(response => response.json())
                .then(data => {
                    estadoSelect.innerHTML = '<option value="">Seleccione un estado</option>';
                    data.forEach(estado => {
                        const option = document.createElement('option');
                        option.value = estado.id;
                        option.textContent = estado.nombre;
                        estadoSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error al cargar estados:', error));
        }
        
        function loadMunicipios(estadoId) {
            if (!estadoId) {
                municipioSelect.innerHTML = '<option value="">Seleccione un municipio</option>';
                parroquiaSelect.innerHTML = '<option value="">Seleccione una parroquia</option>';
                return;
            }
            
            fetch(`{{ route("admin.ofertas.municipios", ["estado_id" => ":estado_id"]) }}`.replace(':estado_id', estadoId))
                .then(response => response.json())
                .then(data => {
                    municipioSelect.innerHTML = '<option value="">Seleccione un municipio</option>';
                    data.forEach(municipio => {
                        const option = document.createElement('option');
                        option.value = municipio.id;
                        option.textContent = municipio.nombre;
                        municipioSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error al cargar municipios:', error));
        }
        
        function loadParroquias(municipioId) {
            if (!municipioId) {
                parroquiaSelect.innerHTML = '<option value="">Seleccione una parroquia</option>';
                return;
            }
            
            fetch(`{{ route("admin.ofertas.parroquias", ["municipio_id" => ":municipio_id"]) }}`.replace(':municipio_id', municipioId))
                .then(response => response.json())
                .then(data => {
                    parroquiaSelect.innerHTML = '<option value="">Seleccione una parroquia</option>';
                    data.forEach(parroquia => {
                        const option = document.createElement('option');
                        option.value = parroquia.id;
                        option.textContent = parroquia.nombre;
                        parroquiaSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error al cargar parroquias:', error));
        }
        
        function loadOfertas() {
            if (loading) return;
            
            loading = true;
            loadingElement.classList.remove('d-none');
            
            const estadoId = estadoSelect.value;
            const municipioId = municipioSelect.value;
            const parroquiaId = parroquiaSelect.value;
            const search = searchInput.value;
            
            let url = `{{ route("admin.ofertas.listar") }}?page=${currentPage}`;
            
            if (estadoId) url += `&estado_id=${estadoId}`;
            if (municipioId) url += `&municipio_id=${municipioId}`;
            if (parroquiaId) url += `&parroquia_id=${parroquiaId}`;
            if (search) url += `&search=${encodeURIComponent(search)}`;
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    loading = false;
                    loadingElement.classList.add('d-none');
                    
                    if (currentPage === 1) {
                        ofertasContainer.innerHTML = '';
                    }
                    
                    if (data.data.length === 0 && currentPage === 1) {
                        noResultsElement.classList.remove('d-none');
                        return;
                    }
                    
                    noResultsElement.classList.add('d-none');
                    
                    data.data.forEach(oferta => {
                        const ofertaElement = createOfertaElement(oferta);
                        ofertasContainer.appendChild(ofertaElement);
                    });
                    
                    hasMorePages = data.current_page < data.last_page;
                })
                .catch(error => {
                    loading = false;
                    loadingElement.classList.add('d-none');
                    console.error('Error al cargar ofertas:', error);
                });
        }
        
                function createOfertaElement(oferta) {
                        const div = document.createElement('div');
                        div.className = 'oferta-card';
                        div.setAttribute('data-id', oferta.id);
                                // Navegación solo si no está postulado y si el CV está completo
                                const cvData = @json($cvCompleteness ?? null);
                                const blockedByCV = cvData && cvData.is_complete === false;
                                const navigateTo = () => {
                                    window.location.href = `{{ route("admin.ofertas.show", ["id" => ":id"]) }}`.replace(':id', oferta.id);
                                };
                                if (!oferta.is_postulado) {
                                    div.setAttribute('tabindex', '0');
                                    div.addEventListener('click', function(ev) {
                                        if (blockedByCV) {
                                            ev.preventDefault();
                                            openModal('cvIncompleteModal');
                                            return;
                                        }
                                        navigateTo();
                                    });
                                    // permitir activar con Enter/Espacio
                                    div.addEventListener('keydown', function(ev) {
                                        if (ev.key === 'Enter' || ev.key === ' ') {
                                            ev.preventDefault();
                                            if (blockedByCV) {
                                                openModal('cvIncompleteModal');
                                                return;
                                            }
                                            navigateTo();
                                        }
                                    });
                                } else {
                                    div.classList.add('postulado');
                                    div.setAttribute('aria-disabled', 'true');
                                }

                        const fecha = new Date(oferta.created_at).toLocaleDateString('es-ES', {
                                day: '2-digit',
                                month: '2-digit',
                                year: 'numeric'
                        });

                        // Ocultamos badge de 'Activa' para no saturar; sólo mostraríamos si es otro estado relevante
                        const showStatus = oferta.status && String(oferta.status).toLowerCase() !== 'activa';
                        const statusBadge = showStatus
                            ? `<span class="badge badge-status ${String(oferta.status).toLowerCase() === 'inactiva' ? 'bg-secondary' : 'bg-secondary'}">${String(oferta.status).charAt(0).toUpperCase() + String(oferta.status).slice(1)}</span>`
                            : '';
                        const postuladoBadge = oferta.is_postulado ? `<span class="badge-postulado ms-2" aria-hidden="true">Postulado</span>` : '';
                        let postStatusBadge = '';
                        if (oferta.is_postulado && oferta.post_status) {
                            const st = String(oferta.post_status).toLowerCase();
                            let cls = 'bg-secondary';
                            let label = 'Estado';
                            if (st === 'pending') { cls = 'bg-warning text-dark'; label = 'Pendiente'; }
                            else if (st === 'accepted') { cls = 'bg-success'; label = 'Aceptado'; }
                            else if (st === 'rejected') { cls = 'bg-danger'; label = 'Rechazado'; }
                            else { label = st.charAt(0).toUpperCase() + st.slice(1); }
                            postStatusBadge = `<span class="badge-post-status ${cls} ms-1">${label}</span>`;
                        }

                        div.innerHTML = `
                                                        <div class="d-flex justify-content-between align-items-start mb-1 flex-wrap">
                                <h3 class="h5 mb-0">${oferta.cargo}</h3>
                                                                <div class="badge-row" role="group" aria-label="Estado de postulación y oferta">
                                                                    ${postuladoBadge} ${postStatusBadge} ${statusBadge}
                                                                </div>
                            </div>
                            <div class="empresa mb-1"><i class="fa fa-building me-1"></i>${oferta.razon_social || ''}</div>
                            <div class="chips">
                                ${oferta.profesion ? `<span class="chip"><i class=\"fa fa-user-tie me-1\"></i>${oferta.profesion}</span>` : ''}
                                <span class="chip"><i class="fa fa-calendar me-1"></i>${fecha}</span>
                            </div>
                        `;

                        return div;
                }
        
        function resetFilters() {
            currentPage = 1;
            hasMorePages = true;
            ofertasContainer.innerHTML = '';
            loadOfertas();
        }

        // Utilidades mínimas para abrir/cerrar modal sin depender del JS de Bootstrap
        function openModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('show');
            modal.removeAttribute('aria-hidden');
            modal.setAttribute('aria-modal', 'true');
            modal.style.display = 'block';
            document.body.classList.add('modal-open');
            const backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop custom';
            backdrop.dataset.for = id;
            document.body.appendChild(backdrop);
            // Focus management
            const focusable = modal.querySelector('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
            if (focusable) focusable.focus();

            // Attach closers every time modal opens
            const SUPPRESS_KEY = 'cv_incomplete_seen_until';
            const chkSuppress = modal.querySelector('#cvIncompleteSuppress');
            const handleClose = () => {
                if (chkSuppress && chkSuppress instanceof HTMLInputElement && chkSuppress.checked) {
                    const ONE_DAY = 24 * 60 * 60 * 1000;
                    localStorage.setItem(SUPPRESS_KEY, String(Date.now() + ONE_DAY));
                }
                closeModal(id);
            };
            // Bind click to all dismiss buttons, once per open
            modal.querySelectorAll('[data-bs-dismiss="modal"]').forEach(btn => {
                btn.addEventListener('click', handleClose, { once: true });
            });
            // Bind ESC to close, once per open
            const escHandler = (ev) => {
                if (ev.key === 'Escape') {
                    handleClose();
                    document.removeEventListener('keydown', escHandler);
                }
            };
            document.addEventListener('keydown', escHandler);
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.remove('show');
            modal.setAttribute('aria-hidden', 'true');
            modal.removeAttribute('aria-modal');
            modal.style.display = 'none';
            document.body.classList.remove('modal-open');
            const backdrop = document.querySelector(`.modal-backdrop.custom[data-for="${id}"]`);
            if (backdrop) backdrop.remove();
        }
    });
</script>
@endsection 