<div class="row">
    <div class="col-xl-3">
        <!--begin::Stats Widget 25-->
        <div class="card card-custom bg-light-warning card-stretch gutter-b">
            <!--begin::Body-->
            <div class="card-body">
                <span class="svg-icon svg-icon-2x svg-icon-success">
                    <img src="{{ asset('images/dashboard/busine_register.png') }}" alt="Total Empresas Registradas" class="align-self-end card-img-responsive">
                </span>
            </div>
            <div class="description">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h1 mb-0 mt-6 d-block" id="total">{{ $data['empresas_registradas'] }}</span>
                <span class="font-weight-bold title-total" style="font-size: 1.2rem !important; font-weight: 600 !important; color: #093397">Empresas Registradas</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 25-->
    </div>
    <div class="col-xl-3">
        <!--begin::Stats Widget 26-->
        <div class="card card-custom bg-light-info card-stretch gutter-b">
            <!--begin::ody-->
            <div class="card-body">
                <span class="">
                    <img src="{{ asset('images/dashboard/busine_notificada.png') }}" alt="Empresas Notificadas" class="align-self-end card-img-responsive">
                </span>
            </div>
            <div class="description">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h1 mb-0 mt-6 d-block" id="masculino">{{ $data['empresas_notificadas'] }}</span>
                <span class="font-weight-bold" style="font-size: 1.2rem !important; font-weight: 600 !important; color: #b70a16">Empresas Notificadas</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 26-->
    </div>
    <div class="col-xl-3">
        <!--begin::Stats Widget 27-->
        <div class="card card-custom bg-light-danger card-stretch gutter-b">
            <!--begin::Body-->
            <div class="card-body">
                <span class="svg-icon svg-icon-2x svg-icon-danger">
                    <img src="{{ asset('images/dashboard/inspeccion.png') }}" alt="Inspecciones Realizadas" class="align-self-end card-img-responsive">
                </span>
            </div>
            <div class="description">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h1 mb-0 mt-6 d-block" id="femenino">{{ $data['inspecciones'] }}</span>
                <span class="font-weight-bold" style="font-size: 1.2rem !important; font-weight: 600 !important; color: #1d923c">Inspecciones Realizadas</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 27-->
    </div>
    <div class="col-xl-3">
        <!--begin::Stats Widget 28-->
        <div class="card card-custom bg-light-success card-stretch gutter-b">
            <!--begin::Body-->
            <div class="card-body">
                <span class="svg-icon svg-icon-2x svg-icon-success">
                    <img src="{{ asset('images/dashboard/boleta_ordenamiento.png') }}" alt="Boleta Ordenamiento" class="align-self-end card-img-responsive">
                </span>
            </div>
            <div class="description">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h1 mb-0 mt-6 d-block" id="certificado">{{ $data['ordenamiento'] }}</span>
                <span class="font-weight-bold" style="font-size: 1.2rem !important; font-weight: 600 !important; color: #ffab00">Boleta de Ordenamiento</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stat: Widget 28-->
    </div>
</div>
<br><br>

<div class="row">
    <div class="col-xl-3">
        <!--begin::Stats Widget 25-->
        <div class="card card-custom bg-light-success card-stretch gutter-b">
            <!--begin::Body-->
            <div class="card-body">
                <span class="svg-icon svg-icon-2x svg-icon-success">
                    <img src="{{ asset('images/dashboard/reinspeccion.png') }}" alt="Reinspección" class="align-self-end card-img-responsive">
                </span>
            </div>
            <div class="description">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h1 mb-0 mt-6 d-block" id="total">0</span>
                <span class="font-weight-bold title-total" style="font-size: 1.2rem !important; font-weight: 600 !important; color: #093397">Reinspección</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 25-->
    </div>
    <div class="col-xl-3">
        <!--begin::Stats Widget 26-->
        <div class="card card-custom bg-light-danger card-stretch gutter-b">
            <!--begin::ody-->
            <div class="card-body">
                <span class="">
                    <img src="{{ asset('images/dashboard/acta_cumplimiento.png') }}" alt="Actas de Cumplimiento" class="align-self-end card-img-responsive">
                </span>
            </div>
            <div class="description">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h1 mb-0 mt-6 d-block" id="masculino">{{ $data['actas']  }}</span>
                <span class="font-weight-bold" style="font-size: 1.2rem !important; font-weight: 600 !important; color: #b70a16">Actas de Cumplimiento</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 26-->
    </div>
    <div class="col-xl-3">
        <!--begin::Stats Widget 27-->
        <div class="card card-custom bg-light-info card-stretch gutter-b">
            <!--begin::Body-->
            <div class="card-body">
                <span class="svg-icon svg-icon-2x svg-icon-danger">
                    <img src="{{ asset('images/dashboard/sansonatoria.png') }}" alt="Boleta Sasonatoria N° 1" class="align-self-end card-img-responsive">
                </span>
            </div>
            <div class="description">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h1 mb-0 mt-6 d-block">{{ $data['boleta_1'] }}</span>
                <span class="font-weight-bold" style="font-size: 1.2rem !important; font-weight: 600 !important; color: #1d923c">Boleta Sansionatoria N° 1</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 27-->
    </div>
    <div class="col-xl-3">
        <!--begin::Stats Widget 28-->
        <div class="card card-custom bg-light-warning card-stretch gutter-b">
            <!--begin::Body-->
            <div class="card-body">
                <span class="svg-icon svg-icon-2x svg-icon-success">
                    <img src="{{ asset('images/dashboard/sansonatoria.png') }}" alt="Boleta Sasonatoria N° 2" class="align-self-end card-img-responsive">
                </span>
            </div>
            <div class="description">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h1 mb-0 mt-6 d-block">{{ $data['boleta_2'] }}</span>
                <span class="font-weight-bold" style="font-size: 1.2rem !important; font-weight: 600 !important; color: #ffab00">Boleta Sansionatoria N° 2</span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stat: Widget 28-->
    </div>
</div>