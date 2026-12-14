@extends('layout.default')
@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="dt-buttons">
                    <a class="btn btn-success btn-large border" style="margin: 10px;" href="{{url($_module_route)}}/create">{{__('Agregar')}}</a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <table class="display table table-striped table-bordered" style="width:100%">

                </table>
            </div>
        </div>
    </div>
</div>

@include('admin.users._modal-add-signature') 

@endsection
@section('scripts')
<script>
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
</script>
<script src="{{ asset('js/modules/fiscalizacion/users.js') }}"></script>
<script>
    $(document).on('click', '.impersonate-btn', function(e) {
        // Evitar navegación/submit inmediato
        e.preventDefault();

        // Capturar el botón clickeado para usarlo dentro del callback
        const $btn = $(this);
        const targetHref = $btn.attr('href') || $btn.data('href');

        const proceed = () => {
            if (targetHref) {
                window.location.href = targetHref;
            } else {
                // Si el botón está dentro de un formulario, enviar el formulario que lo contiene
                const form = $btn.closest('form');
                if (form.length) {
                    form.submit();
                }
            }
        };

        if (typeof Swal !== 'undefined' && Swal.fire) {
            Swal.fire({
                title: '¿Entrar como este usuario?',
                text: 'Se iniciará sesión como este usuario. ¿Desea continuar?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, entrar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    proceed();
                }
            });
        } else {
            // Fallback al confirm nativo si no hay SweetAlert disponible
            if (confirm('¿Entrar como este usuario?')) {
                proceed();
            }
        }
    });
</script>
@endsection