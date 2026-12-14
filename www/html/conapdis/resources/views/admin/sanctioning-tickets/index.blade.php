@extends('layout.default')

@section('content')

<div class="card">
    <div class="card-body">
        <div class="col-12">
            <hr style="border-top: 3px solid #33333347;">
        </div>
        <div class="col-12 ">
            <div class="card card-custom gutter-b">
                <div class="card-header card-header-tabs-line">
                    <div class="card-toolbar">
                        <ul class="nav nav-tabs nav-bold nav-tabs-line">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#kt_tab_pane_1">
                                    <span class="nav-icon"><i class="flaticon-interface-10 text-success"></i></span>
                                    <span class="nav-text">BOLETAS N° 1</span>
                                </a>
                            </li>
                            <li class="nav-item" id="tab-pcd">
                                <a class="nav-link" id="tab-boleta2" data-toggle="tab" href="#kt_tab_pane_2">
                                    <span class="nav-icon"><i class="flaticon-interface-10 text-warning"></i></span>
                                    <span class="nav-text">BOLETAS N° 2</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel" aria-labelledby="kt_tab_pane_1">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <table class="display table table-striped table-bordered" style="width:100%">

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel" aria-labelledby="kt_tab_pane_2">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <table class="display table_2 table-striped table-bordered" style="width:100%">

                                        </table>
                                    </div>
                                </div>
                            </div>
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
    const url = '{{url($_module_route)}}';
    const token = '{{ csrf_token() }}';
    const roleSlug = '{{ $roleSlug }}';



</script>
<script src="{{ asset('js/modules/sanctioning-ticket/sanctioning-ticket.js') }}"></script>
@endsection


