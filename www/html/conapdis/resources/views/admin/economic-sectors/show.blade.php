

@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.show') }} {{ trans('cruds.economicSector.title') }}
        <a href="{{ route('admin.economic-sectors.index') }}" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>
    <div class="card-body">
        <div class="form-group">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.economicSector.fields.id') }}
                        </th>
                        <td>
                            {{ $economicSector->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.economicSector.fields.name') }}
                        </th>
                        <td>
                            {{ $economicSector->nombre }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection