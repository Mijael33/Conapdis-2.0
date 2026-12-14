{{-- Extends layout --}}
@extends('layout.default')
@section('title',__($_title))
{{-- Content --}}
@section('content')
<div class="card">

    <div class="card-body">
        <div class="row">
            <!-- <div class="col-md-12">
                <a class="btn btn-success btn-large border" style="margin: 10px;" href="{{url($_module_route)}}/create">{{__('Agregar')}}</a>
            </div> -->
        </div>
        <div class="row">
            <div class="leyenda">
                <div class="col-md-12">
                    <p class="text-center">Leyenda: 
                    <span class="btn btn-light-warning btn-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="Solicitud pendiente de revisión">Pendiente</span>
                    <span class="btn btn-light-info btn-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="Pago aún no realizado">Pago Pendiente</span>
                    <span class="btn btn-light-success btn-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="Solicitud aceptada">Aceptada</span> 
                    <span class="btn btn-light-danger btn-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="Solicitud negada">Negada</span> 
                 <!--    <span class="btn btn-light-danger btn-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="No aplica para este caso">No Aplica</span>
                    <span class="btn btn-light-primary btn-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="Solicitud por aprobar">Por Aprobar</span>
                    <span class="btn btn-light-success btn-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="Solicitudes aprobadas">Aprobados</span> -->
                </p>
                </div>  
            </div>
            <div class="col-md-12">
                <table class="display table table-striped table-bordered" style="width:100%">

                </table>
            </div>
        </div>
    </div>
</div>
@include($_module_route.'._modal_approved')
@include($_module_route.'._modal_validateCertificate')
@endsection

{{-- Styles Section --}}
@section('styles')

@endsection

{{-- Scripts Section --}}
@section('scripts')
<script>
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
    const roleuser = '{{ $roleuser }}'
</script>
<script src="{{ asset('js/modules/formacion/trainingrequest.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.forEach(function (tooltipTriggerEl) {
            new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
    function handleChange(id, className) {
        let val = $('#request_response').val()
        const element = document.querySelector('#' + id);
        const elements = document.querySelectorAll('.' + className);
        if (val == 'Negada') {
            element.style.display = '';
            element.style.display = 'block';
            elements.forEach(element => {
                element.style.display = '';
                element.style.display = 'none';
            });
        } else {
            element.style.display = '';
            element.style.display = 'none';
            elements.forEach(element => {
                element.style.display = '';
                element.style.display = 'block';
            });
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
</script>
@endsection