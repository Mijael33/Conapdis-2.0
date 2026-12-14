@extends('layouts.frontend')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">
                    {{ trans('global.show') }} {{ trans('cruds.inspectionRequest.title') }}
                </div>

                <div class="card-body">
                    <div class="form-group">
                        <div class="form-group">
                            <a class="btn btn-default" href="{{ route('frontend.inspection-requests.index') }}">
                                {{ trans('global.back_to_list') }}
                            </a>
                        </div>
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
                                        {{ $inspectionRequest->country->short_code ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.inspectionRequest.fields.state') }}
                                    </th>
                                    <td>
                                        {{ $inspectionRequest->state->name ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.inspectionRequest.fields.municipality') }}
                                    </th>
                                    <td>
                                        {{ $inspectionRequest->municipality->name ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        {{ trans('cruds.inspectionRequest.fields.parishe') }}
                                    </th>
                                    <td>
                                        {{ $inspectionRequest->parishe->name ?? '' }}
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
                            <a class="btn btn-default" href="{{ route('frontend.inspection-requests.index') }}">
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