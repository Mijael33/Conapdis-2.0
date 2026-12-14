@extends('layout.default')
@section('content')
@section('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet" />
<link href="{{ asset('css/asignar_especialista.css') }}" rel="stylesheet" />
@endsection 
<div class="card">
    <div class="card-body">
        <div class="section-title mb-2">
            <i class="fas fa-user-md"></i>
            Asignar Especialista
        </div>
        <div class="section-subtitle mb-4">
            Haga clic en una fecha del calendario para agendar un especialista.
        </div>
        <div class="row">
            <div class="col-12 col-md-4 col-lg-3 d-flex flex-column align-items-start justify-content-start">
                <div class="d-flex d-md-none w-100 mb-2">
                    <button class="btn btn-outline-primary btn-sm" type="button" data-toggle="collapse" data-target="#legendCollapse" aria-expanded="false" aria-controls="legendCollapse">
                        Leyenda de Especialistas
                    </button>
                </div>
                <div id="legendCollapse" class="collapse d-md-block w-100">
                    <div class="legend-especialistas mb-4" style="width:100%; min-height:200px; border:1px solid #e5dede; border-radius:8px; padding:16px; background:#fff;">
                    <div class="mb-2 fw-bold" style="font-size:1rem;">Leyenda de Especialistas</div>
                    <div class="d-flex align-items-center mb-2"><span class="legend-color" style="display:inline-block;width:24px;height:16px;border-radius:4px;background:#568fc4ff;margin-right:8px;"></span> Psicopedagogía</div>
                    <div class="d-flex align-items-center mb-2"><span class="legend-color" style="display:inline-block;width:24px;height:16px;border-radius:4px;background:#38a169;margin-right:8px;"></span> Docente regular</div>
                    <div class="d-flex align-items-center mb-2"><span class="legend-color" style="display:inline-block;width:24px;height:16px;border-radius:4px;background:#d69e2e;margin-right:8px;"></span> Terapista de lenguaje</div>
                    <div class="d-flex align-items-center mb-2"><span class="legend-color" style="display:inline-block;width:24px;height:16px;border-radius:4px;background:#805ad5;margin-right:8px;"></span> Terapista ocupacional</div>
                    <div class="d-flex align-items-center mb-2"><span class="legend-color" style="display:inline-block;width:24px;height:16px;border-radius:4px;background:#a01d79ff;margin-right:8px;"></span> Psicología</div>
                    <div class="d-flex align-items-center mb-2"><span class="legend-color" style="display:inline-block;width:24px;height:16px;border-radius:4px;background:#319795;margin-right:8px;"></span> Médico</div>
                    <div class="d-flex align-items-center mb-2"><span class="legend-color" style="display:inline-block;width:24px;height:16px;border-radius:4px;background:#ed8936;margin-right:8px;"></span> Terapia de lenguaje</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-8 col-lg-9">
                <div id="calendar"></div>
            </div>
        </div>
        @include('admin.asignarespecialista.partials.modal_agendar')
    </div>
</div>

@endsection
@section('scripts')
    <script>
        // Exponer variables necesarias para el JS externo
        window._module_route = '{{url($_module_route)}}';
        window._csrf_token = '{{ csrf_token() }}';
        window._gf_result_case_id = '{{ optional($gfampcdadvices->resultcase)->id }}';
    </script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="{{ asset('js/modules/asignarespecialista/index.js') }}"></script>
@endsection

