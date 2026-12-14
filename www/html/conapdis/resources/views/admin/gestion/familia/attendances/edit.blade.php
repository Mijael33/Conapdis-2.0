@extends('layout.default')
<link rel="stylesheet" href="{{asset('assets/plugins/js/fullcalendar/fullcalendar.min.css')}}">

<style>
    .oculto {
        display: none;
    }
</style>
@section('title',__($_title))

@section('content')

@csrf
<div class="card">
    <div class="card-body">
        <div class="col-12">
            <div class="_back">
                <h2>Editar</h2>
                <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
            </div>
            <hr style="border-top: 3px solid #33333347;">
        </div>
        <div class="col-12 ">
            <div class="card card-custom gutter-b">
                <div class="card-header card-header-tabs-line">
                    <div class="card-toolbar">
                        <ul class="nav nav-tabs nav-bold nav-tabs-line">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#kt_tab_pane_1">
                                    <span class="nav-icon"><i class="flaticon2-user text-success"></i></span>
                                    <span class="nav-text">SOLICITANTE</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#kt_tab_pane_2">
                                    <span class="nav-icon"><i class="flaticon-user-ok text-warning"></i></span>
                                    <span class="nav-text">PCD</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#kt_tab_pane_3" onclick="tabClick(this)">
                                    <span class="nav-icon"><i class="flaticon2-calendar-9 text-danger"></i></span>
                                    <span class="nav-text">CITAS</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel" aria-labelledby="kt_tab_pane_1">
                            @include($_module_route.'.form')
                        </div>
                        <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel" aria-labelledby="kt_tab_pane_2">
                            @include($_module_route.'.form_advisory')
                        </div>
                        <div class="tab-pane fade" id="kt_tab_pane_3" role="tabpanel" aria-labelledby="kt_tab_pane_3">
                            @include($_module_route.'.form_schedule_apoinments')
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@include($_module_route.'._modal_cita')
@endsection
@section('scripts')
<script src="{{ asset('assets/plugins/js/sweetalert.min.js/') }}"></script>
<script src="{{ asset('assets/plugins/js/fullcalendar/fullcalendar.min.js') }}"></script>
<script>
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
    const metodo = '{{ $metodo }}'
    const val = '{{ optional($obj)->have_a_disability }}'
    const val_PCD = '{{ optional($obj->pcd)->have_a_disability }}'
    const disc_general = '{{ optional($obj)->tipo_discapacidad_general_id }}'
    const disc_general_pcd = '{{ optional($obj->pcd)->tipo_discapacidad_general_id }}'
    const disc_specific = '{{ optional($obj)->tipo_discapacidad_especifica_id }}'
    const disc_specific_pcd = '{{ optional($obj->pcd)->tipo_discapacidad_especifica_id }}'
    const id_pcd_advise = '{{ ($obj->pcd) ? $obj->pcd->id : "" }}'
</script>

<script src="{{ asset('js/modules/gestion/attendance_edit.js') }}"></script>
<script>
    const elements = document.querySelectorAll('.disability');
    const require = document.querySelectorAll('.addrequired');
    var filecombox_pcd = $('.specific').attr('data-pcd')
    var filecombox = $('.specific').attr('data-value')


    if (val == 1) {
        var endpoint = $('.specific').attr('data-endpoint')
        enable(elements, require)
        getSpecificDisc(disc_general, filecombox, endpoint, disc_specific)
    } else {
        disabled(elements, require)
    }

    if (val_PCD == 1) {
        var endpoint = $('.specific').attr('data-endpoint')
        enable(elements, require)
        getSpecificDisc(disc_general_pcd, filecombox_pcd, endpoint, disc_specific_pcd)

    } else {
        disabled(elements, require)
    }

    function getSpecificDisc(val, filecombox, endpoint, val2) {
        $.LoadingOverlay("show");
        $.ajax({
            dataType: "json",
            url: url + '/' + endpoint + '/' + val,
            success: function(datos) {
                if (datos.length == 0) {

                }
                $('.' + filecombox).empty();
                $('.' + filecombox).append('<option value=" ">Seleccione...</option>');
                for (var i = 0; i < datos.length; i++) {
                    $('.' + filecombox).append('<option value="' + datos[i].id + '">' + datos[i].nombre + '</option>');
                };
                $('.' + filecombox).val(parseInt(val2));
            } //fin de success
        });
        $.LoadingOverlay("hide");

    }

    function enable(elements, require) {
        elements.forEach(element => {
            element.style.display = '';
            element.style.display = 'block';
            element.required = true;
        });
        require.forEach(ele => {
            ele.required = true;
        });
    }

    function disabled(elements, require) {
        elements.forEach(element => {
            element.style.display = '';
            element.style.display = 'none';
            element.required = false;
        });
        require.forEach(ele => {
            ele.required = false;
        });
    }
</script>

@endsection