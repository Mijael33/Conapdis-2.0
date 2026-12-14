@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            @can('busine_create')
                <div style="margin-bottom: 10px;" class="row">
                    <div class="col-lg-12">
                        <a class="btn btn-success" href="{{ route('frontend.busines.create') }}">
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
                                    <th>
                                        {{ trans('cruds.busine.fields.id') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.company_name') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.type_rif') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.rif') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.is_major') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.code_branch_office') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.comercial_designation') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.location') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.registration_date') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.duration') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.representative_legal') }}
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
                                        {{ trans('cruds.busine.fields.identity_card_rl') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.type_identity_card') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.position') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.email') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.tomo') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.folio') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.number') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.employer_number_ivss') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.web') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.phone') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.user_type') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.company_types') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.economic_activity') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.economic_sectors') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.state') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.country') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.municipality') }}
                                    </th>
                                    <th>
                                        {{ trans('cruds.busine.fields.parishe') }}
                                    </th>
                                    <th>
                                        &nbsp;
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($busines as $key => $busine)
                                    <tr data-entry-id="{{ $busine->id }}">
                                        <td>
                                            {{ $busine->id ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->company_name ?? '' }}
                                        </td>
                                        <td>
                                            {{ App\Models\Busine::TYPE_RIF_SELECT[$busine->type_rif] ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->rif ?? '' }}
                                        </td>
                                        <td>
                                            <span style="display:none">{{ $busine->is_major ?? '' }}</span>
                                            <input type="checkbox" disabled="disabled" {{ $busine->is_major ? 'checked' : '' }}>
                                        </td>
                                        <td>
                                            {{ $busine->code_branch_office ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->comercial_designation ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->location ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->registration_date ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->duration ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->representative_legal ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->email_business ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->first_name_rl ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->last_name_rl ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->identity_card_rl ?? '' }}
                                        </td>
                                        <td>
                                            {{ App\Models\Busine::TYPE_IDENTITY_CARD_SELECT[$busine->type_identity_card] ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->position ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->email ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->tomo ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->folio ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->number ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->employer_number_ivss ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->web ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->phone ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->user_type->name ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->company_types->nombre ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->economic_activity->nombre ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->economic_sectors->nombre ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->state->nombre ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->country->nombre ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->municipality->nombre ?? '' }}
                                        </td>
                                        <td>
                                            {{ $busine->parishe->nombre ?? '' }}
                                        </td>
                                        <td>
                                            @can('busine_show')
                                                <a class="btn btn-xs btn-primary" href="{{ route('frontend.busines.show', $busine->id) }}">
                                                    {{ trans('global.view') }}
                                                </a>
                                            @endcan

                                            @can('busine_edit')
                                                <a class="btn btn-xs btn-info" href="{{ route('frontend.busines.edit', $busine->id) }}">
                                                    {{ trans('global.edit') }}
                                                </a>
                                            @endcan

                                            @can('busine_delete')
                                                <form action="{{ route('frontend.busines.destroy', $busine->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('busine_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('frontend.busines.massDestroy') }}",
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