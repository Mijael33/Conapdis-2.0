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
			clickableSteps: true  // allow step clicking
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
						submitFormWizard(wizard.currentStep,wizard);
					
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
			submitFormWizard(wizard.currentStep);
		});
	}

	var getUrl = function(wizardStep){
		switch(wizardStep){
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
				url = $urlBase + '/admin/ordering-ballots/personas-edificaciones/storerules';
				formAction = $("#datosRegistro");
			break;
			case 6:
				url = $urlBase + '/admin/building-inspections/finish';
				formAction = $("#observaciones");
			break;
	
		}
	}
	
	var submitFormWizard = function (wizardStep,wizard) {
		getUrl(wizardStep)
		if(wizardStep != 5){
			wizard.goTo(wizard.getNewStep());
		}else{
			formAction.ajaxSubmit({
				headers: {
					'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
				},
				url: url,
				type: 'POST',
				beforeSubmit: function (formData, jqForm, options) {
					$.LoadingOverlaySetup({
						background      : "rgba(0, 0, 0, 0.5)",
						image           : $urlBase + "/assets/wizard/img/logo_conapdis.jpeg",
						imageAnimation  : "1.5s fadein",      
					});
					$.LoadingOverlay("show");
		
				},
				success: function (responseText, statusText, xhr, $form) {
					if(responseText.success){
						$.LoadingOverlay("hide");
						alertMessage();
					}else{
		
					}
		
				},complete: function(){
					$.LoadingOverlay("hide");
				}
			});
		}

	
	}
	 var back = function() {
        setTimeout(() => {
			history.go(-1);
        },2000);
    }
	var alertMessage = function(message) {
		Swal.fire({
			text: "Registro Procesado con Éxito!",
			icon: "success",
			buttonsStyling: false,
			confirmButtonText: "Ok",
			customClass: {
				confirmButton: "btn font-weight-bold btn-light"
			}
			
		}).then(function () {
			window.location.href = document.referrer;
		});

	}
	var endAlertMessage = function(){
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
							}
						}
					},
					email_admin: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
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
					ejecutivos: {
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
					},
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
					}					,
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
	var getDateCurrent = function(){
        let date = new Date()
        let day = `${(date.getDate())}`.padStart(2,'0');
        let month = `${(date.getMonth()+1)}`.padStart(2,'0');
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