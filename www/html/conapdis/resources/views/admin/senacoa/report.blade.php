{{-- Extends layout --}}
@extends('layout.default')
@section('title',__($_title))
{{-- Content --}}
@section('content')
<div class="card">
    <div class="card-body">
        <div class="col-md-12">
            <h2>Filtros </h2>
            <hr>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="">Desde</label>
                    <input type="date" name="from" id="from" class="form-control search">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="">Hasta</label>
                    <input type="date" name="to" id="to" class="form-control search">
                </div>
            </div>

            @csrf
            <div class="col-md-4">
                <div class="form-group">
                    <label for="">Estado</label>
                    <select name="estado_id" id="estado_id" class="form-control search estado_id" data-value="municipio_id" data-endpoint="get_municipios">
                        <option value="">Seleccione...</option>
                        @foreach($states as $st)
                        <option value=" {{$st->id}}">{{ $st->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="">Tipo Discapacidad</label>
                    <select name="tipo_discapacidad_id" id="tipo_discapacidad_id" class="form-control search">
                        <option value="">Seleccione...</option>
                        @foreach($Tipodiscapacidad as $tipo)
                        <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="">Grado Discapacidad</label>
                    <select name="grado_discapacidad_id" id="grado_discapacidad_id" class="form-control search">
                        <option value="">Seleccione...</option>
                        @foreach($gradosdiscapacidad as $dis)
                        <option value="{{ $dis->id }}">{{ $dis->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="">Ubicación Geográfica</label>
                    <select name="geographic_location" id="geographic_location" class="form-control search">
                        <option value="">Seleccione...</option>
                        <option value="rural">Rural</option>
                        <option value="urbana">Urbana</option>
                        <option value="turistica">Turística</option>
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="">Tipo de Participante</label>
                    <select name="type_interprete_id" id="type_interprete_id" class="form-control search">
                        <option value="">Seleccione...</option>
                        @foreach($typeInterprete as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <!-- <div class="col-md-4">
                <div class="form-group">
                    <label for="">Nivel de Instrucción</label>
                    <select name="level_instruccion" id="level_instruccion" class="form-control search">
                        <option value="">Seleccione...</option>
                        @foreach($levelinstruction as $level)
                        <option value="{{ $level->id }}">{{ $level->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div> -->
        </div>
        <hr>

        <div id="btn_action" class="row" style="display:none;">
            <div class="d-flex justify-end ml-5">
                <div class="form-group">
                    <a id="excel_download" class="btn btn-light-success font-weight-bold mt-8 mr-2" href="#" data-validate="excel"><i class="far fa-file-excel"></i> EXCEL</a>
                </div>
                <div class="form-group">
                    <a id="pdf_download" class="btn btn-light-warning font-weight-bold mt-8 mr-2" href="#" data-validate="pdf"><i class="far fa-file-pdf"></i> PDF</a>
                </div>
                <div class="form-group">
                    <a id="btn_clear_filter" class="btn btn-light-danger font-weight-bold mt-8 mr-2" href="#"><i class="fas fa-sync"></i> Limpiar Filtros</a>
                </div>
            </div>
            <div class="col-md-12">
                <table id="table_interprete" class="display table table-striped table-bordered" style="width:100%">

                </table>
            </div>
        </div>
    </div>
</div>

@endsection

{{-- Styles Section --}}
@section('styles')

@endsection

{{-- Scripts Section --}}
@section('scripts')
<script>
    const token = '{{ csrf_token() }}'
</script>
<script src="{{ asset('js/modules/senacoa/senacoareports.js') }}"></script>

@endsection