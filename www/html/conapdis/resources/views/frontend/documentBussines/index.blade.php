@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            @can('document_bussine_create')
                <div style="margin-bottom: 10px;" class="row">
                    <div class="col-lg-12">
                        <a class="btn btn-success" href="{{ route('frontend.document-bussines.create') }}">
                            {{ trans('global.add') }} {{ trans('cruds.documentBussine.title_singular') }}
                        </a>
                    </div>
                </div>
            @endcan
            <div class="card">
                <div class="card-header">
                    {{ trans('cruds.documentBussine.title_singular') }} {{ trans('global.list') }}
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class=" table table-bordered table-striped table-hover datatable datatable-DocumentBussine">
                            <thead>
                                <tr>
                                    <th>
                                        {{ trans('cruds.documentBussine.fields.id') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.documentBussine.fields.approved') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.documentBussine.fields.registration_date') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.documentBussine.fields.document_requirement') }}
                                    </th>
                                    <th>
                                        &nbsp;
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($documentBussines as $key => $documentBussine)
                                    <tr data-entry-id="{{ $documentBussine->id }}">
                                        <td>
                                            {{ $documentBussine->id ?? '' }}
                                        </td>
                                        <td>
                                            {{ App\Models\DocumentBussine::APPROVED_SELECT[$documentBussine->approved] ?? '' }}
                                        </td>
                                        <td>
                                            {{ $documentBussine->registration_date ?? '' }}
                                        </td>
                                        <td>
                                            {{ $documentBussine->document_requirement->title ?? '' }}
                                        </td>
                                        <td>
                                            @can('document_bussine_show')
                                                <a class="btn btn-xs btn-primary" href="{{ route('frontend.document-bussines.show', $documentBussine->id) }}">
                                                    {{ trans('global.view') }}
                                                </a>
                                            @endcan

                                            @can('document_bussine_edit')
                                                <a class="btn btn-xs btn-info" href="{{ route('frontend.document-bussines.edit', $documentBussine->id) }}">
                                                    {{ trans('global.edit') }}
                                                </a>
                                            @endcan

                                            @can('document_bussine_delete')
                                                <form action="{{ route('frontend.document-bussines.destroy', $documentBussine->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('document_bussine_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('frontend.document-bussines.massDestroy') }}",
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
  let table = $('.datatable-DocumentBussine:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection