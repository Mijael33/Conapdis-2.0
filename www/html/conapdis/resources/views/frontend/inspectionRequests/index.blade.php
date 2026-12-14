@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            @can('inspection_request_create')
                <div style="margin-bottom: 10px;" class="row">
                    <div class="col-lg-12">
                        <a class="btn btn-success" href="{{ route('frontend.inspection-requests.create') }}">
                            {{ trans('global.add') }} {{ trans('cruds.inspectionRequest.title_singular') }}
                        </a>
                    </div>
                </div>
            @endcan
            <div class="card">
                <div class="card-header">
                    {{ trans('cruds.inspectionRequest.title_singular') }} {{ trans('global.list') }}
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class=" table table-bordered table-striped table-hover datatable datatable-InspectionRequest">
                            <thead>
                                <tr>
                                    <th>
                                        {{ trans('cruds.inspectionRequest.fields.id') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.inspectionRequest.fields.payroll_number') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.inspectionRequest.fields.file_number') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.inspectionRequest.fields.date') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.inspectionRequest.fields.country') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.inspectionRequest.fields.state') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.inspectionRequest.fields.municipality') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.inspectionRequest.fields.parishe') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.inspectionRequest.fields.inspection_unit') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.inspectionRequest.fields.bussine') }}
                                    </th>
                                    <th>
                                        &nbsp;
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($inspectionRequests as $key => $inspectionRequest)
                                    <tr data-entry-id="{{ $inspectionRequest->id }}">
                                        <td>
                                            {{ $inspectionRequest->id ?? '' }}
                                        </td>
                                        <td>
                                            {{ $inspectionRequest->payroll_number ?? '' }}
                                        </td>
                                        <td>
                                            {{ $inspectionRequest->file_number ?? '' }}
                                        </td>
                                        <td>
                                            {{ $inspectionRequest->date ?? '' }}
                                        </td>
                                        <td>
                                            {{ $inspectionRequest->country->short_code ?? '' }}
                                        </td>
                                        <td>
                                            {{ $inspectionRequest->state->name ?? '' }}
                                        </td>
                                        <td>
                                            {{ $inspectionRequest->municipality->name ?? '' }}
                                        </td>
                                        <td>
                                            {{ $inspectionRequest->parishe->name ?? '' }}
                                        </td>
                                        <td>
                                            {{ $inspectionRequest->inspection_unit->name ?? '' }}
                                        </td>
                                        <td>
                                            {{ $inspectionRequest->bussine->company_name ?? '' }}
                                        </td>
                                        <td>
                                            @can('inspection_request_show')
                                                <a class="btn btn-xs btn-primary" href="{{ route('frontend.inspection-requests.show', $inspectionRequest->id) }}">
                                                    {{ trans('global.view') }}
                                                </a>
                                            @endcan

                                            @can('inspection_request_edit')
                                                <a class="btn btn-xs btn-info" href="{{ route('frontend.inspection-requests.edit', $inspectionRequest->id) }}">
                                                    {{ trans('global.edit') }}
                                                </a>
                                            @endcan

                                            @can('inspection_request_delete')
                                                <form action="{{ route('frontend.inspection-requests.destroy', $inspectionRequest->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    <input type="submit" class="btn btn-xs btn-danger" value="{{ trans('global.delete') }}">
                                                </form>
                                            @endcan

                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
@section('scripts')
@parent
<script>
    $(function () {
  let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
@can('inspection_request_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('frontend.inspection-requests.massDestroy') }}",
    className: 'btn-danger',
    action: function (e, dt, node, config) {
      var ids = $.map(dt.rows({ selected: true }).nodes(), function (entry) {
          return $(entry).data('entry-id')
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

  $.extend(true, $.fn.dataTable.defaults, {
    orderCellsTop: true,
    order: [[ 1, 'desc' ]],
    pageLength: 100,
  });
  let table = $('.datatable-InspectionRequest:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection