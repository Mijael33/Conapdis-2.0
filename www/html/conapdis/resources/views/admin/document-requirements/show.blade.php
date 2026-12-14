@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.show') }} {{ trans('cruds.documentRequirement.title') }}
        <a href="{{ route('admin.document-requirements.index') }}" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>
    <div class="card-body">
        <div class="form-group">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.documentRequirement.fields.id') }}
                        </th>
                        <td>
                            {{ $documentRequirement->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.documentRequirement.fields.title') }}
                        </th>
                        <td>
                            {{ $documentRequirement->title }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.documentRequirement.fields.description') }}
                        </th>
                        <td>
                            {{ $documentRequirement->description }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.documentRequirement.fields.is_required') }}
                        </th>
                        <td>
                            <input type="checkbox" disabled="disabled" {{ $documentRequirement->is_required ? 'checked' : '' }}>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.documentRequirement.fields.is_active') }}
                        </th>
                        <td>
                            <input type="checkbox" disabled="disabled" {{ $documentRequirement->is_active ? 'checked' : '' }}>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>



@endsection