@extends('layout.default')
@section('content')

<div class="container">
    <h2 class="mb-4">Detalles de la Empresa en Consultoría</h2>
   
        <div class="row">
            <!-- Segmento: Datos de la Guía -->
      <!--       <div class="col-md-12 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Datos de la Guía</h5>
                    </div>
                    <div class="card-body">
                        @if(isset($guideData) && $guideData)
                            <div class="mb-3">
                                <label class="form-label">N° de Guía</label>
                                <input type="text" class="form-control" value="{{ $guideData->id ?? '' }}" readonly>
                            </div>
                        @else
                            <p class="text-muted">No hay datos de la guía asociados.</p>
                        @endif
                    </div>
                </div>
            </div> -->
            <!-- Segmento: Datos de la Empresa -->
            <div class="col-md-12 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Datos de la Empresa</h5>
                    </div>
                    <div class="card-body">
                        @if(isset($busineData) && $busineData)
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Nombre Empresa</label>
                                    <input type="text" class="form-control" value="{{ $busineData->nombre ?? '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">RIF</label>
                                    <input type="text" class="form-control" value="{{ $busineData->rif ?? '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Representante Legal</label>
                                    <input type="text" class="form-control" value="{{ $busineData->nombres_representante_legal ?? '' }} {{ $busineData->apellidos_representante_legal ?? '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Correo Electrónico</label>
                                    <input type="email" class="form-control" value="{{ $busineData->correo_electronico_representante_legal ?? '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Teléfono</label>
                                    <input type="text" class="form-control" value="{{ $busineData->telefono1 ?? '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Dirección</label>
                                    <textarea class="form-control" rows="2" readonly>{{ $busineData->direccion ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                        @else
                            <p class="text-muted">No hay datos de la empresa asociados.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>


        <!-- Card para mostrar las declaraciones en tabla -->
        @if(isset($declaraciones) && count($declaraciones) > 0)
        <div class="card mt-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Declaraciones</h5>
            </div>
            <div class="card-body">
                 <div class="col-12">
                <table class="table table-sm table-bordered table-striped" style="width:100%">
                    <thead class="thead-light">
                        <tr>
                            <th style="background: #464E5F;color: white;">Periodo</th>
                            <th style="background: #464E5F;color: white;">Fecha registro</th>
                            <th style="background: #464E5F;color: white;">Total trabajadores</th>
                            <th style="background: #464E5F;color: white;">Trabajadores con discapacidad</th>
                            <th style="background: #464E5F;color: white;">Personas discapacidades</th>
                            <th style="background: #464E5F;color: white;">Observaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($declaraciones as $declaracion)
                            <tr>
                                <td style="text-align:center">{{ $declaracion['periodo'] ?? '' }}</td>
                                <td style="text-align:center">
                                    {{ isset($declaracion['fecha_registro']) && $declaracion['fecha_registro'] ? \Carbon\Carbon::parse($declaracion['fecha_registro'])->format('d/m/Y') : '' }}
                                </td>
                                <td style="text-align:center">{{ $declaracion['numero_total_trabajadores'] ?? '' }}</td>
                                <td style="text-align:center">{{ $declaracion['trabajadores_discapacidad'] ?? '' }}</td>
                                <td style="text-align:center">{{ $declaracion['personas_discapacidades'] ?? '' }}</td>
                                <td style="text-align:center">{{ $declaracion['observaciones'] ?? '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            </div>
        </div>
        @endif
                <!-- Otros campos editables de la consultoría -->
        <div class="card mt-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Observaciones</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Observaciones</label>
                    <textarea name="observaciones" class="form-control">{{ old('observaciones', $consultancyCase->observations) }}</textarea>
                </div>
                <!-- Agrega aquí los demás campos editables -->
            </div>
        </div>

</div>
@endsection
@section('scripts')
<script>
    const url = '{{url($_module_route)}}'
    const token = '{{ csrf_token() }}'
</script>
<script src="{{ asset('js/modules/consultancyCase/consultancyCase.js') }}"></script>
@endsection