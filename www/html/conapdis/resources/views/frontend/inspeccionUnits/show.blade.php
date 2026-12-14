@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    {{ trans('global.show') }} {{ trans('cruds.inspeccionUnit.title') }}
                </div>

                <div class="card-body">
                    <div class="form-group">
                        <div class="form-group">
                            <a class="btn btn-default" href="{{ route('frontend.inspeccion-units.index') }}">
                                {{ trans('global.back_to_list') }}
                            </a>
                        </div>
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
                                        {{ $inspeccionUnit->country->short_code ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.inspeccionUnit.fields.state') }}
                                    </th>
                                    <td>
                                        {{ $inspeccionUnit->state->name ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.inspeccionUnit.fields.municipality') }}
                                    </th>
                                    <td>
                                        {{ $inspeccionUnit->municipality->name ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.inspeccionUnit.fields.user') }}
                                    </th>
                                    <td>
                                        {{ $inspeccionUnit->user->name ?? '' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="form-group">
                            <a class="btn btn-default" href="{{ route('frontend.inspeccion-units.index') }}">
                                {{ trans('global.back_to_list') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection