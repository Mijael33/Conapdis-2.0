@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        {{ trans('global.show') }} {{ __($_title) }}
        <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill">
            <i class="fas fa-arrow-left"></i>
        </a>
    </div>

    <div class="card-body">
        <div class="form-group">
            >
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            ID
                        </th>
                        <td>
                            {{ $catalog->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            Descripción
                        </th>
                        <td>
                            {{ $catalog->descripcion }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            Status
                        </th>
                        <td>
                            {{ ($catalog->status == 1) ? 'Activo' : 'Inactivo' }}
                        </td>
                    </tr>
                    
                </tbody>
            </table>
            
        </div>
    </div>
</div>



@endsection