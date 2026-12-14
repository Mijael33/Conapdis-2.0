@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.guideInspection.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.guide-inspections.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.guideInspection.fields.id') }}
                        </th>
                        <td>
                            {{ $guideInspection->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideInspection.fields.num_guia') }}
                        </th>
                        <td>
                            {{ $guideInspection->num_guia }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideInspection.fields.date_inspection') }}
                        </th>
                        <td>
                            {{ $guideInspection->date_inspection }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideInspection.fields.inspection_unit') }}
                        </th>
                        <td>
                            {{ $guideInspection->inspection_unit->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideInspection.fields.inspection_request') }}
                        </th>
                        <td>
                            {{ $guideInspection->inspection_request->payroll_number ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideInspection.fields.busine') }}
                        </th>
                        <td>
                            {{ $guideInspection->busine->company_name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideInspection.fields.user') }}
                        </th>
                        <td>
                            {{ $guideInspection->user->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideInspection.fields.name_admin_designe') }}
                        </th>
                        <td>
                            {{ $guideInspection->name_admin_designe }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideInspection.fields.last_name_admin_designe') }}
                        </th>
                        <td>
                            {{ $guideInspection->last_name_admin_designe }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideInspection.fields.identity_card_admin') }}
                        </th>
                        <td>
                            {{ $guideInspection->identity_card_admin }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideInspection.fields.position') }}
                        </th>
                        <td>
                            {{ $guideInspection->position->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideInspection.fields.phone_admin') }}
                        </th>
                        <td>
                            {{ $guideInspection->phone_admin }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideInspection.fields.email_admin') }}
                        </th>
                        <td>
                            {{ $guideInspection->email_admin }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideInspection.fields.occupation_type') }}
                        </th>
                        <td>
                            {{ $guideInspection->occupation_type->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.guideInspection.fields.expedient') }}
                        </th>
                        <td>
                            {{ $guideInspection->expedient->num_expedient ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.guide-inspections.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection