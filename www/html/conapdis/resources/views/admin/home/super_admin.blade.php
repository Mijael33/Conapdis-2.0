@extends('layout.default')
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css"/>
<link href="{{ asset('css/dashboard/dashboard.css') }}" rel="stylesheet" type="text/css" />
@section('content')
<div class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    @include('admin.partialsDashboard.tarjetas')
                    <br><br>
                        @include('admin.partialsDashboard.grafica')
                    <br><br>
                    <div class="row">
                        @include('admin.partialsDashboard.mapa')
                    </div>
                    <div class="row">
                        @include('admin.partialsDashboard.resumenpcd')
                    </div>
                    <br><br>
                    <div class="row">
                        @include('admin.partialsDashboard.empresas_registradas')
                    </div>
                    <div class="row mb-3">
                        @include('admin.partialsDashboard.pcd_certif_and_no_certf')
                    </div>
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="certificadas-tab" data-toggle="tab" href="#certificadas" role="tab" aria-controls="certificadas" aria-selected="true">PCD Certificadas</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="no-certificadas-tab" data-toggle="tab" href="#no-certificadas" role="tab" aria-controls="no-certificadas" aria-selected="false">PCD Registradas (No Certificadas)</a>
                            </li>
                        </ul>

                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="certificadas" role="tabpanel" aria-labelledby="certificadas-tab">
                                <div class="mb-3">
                                    <button id="descargar-certificadas" class="btn btn-success mt-5 mb-5">PCD Certificados</button>
                                </div>
                                <table id="tablacertificadas" class="table table-bordered">
                                </table>
                            </div>
                            <div class="tab-pane fade" id="no-certificadas" role="tabpanel" aria-labelledby="no-certificadas-tab">
                                <div class="mb-3">
                                    <button id="descargar-no-certificadas" class="btn btn-success mt-5 mb-5">PCD No Certificados</button>
                                </div>
                                <table id="tabla-no-certificadas" class="table table-bordered">
                                </table>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@parent
<script src="https://cdn.jsdelivr.net/npm/echarts@5/dist/echarts.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/1.9.3/countUp.min.js"></script>
<script src="https://code.highcharts.com/maps/highmaps.js"></script>
<script src="https://code.highcharts.com/maps/modules/exporting.js"></script>
<script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

@include('partials.mix_script', ['src' => 'js/dashboard/super_admin.js'])
@endsection