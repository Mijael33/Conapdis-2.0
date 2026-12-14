@extends('layouts.admin')
@section('content')
@can('guidelabor_insertion_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.guidelabor-insertions.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.guidelaborInsertion.title_singular') }}
            </a>
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.guidelaborInsertion.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <table class=" table table-bordered table-striped table-hover ajaxTable datatable datatable-GuidelaborInsertion">
            <thead>
                <tr>
                    <th width="10">

                    </th>
                    <th>
                        {{ trans('cruds.guidelaborInsertion.fields.id') }}
                    </th>
                    <th>
                        {{ trans('cruds.guidelaborInsertion.fields.ejecutivos') }}
                    </th>
                    <th>
                        {{ trans('cruds.guidelaborInsertion.fields.empleados') }}
                    </th>
                    <th>
                        {{ trans('cruds.guidelaborInsertion.fields.obreros') }}
                    </th>
                    <th>
                        {{ trans('cruds.guidelaborInsertion.fields.total_nomina') }}
                    </th>
                    <th>
                        {{ trans('cruds.guidelaborInsertion.fields.guide_inspection') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideInspection.fields.num_guia') }}
                    </th>
                    <th>
                        {{ trans('cruds.guidelaborInsertion.fields.de_20_a_39') }}
                    </th>
                    <th>
                        {{ trans('cruds.guidelaborInsertion.fields.de_40_a_59') }}
                    </th>
                    <th>
                        {{ trans('cruds.guidelaborInsertion.fields.de_60_a_79') }}
                    </th>
                    <th>
                        {{ trans('cruds.guidelaborInsertion.fields.de_80_a_99') }}
                    </th>
                    <th>
                        {{ trans('cruds.guidelaborInsertion.fields.de_100_a_119') }}
                    </th>
                    <th>
                        {{ trans('cruds.guidelaborInsertion.fields.supera_num_119') }}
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
    $(function () {
  let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
@can('guidelabor_insertion_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}';
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.guidelabor-insertions.massDestroy') }}",
    className: 'btn-danger',
    action: function (e, dt, node, config) {
      var ids = $.map(dt.rows({ selected: true }).data(), function (entry) {
          return entry.id
      });

      if (ids.length === 0) {
        alert('{{ trans('global.datatables.zero_selected') }}')

        return
      }

      if (confirm('{{ trans('global.areYouSure') }}')) {
        $.ajax({
          headers: {'x-csrf-token': _token},
          method: 'POST',
          url: config.url,
          data: { ids: ids, _method: 'DELETE' }})
          .done(function () { location.reload() })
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
    ajax: "{{ route('admin.guidelabor-insertions.index') }}",
    columns: [
      { data: 'placeholder', name: 'placeholder' },
{ data: 'id', name: 'id' },
{ data: 'ejecutivos', name: 'ejecutivos' },
{ data: 'empleados', name: 'empleados' },
{ data: 'obreros', name: 'obreros' },
{ data: 'total_nomina', name: 'total_nomina' },
{ data: 'guide_inspection_date_inspection', name: 'guide_inspection.date_inspection' },
{ data: 'guide_inspection.num_guia', name: 'guide_inspection.num_guia' },
{ data: 'de_20_a_39', name: 'de_20_a_39' },
{ data: 'de_40_a_59', name: 'de_40_a_59' },
{ data: 'de_60_a_79', name: 'de_60_a_79' },
{ data: 'de_80_a_99', name: 'de_80_a_99' },
{ data: 'de_100_a_119', name: 'de_100_a_119' },
{ data: 'supera_num_119', name: 'supera_num_119' },
{ data: 'actions', name: '{{ trans('global.actions') }}' }
    ],
    orderCellsTop: true,
    order: [[ 1, 'desc' ]],
    pageLength: 100,
  };
  let table = $('.datatable-GuidelaborInsertion').DataTable(dtOverrideGlobals);
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
});

</script>
@endsection