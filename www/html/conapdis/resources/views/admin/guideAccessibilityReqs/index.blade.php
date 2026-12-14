@extends('layouts.admin')
@section('content')
@can('guide_accessibility_req_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.guide-accessibility-reqs.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.guideAccessibilityReq.title_singular') }}
            </a>
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.guideAccessibilityReq.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <table class=" table table-bordered table-striped table-hover ajaxTable datatable datatable-GuideAccessibilityReq">
            <thead>
                <tr>
                    <th width="10">

                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.id') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.aceras_salientes') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.rampas_en_aceras') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.edificaciones_senales') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.simbolo_internacional_senalizacion') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.estacionamientos') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.acceso_planta_baja') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.acceso_pb_vertical') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.de_los_pasillos') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.de_las_escaleras') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.de_las_barandas') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.de_las_puertas') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.de_los_puntos_de_control') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.de_los_ascensores') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.de_los_servicios_sanitarios') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.senalizacion') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.lavamanos') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.barra_de_sosten') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.accesorios_sanitarios') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.excusado_bano_publico') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.urinarios') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.duchas') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.altura_cerradura_ventanas') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.tomas_electricidad') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.lugar_de_esparcimiento') }}
                    </th>
                    <th>
                        {{ trans('cruds.guideAccessibilityReq.fields.lugares_psr') }}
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
@can('guide_accessibility_req_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}';
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.guide-accessibility-reqs.massDestroy') }}",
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
    ajax: "{{ route('admin.guide-accessibility-reqs.index') }}",
    columns: [
      { data: 'placeholder', name: 'placeholder' },
{ data: 'id', name: 'id' },
{ data: 'aceras_salientes', name: 'aceras_salientes' },
{ data: 'rampas_en_aceras', name: 'rampas_en_aceras' },
{ data: 'edificaciones_senales', name: 'edificaciones_senales' },
{ data: 'simbolo_internacional_senalizacion', name: 'simbolo_internacional_senalizacion' },
{ data: 'estacionamientos', name: 'estacionamientos' },
{ data: 'acceso_planta_baja', name: 'acceso_planta_baja' },
{ data: 'acceso_pb_vertical', name: 'acceso_pb_vertical' },
{ data: 'de_los_pasillos', name: 'de_los_pasillos' },
{ data: 'de_las_escaleras', name: 'de_las_escaleras' },
{ data: 'de_las_barandas', name: 'de_las_barandas' },
{ data: 'de_las_puertas', name: 'de_las_puertas' },
{ data: 'de_los_puntos_de_control', name: 'de_los_puntos_de_control' },
{ data: 'de_los_ascensores', name: 'de_los_ascensores' },
{ data: 'de_los_servicios_sanitarios', name: 'de_los_servicios_sanitarios' },
{ data: 'senalizacion', name: 'senalizacion' },
{ data: 'lavamanos', name: 'lavamanos' },
{ data: 'barra_de_sosten', name: 'barra_de_sosten' },
{ data: 'accesorios_sanitarios', name: 'accesorios_sanitarios' },
{ data: 'excusado_bano_publico', name: 'excusado_bano_publico' },
{ data: 'urinarios', name: 'urinarios' },
{ data: 'duchas', name: 'duchas' },
{ data: 'altura_cerradura_ventanas', name: 'altura_cerradura_ventanas' },
{ data: 'tomas_electricidad', name: 'tomas_electricidad' },
{ data: 'lugar_de_esparcimiento', name: 'lugar_de_esparcimiento' },
{ data: 'lugares_psr', name: 'lugares_psr' },
{ data: 'actions', name: '{{ trans('global.actions') }}' }
    ],
    orderCellsTop: true,
    order: [[ 1, 'desc' ]],
    pageLength: 100,
  };
  let table = $('.datatable-GuideAccessibilityReq').DataTable(dtOverrideGlobals);
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
});

</script>
@endsection