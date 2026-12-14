@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.show') }} {{ trans('cruds.inspeccionUnit.title') }}
        <a href="{{ route('admin.inspeccion-units.index') }}" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>
    <div class="card-body">
        <div class="form-group">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.inspeccionUnit.fields.id') }}
                        </th>
                        <td>
                            {{ $inspeccionUnit->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inspeccionUnit.fields.name') }}
                        </th>
                        <td>
                            {{ $inspeccionUnit->name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inspeccionUnit.fields.providence_administrative') }}
                        </th>
                        <td>
                            {{ $inspeccionUnit->providence_administrative }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inspeccionUnit.fields.providence_date') }}
                        </th>
                        <td>
                            {{ $inspeccionUnit->providence_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inspeccionUnit.fields.coordinator_name') }}
                        </th>
                        <td>
                            {{ $inspeccionUnit->coordinator_name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inspeccionUnit.fields.type_unit') }}
                        </th>
                        <td>
                            {{ App\Models\InspeccionUnit::TYPE_UNIT_SELECT[$inspeccionUnit->type_unit] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inspeccionUnit.fields.country') }}
                        </th>
                        <td>
                            {{ $inspeccionUnit->country->nombre ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inspeccionUnit.fields.state') }}
                        </th>
                        <td>
                            {{ $inspeccionUnit->state->nombre ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inspeccionUnit.fields.municipality') }}
                        </th>
                        <td>
                            {{ $inspeccionUnit->municipality->nombre ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection