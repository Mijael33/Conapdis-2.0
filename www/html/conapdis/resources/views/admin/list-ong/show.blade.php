@extends('layout.default')

<style>
    .oculto {
        display: none;
    }
    .centered-icon {
        display: flex;
        justify-content: center;
    }
</style>
@section('title',__($_title))

@section('content')

@csrf
<div class="card">
    <div class="card-body">
        <div class="col-12">
            <div class="_back">
                <h2>Actualizar Datos ONG</h2>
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
                                    <span class="nav-icon"><i class="flaticon-earth-globe text-success"></i></span>
                                    <span class="nav-text">REGISTRO ONG / MOV SOCIALES / FUNDACIONES</span>
                                </a>
                            </li>
                            <li class="nav-item " id="tab-responsible">
                                <a class="nav-link disabled" data-toggle="tab" href="#kt_tab_pane_2" >
                                    <span class="nav-icon"><i class="flaticon-user-ok text-warning"></i></span>
                                    <span class="nav-text">RESPONSABLE</span>
                                </a>
                            </li>
                            <li class="nav-item " id="tab-helps">
                                <a class="nav-link " data-toggle="tab" href="#kt_tab_pane_3">
                                    <span class="nav-icon"><i class="flaticon-user-add text-info"></i></span>
                                    <span class="nav-text">HERRAMIENTAS Y DISPOSITIVOS TÉCNICOS </span>
                                </a>
                            </li>
                            <li class="nav-item " id="tab-beneficiary">
                                <a class="nav-link disabled" data-toggle="tab" href="#kt_tab_pane_4">
                                    <span class="nav-icon"><i class="flaticon-information text-primary"></i></span>
                                    <span class="nav-text"> AGREGAR BENEFICIARIOS</span>
                                </a>
                            </li>
                            <li class="nav-item " id="tab-documentation">
                                <a class="nav-link disabled" data-toggle="tab" href="#kt_tab_pane_5">
                                    <span class="nav-icon"><i class="flaticon-folder-1 text-danger"></i></span>
                                    <span class="nav-text">DOCUMENTACIÓN</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel" aria-labelledby="kt_tab_pane_1">
                            @include('admin.list-ong.ong.step_1', ['disabled' => ($roleuser !== 'ong') ? 'disabled' : ''])
                        </div>
                        <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel" aria-labelledby="kt_tab_pane_2">
                            @include('admin.list-ong.ong.step_2', ['disabled' => ($roleuser !== 'ong') ? 'disabled' : ''])
                        </div>
                        <div class="tab-pane fade" id="kt_tab_pane_3" role="tabpanel" aria-labelledby="kt_tab_pane_3">
                            @include('admin.list-ong.ong.step_3', ['disabled' => ($roleuser !== 'ong') ? 'disabled' : ''])
                        </div>
                        <div class="tab-pane fade" id="kt_tab_pane_4" role="tabpanel" aria-labelledby="kt_tab_pane_4">
                            @include('admin.list-ong.ong.step_4', ['disabled' => ($roleuser !== 'ong') ? 'disabled' : ''])
                        </div>
                        <div class="tab-pane fade" id="kt_tab_pane_5" role="tabpanel" aria-labelledby="kt_tab_pane_5">
                            @include('admin.list-ong.ong.step_5', ['disabled' => ($roleuser !== 'ong') ? 'disabled' : ''])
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
        const url    = '{{url($_module_route)}}'
        const token  = '{{ csrf_token() }}'
        const metodo = '{{ $metodo }}'
        const id_ong = '{{optional($ong)->id}}'      
        console.log("esta es la url",url)
        console.log("este es el metodo",metodo)
    </script>

    <script src="{{ asset('js/modules/ong/list-ong.js') }}"></script>
<script>
function previsualizarArchivo(input) {
    const archivo = input.files[0];
    const idPrevisualizacion = input.id + "-previsualizacion"; // ID del div de previsualización
    const divPrevisualizacion = document.getElementById(idPrevisualizacion);

    divPrevisualizacion.innerHTML = ''; // Limpiar previsualizaciones anteriores

    if (archivo) {
        const lector = new FileReader();

        lector.onload = function(e) {
            const tipoArchivo = archivo.type;

            if (tipoArchivo.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.maxWidth = '300px';
                img.style.maxHeight = '300px';
                img.style.marginRight = '10px';
                divPrevisualizacion.appendChild(img);
            } else if (tipoArchivo === 'application/pdf') {
                const iconoPdf = document.createElement('i'); // O usa una imagen
                iconoPdf.className = 'fas fa-file-pdf'; // Ejemplo con Font Awesome
                iconoPdf.style.fontSize = '30px';
                iconoPdf.style.marginRight = '10px';
                divPrevisualizacion.appendChild(iconoPdf);

                // Opcionalmente, puedes añadir un enlace para ver el PDF:
                const enlacePdf = document.createElement('a');
                enlacePdf.href = e.target.result;
                enlacePdf.target = '_blank'; // Abrir en nueva pestaña
                enlacePdf.textContent = archivo.name;
                divPrevisualizacion.appendChild(enlacePdf);

            } else {
                divPrevisualizacion.textContent = "Tipo de archivo no soportado.";
            }
        }
        lector.readAsDataURL(archivo);
    }
}
</script>
@endsection