"use strict";

// Class definition
var KTWizard5 = function () {
	// Base elements
	var _wizardEl;
	var _formEl;
	var _wizardObj;
	var _validations = [];
	var url = '';
	var formAction = '';

	// Private functions
	var _initWizard = function () {
		// Initialize form wizard
		_wizardObj = new KTWizard(_wizardEl, {
			startStep: 1, // initial active step number
			clickableSteps: false  // allow step clicking
		});

		// Validation before going to next page
		_wizardObj.on('change', function (wizard) {
			if (wizard.getStep() > wizard.getNewStep()) {
				return; // Skip if stepped back
			}

			// Validate form before change wizard step
			var validator = _validations[wizard.getStep() - 1]; // get validator for currnt step

			if (validator) {
				validator.validate().then(function (status) {
					if (status == 'Valid') {

						submitFormWizard(wizard.currentStep, wizard);

						KTUtil.scrollTop();
					} else {

					}
				});
			}

			return false;  // Do not change wizard step, further action will be handled by he validator
		});

		// Change event
		_wizardObj.on('changed', function (wizard) {
			KTUtil.scrollTop();
		});

		_wizardObj.on('submit', function (wizard) {
			submitFormWizard(wizard.currentStep, wizard);
		});
	}

	var getUrl = function (wizardStep) {
		switch (wizardStep) {
			case 1:
				url = $urlBase + '/admin/building-inspections/guia-inspection/storeGuia';
				formAction = $("#guiaInspection");
				break;
			case 2:
				url = $urlBase + '/admin/building-inspections/administrado/storeAdministrado';
				formAction = $("#datosAdmin");
				break;
			case 3:
				url = $urlBase + '/admin/building-inspections/atencion-preferencial/storeAtencion';
				formAction = $("#atencionPreferencial");
				break;
			case 4:
				url = $urlBase + '/admin/building-inspections/registro-trabajador/storeRegTrabajador';
				formAction = $("#registroTrabajador");
				break;
			case 5:
				url = $urlBase + '/admin/building-inspections/personas-edificaciones/storePerEdificaciones';
				formAction = $("#datosRegistro");
				break;
			case 6:
				url = $urlBase + '/admin/building-inspections/finish';
				formAction = $("#observaciones");
				break;

		}
	}

	var submitFormWizard = function (wizardStep, wizard) {
		console.log('submitFormWizard', wizardStep, wizard);
		// Capturar el wizard en una variable local para usar en el callback
		var wizardInstance = wizard || _wizardObj;
		getUrl(wizardStep)
		formAction.ajaxSubmit({

			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			url: url,
			type: 'POST',
			beforeSubmit: function (formData, jqForm, options) {
				$.LoadingOverlaySetup({
					background: "rgba(0, 0, 0, 0.5)",
					image: $urlBase + "/assets/wizard/img/logo_conapdis.png",
					imageAnimation: "1.5s fadein",
				});
				$.LoadingOverlay("show");
				console.log('formAction', formAction)
			},

			success: function (responseText, statusText, xhr, $form) {
				console.log(responseText)
				if (responseText.success) {
					if (wizardStep == 1) {
						$('.inspection_unit_id').val(responseText.data.inspection_unit_id)
					}
					if (wizardStep == 2) {
						$('.guide_inspection_id').val(responseText.data.id)
						// Defer DataTable init until after the wizard step changes so the table exists in DOM
					}
					// ALERTA INVASIVA SI EL CASO FUE PASADO A CONSULTORÍA LEGAL
					if (responseText.consultoria_legal) {
						Swal.fire({
							title: 'Atención',
							text: responseText.consultoria_message || 'El caso ha sido remitido a Consultoría Legal,por acumulacion de boletas Sancionatorias',
							icon: 'warning',
							confirmButtonText: 'Aceptar',
							allowOutsideClick: false,
							allowEscapeKey: false
						}).then(function () {
							// Redirigir a la vista anterior (index)
							window.location.href = $urlBase + '/admin/building-inspections';
						});
					} else {
						if (responseText.boleta_creada) {
							Swal.fire({
								title: 'Atención',
								//text: 'Se ha aplicado la boleta Sancionatoria # 1 por Incumplimiento de los Art. 32,33 36 de la Ley.',
								html: '<span style="color: red;">Se ha aplicado la boleta Sancionatoria # 1 por Incumplimiento de los Art. 32,33 36 de la Ley Orgánica para la Inclusión, Igualdad y Desarrollo Integral de las Personas con Discapacidad.</span>',
								confirmButtonText: 'Aceptar',
								allowOutsideClick: false,
								allowEscapeKey: false
							}).then(function () {

							});
						} else {
							alertMessage(responseText);
						}

					}
					if (wizardStep == 3) {
						$('#atention_preferential_id').val(responseText.data.id)
					}

					if (wizardStep == 4) {
						$('#register_workerid').val(responseText.data.id)
						$('.guide_inspection_id').val(responseText.data.guide_inspection_id)
					}
					if (wizardStep == 5) {
						$('#normas_reglamentaciones_id').val(responseText.data.id)
						$('.guide_inspection_id').val(responseText.data.guide_inspection_id)
					}


					if (wizardStep == 6) {

						$.LoadingOverlay("hide");
						back();
						return; // No avanzar al siguiente paso si es el último

					}
					// Usar wizardInstance en lugar de wizard para evitar undefined
					if (wizardInstance && typeof wizardInstance.goTo === 'function' && typeof wizardInstance.getNewStep === 'function') {
						try {
							wizardInstance.goTo(wizardInstance.getNewStep());
						} catch (e) {
							console.error('Error al avanzar en el wizard:', e);
						}
					} else if (_wizardObj && typeof _wizardObj.goTo === 'function' && typeof _wizardObj.getNewStep === 'function') {
						// Fallback a _wizardObj si wizardInstance no está disponible
						try {
							_wizardObj.goTo(_wizardObj.getNewStep());
						} catch (e) {
							console.error('Error al avanzar en el wizard:', e);
						}
					}
					// Initialize DataTable after moving to the new step (where the table is rendered)
					if (wizardStep == 2) {
						setTimeout(function(){ initDataTable(); }, 0);
					}
				} else {

				}

			}, complete: function () {
				$.LoadingOverlay("hide");
			}
		});

	}

	function initDataTable(retries = 10) {

		var table = $('#dtTable');
		// Esperar hasta que la tabla exista y sea visible en el DOM
		if (!table.length || !table.is(':visible')) {
			if (retries > 0) {
				return setTimeout(function () { initDataTable(retries - 1); }, 100);
			}
			return;
		}
		// Evitar doble inicialización
		if ($.fn.DataTable && $.fn.DataTable.isDataTable(table)) {
			try { table.DataTable().ajax && table.DataTable().ajax.reload(null, false); } catch (e) {}
			return;
		}

		var oTable = table.dataTable({
			destroy: true,
			"loadingMessage": 'Cargando...',
			"ajax": {
				url: "/admin/building-inspections/observaciones/getObservaciones/" + $('.guide_inspection_id').val(),
				"dataSrc": "list",
			},

			"columns": [
				{
					"data": "id",
					"title": "ID",
					"visible": true,
					"width": "20p%",
				},
				{
					"data": "date_observation",
					"title": "Fecha",
					"visible": true,
					"width": "40%",
				},
				{
					"data": "observation",
					"title": "Observación",
					"visible": true,
					"width": "40px",
				},
				{
					"targets": -1,
					"title": "Acción",
					"data": null,
					"className": "",
					"width": "110px",
					"defaultContent": '<div class="text-center">' +
						'<button type="button" class="btn btn-primary btn-xs  modal-toggle" id="btEditar" style="margin">' +
						'<i class="fa fa-edit"></i>' +
						'</button>' +
						'<button type="button" class="btn btn-danger btn-xs" id="btEliminar">' +
						'<i class="fa fa-trash"></i>' +
						'</button>' +
						'</div>',
				}

			],


			"bStateSave": true, // save datatable state(pagination, sort, etc) in cookie.
			select: "single",
			scrollY: "350vh",
			deferRender: true,
			scrollCollapse: true,
			responsive: false,

			//"ordering": false, disable column ordering
			//"paging": false, disable pagination
			"order": [
				/*[0, 'asc']*/
			],
			"lengthMenu": [
				[5, 10, 15, 20, -1],
				[5, 10, 15, 20, "All"] // change per page values here
			],
			// set the initial value
			"pageLength": 10,
		});

		$('#table_tools > li > a.tool-action').on('click', function () {
			var action = $(this).attr('data-action');
			oTable.DataTable().button(action).trigger();
		});

		$('#dtTable tbody').on('click', '#btEditar, #btEliminar', function () {
			var data = oTable.DataTable().row($(this).parents('tr')).data();

			if (this.id == "btEditar") {
				editar(data);
				$('.title').text('Actualizar Participante')
				$('#btSaveCompetitor').val('Actualizar')
				$('#btSaveCompetitor').css('width', '90px')
			} //fin de btEditar

			if (this.id == "btEliminar") {
				eliminar(data);
				var table = $('#dtTable').DataTable();

				var d = table.row($(this).parents('tr')).data();
				table.row($(this).parents('tr')).remove().draw();
				generateString();

			}
		});

		function editar(data) {
			$('#observation').val(data.observation);
			$('#observation_id').val(data.id);
			$('#addRow').hide('');
			$('#addRow1').show('');
			$('#exampleModal').modal('show');

		}

		function eliminar(data) {
			$.ajax({
				url: "/admin/building-inspections/observaciones/eliminarObservacion",
				data: {
					'id': data.id,
					'_token': $('meta[name="csrf-token"]').attr('content'),
				},
				method: "POST",
				success: function (response) {
					if (response) {
						initDataTable();

					}
				},
				error: function () {
					//Acciones si error
				}
			});

		}

	}
	var alertMessage = function (message) {
		Swal.fire({
			text: message.message,
			//text: "Registro Procesado con Éxito!",
			icon: "success",
			buttonsStyling: false,
			confirmButtonText: "Ok",
			customClass: {
				confirmButton: "btn font-weight-bold btn-light"
			}

		}).then(function () {

		});

	}
	var endAlertMessage = function () {
		Swal.fire({
			title: 'Desea finalizar la carga de datos del Paciente?',
			showDenyButton: true,
			showCancelButton: true,
			confirmButtonText: `Save`,
			denyButtonText: `Don't save`,
		}).then((result) => {
			/* Read more about isConfirmed, isDenied below */
			if (result.isConfirmed) {
				Swal.fire('Saved!', '', 'success')
			} else if (result.isDenied) {
				Swal.fire('Changes are not saved', '', 'info')
			}
		})
	}

	$('.summernote').summernote({
		placeholder: 'Puede ingresar texto con formato',
		tabsize: 2,
		height: 100,
		toolbar: [
			//['style', ['style']],
			['font', ['bold', 'underline', 'clear']],
			//['fontname', ['fontname']],
			//['color', ['color']],
			['para', ['ul', 'ol']],
			//['table', ['table']],
			['insert', ['link', 'picture', 'video']],
			['view', ['fullscreen', 'codeview']]
		]
	});
	var back = function () {
		setTimeout(() => {
			history.go(-1);
		}, 2000);
	}

	var _initValidation = function () {
		// Step 1
		_validations.push(FormValidation.formValidation(
			_formEl,
			{
				fields: {
					inspections_unit_id: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					}

				},
				plugins: {
					trigger: new FormValidation.plugins.Trigger(),
					bootstrap: new FormValidation.plugins.Bootstrap({
						eleValidClass: '',
					})
				}
			}
		));

		// Step 2
		_validations.push(FormValidation.formValidation(
			_formEl,
			{
				fields: {
					name_admin_designe: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					last_name_admin_designe: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					identity_card_admin: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							},
							stringLength: {
								min: 7,
								max: 8,
								message: 'Debe tener entre 7 y 8 dígitos'
							}
						}
					},
					position_id: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					phone_admin: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							},
							stringLength: {
								min: 7,
								max: 7,
								message: 'El teléfono debe tener exactamente 7 dígitos'
							}
						}
					},
					email_admin: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							},
							emailAddress: {
								message: 'Debe ingresar un correo válido'
							}
						}
					},
					occupation_type_id: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					/* ejecutivos: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					empleados: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					obreros: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					}, */
					total_nomina: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					}
				},
				plugins: {
					trigger: new FormValidation.plugins.Trigger(),
					bootstrap: new FormValidation.plugins.Bootstrap({
						eleValidClass: '',
					})
				}
			}
		));
		// Step 3
		_validations.push(FormValidation.formValidation(
			_formEl,
			{
				fields: {
					description_antecedent: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					date_antecedent: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					antecedent_type_id: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					diaseas_id: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					}
				},
				plugins: {
					trigger: new FormValidation.plugins.Trigger(),
					bootstrap: new FormValidation.plugins.Bootstrap({
						eleValidClass: '',
					})
				}
			}
		));
		// Step 4
		_validations.push(FormValidation.formValidation(
			_formEl,
			{
				fields: {
					ha_informado_conapdis: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					ultimo_periodo_inf: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					constancia_primer_sem: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					date_primer_sem: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					constancia_segundo_sem: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					date_segundo_sem: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					}
				},
				plugins: {
					trigger: new FormValidation.plugins.Trigger(),
					bootstrap: new FormValidation.plugins.Bootstrap({
						eleValidClass: '',
					})
				}
			}
		));
		// Step 5
		_validations.push(FormValidation.formValidation(
			_formEl,
			{
				fields: {
					aceras_salientes1: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					}

				},
				plugins: {
					trigger: new FormValidation.plugins.Trigger(),
					bootstrap: new FormValidation.plugins.Bootstrap({
						eleValidClass: '',
					})
				}
			}
		));
		// Step 6
		_validations.push(FormValidation.formValidation(
			_formEl,
			{
				fields: {
					description_recipe: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					}
				},
				plugins: {
					trigger: new FormValidation.plugins.Trigger(),
					bootstrap: new FormValidation.plugins.Bootstrap({
						eleValidClass: '',
					})
				}
			}
		));
		// Step 7
		_validations.push(FormValidation.formValidation(
			_formEl,
			{
				fields: {
					description_indications: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					}
				},
				plugins: {
					trigger: new FormValidation.plugins.Trigger(),
					bootstrap: new FormValidation.plugins.Bootstrap({
						eleValidClass: '',
					})
				}
			}
		));
		// Step 8
		_validations.push(FormValidation.formValidation(
			_formEl,
			{
				plugins: {
					trigger: new FormValidation.plugins.Trigger(),
					// Bootstrap Framework Integration
					bootstrap: new FormValidation.plugins.Bootstrap({
						//eleInvalidClass: '',
						eleValidClass: '',
					})
				}
			}
		));
		// Step 9
		_validations.push(FormValidation.formValidation(
			_formEl,
			{
				plugins: {
					trigger: new FormValidation.plugins.Trigger(),
					// Bootstrap Framework Integration
					bootstrap: new FormValidation.plugins.Bootstrap({
						//eleInvalidClass: '',
						eleValidClass: '',
					})
				}
			}
		));
		// Step 10
		_validations.push(FormValidation.formValidation(
			_formEl,
			{
				plugins: {
					trigger: new FormValidation.plugins.Trigger(),
					// Bootstrap Framework Integration
					bootstrap: new FormValidation.plugins.Bootstrap({
						//eleInvalidClass: '',
						eleValidClass: '',
					})
				}
			}
		));

	}
	var getDateCurrent = function () {
		let date = new Date()
		let day = `${(date.getDate())}`.padStart(2, '0');
		let month = `${(date.getMonth() + 1)}`.padStart(2, '0');
		let year = date.getFullYear();

		let dateCurrent = `${day}-${month}-${year}`;
		$('#date_query,#date_antecedent,#date_diagnostic').val(dateCurrent)

	}

	return {
		// public functions
		init: function () {
			_wizardEl = KTUtil.getById('kt_wizard');
			_formEl = KTUtil.getById('kt_form');

			_initWizard();
			_initValidation();
			getDateCurrent();
		}
	};
}();

jQuery(document).ready(function () {
	KTWizard5.init();

});
$('#date_query,#date_antecedent').datetimepicker({
	format: 'DD-MM-YYYY',
	locale: 'en',
	icons: {
		up: 'fas fa-chevron-up',
		down: 'fas fa-chevron-down',
		previous: 'fas fa-chevron-left',
		next: 'fas fa-chevron-right'
	}
})