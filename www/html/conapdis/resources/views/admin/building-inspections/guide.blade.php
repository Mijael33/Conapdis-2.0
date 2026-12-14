@extends('layout.default')

<style>
    .switch-success {
        display: flex;
        flex-direction: row;
        align-items: center;
    }

    b {
        font-weight: bold;
        color: black;
    }
</style>

@section('title',__($_title))
@section('content')
<div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class=" container ">
        <div class="card card-custom">
            <div class="card-body p-0">
                <!--begin::Wizard-->
                <div class="wizard wizard-1" id="kt_wizard" data-wizard-state="first" data-wizard-clickable="false">
                    <!--begin::Wizard Nav-->
                    <div class="wizard-nav border-bottom">
                        <div class="wizard-steps p-8 p-lg-10">
                            <!--begin::Wizard Step 1 Nav-->
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="current">
                                <div class="wizard-label">
                                    <i class="wizard-icon flaticon-list icon-2x" title="Guia de Inspección"></i>
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <!--end::Wizard Step 1 Nav-->

                            <!--begin::Wizard Step 2 Nav-->
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon flaticon-user-settings icon-2x" title="Datos del Administrado"></i>
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <!--end::Wizard Step 2 Nav-->

                            <!--begin::Wizard Step 3 Nav-->
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon flaticon-customer icon-2x" title="Atención Preferencial"></i>
                                    <!-- <h3 class="wizard-title">3. Select Services</h3> -->
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <!--end::Wizard Step 3 Nav-->

                            <!--begin::Wizard Step 4 Nav-->
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon flaticon-user-add icon-2x" title="Registro de Trabajadores"></i>
                                    <!-- <h3 class="wizard-title">4. Delivery Address</h3> -->
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon flaticon-app icon-2x" title="Normas y Reglamentaciones"></i>
                                    <!-- <h3 class="wizard-title">4. Delivery Address</h3> -->
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon flaticon-search-1 icon-2x" title="Observaciones"></i>
                                    <!-- <h3 class="wizard-title">4. Delivery Address</h3> -->
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="row justify-content-center my-10 px-8 my-lg-15 px-lg-10" id="kt_form">
                        <div class="col-xl-12">
                            <div class="pb-5" data-wizard-type="step-content" data-wizard-state="current">
                                <div class="row">
                                    @include('admin.building-inspections.forms.guia-inspeccion')
                                </div>
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                <div class="row">
                                    @include('admin.building-inspections.forms.datosAdministrado')
                                </div>
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                <div class="row">
                                    @include('admin.building-inspections.forms.atencionPreferencial')
                                </div>
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                <div class="row">
                                    @include('admin.building-inspections.forms.registroTrabajadores')
                                </div>
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                <div class="row">
                                    @include('admin.building-inspections.forms.personasEdificaciones')
                                </div>
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                <div class="row">
                                     @include('admin.building-inspections.forms.observaciones')
                                </div>
                            </div>


                            <div class="d-flex justify-content-between border-top mt-5 pt-10">
                                <div class="mr-2">
                                    <button type="button" class="btn btn-light-primary font-weight-bolder text-uppercase px-9 py-4" data-wizard-type="action-prev">
                                        Atrás
                                    </button>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-success font-weight-bolder text-uppercase px-9 py-4" data-wizard-type="action-submit">
                                        Finalizar
                                    </button>
                                    <button type="button" class="btn btn-primary font-weight-bolder text-uppercase px-9 py-4" data-wizard-type="action-next">
                                        Guardar y Avanzar
                                    </button>
                                </div>
                            </div>
                            <!--end::Wizard Actions-->
                            <div></div>
                            <div></div>
                            <div></div>
                            <div></div>

                            <!--end::Wizard Form-->
                        </div>
                    </div>
                    <!--end::Wizard Body-->
                </div>
                <!--end::Wizard-->
            </div>
            <!--end::Wizard-->
        </div>
    </div>
    <!--end::Container-->
</div>

@endsection


@section('styles')

@endsection

@section('scripts')

<script>
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
</script>
<script src="{{ asset('assets/wizard/js/plugins.bundle.js') }}"></script>
<script src="{{ asset('assets/wizard/js/prismjs.bundle.js') }}"></script>
<script src="{{ asset('assets/wizard/js/scripts.bundle.js') }}"></script>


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

<script src="{{ asset('assets/wizard/js/wizard-5.js') }}"></script>
<script src="{{ asset('js/modules/fiscalizacion/building-inspections.js') }}"></script>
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