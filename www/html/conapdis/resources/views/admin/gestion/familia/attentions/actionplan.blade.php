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
                <h2>ATENCIÓN ESPECIALIZADA</h2>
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
                                    <span class="nav-icon"><i class="flaticon-presentation-1 text-success"></i></span>
                                    <span class="nav-text">PLAN DE ACCIÓN</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#kt_tab_pane_2">
                                    <span class="nav-icon"><i class="flaticon-user-ok text-warning"></i></span>
                                    <span class="nav-text">ATENCIÓN ESPECIALISTA</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel" aria-labelledby="kt_tab_pane_1">
                            @include($_module_route.'.forms.form_action_plan')
                        </div>
                        <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel" aria-labelledby="kt_tab_pane_2">
                            @switch($rolename)
                            @case('psicologia')
                            @include($_module_route.'.forms.form_attention_psicology')
                            @break
                            @case('psicopedagogia')
                            @include($_module_route.'.forms.form_attention_psicopedagogical')
                            @break
                            @case('terapista_de_lenguaje')
                            @include($_module_route.'.forms.form_attention_therapist_language')
                            @break
                            @case('terapista_ocupacional')
                            @include($_module_route.'.forms.form_attention_ocupational_therapist')
                            @break
                            @case('medico')
                            @include($_module_route.'.forms.form_attention_medical')
                            @break
                            @default
                            @endswitch
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')

<script>
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
    const user_id = '{{ $userId }}'
    console.log(user_id)
</script>

<script src="{{ asset('js/modules/gestion/attentions.js') }}"></script>
<script>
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

    function handleSwitchClass(checkbox, className) {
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
</script>

@endsection