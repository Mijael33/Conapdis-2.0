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

    /* --- Nuevo estilo para el botón activo: solo box-shadow, mantiene color original --- */
    .btn-reinspection.active,
    .btn-new-reinspection.active,
    .btn-inspection-actual.active {
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
        outline: 2px solid #007bff;
        background-color: #0056b3 !important;
        color: #fff !important;
        border-color: #0056b3 !important;
        z-index: 2;
    }
    /* Forzar centrado del icono de SweetAlert2 */
    .swal2-icon {
        margin-left: auto !important;
        margin-right: auto !important;
        display: block !important;
        float: none !important;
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
                        {{-- Botones de reinspección --}}
                        <div id="reinspection-buttons" class="flex-wrap align-items-center">
                            <input type="hidden" class="form-control validate-btn" value="0">
                            <input type="hidden" class="form-control guide_inspection_id" value="{{ $guiaInspection->id ?? '' }}">
                            <button type="button" class="btn btn-default btn-inspection-actual active">
                                Inspección Actual
                            </button>
                            @if(isset($dynamicTabs) && count($dynamicTabs) > 0)
                                @foreach($dynamicTabs as $i => $tab)
                                    <div class="btn-group mr-2 mb-2 mt-2">
                                        <button type="button"
                                            class="btn btn-default btn-reinspection"
                                            data-tab-id="{{ $tab['id'] ?? ($i+2) }}">
                                            <i class="flaticon2-list-2"></i>
                                            {{ $tab['type_inspection'].' '.($i+1) }}
                                        </button>
                                        <a href="/admin/building-inspections/pdfShow/{{ $tab['id'] ?? ($i+2) }}" target="_blank" class="btn btn-warning" title="Ver PDF">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                    </div>
                                @endforeach
                                <button type="button" class="btn btn-default btn-new-reinspection">
                                    <i class="fas fa-plus"></i> Reinspección
                                </button>
                            @else
                                <button type="button" class="btn btn-default btn-new-reinspection">
                                    <i class="fas fa-plus"></i> Reinspección
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    {{-- Contenedor único para el wizard --}}
                    <div id="wizard-container">
                        @include($_module_route.'.guide_edit')
                    </div>
                </div>
            </div>
        </div>

<!-- <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.9/css/all.css">

<link rel="stylesheet" href="{{ asset('assets/wizard/css/plugins.bundle.css') }}">

<link rel="stylesheet" href="{{ asset('assets/wizard/css/prismjs.bundle.css') }}">

<link rel="stylesheet" href="{{ asset('assets/wizard/css/style.bundle.css') }}"> -->

<link rel="stylesheet" href="{{ asset('assets/wizard/css/wizard-5.css') }}">

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
<style>
	input[type=radio] {
		border: 0px;
		width: 23px;
		height: 2em;
	}

	input[type=checkbox] {
		width: 18px;
		height: 18px;
	}
</style>
@endsection
<div class="d-flex flex-column-fluid">
	<!--begin::Container-->
	<div class="container">
		<!--begin::Card-->
		<div class="card card-custom">
			<!--begin::Card Body-->
			<div class="card-body p-0">
				<!--begin::Wizard 5-->
				<div class="wizard wizard-5 d-flex flex-column flex-lg-row flex-row-fluid" id="kt_wizard" data-wizard-state="step-first" data-wizard-clickable="true">
					<!--begin::Aside-->
					<div class="wizard-aside bg-white d-flex flex-column flex-row-auto w-100 w-lg-300px w-xl-400px w-xxl-500px">
						<!--begin::Aside Top-->
						<div class="d-flex flex-column-fluid flex-column px-xxl-30 px-10">
							<!--begin: Wizard Nav-->
							<div class="wizard-nav d-flex d-flex justify-content-center pt-10 pt-lg-20 pb-5">
								<!--begin::Wizard Steps-->
								<div class="wizard-steps">
									<!--begin::Wizard Step 1 Nav-->
									<div class="wizard-step" data-wizard-type="step" data-wizard-state="current">
										<div class="wizard-wrapper">
											<div class="wizard-icon">
												<i class="wizard-check ki ki-check"></i>
												<span class="wizard-number">1</span>
											</div>
											<div class="wizard-label">
												<h3 class="wizard-title">Guia de Inspección</h3>
											</div>
										</div>
									</div>
									<!--end::Wizard Step 1 Nav-->
									<!--begin::Wizard Step 2 Nav-->
									<div class="wizard-step" data-wizard-type="step">
										<div class="wizard-wrapper">
											<div class="wizard-icon">
												<i class="wizard-check ki ki-check"></i>
												<span class="wizard-number">2</span>
											</div>
											<div class="wizard-label">
												<h3 class="wizard-title">Datos del Administrado</h3>
											</div>
										</div>
									</div>
									<div class="wizard-step" data-wizard-type="step">
										<div class="wizard-wrapper">
											<div class="wizard-icon">
												<i class="wizard-check ki ki-check"></i>
												<span class="wizard-number">3</span>
											</div>
											<div class="wizard-label">
												<h3 class="wizard-title">Atención Preferencial</h3>
											</div>
										</div>
									</div>
									<div class="wizard-step" data-wizard-type="step">
										<div class="wizard-wrapper">
											<div class="wizard-icon">
												<i class="wizard-check ki ki-check"></i>
												<span class="wizard-number">4</span>
											</div>
											<div class="wizard-label">
												<h3 class="wizard-title">Registro de Trabajadores</h3>
											</div>
										</div>
									</div>
									<div class="wizard-step" data-wizard-type="step">
										<div class="wizard-wrapper">
											<div class="wizard-icon">
												<i class="wizard-check ki ki-check"></i>
												<span class="wizard-number">5</span>
											</div>
											<div class="wizard-label">
												<h3 class="wizard-title">Normas y Reglamentaciones</h3>
											</div>
										</div>
									</div>
									<div class="wizard-step" data-wizard-type="step">
										<div class="wizard-wrapper">
											<div class="wizard-icon">
												<i class="wizard-check ki ki-check"></i>
												<span class="wizard-number">6</span>
											</div>
											<div class="wizard-label">
												<h3 class="wizard-title">Observaciones</h3>
											</div>
										</div>
									</div>
									<!--end::Wizard Step 3 Nav-->
								</div>
								<!--end::Wizard Steps-->
							</div>
							<!--end: Wizard Nav-->
						</div>
						<!--end::Aside Top-->
						<!--begin::Aside Bottom-->
						<!-- <div class="d-flex flex-row-auto bgi-no-repeat bgi-position-y-bottom bgi-position-x-center bgi-size-contain pt-2 pt-lg-5 h-350px" style="background-image: url('/assets/wizard/img/features.svg')" ></div> -->
						<!--end::Aside Bottom-->
					</div>
					<!--begin::Aside-->
					<!--begin::Content-->
					<div class="wizard-content bg-gray-100 d-flex flex-column flex-row-fluid py-15 px-5 px-lg-10">
						<div class="btn-goback d-flex justify-content-end">
							<a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold "><i class="fas fa-arrow-left"></i></a>
						</div>
						<div class="d-flex  flex-row-fluid">
							<div class="pb-5 w-100 w-md-450px w-lg-500px" novalidate="novalidate" id="kt_form" style="width: 100% !important;">
								<div class="form-step">
									<div class="form-step-content">
										<div class="pb-5" data-wizard-type="step-content" data-wizard-state="current">
											<div class="row">
												<input type="hidden" id="id_guide" value="{{$id_guide}}">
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
									</div>
									<div class="form-step-action">
										<div class="d-flex justify-content-between pt-3">
											<div class="mr-2">
												<button type="button" class="btn btn-light-primary font-weight-bolder font-size-h6 pl-6 pr-8 py-4 my-3 mr-3" data-wizard-type="action-prev">
													<span class="svg-icon svg-icon-md mr-1">
														<!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Left-2.svg-->
														<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
															<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																<polygon points="0 0 24 0 24 24 0 24" />
																<rect fill="#000000" opacity="0.3" transform="translate(15.000000, 12.000000) scale(-1, 1) rotate(-90.000000) translate(-15.000000, -12.000000)" x="14" y="7" width="2" height="10" rx="1" />
																<path d="M3.7071045,15.7071045 C3.3165802,16.0976288 2.68341522,16.0976288 2.29289093,15.7071045 C1.90236664,15.3165802 1.90236664,14.6834152 2.29289093,14.2928909 L8.29289093,8.29289093 C8.67146987,7.914312 9.28105631,7.90106637 9.67572234,8.26284357 L15.6757223,13.7628436 C16.0828413,14.136036 16.1103443,14.7686034 15.7371519,15.1757223 C15.3639594,15.5828413 14.7313921,15.6103443 14.3242731,15.2371519 L9.03007346,10.3841355 L3.7071045,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(9.000001, 11.999997) scale(-1, -1) rotate(90.000000) translate(-9.000001, -11.999997)" />
															</g>
														</svg>
														<!--end::Svg Icon-->
													</span>Atrás</button>
											</div>
											<div>
												<button type="button" class="btn btn-light-success font-weight-bold mr-1 mb-1 font-weight-bolder font-size-h6 pl-5 pr-8 py-4 my-3" data-wizard-type="action-submit">Finalizar</button>
												<button type="button" class="btn btn-light-success font-weight-bold mr-1 mb-1 font-weight-bolder font-size-h6 pl-8 pr-4 py-4 my-3" data-wizard-type="action-next">Guardar y Continuar</button>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<!--end::Form-->
					</div>
					<!--end::Content-->
				</div>
				<!--end::Wizard 5-->
			</div>
			<!--end::Card Body-->
		</div>
		<!--end::Card-->
	</div>
	<!--end::Container-->
</div>

@endsection
@section('scripts')

{{-- Renderiza todos los scripts relevantes para el wizard y sus formularios --}}
<script src="{{ asset('assets/wizard/js/plugins.bundle.js') }}"></script>
<script src="{{ asset('assets/wizard/js/prismjs.bundle.js') }}"></script>
<script src="{{ asset('assets/wizard/js/scripts.bundle.js') }}"></script>
<script src="{{ asset('assets/wizard/js/wizard-edit.js') }}"></script>
<script src="{{ asset('assets/wizard/js/jquery.form.min.js') }}"></script>
<script src="{{ asset('assets/wizard/js/loadingoverlay.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-dropdown/2.0.3/jquery.dropdown.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<script src="https://cdn.datatables.net/1.13.3/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.3/js/dataTables.bootstrap4.min.js"></script>
<script src="{{ asset('js/bootbox.min.js') }}"></script>
<script src="{{ asset('js/observaacionCreate.js') }}"></script>
{{-- Si tienes funciones personalizadas para el wizard, inclúyelas aquí --}}
<script src="{{ asset('js/functions.js') }}"></script>
{{-- Si tienes validaciones personalizadas, inclúyelas aquí --}}
{{-- <script src="{{ asset('js/validaciones.js') }}"></script> --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const url = '{{url($_module_route)}}'

$(document).ready(function() {

    $('.rango-nomina-input').prop('disabled', true);
    // Manejo general de botones activos y resaltado
    $('#reinspection-buttons').on('click', 'button', function() {
        $('#reinspection-buttons button').removeClass('active');
        $(this).addClass('active');
    });

    // Botón para nueva reinspección
    $('.btn-new-reinspection').on('click', function(e) {
        e.preventDefault();
        const $btn = $(this);
        Swal.fire({
            title: 'Advertencia',
            text: 'Se va a realizar una nueva Reinspección. ¿Está seguro de continuar?',
            showCancelButton: true,
            confirmButtonText: 'Sí, continuar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                //campo para validar si se guarda o solo se muestra el wizard de inspeccion 
                $('.validate-btn').val('1');
                limpiarCamposConClaseClear()
                $('#type_inspection').val('reinspeccion');
                // Actualizar parent_id y num_guia en el formulario principal
                var parentId = "{{ $guiaInspection->id ?? '' }}";
                $('#parent_id').val(parentId);
                var $form = $('#wizard-container').find('form').first();
                if ($form.length) {
                    $.LoadingOverlay("show", {
                        image: $urlBase + "/assets/wizard/img/logo_conapdis.png",
                        imageAnimation: "1.5s fadein",
                    });
                    // Ocultar el span antes de la petición
                    $('#generate-nomenclature').hide();

                    $.get(url + '/next-num-guia', { busine_id: "{{ $busine->id }}", parent_id: parentId }, function(resp) {
                        // Asignar el numero de reinspeccion
                        var numReinspeccion =  '';
                        if(resp.num_reinspeccion.length > 0) {
                            numReinspeccion = resp.num_reinspeccion.length + 1;
                        } else {
                            numReinspeccion = 1;
                        }
                        // Obtener el año en curso dinámicamente
                        var currentYear = new Date().getFullYear();
                        //GF.Dtto.Exp.0001- 2025.Insp1.R2
                        var nomenclatura = 'GF.' + resp.estado_letras + '.' + 'Exp.'+ resp.expediente + '-' + currentYear + '.' + 'Insp' + parentId + '.R'+ numReinspeccion;
                        $form.find('input[name="num_guia"]').val(resp.num_guia);
                        $('#num_guia_id_next').val(resp.num_guia);
                        // Mostrar el span y poner la nomenclatura
                        $('#generate-nomenclature').text(nomenclatura).show();
                        $('#nomenclature').val(nomenclatura);
                       
                    }).always(function() {
                        $.LoadingOverlay("hide");
                    });

                }

                // Re-inicializar select2, datepickers, etc.
                $('#wizard-container').find('.select2').select2();
                $('#wizard-container').find('.date').each(function() {
                    $(this).datetimepicker({
                        format: 'YYYY-MM-DD'
                    });
                });

                // Re-inicializar el wizard si es necesario
                setTimeout(function() {
                    if (typeof KTWizard5 !== "undefined" && $('#wizard-container').find('#kt_wizard').length) {
                        $('#wizard-container').find('#kt_wizard').removeData('ktwizard');
                        KTWizard5.init();
                    }
                }, 200);

                // Estilo activo para el botón
                $('.btn-reinspection, .btn-new-reinspection, .btn-inspection-actual').removeClass('active');
                $btn.addClass('active');
            }
        });
    });
    // Botones dinámicos de reinspección existentes (delegación)
    $('#reinspection-buttons').on('click', '.btn-reinspection,.btn-inspection-actual', function() {
         $('.validate-btn').val('0');
        var tabId = '';
        // Verifica si el botón tiene un data-tab-id, si no, usa el ID de la reinspección actual
        if($(this).data('tab-id')){
            tabId = $(this).data('tab-id');
        } else {
            tabId = "{{ $guiaInspection->id ?? '' }}";
        }
        // Petición AJAX para obtener los datos de la reinspección seleccionada
        $.LoadingOverlay("show", {
            image: $urlBase + "/assets/wizard/img/logo_conapdis.png",
            imageAnimation: "1.5s fadein",
        });
        $.get(url + '/tab-dinamico/' + tabId, { busine_id: "{{ $busine->id }}" }, function(response) {
            // En vez de reemplazar todo el wizard, solo pobla los formularios del wizard ya cargado
            // Asume que response contiene los datos necesarios para poblar los formularios
            if (response.guiaInspection) {
                populateForm($('#wizard-container').find('#guiaInspection')[0], response.guiaInspection);
                populateForm($('#wizard-container').find('#datosAdmin')[0], response.guiaInspection);
            }
            if (response.guideLaborInsertion) {
                $('#ejecutivos').val(response.guideLaborInsertion.ejecutivos || '');
                $('#empleados').val(response.guideLaborInsertion.empleados || '');
                $('#obreros').val(response.guideLaborInsertion.obreros || '');
                $('#total_nomina').val(response.guideLaborInsertion.total_nomina || '');
                $('#datos_admin_id').val(response.guideLaborInsertion.guide_inspection_id || '');
                // Seleccionar los radios según los valores recibidos (considerando "si" y "SI")
                const radios = [
                    { name: 'de_20_a_39', value: response.guideLaborInsertion.de_20_a_39 },
                    { name: 'de_40_a_59', value: response.guideLaborInsertion.de_40_a_59 },
                    { name: 'de_60_a_79', value: response.guideLaborInsertion.de_60_a_79 },
                    { name: 'de_80_a_99', value: response.guideLaborInsertion.de_80_a_99 },
                    { name: 'de_100_a_119', value: response.guideLaborInsertion.de_100_a_119 }
                ];
                radios.forEach(function(radio) {
                    if (radio.value) {
                        // Normaliza el valor a minúsculas para comparar
                        let val = (radio.value + '').toLowerCase();
                        if (val === 'si') {
                            $(`input[type="radio"][name="${radio.name}"][value="${val}"]`).prop('checked', true);
                        }
                    }
                });
            }
            if (response.guidePreferencialAtention) {
                $('#attention_preferencial_id').val(response.guidePreferencialAtention.id || '');
                // Chequear los checkboxes según valor 1
                $('#pleno_acceso').prop('checked', response.guidePreferencialAtention.pleno_acceso == 1);
                $('#buen_trato').prop('checked', response.guidePreferencialAtention.buen_trato == 1);
                $('#debida_informacion').prop('checked', response.guidePreferencialAtention.debida_informacion == 1);
                $('#agilidad_en_los_tramites').prop('checked', response.guidePreferencialAtention.agilidad_en_los_tramites == 1);
            }
            if (response.guiderWorkerRegistration) {
                $('#worker_registration_id').val(response.guiderWorkerRegistration.id || '');
            }
            if (response.guideEdificaciones) {
                $('#accesibilidad_id').val(response.guideEdificaciones.id || '');
                accesibilidad_id
                 // Lista de campos tipo radio a chequear
                const radioFields = [
                    'aceras_salientes',
                    'rampas_en_aceras',
                    'ancho_en_aceras',
                    'pendiente_en_aceras',
                    'modificacion_pavimento_aceras',
                    'franjas_de_paso_aceras',
                    'tapas_en_aceras',
                    'plataforma_de_descanso_en_aceras',
                    'modificaciones_en_aceras',
                    'edificaciones_senales',
                    'simbolo_internacional_senalizacion',
                    'estacionamientos',
                    'acceso_planta_baja',
                    'acceso_pb_vertical',
                    'de_los_pasillos',
                    'del_ancho_en_pasillos',
                    'de_la_superficie_en_los_pisos',
                    'de_las_escaleras',
                    'del_ancho_en_escaleras',
                    'pasamanos_en_escaleras',
                    'de_las_barandas',
                    'de_las_puertas',
                    'de_los_puntos_de_control',
                    'de_los_ascensores',
                    'de_los_servicios_sanitarios',
                    'senalizacion',
                    'lavamanos',
                    'barra_de_sosten',
                    'accesorios_sanitarios',
                    'excusado_bano_publico',
                    'urinarios',
                    'duchas',
                    'altura_cerradura_ventanas',
                    'tomas_electricidad',
                    'rampas_plazas_parques',
                    'juntas_rampas',
                    'bancos_en_plaza',
                    'lugar_de_esparcimiento',
                    'lugares_silla_rueda_vision',
                    'participacion_discapacidad_deporte',
                    'participacion_discapacidad_cultural',
                    'turismo_accesible',
                    'pictogramas',
                    'puestos_adaptados_discapacidad',
                    'entradas_directas_discapacidad',
                    'traslado_ayudas',
                    'simbolo_internacional',
                    'mensajes_promueven_respeto',
                    'acceso_servicios_inclusion_auditiva',
                    'programacion_tv',
                    'animales_asistencia',
                    'garantia_derecho_educacion',
                    'niveles_de_modalidad_formacion',
                    'tres_por_ciento',
                    'cumple_programas_servicios',
                ];
                radioFields.forEach(function(field) {
                    const val = (response.guideEdificaciones[field] || '').toLowerCase();
                    if (val === 'si' || val === 'no' || val === 'na') {
                        $(`input[type="radio"][name="${field}"][value="${val}"]`).prop('checked', true);
                    }
                });
            }
            if (response.inspectionReq) {
                populateForm($('#wizard-container').find('#atencionPreferencial')[0], response.atencionPreferencial);
            }
            if (response.observaciones) {
                // ...
            }
            // ...agrega más según tus formularios y estructura de datos...
            // Re-inicializar select2, datepickers, etc.
            $('#wizard-container').find('.select2').select2();
            $('#wizard-container').find('.date').each(function() {
                $(this).datetimepicker({
                    format: 'YYYY-MM-DD'
                });
            });

            
        }).always(function() {
            // Reiniciar el wizard al primer paso
            $('#wizard-container').find('.step, .wizard-step, .kt-wizard-v5__step').removeClass('current active');
            $('#wizard-container').find('.step, .wizard-step, .kt-wizard-v5__step').first().addClass('current active');

            // Si el wizard usa tabs, puedes simular el click en el primer tab:
            $('#wizard-container').find('.nav-tabs .nav-item:first-child .nav-link').trigger('click');
            $.LoadingOverlay("hide");
        }).fail(function() {
            // Puedes mostrar un mensaje de error si lo deseas
            // $('#wizard-container').prepend('<div class="text-danger">Error al cargar la reinspección.</div>');
        });
        // Estilo activo para el botón
        $('.btn-reinspection, .btn-new-reinspection, .btn-inspection-actual').removeClass('active');
        $(this).addClass('active');
    });
        $(this).addClass('active');
    });

    // Botón Inspección Actual: vuelve a marcarlo como activo si se hace click
    $('.btn-inspection-actual').on('click', function() {
        $('.btn-reinspection, .btn-new-reinspection, .btn-inspection-actual').removeClass('active');
        $(this).addClass('active');
        // Aquí puedes agregar lógica para mostrar la inspección actual si es necesario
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
    function disabledinputs119() {
        $('#people_disabilities').prop('disabled', true);
    }

    function enableRadioInputs(name) {
        $(`input[name="${name}"]`).prop('disabled', false);

        // Agregar event listener para asegurar que solo uno esté marcado en toda la tabla
        $('.rango-nomina-input').on('change', function() {
            $('.rango-nomina-input').not(this).prop('checked', false);
        });
    }

        /**
     * Limpia el contenido o estado de los campos de formulario que tienen la clase 'clear'.
     */
    function limpiarCamposConClaseClear() {
        const elementos = document.querySelectorAll('.clear');

        elementos.forEach(elemento => {
            const tagName = elemento.tagName.toLowerCase();
            const tipoInput = elemento.type ? elemento.type.toLowerCase() : '';

            switch (tagName) {
                case 'input':
                    if (tipoInput === 'checkbox') {
                        elemento.checked = false; // Desmarca checkboxes
                    } else if (tipoInput === 'radio') {
                        // Desmarca todos los radios con el mismo name
                        document.querySelectorAll('input[type="radio"][name="' + elemento.name + '"]').forEach(radio => {
                            radio.checked = false;
                        });
                    } else if (tipoInput === 'file') {
                        elemento.value = '';
                    } else {
                        elemento.value = ''; // Limpia el valor de otros inputs (text, number, email, etc.)
                    }
                    break;
                case 'textarea':
                    elemento.value = ''; // Limpia el contenido del textarea
                    break;
                case 'select':
                    elemento.selectedIndex = 0;
                    break;
                default:
                    // elemento.innerHTML = '';
                    break;
            }
        });
    }


</script>

<script src="{{ asset('assets/wizard/js/plugins.bundle.js') }}"></script>

<script src="{{ asset('assets/wizard/js/prismjs.bundle.js') }}"></script>

<script src="{{ asset('assets/wizard/js/scripts.bundle.js') }}"></script>



<script src="{{ asset('assets/wizard/js/edit.js') }}"></script>

<!-- <script src="{{ asset('assets/wizard/js/js.js') }}"></script> -->

<script src="{{ asset('assets/wizard/js/jquery.form.min.js') }}"></script>

<script src="{{ asset('assets/wizard/js/loadingoverlay.min.js') }}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-dropdown/2.0.3/jquery.dropdown.js"></script>

<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>



<script src="https://cdn.datatables.net/1.13.3/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.3/js/dataTables.bootstrap4.min.js"></script>

<script src="{{ asset('js/bootbox.min.js') }}"></script>

<script src="{{ asset('js/observaciones.js') }}"></script>

<script src="{{ asset('js/observaacionCreate.js') }}"></script>

<script src="{{ asset('js/editGuide.js') }}"></script>
<script>
	$(document).ready(function() {
		$('.rango-nomina-input').prop('disabled', true);
	});
	/* $('.ha_informado_conapdis').on('change', function() {
		if ($(this).val() == 'si') {
			$('#select').show();
			$('#periodo_si').show();
			$('#chk_informado_conapdis').removeClass('col-lg-12');
			$('#chk_informado_conapdis').addClass('col-lg-6');
		} else {
			$('#select').hide();
			$('#periodo_si').hide();
			$('#chk_informado_conapdis').removeClass('col-lg-6');
			$('#chk_informado_conapdis').addClass('col-lg-12');
		}
	}); */

	/* $(document).ready(function() { */
	// Función para mostrar/ocultar campos según la selección del radio button
	$('input[name="ha_informado_conapdis"]').change(function() {
		if ($(this).val() === 'si') {
			$('#select').show();
			$('#periodo_si').show();
			// Hacer los campos obligatorios
			$('#periodo_id').prop('required', true);
			$('#constancia_primer_sem').prop('required', true);
			$('#date_primer_sem').prop('required', true);
			$('#constancia_segundo_sem').prop('required', true);
			$('#date_segundo_sem').prop('required', true);

			// Agregar atributos required a los campos
			$('#periodo_id').attr('required', 'required');
			$('#constancia_primer_sem').attr('required', 'required');
			$('#date_primer_sem').attr('required', 'required');
			$('#constancia_segundo_sem').attr('required', 'required');
			$('#date_segundo_sem').attr('required', 'required');
		} else {
			$('#select').hide();
			$('#periodo_si').hide();
			// Quitar la obligatoriedad de los campos
			$('#periodo_id').prop('required', false);
			$('#constancia_primer_sem').prop('required', false);
			$('#date_primer_sem').prop('required', false);
			$('#constancia_segundo_sem').prop('required', false);
			$('#date_segundo_sem').prop('required', false);

			// Remover atributos required de los campos
			$('#periodo_id').removeAttr('required');
			$('#constancia_primer_sem').removeAttr('required');
			$('#date_primer_sem').removeAttr('required');
			$('#constancia_segundo_sem').removeAttr('required');
			$('#date_segundo_sem').removeAttr('required');
		}
	});

	// Verificar el estado inicial de los radio buttons
	if ($('input[name="ha_informado_conapdis"]:checked').val() === 'si') {
		$('#select').show();
		$('#periodo_si').show();
		// Hacer los campos obligatorios
		$('#periodo_id').prop('required', true);
		$('#constancia_primer_sem').prop('required', true);
		$('#date_primer_sem').prop('required', true);
		$('#constancia_segundo_sem').prop('required', true);
		$('#date_segundo_sem').prop('required', true);

		// Agregar atributos required a los campos
		$('#periodo_id').attr('required', 'required');
		$('#constancia_primer_sem').attr('required', 'required');
		$('#date_primer_sem').attr('required', 'required');
		$('#constancia_segundo_sem').attr('required', 'required');
		$('#date_segundo_sem').attr('required', 'required');
	}
	/*  }); */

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
</script>
<script>
	$(document).ready(function() {
		// Función para mostrar/ocultar campos según la selección del radio button
		$('input[name="ha_informado_conapdis"]').change(function() {
			if ($(this).val() === 'si') {
				$('#select').show();
				$('#periodo_si').show();
				// Hacer los campos obligatorios
				$('#periodo_id').prop('required', true);
				$('#constancia_primer_sem').prop('required', true);
				$('#date_primer_sem').prop('required', true);
				$('#constancia_segundo_sem').prop('required', true);
				$('#date_segundo_sem').prop('required', true);

				// Agregar atributos required a los campos
				$('#periodo_id').attr('required', 'required');
				$('#constancia_primer_sem').attr('required', 'required');
				$('#date_primer_sem').attr('required', 'required');
				$('#constancia_segundo_sem').attr('required', 'required');
				$('#date_segundo_sem').attr('required', 'required');
			} else {
				$('#select').hide();
				$('#periodo_si').hide();
				// Quitar la obligatoriedad de los campos
				$('#periodo_id').prop('required', false);
				$('#constancia_primer_sem').prop('required', false);
				$('#date_primer_sem').prop('required', false);
				$('#constancia_segundo_sem').prop('required', false);
				$('#date_segundo_sem').prop('required', false);

				// Remover atributos required de los campos
				$('#periodo_id').removeAttr('required');
				$('#constancia_primer_sem').removeAttr('required');
				$('#date_primer_sem').removeAttr('required');
				$('#constancia_segundo_sem').removeAttr('required');
				$('#date_segundo_sem').removeAttr('required');
			}
		});

		// Verificar el estado inicial de los radio buttons
		if ($('input[name="ha_informado_conapdis"]:checked').val() === 'si') {
			$('#select').show();
			$('#periodo_si').show();
			// Hacer los campos obligatorios
			$('#periodo_id').prop('required', true);
			$('#constancia_primer_sem').prop('required', true);
			$('#date_primer_sem').prop('required', true);
			$('#constancia_segundo_sem').prop('required', true);
			$('#date_segundo_sem').prop('required', true);

			// Agregar atributos required a los campos
			$('#periodo_id').attr('required', 'required');
			$('#constancia_primer_sem').attr('required', 'required');
			$('#date_primer_sem').attr('required', 'required');
			$('#constancia_segundo_sem').attr('required', 'required');
			$('#date_segundo_sem').attr('required', 'required');
		}


	});
</script>
@endsection