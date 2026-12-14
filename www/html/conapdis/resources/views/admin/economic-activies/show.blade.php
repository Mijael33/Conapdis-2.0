@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.show') }} {{ trans('cruds.economicActivy.title') }}
        <a href="{{ route('admin.user-types.index') }}" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <div class="form-group">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.economicActivy.fields.id') }}
                        </th>
                        <td>
                            {{ $economicActivy->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.economicActivy.fields.name') }}
                        </th>
                        <td>
                            {{ $economicActivy->nombre }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>



@endsection