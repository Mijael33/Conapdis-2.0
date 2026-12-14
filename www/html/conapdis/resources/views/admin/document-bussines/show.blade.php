@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.show') }} {{ trans('cruds.documentBussine.title') }}
        <a href="{{ route('admin.document-bussines.index') }}" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <div class="form-group">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.documentBussine.fields.id') }}
                        </th>
                        <td>
                            {{ $documentBussine->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.documentBussine.fields.status') }}
                        </th>
                        <td>
                            {{ App\Models\DocumentBussine::APPROVED_SELECT[$documentBussine->status] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.documentBussine.fields.registration_date') }}
                        </th>
                        <td>
                            {{ $documentBussine->registration_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.documentBussine.fields.document_requirement') }}
                        </th>
                        <td>
                            {{ $documentBussine->document_requirement->title ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.documentBussine.fields.busine') }}
                        </th>
                        <td>
                            {{ $documentBussine->busine->nombre ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            Archivo
                        </th>
                        <td>
                            @if($documentBussine->file)
                                <a href="{{ $documentBussine->file->getUrl() }}" target="_blank">
                                    {{ trans('global.view_file') }}
                                </a>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection