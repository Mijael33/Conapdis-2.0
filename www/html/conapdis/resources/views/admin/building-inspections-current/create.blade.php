@extends('layout.default')


<style>
    .oculto {
        display: none;
    }
    input[type=radio] {
        border: 0px;
        width: 23px;
        height: 2em;
    }

    input[type=checkbox] {
        width: 18px;
        height: 18px;
    }

    @media (min-width: 750px) and (max-width: 820px) {
        .lateral {
            width: 33%;
            float: right;
            background-color: #6fe;
        }
    }

    .btn-goback {
        display: flex;
        justify-content: end;
    }
</style>
<link rel="stylesheet" href="{{ asset('assets/wizard/css/wizard-5.css') }}">
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">


@section('content')

@csrf
<div class="card">
    <div class="card-body">
        <div class="col-12 ">
            <div class="card card-custom gutter-b">
                <div class="card-header card-header-tabs-line">
                    <div class="card-toolbar">
                        <ul class="nav nav-tabs nav-bold nav-tabs-line">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#kt_tab_pane_1">
                                    <span class="nav-icon"><i class="flaticon2-user text-success"></i></span>
                                    <span class="nav-text">GUIA DE INSPECCIÓN</span>
                                </a>
                            </li>
                            {{-- Tabs dinámicos --}}
                            @if(isset($dynamicTabs) && is_array($dynamicTabs) && count($dynamicTabs) > 0)
                                @foreach($dynamicTabs as $i => $tab)
                                    <li class="nav-item">
                                        <a class="nav-link dynamic-tab" 
                                           data-toggle="tab" 
                                           href="#kt_tab_pane_dynamic_{{ $i+2 }}"
                                           data-tab-id="{{ $tab['id'] ?? ($i+2) }}">
                                            <span class="nav-icon"><i class="{{ $tab['icon'] ?? 'flaticon2-list-2 text-primary' }}"></i></span>
                                            <span class="nav-text" style="text-transform: uppercase">{{ $tab['title'].' '.($i+2) ?? 'Tab '.($i+2) }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            @endif
                            {{-- Tab para agregar nueva reinspección (solo si $guiaInspection no es null) --}}
                            @if(!empty($guiaInspection))
                                <li class="nav-item">
                                    <a class="nav-link" id="add-reinspection-tab" data-toggle="tab" href="#kt_tab_pane_add_reinspection" role="tab" aria-controls="kt_tab_pane_add_reinspection" aria-selected="false">
                                        <span class="nav-icon"><i class="fas fa-plus text-primary"></i></span>
                                        <span class="nav-text">Nueva Reinspección</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel" aria-labelledby="kt_tab_pane_1">
                            @include($_module_route.'.guide')
                        </div>
                        {{-- Contenido dinámico de los tabs --}}
                        @if(isset($dynamicTabs) && is_array($dynamicTabs) && count($dynamicTabs) > 0)
                            @foreach($dynamicTabs as $i => $tab)
                                <div class="tab-pane fade" id="kt_tab_pane_dynamic_{{ $i+2 }}" role="tabpanel" aria-labelledby="kt_tab_pane_dynamic_{{ $i+2 }}">
                                    <div class="dynamic-tab-content" id="dynamic-content-{{ $tab['id'] ?? ($i+2) }}">
                                        {{-- Loader o mensaje inicial --}}
                                        <div class="text-center text-muted">Seleccione el tab para cargar el contenido...</div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                        {{-- Tab pane para nueva reinspección --}}
                        @if(!empty($guiaInspection))
                            <div class="tab-pane fade" id="kt_tab_pane_add_reinspection" role="tabpanel" aria-labelledby="add-reinspection-tab">
                                <div class="dynamic-tab-content" id="dynamic-content-add-reinspection">
                                    <div class="text-center text-muted">Haga clic en este tab para crear una nueva reinspección.</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('scripts')

<Script>

<script src="{{ asset('assets/wizard/js/plugins.bundle.js') }}"></script>
<script src="{{ asset('assets/wizard/js/prismjs.bundle.js') }}"></script>
<script src="{{ asset('assets/wizard/js/scripts.bundle.js') }}"></script>
<script src="{{ asset('assets/wizard/js/wizard-5.js') }}"></script>


<!-- <script src="{{ asset('assets/wizard/js/js.js') }}"></script> -->

<script src="{{ asset('assets/wizard/js/jquery.form.min.js') }}"></script>

<script src="{{ asset('assets/wizard/js/loadingoverlay.min.js') }}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-dropdown/2.0.3/jquery.dropdown.js"></script>

<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>



<script src="https://cdn.datatables.net/1.13.3/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.3/js/dataTables.bootstrap4.min.js"></script>

<script src="{{ asset('js/bootbox.min.js') }}"></script>

<!-- <script src="{{ asset('js/observaciones.js') }}"></script> -->

<script src="{{ asset('js/observaacionCreate.js') }}"></script>

<script>
    $(document).ready(function() {
        $('.rango-nomina-input').prop('disabled', true);
    });

    $('#ejecutivos').on('blur', function() {
        calcularTotalTrabajadores()
    });

    $('#empleados').on('blur', function() {
        calcularTotalTrabajadores()
    });

    $('#obreros').on('blur', function() {
        calcularTotalTrabajadores()
    });

    function calcularTotalTrabajadores() {
        var ejecutivos = $('#ejecutivos').val();
        var empleados = $('#empleados').val();
        var obreros = $('#obreros').val();
        var total_nomina = 0;

        total_nomina = parseInt(ejecutivos) + parseInt(empleados) + parseInt(obreros);
        
        if (total_nomina < 119) {
            disabledinputs119();
        } else {
            $('#people_disabilities').prop('disabled', false);
        }

        $('#total_nomina').val(parseInt(total_nomina));

        // Llama a la función para habilitar/deshabilitar los inputs de radio
        habilitarDeshabilitarInputs(total_nomina);
    }

    function habilitarDeshabilitarInputs(totalNomina) {
        $('.rango-nomina-input').prop('disabled', true);
        // Habilitar inputs basados en el rango de nómina
        if (totalNomina >= 20 && totalNomina <= 39) {
            enableRadioInputs('de_20_a_39');
        } else if (totalNomina >= 40 && totalNomina <= 59) {
            enableRadioInputs('de_40_a_59');
        } else if (totalNomina >= 60 && totalNomina <= 79) {
            enableRadioInputs('de_60_a_79');
        } else if (totalNomina >= 80 && totalNomina <= 99) {
            enableRadioInputs('de_80_a_99');
        } else if (totalNomina >= 100 && totalNomina <= 119) {
            enableRadioInputs('de_100_a_119');
        } else {
            $('.rango-nomina-input').prop('disabled', true);
        }
    }

    function enableRadioInputs(name) {
        $(`input[name="${name}"]`).prop('disabled', false);

        // Agregar event listener para asegurar que solo uno esté marcado en toda la tabla
        $('.rango-nomina-input').on('change', function() {
            $('.rango-nomina-input').not(this).prop('checked', false);
        });
    }

    function disabledinputs119() {
        $('#people_disabilities').prop('disabled', true);
    }

    $(function() {
        // Cargar contenido dinámico solo una vez por tab
        $('.dynamic-tab').on('shown.bs.tab', function (e) {
            var tabId = $(this).data('tab-id');
            var contentDiv = $('#dynamic-content-' + tabId);
            // Si ya se cargó, no volver a cargar
            if (contentDiv.data('loaded')) return;
            contentDiv.html('<div class="text-center"><span class="spinner-border"></span> Cargando...</div>');
            $.get("{{ url('ruta/backend/tab-dinamico') }}/" + tabId, function(html) {
                    contentDiv.html(html);
                                contentDiv.data('loaded', true);
            }).fail(function() {
                contentDiv.html('<div class="text-danger">Error al cargar el contenido.</div>');
            });
        });

        // Lógica para el tab de nueva reinspección (sin AJAX)
        $('#add-reinspection-tab').on('shown.bs.tab', function (e) {
            var contentDiv = $('#dynamic-content-add-reinspection');
            // Si ya se cargó, no volver a cargar
            if (contentDiv.data('loaded')) return;
            // Clona el contenido del primer tab (guia de inspección)
            var guiaContent = $('#kt_tab_pane_1').html();
            contentDiv.html(guiaContent);
            // Agregar o actualizar el campo parent_id en el formulario clonado
            var parentId = "{{ $guiaInspection->id ?? '' }}"; // Asegúrate de pasar esta variable desde el controlador
            console.log(parentId, 'parentId');
            // Busca el primer form en el contenido clonado
            var $form = contentDiv.find('form').first();
            if ($form.length) {
                // Si ya existe un input parent_id, actualiza su valor, si no, lo agrega
                var $parentInput = $form.find('input[name="parent_id"]');
                if ($parentInput.length) {
                    $parentInput.val(parentId);
                } else {
                    $form.prepend('<input type="hidden" name="parent_id" value="'+parentId+'">');
                }
            }
            contentDiv.data('loaded', true);
        });

        // --- Lógica de cierre temporal con SweetAlert y AJAX ---
        $(document).on('change', '#is_temporal_closure', function (e) {
            var checked = $(this).is(':checked') ? 1 : 0;
            var busineId = $('input[name="busine_id"]').val();
            var token = $('input[name="_token"]').val();
            var $checkbox = $(this);

            if (checked) {
                // Confirmar con SweetAlert antes de proceder
                Swal.fire({
                    title: '¿Está seguro?',
                    text: '¿Desea marcar la inspección como Cierre Temporal?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, confirmar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/admin/building-inspections/update-temporal-closure',
                            type: 'POST',
                            data: {
                                busine_id: busineId,
                                is_temporal_closure: checked,
                                _token: token
                            },
                            success: function (response) {
                                if (response.success) {
                                    if ($('#btn-cierre-temporal').length === 0) {
                                        $("#is_temporal_closure").closest('.card-body').append('<button id="btn-cierre-temporal" class="btn btn-danger btn-sm mt-3" disabled>Cierre Temporal</button>');
                                    }
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Cierre temporal activado',
                                        text: 'La inspección ha sido marcada como cierre temporal.',
                                        timer: 1800,
                                        showConfirmButton: false
                                    }).then(() => {
                                        window.history.length > 1 ? window.history.back() : window.location.href = document.referrer || '/admin/building-inspections';
                                    });
                                }
                            },
                            error: function () {
                                Swal.fire('Error', 'Error al actualizar el estado de cierre temporal.', 'error');
                                $checkbox.prop('checked', false);
                            }
                        });
                    } else {
                        $checkbox.prop('checked', false);
                    }
                });
            } else {
                // Si desmarcan, no preguntar, solo actualizar
                $.ajax({
                    url: '/admin/building-inspections/update-temporal-closure',
                    type: 'POST',
                    data: {
                        guide_inspection_id: guideId,
                        is_temporal_closure: checked,
                        _token: token
                    },
                    success: function (response) {
                        if (response.success) {
                            $('#btn-cierre-temporal').remove();
                            Swal.fire({
                                icon: 'success',
                                title: 'Cierre temporal desactivado',
                                text: 'La inspección ya no está marcada como cierre temporal.',
                                timer: 1800,
                                showConfirmButton: false
                            }).then(() => {
                                window.history.length > 1 ? window.history.back() : window.location.href = document.referrer || '/admin/building-inspections';
                            });
                        }
                    },
                    error: function () {
                        Swal.fire('Error', 'Error al actualizar el estado de cierre temporal.', 'error');
                        $checkbox.prop('checked', true);
                    }
                });
            }
        });

        // Mostrar el botón si ya está activo al cargar
        if ($('#is_temporal_closure').is(':checked')) {
            if ($('#btn-cierre-temporal').length === 0) {
                $("#is_temporal_closure").closest('.card-body').append('<button id="btn-cierre-temporal" class="btn btn-danger btn-sm mt-3" disabled>Cierre Temporal</button>');
            }
        }
        // --- Fin lógica cierre temporal ---
    });

</Script>

@endsection

