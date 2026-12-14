@extends('layout.default')
@section('content')

@section('styles')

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
<script>
	var KTAppSettings = {
		"breakpoints": {
			"sm": 576,
			"md": 768,
			"lg": 992,
			"xl": 1200,
			"xxl": 1400
		},
		"colors": {
			"theme": {
				"base": {
					"white": "#ffffff",
					"primary": "#3699FF",
					"secondary": "#E5EAEE",
					"success": "#1BC5BD",
					"info": "#8950FC",
					"warning": "#FFA800",
					"danger": "#F64E60",
					"light": "#E4E6EF",
					"dark": "#181C32"
				},
				"light": {
					"white": "#ffffff",
					"primary": "#E1F0FF",
					"secondary": "#EBEDF3",
					"success": "#C9F7F5",
					"info": "#EEE5FF",
					"warning": "#FFF4DE",
					"danger": "#FFE2E5",
					"light": "#F3F6F9",
					"dark": "#D6D6E0"
				},
				"inverse": {
					"white": "#ffffff",
					"primary": "#ffffff",
					"secondary": "#3F4254",
					"success": "#ffffff",
					"info": "#ffffff",
					"warning": "#ffffff",
					"danger": "#ffffff",
					"light": "#464E5F",
					"dark": "#ffffff"
				}
			},
			"gray": {
				"gray-100": "#F3F6F9",
				"gray-200": "#EBEDF3",
				"gray-300": "#E4E6EF",
				"gray-400": "#D1D3E0",
				"gray-500": "#B5B5C3",
				"gray-600": "#7E8299",
				"gray-700": "#5E6278",
				"gray-800": "#3F4254",
				"gray-900": "#181C32"
			}
		},
		"font-family": "Poppins"
	};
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