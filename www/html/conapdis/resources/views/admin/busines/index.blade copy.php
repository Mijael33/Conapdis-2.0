@extends('layouts.admin')
@section('content')
@can('busine_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.busines.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.busine.title_singular') }}
            </a>
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.busine.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-Busine">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.busine.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.busine.fields.company_name') }}
                        </th>
                        
                        <th>
                            {{ trans('cruds.busine.fields.rif') }}
                        </th>
                        
                        <th>
                            {{ trans('cruds.busine.fields.comercial_designation') }}
                        </th>
                       
                        <th>
                            {{ trans('cruds.busine.fields.email_business') }}
                        </th>
                        <th>
                            {{ trans('cruds.busine.fields.first_name_rl') }}
                        </th>
                        <th>
                            {{ trans('cruds.busine.fields.last_name_rl') }}
                        </th>
                        
                        <th>
                            {{ trans('cruds.busine.fields.phone') }}
                        </th>
                       
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($busines as $key => $busine)
                        @php 
                            $docBuussine = false;

                            if(\App\Models\DocumentBussine::where('bussine_id', $busine->id)->first()){
                                $docBuussine = true;
                            }
                        @endphp
                        <tr data-entry-id="{{ $busine->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $busine->id ?? '' }}
                            </td>
                            <td>
                                {{ $busine->nombre ?? '' }}
                            </td>
                           
                            <td>
                                {{ $busine->rif ?? '' }}
                            </td>
                            
                            <td>
                                {{ $busine->objeto_empresa ?? '' }}
                            </td>
                            
                            <td>
                                {{ $busine->correo_electronico_responsable_aplicacion ?? '' }}
                            </td>
                            <td>
                                {{ $busine->nombres_representante_legal ?? '' }}
                            </td>
                            <td>
                                {{ $busine->apellidos_representante_legal ?? '' }}
                            </td>
                            
                            <td>
                                {{ $busine->telefono1 ?? '' }}
                            </td>
                            
                            <td>
                                @if($docBuussine)
                                    @can('busine_documents')
                                        <a class="btn btn-xs btn-warning" href="{{ route('admin.busines.documents', $busine->id) }}">
                                            <i class="fa fa-file fa-xs"></i>
                                        </a>
                                    @endcan
                                @endif
                                @can('busine_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.busines.show', $busine->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('busine_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.busines.edit', $busine->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('busine_delete')
                                    <form action="{{ route('admin.busines.destroy', $busine->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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



@endsection
@section('scripts')
@parent
<script>
    $(function () {
  let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
@can('busine_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.busines.massDestroy') }}",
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
  let table = $('.datatable-Busine:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection