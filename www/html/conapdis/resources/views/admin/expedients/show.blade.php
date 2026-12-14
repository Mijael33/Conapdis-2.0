@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.show') }} {{ trans('cruds.expedient.title') }}
        <a href="{{ route('admin.expedients.index') }}" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <div class="form-group">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.expedient.fields.id') }}
                        </th>
                        <td>
                            {{ $expedient->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.expedient.fields.num_expedient') }}
                        </th>
                        <td>
                            {{ $expedient->num_expedient }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.expedient.fields.busine') }}
                        </th>
                        <td>
                            {{ $expedient->busine->company_name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.expedient.fields.state') }}
                        </th>
                        <td>
                            {{ $expedient->state->nombre ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>



@endsection