@extends('layouts.admin')
@section('content')
@can('guide_inspection_create')
<div style="margin-bottom: 10px;" class="row">
    <div class="col-lg-12">
        <a class="btn btn-success" href="{{ route('admin.guide-inspections.create') }}">
            {{ trans('global.add') }} {{ trans('cruds.guideInspection.title_singular') }}
        </a>
    </div>
</div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.guideInspection.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <table class=" table table-bordered table-striped table-hover ajaxTable datatable datatable-GuideInspection">
            <thead>
                <tr>
                    <th width="10">

                    </th>
                    <th>
                        {{ trans('cruds.guideInspection.fields.id') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideInspection.fields.num_guia') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideInspection.fields.date_inspection') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideInspection.fields.inspection_unit') }}
                    </th>
                    <th>
                        {{ trans('cruds.inspeccionUnit.fields.type_unit') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideInspection.fields.inspection_request') }}
                    </th>
                    <th>
                        {{ trans('cruds.inspectionRequest.fields.file_number') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideInspection.fields.busine') }}
                    </th>
                    <th>
                        {{ trans('cruds.busine.fields.rif') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideInspection.fields.user') }}
                    </th>
                    <th>
                        {{ trans('cruds.user.fields.email') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideInspection.fields.name_admin_designe') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideInspection.fields.last_name_admin_designe') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideInspection.fields.identity_card_admin') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideInspection.fields.position') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideInspection.fields.phone_admin') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideInspection.fields.email_admin') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideInspection.fields.occupation_type') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideInspection.fields.expedient') }}
                    </th>
                    <th>
                        &nbsp;
                    </th>
                </tr>
            </thead>
        </table>
    </div>
</div>



@endsection
@section('scripts')
@parent
<script>
    $(function() {
        let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
        @can('guide_inspection_delete')
        let deleteButtonTrans = '{{ trans('
        global.datatables.delete ') }}';
        let deleteButton = {
            text: deleteButtonTrans,
            url: "{{ route('admin.guide-inspections.massDestroy') }}",
            className: 'btn-danger',
            action: function(e, dt, node, config) {
                var ids = $.map(dt.rows({
                    selected: true
                }).data(), function(entry) {
                    return entry.id
                });

                if (ids.length === 0) {
                    alert('{{ trans('
                        global.datatables.zero_selected ') }}')

                    return
                }

                if (confirm('{{ trans('
                        global.areYouSure ') }}')) {
                    $.ajax({
                            headers: {
                                'x-csrf-token': _token
                            },
                            method: 'POST',
                            url: config.url,
                            data: {
                                ids: ids,
                                _method: 'DELETE'
                            }
                        })
                        .done(function() {
                            location.reload()
                        })
                }
            }
        }
        dtButtons.push(deleteButton)
        @endcan

        let dtOverrideGlobals = {
            buttons: dtButtons,
            processing: true,
            serverSide: true,
            retrieve: true,
            aaSorting: [],
            ajax: "{{ route('admin.guide-inspections.index') }}",
            columns: [{
                    data: 'placeholder',
                    name: 'placeholder'
                },
                {
                    data: 'id',
                    name: 'id'
                },
                {
                    data: 'num_guia',
                    name: 'num_guia'
                },
                {
                    data: 'date_inspection',
                    name: 'date_inspection'
                },
                {
                    data: 'inspection_unit_name',
                    name: 'inspection_unit.name'
                },
                {
                    data: 'inspection_unit.type_unit',
                    name: 'inspection_unit.type_unit'
                },
                {
                    data: 'inspection_request_payroll_number',
                    name: 'inspection_request.payroll_number'
                },
                {
                    data: 'inspection_request.file_number',
                    name: 'inspection_request.file_number'
                },
                {
                    data: 'busine_company_name',
                    name: 'busine.nombre'
                },
                {
                    data: 'busine.rif',
                    name: 'busine.rif'
                },
                {
                    data: 'user_name',
                    name: 'user.name'
                },
                {
                    data: 'user.email',
                    name: 'user.email'
                },
                {
                    data: 'name_admin_designe',
                    name: 'name_admin_designe'
                },
                {
                    data: 'last_name_admin_designe',
                    name: 'last_name_admin_designe'
                },
                {
                    data: 'identity_card_admin',
                    name: 'identity_card_admin'
                },
                {
                    data: 'position_name',
                    name: 'position.name'
                },
                {
                    data: 'phone_admin',
                    name: 'phone_admin'
                },
                {
                    data: 'email_admin',
                    name: 'email_admin'
                },
                {
                    data: 'occupation_type_name',
                    name: 'occupation_type.name'
                },
                {
                    data: 'expedient_num_expedient',
                    name: 'expedient.num_expedient'
                },
                {
                    data: 'actions',
                    name: '{{ trans('
                    global.actions ') }}'
                }
            ],
            orderCellsTop: true,
            order: [
                [1, 'desc']
            ],
            pageLength: 100,
        };
        let table = $('.datatable-GuideInspection').DataTable(dtOverrideGlobals);
        $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e) {
            $($.fn.dataTable.tables(true)).DataTable()
                .columns.adjust();
        });

    });
</script>
@endsection