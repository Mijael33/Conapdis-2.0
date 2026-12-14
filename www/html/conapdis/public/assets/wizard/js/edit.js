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

			console.log("entre en: #registroTrabajador).length > 0 && $(#registroTrabajador).is(:visible) ")

						if ($('input[name="ha_informado_conapdis"]:checked').val() === 'si') {
							console.log("entre el val == si")
							var isValid = true;
							
							if (!$('#periodo_id').val()) {
								alert('Debe seleccionar un período');
								isValid = false;
							}
							
							if (!$('#constancia_primer_sem').is(':checked')) {
								alert('Debe marcar la constancia del primer semestre');
								isValid = false;
							}
							
							if (!$('#date_primer_sem').val()) {
								alert('Debe ingresar la fecha del primer semestre');
								isValid = false;
							}
							
							if (!$('#constancia_segundo_sem').is(':checked')) {
								alert('Debe marcar la constancia del segundo semestre');
								isValid = false;
							}
							
							if (!$('#date_segundo_sem').val()) {
								alert('Debe ingresar la fecha del segundo semestre');
								isValid = false;
							}
							
							if (!isValid) {
								return false;
							}
						}

			return false;  // Do not change wizard step, further action will be handled by he validator
		});

		// Change event
		_wizardObj.on('changed', function (wizard) {
			console.log("en edit.js changed")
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
				url = $urlBase + '/admin/building-inspections/personas-edificaciones/storePerEdificaciones';
				formAction = $("#datosRegistro");
			break;
			case 6:
				url = $urlBase + '/admin/building-inspections/finish';
				formAction = $("#observaciones");
			break;
	
		}

		if(wizardStep != 6){
			getData(wizardStep);
		}
		
	}
	
	var submitFormWizard = function (wizardStep,wizard) {
		getUrl(wizardStep)
		formAction.ajaxSubmit({
			headers: {
				'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
			},
			url: url,
			type: 'POST',
			beforeSubmit: function (formData, jqForm, options) {
				$.LoadingOverlaySetup({
					background      : "rgba(0, 0, 0, 0.5)",
					image           : $urlBase + "/assets/wizard/img/logo_conapdis.png",
					imageAnimation  : "1.5s fadein",      
				});
				$.LoadingOverlay("show");
				if(wizardStep == 2){
					$('#patient_id').val(localStorage.getItem("patient_id"))
				}
	
			},
			success: function (responseText, statusText, xhr, $form) {

				if(responseText.success){
					if(wizardStep == 1){
						$('.inspection_unit_id').val(responseText.data.inspection_unit_id)
					}
					if(wizardStep == 2){
						$('.guide_inspection_id').val(responseText.data.id)
						initDataTable();
					}
					
					
					//alertMessage();

					if(wizardStep == 6){
						
						$.LoadingOverlay("hide");
						back();
						
					}
					wizard.goTo(wizard.getNewStep());
				}else{
	
				}
	
			},complete: function(){
				$.LoadingOverlay("hide");
			}
		});
	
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
	
		});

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
	 var back = function() {
        setTimeout(() => {
			history.go(-1);
        },2000);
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

$('.ha_informado_conapdis').on('change', function(){
	if($(this).val() == 'si'){
		$('#select').show();
	}else{
		$('#select').hide();
	}
})