@extends('layout.default')
@section('content')
<div class="card">
    <div class="card-header _back">
        {{ trans('global.show') }} {{ __($_title) }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill">
            <i class="fas fa-arrow-left"></i>
        </a>
    </div>
    <div class="card-body">
        <div class="form-group">
            @include($_module_route.'.form')
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
</script>
<script src="{{ asset('js/modules/suplier/suplier.js') }}"></script>
<script>
    function handleSwitchModifyRequired(val, className, classReq) {

        const elements = document.querySelectorAll('.' + className);
        const elementsRequired = document.querySelectorAll('.' + classReq);
        if (val.value == 'si') {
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

    document.addEventListener('DOMContentLoaded', function () {
        const selectElement = document.getElementById('requires_proof_registration');
        if (selectElement && selectElement.value === 'si') {
            // Ejecuta la función para mostrar el campo si el valor es "si"
            handleSwitchModifyRequired(selectElement, 'voucher', 'req_voucher');
        }

        const physical = document.getElementById('available_physical_space');
        if (physical && physical.value === 'si') {
            // Ejecuta la función para mostrar el campo si el valor es "si"
            handleSwitchModifyRequired(physical, 'physical_space','req');
        }

        const staff = document.getElementById('has_staff');
        if (staff && staff.value === 'si') {
            // Ejecuta la función para mostrar el campo si el valor es "si"
            handleSwitchModifyRequired(staff, 'staff','req_staff');
        }

        const service = document.getElementById('type_disability_service');
        if (service && service.value === 'si') {
            // Ejecuta la función para mostrar el campo si el valor es "si"
            handleSwitchModifyRequired(service, 'disc','req_disc');
        }
    });

       var filecombox1 = $(".estado_id").attr('data-value')
            var endpoint1 = $(".estado_id").attr('data-endpoint')
            var municipio = $(".estado_id").attr('data-municipio')

            var filecombox2 = $(".municipio_id").attr('data-value')
            var endpoint2 = $(".municipio_id").attr('data-endpoint')
            var parroquia = $(".municipio_id").attr('data-parroquia')

            var filecombox3 = $(".state").attr('data-value')
            var endpoint3 = $(".state").attr('data-endpoint')
            var municipality = $(".state").attr('data-municipio')

            var filecombox4 = $(".municipality").attr('data-value')
            var endpoint4 = $(".municipality").attr('data-endpoint')
            var parishes = $(".municipality").attr('data-parroquia')



            $.LoadingOverlay("show");
            var d1 = fillComboBoxEdit($(".estado_id").val(), filecombox1, endpoint1, municipio);
            var d2 = fillComboBoxEdit(municipio, filecombox2, endpoint2, parroquia);
            var d3 = fillComboBoxEdit($(".state").val(), filecombox3, endpoint3, municipality);
            var d4 = fillComboBoxEdit(municipality, filecombox4, endpoint4, parishes);

            $.when(d1, d2, d3, d4).then(function (data, textStatus, jqXHR) {
                $.LoadingOverlay("hide");
            });
</script>
@endsection


