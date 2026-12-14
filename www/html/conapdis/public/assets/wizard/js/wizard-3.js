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
						submitFormWizard(wizard.currentStep);
						wizard.goTo(wizard.getNewStep());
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
			// Validate form before submit
			var validator = _validations[wizard.getStep() - 1]; // get validator for currnt step

			if (validator) {
				validator.validate().then(function (status) {
					if (status == 'Valid') {
						submitFormWizard(wizard.currentStep);
					} else {
		
					}
				});
			}
		});
	}

	var getUrl = function(wizardStep){
		switch(wizardStep){
			case 1:
				url = $urlBase + '/admin/history-medical-patients/storePatients';
				formAction = $("#FormPatients");
			break;
			case 2:
				url = $urlBase + '/admin/history-medical-patients/storeQuery';
				formAction = $("#FormQuery");
			break;
			case 3:
				url = $urlBase + '/admin/history-medical-patients/storeAntecedents';
				formAction = $("#FormAntecedent");
			break;
			case 4:
				url = $urlBase + '/admin/history-medical-patients/storePhysicalExam';
				formAction = $("#FormPhysicalExam");
			break;
			case 5:
				url = $urlBase + '/admin/history-medical-patients/storeDiagnostic';
				formAction = $("#FormDiagnostic");
			break;
			case 6:
				url = $urlBase + '/admin/history-medical-patients/storeRecipes';
				formAction = $("#FormRecipes");
			break;
			case 7:
				url = $urlBase + '/admin/history-medical-patients/storeIndications';
				formAction = $("#FormIndications");
			break;
			case 8:
				url = $urlBase + '/admin/history-medical-patients/storeMedicalReport';
				formAction = $("#ForMedicalReport");
			break;
	
		}
	}

	var getSectionID = function(step,id){
		switch(step){
			case 1:
				$('#patient_id').val(id)
			break;
			case 2:
				$('#querie_id').val(id)
			break;
			case 3:
				$('#antecedent_id').val(id)
			break;
			case 4:
				$('#phsycicalexam_id').val(id)
			break;
			case 5:
				$('#diagnostic_id').val(id)
			break;
			case 6:
				$('#recipe_id').val(id)
			break;
			case 7:
				$('#indication_id').val(id)
			break;
			case 8:
				$('#medicalreport_id').val(id)
			break;
	
		}
	}
	
	var submitFormWizard = function (wizardStep) {
		getUrl(wizardStep);
		formAction.ajaxSubmit({
			headers: {
				'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
			},
			url: url,
			type: 'POST',
			beforeSubmit: function (formData, jqForm, options) {
				$.LoadingOverlaySetup({
					background      : "rgba(0, 0, 0, 0.5)",
					image           : $urlBase + "/assets/wizard/img/logo_cema.png",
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
						localStorage.setItem("patient_id", responseText.data.id);
						$('.patient_id').val(responseText.data.id)
					}
					if(wizardStep == 2){
						localStorage.setItem("query_id", responseText.data.id);
						$('.query_id').val(responseText.data.id)
					}
				
					alertMessage();

					if(wizardStep == 8){
						history.go(-1);
					}
					getSectionID(wizardStep,responseText.data.id)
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
        placeholder: 'Hello Bootstrap 4',
        tabsize: 2,
        height: 200
      });

	var _initValidation = function () {
		// Step 1
		_validations.push(FormValidation.formValidation(
			_formEl,
			{
				fields: {
					first_name: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					last_name: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					identity_card: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					gender: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					phone: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					email: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					zona: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					clave_security: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					clave_ide: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					attention_modality_id: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					type_attention_id: {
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
					date_query: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					hea: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					mc: {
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
					subjective: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					objetive: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					observations: {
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
					date_diagnostic: {
						validators: {
							notEmpty: {
								message: 'Campo requerido'
							}
						}
					},
					description_diagnostic: {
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
	/* 	// Step 8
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
		)); */
				
	}

    var getDateCurrent = function(){
        let date = new Date()
        let day = `${(date.getDate())}`.padStart(2,'0');
        let month = `${(date.getMonth()+1)}`.padStart(2,'0');
        let year = date.getFullYear();
        
        console.log(`${day}-${month}-${year}`)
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
    getDateCurrent();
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