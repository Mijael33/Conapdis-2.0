@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.show') }} {{ trans('cruds.parish.title') }}
        <a href="{{ route('admin.parishes.index') }}" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <div class="form-group">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.parish.fields.id') }}
                        </th>
                        <td>
                            {{ $parish->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.parish.fields.name') }}
                        </th>
                        <td>
                            {{ $parish->nombre }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.parish.fields.municipality') }}
                        </th>
                        <td>
                            {{ $parish->municipality->nombre ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>



@endsection