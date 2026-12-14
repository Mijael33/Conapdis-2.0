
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
                                @include('admin.building-inspections.formsEdit.guia-inspeccion')
                            </div>
                        </div>
                        <div class="pb-5" data-wizard-type="step-content">
                            <div class="row">
                                @include('admin.building-inspections.formsEdit.datosAdministrado')
                            </div>
                        </div>
                        <div class="pb-5" data-wizard-type="step-content">
                            <div class="row">
                                @include('admin.building-inspections.formsEdit.atencionPreferencial')
                            </div>
                        </div>
                        <div class="pb-5" data-wizard-type="step-content">
                            <div class="row">
                                @include('admin.building-inspections.formsEdit.registroTrabajadores')
                            </div>
                        </div>
                        <div class="pb-5" data-wizard-type="step-content">
                            <div class="row">
                                @include('admin.building-inspections.formsEdit.personasEdificaciones')
                            </div>
                        </div>
                        <div class="pb-5" data-wizard-type="step-content">
                            <div class="row">
                                    @include('admin.building-inspections.formsEdit.observaciones')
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
                                    Continuar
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


