@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.inspectionRequest.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.inspectionRequest.fields.id') }}
                        </th>
                        <td>
                            {{ $inspectionRequest->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inspectionRequest.fields.payroll_number') }}
                        </th>
                        <td>
                            {{ $inspectionRequest->payroll_number }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inspectionRequest.fields.file_number') }}
                        </th>
                        <td>
                            {{ $inspectionRequest->file_number }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inspectionRequest.fields.date') }}
                        </th>
                        <td>
                            {{ $inspectionRequest->date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inspectionRequest.fields.country') }}
                        </th>
                        <td>
                            {{ $inspectionRequest->country->nombre ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inspectionRequest.fields.state') }}
                        </th>
                        <td>
                            {{ $inspectionRequest->state->nombre ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inspectionRequest.fields.municipality') }}
                        </th>
                        <td>
                            {{ $inspectionRequest->municipality->nombre ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inspectionRequest.fields.parishe') }}
                        </th>
                        <td>
                            {{ $inspectionRequest->parishe->nombre ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inspectionRequest.fields.inspection_unit') }}
                        </th>
                        <td>
                            {{ $inspectionRequest->inspection_unit->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.inspectionRequest.fields.bussine') }}
                        </th>
                        <td>
                            {{ $inspectionRequest->bussine->company_name ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.inspection-requests.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection