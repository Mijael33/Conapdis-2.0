@extends('layout.default_out')

<link rel="stylesheet" href="{{ asset('assets/wizard/css/wizard-1.css') }}">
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
                                    <i class="wizard-icon flaticon-folder-1 icon-2x" title="Datos Generales"></i>
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <!--end::Wizard Step 1 Nav-->

                            <!--begin::Wizard Step 2 Nav-->
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon flaticon-list icon-2x" title="Referencias Personales"></i>
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <!--end::Wizard Step 2 Nav-->

                            <!--begin::Wizard Step 3 Nav-->
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon flaticon-medal icon-2x" title="Datos Educativos"></i>
                                    <!-- <h3 class="wizard-title">3. Select Services</h3> -->
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <!--end::Wizard Step 3 Nav-->

                            <!--begin::Wizard Step 4 Nav-->
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon flaticon-presentation-1 icon-2x" title="Cursos Realizados"></i>
                                    <!-- <h3 class="wizard-title">4. Delivery Address</h3> -->
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon flaticon-businesswoman icon-2x" title="Desempeño"></i>
                                    <!-- <h3 class="wizard-title">4. Delivery Address</h3> -->
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon flaticon-squares-3 icon-2x" title="Información Laboral"></i>
                                    <!-- <h3 class="wizard-title">4. Delivery Address</h3> -->
                                </div>
                                @include('admin.gestion.familia.attendances.partials.arrow-rigth')
                            </div>
                            <div class="wizard-step mb-8" data-wizard-type="step" data-wizard-state="pending">
                                <div class="wizard-label">
                                    <i class="wizard-icon flaticon-customer icon-2x" title="Organización Comunitaria"></i>
                                    <!-- <h3 class="wizard-title">4. Delivery Address</h3> -->
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="row justify-content-center my-10 px-8 my-lg-15 px-lg-10" id="kt_form">
                        <div class="col-xl-12">
                            <div class="pb-5" data-wizard-type="step-content" data-wizard-state="current">
                                @include('interpreters.form.step_1')
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                @include('interpreters.form.step_2')
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                @include('interpreters.form.step_3')
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                @include('interpreters.form.step_4')
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                @include('interpreters.form.step_5')
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                @include('interpreters.form.step_6')
                            </div>
                            <div class="pb-5" data-wizard-type="step-content">
                                @include('interpreters.form.step_7')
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

<script src="{{ asset('js/wizard.js') }}"></script>
<script src="{{ asset('js/modules/senacoa/interpreters.js') }}"></script>


<script>
    $(document).ready(function() {
        $('#trades_performed').select2({
            placeholder: "Seleccione",
            width: '100%' // Opcional, para que se adapte al contenedor
        });
    });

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
            element.style.display = 'block';
        } else {
            element.style.display = '';
            element.style.display = 'none';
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

    function handleSwitchHelp(checkbox, className) {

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

    function handleSwitchParentezco(checkbox, className) {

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

    function handleOfficceStep5(selectedValues) {
        console.log(selectedValues); // Para depuración
        const elements = document.querySelectorAll('.disp');
        const elements2 = document.querySelectorAll('.sistemas');

        // Ocultar todos los elementos primero
        elements.forEach(element => {
            element.style.display = 'none';
        });
        elements2.forEach(element => {
            element.style.display = 'none';
        });

        // Iterar sobre los valores seleccionados
        selectedValues.forEach(val => {
            if (val === 'usuario') {
                elements.forEach(element => {
                    element.style.display = 'block';
                });
            } else if (val === 'guia_interprete' || val === 'guia_vidente') {
                elements2.forEach(element => {
                    element.style.display = 'block';
                });
            }
        });
    }

    function handleOfficce() {
        var val = $('#trades_performed').val();
        console.log(val)
        const elements = document.querySelectorAll('.disp');
        const elements2 = document.querySelectorAll('.sistemas');
        if (val == 'usuario') {
            elements.forEach(element => {
                element.style.display = '';
                element.style.display = 'block';
            });
            elements2.forEach(element => {
                element.style.display = '';
                element.style.display = 'none';
            });

        } else if (val == 'guia_interprete' || val == 'guia_vidente') {

            elements2.forEach(element => {
                element.style.display = '';
                element.style.display = 'block';
            });
            elements.forEach(element => {
                element.style.display = '';
                element.style.display = 'none';
            });
        } else {
            elements2.forEach(element => {
                element.style.display = '';
                element.style.display = 'none';
            });
            elements.forEach(element => {
                element.style.display = '';
                element.style.display = 'none';
            });
        }
    }

    document.getElementById('have_family_discapacity').addEventListener('change', function() {
        var relationshipField = document.getElementById('relationship');
        if (this.checked) {
            relationshipField.setAttribute('required', true);
        } else {
            relationshipField.removeAttribute('required');
        }
    });

    /* news functions */
    function handleSwitchModifyRequired(checkbox, className, classReq) {
        const elements = document.querySelectorAll('.' + className);
        const elementsRequired = document.querySelectorAll('.' + classReq);
        if (checkbox.checked) {
            elements.forEach(element => {
                element.style.display = '';
                element.style.display = 'block';
            });
            elementsRequired.forEach(req => {
                req.setAttribute('required', true);
            });
        } else {
            elements.forEach(element => {
                element.style.display = '';
                element.style.display = 'none';
            });
            elementsRequired.forEach(req => {
                req.setAttribute('required', false);
            })
        }
    }

    function handleSwitchnew(checkbox, id) {
        const element = document.querySelector('#' + id);
        const req = document.querySelector('.' + id);
        if (checkbox.checked) {
            element.style.display = '';
            element.style.display = 'block';
            req.setAttribute('required', true);
        } else {
            element.style.display = '';
            element.style.display = 'none';
            req.setAttribute('required', false);
        }
    }

    document.getElementById('image').addEventListener('change', function() {
        const file = this.files[0];
        const errorSpan = document.getElementById('image-error');

        if (file) {
            if (file.size > 2 * 1024 * 1024) { // 2MB
                errorSpan.textContent = 'El archivo debe ser menor a 2MB.';
                this.value = ''; // Limpiar el campo de entrada
            } else if (!['image/png', 'image/jpeg', 'image/jpg'].includes(file.type)) {
                errorSpan.textContent = 'El archivo debe ser PNG, JPG o JPEG.';
                this.value = ''; // Limpiar el campo de entrada
            } else {
                errorSpan.textContent = ''; // Limpiar mensajes de error
            }
        }
    });


    /* end news functions */
</script>

@endsection