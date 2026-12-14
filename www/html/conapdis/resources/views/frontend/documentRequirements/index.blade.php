@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            @can('document_requirement_create')
                <div style="margin-bottom: 10px;" class="row">
                    <div class="col-lg-12">
                        <a class="btn btn-success" href="{{ route('frontend.document-requirements.create') }}">
                            {{ trans('global.add') }} {{ trans('cruds.documentRequirement.title_singular') }}
                        </a>
                    </div>
                </div>
            @endcan
            <div class="card">
                <div class="card-header">
                    {{ trans('cruds.documentRequirement.title_singular') }} {{ trans('global.list') }}
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class=" table table-bordered table-striped table-hover datatable datatable-DocumentRequirement">
                            <thead>
                                <tr>
                                    <th>
                                        {{ trans('cruds.documentRequirement.fields.id') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.documentRequirement.fields.title') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.documentRequirement.fields.description') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.documentRequirement.fields.is_required') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.documentRequirement.fields.is_active') }}
                                    </th>
                                    <th>
                                        &nbsp;
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($documentRequirements as $key => $documentRequirement)
                                    <tr data-entry-id="{{ $documentRequirement->id }}">
                                        <td>
                                            {{ $documentRequirement->id ?? '' }}
                                        </td>
                                        <td>
                                            {{ $documentRequirement->title ?? '' }}
                                        </td>
                                        <td>
                                            {{ $documentRequirement->description ?? '' }}
                                        </td>
                                        <td>
                                            <span style="display:none">{{ $documentRequirement->is_required ?? '' }}</span>
                                            <input type="checkbox" disabled="disabled" {{ $documentRequirement->is_required ? 'checked' : '' }}>
                                        </td>
                                        <td>
                                            <span style="display:none">{{ $documentRequirement->is_active ?? '' }}</span>
                                            <input type="checkbox" disabled="disabled" {{ $documentRequirement->is_active ? 'checked' : '' }}>
                                        </td>
                                        <td>
                                            @can('document_requirement_show')
                                                <a class="btn btn-xs btn-primary" href="{{ route('frontend.document-requirements.show', $documentRequirement->id) }}">
                                                    {{ trans('global.view') }}
                                                </a>
                                            @endcan

                                            @can('document_requirement_edit')
                                                <a class="btn btn-xs btn-info" href="{{ route('frontend.document-requirements.edit', $documentRequirement->id) }}">
                                                    {{ trans('global.edit') }}
                                                </a>
                                            @endcan

                                            @can('document_requirement_delete')
                                                <form action="{{ route('frontend.document-requirements.destroy', $documentRequirement->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('document_requirement_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('frontend.document-requirements.massDestroy') }}",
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
  let table = $('.datatable-DocumentRequirement:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection