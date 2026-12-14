@extends('layouts.admin')
@section('content')
@can('guide_preferential_attention_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.guide-preferential-attentions.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.guidePreferentialAttention.title_singular') }}
            </a>
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.guidePreferentialAttention.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <table class=" table table-bordered table-striped table-hover ajaxTable datatable datatable-GuidePreferentialAttention">
            <thead>
                <tr>
                    <th width="10">

                    </th>
                    <th>
                        {{ trans('cruds.guidePreferentialAttention.fields.id') }}
                    </th>
                    <th>
                        {{ trans('cruds.guidePreferentialAttention.fields.pleno_acceso') }}
                    </th>
                    <th>
                        {{ trans('cruds.guidePreferentialAttention.fields.buen_trato') }}
                    </th>
                    <th>
                        {{ trans('cruds.guidePreferentialAttention.fields.debida_informacion') }}
                    </th>
                    <th>
                        {{ trans('cruds.guidePreferentialAttention.fields.agilidad_en_los_tramites') }}
                    </th>
                    <th>
                        {{ trans('cruds.guidePreferentialAttention.fields.guide_inspection') }}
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
@can('guide_preferential_attention_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}';
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.guide-preferential-attentions.massDestroy') }}",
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
    ajax: "{{ route('admin.guide-preferential-attentions.index') }}",
    columns: [
      { data: 'placeholder', name: 'placeholder' },
{ data: 'id', name: 'id' },
{ data: 'pleno_acceso', name: 'pleno_acceso' },
{ data: 'buen_trato', name: 'buen_trato' },
{ data: 'debida_informacion', name: 'debida_informacion' },
{ data: 'agilidad_en_los_tramites', name: 'agilidad_en_los_tramites' },
{ data: 'guide_inspection_num_guia', name: 'guide_inspection.num_guia' },
{ data: 'actions', name: '{{ trans('global.actions') }}' }
    ],
    orderCellsTop: true,
    order: [[ 1, 'desc' ]],
    pageLength: 100,
  };
  let table = $('.datatable-GuidePreferentialAttention').DataTable(dtOverrideGlobals);
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
});

</script>
@endsection