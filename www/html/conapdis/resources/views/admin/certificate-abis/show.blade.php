@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.show') }} {{ trans('cruds.certificateAbi.title') }}
        <a href="{{ route('admin.certificate-abis.index') }}" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>
    <div class="card-body">
        <div class="form-group">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.certificateAbi.fields.id') }}
                        </th>
                        <td>
                            {{ $certificateAbi->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.certificateAbi.fields.busine') }}
                        </th>
                        <td>
                            {{ $certificateAbi->busine->nombre ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.certificateAbi.fields.user_id_inspector') }}
                        </th>
                        <td>
                            {{ $certificateAbi->user_id_inspector->first_name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.certificateAbi.fields.date_certificate') }}
                        </th>
                        <td>
                            {{ $certificateAbi->date_certificate }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.certificateAbi.fields.due_date') }}
                        </th>
                        <td>
                            {{ $certificateAbi->due_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.certificateAbi.fields.number_certificate') }}
                        </th>
                        <td>
                            {{ $certificateAbi->number_certificate }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection