@extends('layout.default')

<link rel="stylesheet" href="{{ asset('assets/wizard/css/wizard-1.css') }}">
<style>
    .switch-success {
        display: flex;
        flex-direction: row;
        align-items: center;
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


                                    <i class="wizard-icon fas fa-file-alt icon-2x"></i>

                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <!--end::Wizard Step 1 Nav-->

                            <!--begin::Wizard Step 2 Nav-->
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon fas fa-laptop-medical icon-2x"></i>
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <!--end::Wizard Step 2 Nav-->

                            <!--begin::Wizard Step 3 Nav-->
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon fas fa-book-medical icon-2x"></i>
                                    <!-- <h3 class="wizard-title">3. Select Services</h3> -->
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <!--end::Wizard Step 3 Nav-->

                            <!--begin::Wizard Step 4 Nav-->
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon fas fa-id-card-alt icon-2x"></i>
                                    <!-- <h3 class="wizard-title">4. Delivery Address</h3> -->
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon fas fa-users icon-2x"></i>
                                    <!-- <h3 class="wizard-title">4. Delivery Address</h3> -->
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon fas fa-hands-helping icon-2x"></i>
                                    <!-- <h3 class="wizard-title">4. Delivery Address</h3> -->
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <!--end::Wizard Step 4 Nav-->
                            <!--begin::Wizard Step 4 Nav-->
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon fas fa-file-invoice-dollar icon-2x"></i>
                                    <!-- <h3 class="wizard-title">5. otro</h3> -->
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <!--end::Wizard Step 4 Nav-->
                            <!--begin::Wizard Step 4 Nav-->
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon fas fa-donate icon-2x"></i>
                                    <!-- <h3 class="wizard-title">6. otro Step</h3> -->
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon fas fa-clipboard-list icon-2x"></i>
                                    <!-- <h3 class="wizard-title">6. otro Step</h3> -->
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon fas fa-users-cog icon-2x"></i>
                                    <!-- <h3 class="wizard-title">6. otro Step</h3> -->
                                </div>
                            </div>

                            <!--begin::Wizard Step 5 Nav-->
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon fas fa-user-graduate icon-2x"></i>

                                </div>

                            </div>
                            <!--end::Wizard Step 5 Nav-->
                        </div>
                    </div>
                    <!--end::Wizard Nav-->
                    <div class="col-md-12">
                        <div class="row">
                            @include('admin.gestion.familia.attendances.partials.information_pcd')
                        </div>
                    </div>
                    <!--begin::Wizard Body-->
                    <div class="row justify-content-center my-10 px-8 my-lg-15 px-lg-10" id="kt_form">
                        <div class="col-xl-12">
                            <div class="pb-5" data-wizard-type="step-content" data-wizard-state="current">
                                @include('admin.gestion.familia.attendances.forms.step_1')
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                @include('admin.gestion.familia.attendances.forms.step_2')
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                @include('admin.gestion.familia.attendances.forms.step_3')
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                @include('admin.gestion.familia.attendances.forms.step_4_1')
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                @include('admin.gestion.familia.attendances.forms.step_4_2')
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                @include('admin.gestion.familia.attendances.forms.step_4_3')
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                @include('admin.gestion.familia.attendances.forms.step_5')
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                @include('admin.gestion.familia.attendances.forms.step_6')
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                @include('admin.gestion.familia.attendances.forms.step_7')
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                @include('admin.gestion.familia.attendances.forms.step_8')
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                @include('admin.gestion.familia.attendances.forms.step_9')
                            </div>

                            <div class="d-flex justify-content-between border-top mt-5 pt-10">
                                <div class="mr-2">
                                    <button type="button" class="btn btn-light-primary font-weight-bolder text-uppercase px-9 py-4" data-wizard-type="action-prev">
                                        Atrás
                                    </button>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-success font-weight-bolder text-uppercase px-9 py-4" data-wizard-type="action-submit">
                                        Guardar y Finalizar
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
@include($_module_route.'._modal_add_terapista')

@section('styles')

@endsection

@section('scripts')

<script>
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
    //step 1
    const have_mom = '{{ optional($initialinterview)->have_discapacidad_mom }}'
    const have_dad = '{{ optional($initialinterview)->have_discapacidad_dad }}'
    const have_caregiver = '{{ optional($initialinterview)->have_discapacidad_caregiver }}'
    const caregiver_mom = '{{ optional($initialinterview)->mom_is_caregiver }}'
    const caregiver_dad = '{{ optional($initialinterview)->dad_is_caregiver }}'
    //step 2
    const receivetreatment = '{{ optional($medical)->receive_medical_treatment }}'
    const receiverehabilitation = '{{ optional($medical)->receive_rehabilitation }}'
    const hascertificate = '{{ optional($medical)->has_pcd_certificate }}'
    //step 4
    const isrequiedintimate = '{{ optional($sociofamily)->is_required_intimate_family}}'
    //step 6
    const isSocioeconomic = '{{ optional($sociofamily)->is_required_institution}}'
    //step 7
    const isRequiredReportSocioeconomic = '{{ optional($socioeconomic)->is_required_socioeconomic_report}}'
    //step 9
    const isRequiredsocialReport = '{{ optional($socialreport)->is_required_social_report}}'
    //step 11
    const isRequiredTeam = '{{ optional($resultcase)->is_required_team_discussion}}'
</script>

<script src="{{ asset('js/wizard.js') }}"></script>
<script src="{{ asset('js/modules/gestion/initialinterview.js') }}"></script>


<script>
    //step 1
    if (have_mom == 1) {
        handleElementVisibility('.disc', 1, 'block');
    } else {
        handleElementVisibility('.disc', 1, 'none');
    }

    if (have_dad == 1) {
        handleElementVisibility('.disc_dad', 1, 'block');
    } else {
        handleElementVisibility('.disc_dad', 1, 'none');
    }
    if (have_caregiver == 1) {
        handleElementVisibility('.disc_caregiver', 1, 'block');
    } else {
        handleElementVisibility('.disc_caregiver', 1, 'none');
    }
    //step 2
    if (receivetreatment == 1) {
        stepAllVisibilityElement('who', 1, 'block');
    } else {
        stepAllVisibilityElement('who', 0, 'none');
    }
    if (receiverehabilitation == 1) {
        stepAllVisibilityElement('where', 1, 'block');
    } else {
        stepAllVisibilityElement('where', 0, 'none');
    }
    if (hascertificate == 1) {
        stepAllVisibilityElement('pcd', 1, 'block');
    } else {
        stepAllVisibilityElement('pcd', 0, 'none');
    }
    //step 4
    if (isrequiedintimate == 1) {
        stepAllVisibilityElement('family', 1, 'flex');
    } else {
        stepAllVisibilityElement('family', 0, 'none');
    }
    //step 6
    if (isSocioeconomic == 1) {
        stepAllVisibilityElement('institution_', 1, 'flex');
    } else {
        stepAllVisibilityElement('institution_', 0, 'none');
    }
    //step 7
    if (isRequiredReportSocioeconomic == 1) {
        stepAllVisibilityElement('socio', 1, 'flex');
    } else {
        stepAllVisibilityElement('socio', 0, 'none');
    }
    //step 9
    if (isRequiredsocialReport == 1) {
        stepAllVisibilityElement('informe', 1, 'block');
    } else {
        stepAllVisibilityElement('informe', 0, 'none');
    }
    //step 11
    if (isRequiredTeam == 1) {
        stepAllVisibilityElement('especialistas', 1, 'block');
    } else {
        stepAllVisibilityElement('especialistas', 0, 'none');
    }

    function stepAllVisibilityElement(selector, condition, displayStyle) {
        const element = document.querySelector('#' + selector);
        if (condition == 1) {
            element.style.display = displayStyle;
        } else {
            element.style.display = displayStyle;
        }
    }

    /*  if (caregiver_mom == 1 || caregiver_dad == 1) {
         const element = document.querySelector('#cuidador');
         element.style.display = '';
         element.style.display = 'none';
     } else {
         element.style.display = '';
         element.style.display = 'flex';
     } */

    function handleElementVisibility(selector, condition, displayStyle) {
        const elements = document.querySelectorAll(selector);

        if (condition) {
            elements.forEach(element => element.style.display = displayStyle);
        } else {
            elements.forEach(element => element.style.display = 'none');
        }
    }

    function handleSwitchChange(checkbox, id) {
        const element = document.querySelector('#' + id);
        if (checkbox.checked) {
            element.style.display = '';
            element.style.display = 'block';
        } else {
            element.style.display = '';
            element.style.display = 'none';
        }
    }

    function handleSwitch(checkbox, id) {
        const element = document.querySelector('#' + id);
        if (checkbox.checked) {
            element.style.display = '';
            element.style.display = 'flex';
        } else {
            element.style.display = '';
            element.style.display = 'none';
        }
    }

    function handleSwitchFiveStep(checkbox, id,className) {
        const element = document.querySelector('#' + id);
        const req = document.querySelector('.' + className);
        if (checkbox.checked) {
            element.style.display = '';
            element.style.display = 'flex';
            req.setAttribute('required', true);
        } else {
            element.style.display = '';
            element.style.display = 'none';
            req.setAttribute('required', false);
        }
    }

    function handleSwitchModify(checkbox, className) {
        const elements = document.querySelectorAll('.' + className);
        if (checkbox.checked) {
            elements.forEach(element => {
                element.style.display = '';
                element.style.display = 'block';
            });
        } else {
            elements.forEach(element => {
                element.style.display = '';
                element.style.display = 'none';
            });
        }
    }

    function handleSwitchCaregiver(checkbox, id, type_caregiver) {

        const element = document.querySelector('#' + id);
        if (checkbox.checked) {
            if (type_caregiver == 'mom') {
                $('#is_carigiver_mom').val(1)
            } else {
                $('#is_carigiver_dad').val(1)
            }
            element.style.display = '';
            element.style.display = 'none';
        } else {
            element.style.display = '';
            element.style.display = 'flex';
        }
    }

    function handleSwitchEspecialistas(checkbox, id) {

        const element = document.querySelector('#' + id);
        const elemInputMotive = document.querySelector('#input_motivo');
        if (checkbox.checked) {
            element.style.display = '';
            element.style.display = 'block';
            elemInputMotive.style.display = 'none';
        } else {
            element.style.display = '';
            element.style.display = 'none';
            elemInputMotive.style.display = '';
        }
    }

    function handleSwitchEspecialistasBtn(checkbox, id) {

        const element = document.querySelector('#' + id);
        //const elemInputMotive = document.querySelector('#input_motivo'); 
        if (checkbox.checked) {
            element.style.display = '';
            element.style.display = 'block';
            //elemInputMotive.style.display = 'none';
        } else {
            element.style.display = '';
            element.style.display = 'none';
            //elemInputMotive.style.display = '';
        }
    }

    $('#state_id_gf,#municipality_id_gf').on('change', function() {
        var val = $(this).val();
        var filecombox = $(this).attr('data-value')
        var endpoint = $(this).attr('data-endpoint')

        $.LoadingOverlay("show");
        $.ajax({
            dataType: "json",
            url: url + '/' + endpoint + '/' + val,
            success: function(datos) {

                if (datos.length == 0) {

                }
                $('#' + filecombox).empty();
                $('#' + filecombox).append('<option value=" ">Seleccione...</option>');
                for (var i = 0; i < datos.length; i++) {
                    $('#' + filecombox).append('<option value="' + datos[i].id + '">' + datos[i].nombre + '</option>');
                };
                $('.' + filecombox).val(parseInt(val));
            } //fin de success
        });
        $.LoadingOverlay("hide");
    })
</script>

@endsection