@extends('layouts.admin')
@section('content')
@can('guide_worker_registration_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.guide-worker-registrations.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.guideWorkerRegistration.title_singular') }}
            </a>
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.guideWorkerRegistration.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <table class=" table table-bordered table-striped table-hover ajaxTable datatable datatable-GuideWorkerRegistration">
            <thead>
                <tr>
                    <th width="10">

                    </th>
                    <th>
                        {{ trans('cruds.guideWorkerRegistration.fields.id') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideWorkerRegistration.fields.ha_informado_conapdis') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideWorkerRegistration.fields.ultimo_periodo_inf') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideWorkerRegistration.fields.constancia_primer_sem') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideWorkerRegistration.fields.date_primer_sem') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideWorkerRegistration.fields.constancia_segundo_sem') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideWorkerRegistration.fields.date_segundo_sem') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideWorkerRegistration.fields.guide_inspection') }}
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
@can('guide_worker_registration_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}';
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.guide-worker-registrations.massDestroy') }}",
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
    ajax: "{{ route('admin.guide-worker-registrations.index') }}",
    columns: [
      { data: 'placeholder', name: 'placeholder' },
{ data: 'id', name: 'id' },
{ data: 'ha_informado_conapdis', name: 'ha_informado_conapdis' },
{ data: 'ultimo_periodo_inf', name: 'ultimo_periodo_inf' },
{ data: 'constancia_primer_sem', name: 'constancia_primer_sem' },
{ data: 'date_primer_sem', name: 'date_primer_sem' },
{ data: 'constancia_segundo_sem', name: 'constancia_segundo_sem' },
{ data: 'date_segundo_sem', name: 'date_segundo_sem' },
{ data: 'guide_inspection_num_guia', name: 'guide_inspection.num_guia' },
{ data: 'actions', name: '{{ trans('global.actions') }}' }
    ],
    orderCellsTop: true,
    order: [[ 1, 'desc' ]],
    pageLength: 100,
  };
  let table = $('.datatable-GuideWorkerRegistration').DataTable(dtOverrideGlobals);
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
});

</script>
@endsection