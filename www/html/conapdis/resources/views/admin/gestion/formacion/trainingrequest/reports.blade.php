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
            @csrf
            <div class="col-md-3">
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
            <div class="col-md-3">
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
            <div class="col-md-3">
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
            <div class="col-md-3">
                <div class="form-group">
                    <label for="">Sexo</label>
                    <select name="sex_id" id="sexo_id" class="form-control search">
                        <option value="">Seleccione...</option>
                        @foreach($gender as $sex)
                        <option value="{{ $sex->id }}">{{ $sex->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="">Talleres</label>
                    <select name="workshop_id" id="workshop_id" class="form-control search">
                        <option value="">Seleccione...</option>
                        @foreach($workshop as $work)
                        <option value="{{ $work->id }}">{{ $work->description }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <hr>
        <div id="btn_action" class="row" style="display:none;">
            <div class="d-flex justify-end ml-5">
                <div class="form-group">
                    <a id="btn_excel_download" disabled class="btn btn-light-success font-weight-bold mt-8 mr-2"  data-validate="excel"><i class="far fa-file-excel"></i> EXCEL</a>
                </div>
                <div class="form-group">
                    <a id="btn_pdf_download" disabled class="btn btn-light-warning font-weight-bold mt-8 mr-2"  data-validate="pdf"><i class="far fa-file-pdf"></i> PDF</a>
                </div>
                <div class="form-group">
                    <a class="btn btn-light-danger font-weight-bold mt-8 mr-2 btn_clear_filter" href="#"><i class="fas fa-sync"></i> Limpiar Filtros</a>
                </div>
            </div>
            <div class="col-md-12">
                <table id="table_" class="display table table-striped table-bordered" style="width:100%">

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
<script src="{{ asset('js/modules/formacion/trainingrequestreports.js') }}"></script>

@endsection