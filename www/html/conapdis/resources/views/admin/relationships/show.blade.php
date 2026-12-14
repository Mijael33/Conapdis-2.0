@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
       Ver Parentezco
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <div class="form-group">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.companyType.fields.id') }}
                        </th>
                        <td>
                            {{ $obj->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.companyType.fields.name') }}
                        </th>
                        <td>
                            {{ $obj->name }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection