@extends('layout.default')
@section('content')
    <div class="card">
        <div class="card-header _back">
            {{ trans('global.show') }} {{ trans('cruds.taskTag.title') }}
            <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
        </div>

        <div class="card-body">
            <div class="form-group">
                <table class="table table-bordered table-striped">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.taskTag.fields.id') }}
                            </th>
                            <td>
                                {{ $taskTag->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.taskTag.fields.name') }}
                            </th>
                            <td>
                                {{ $taskTag->name }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection