@extends('layout.default')
@section('content')

<div class="card">
    <div class="card-header _back">
        <a href="javascript:history.back()" class="btn btn-primary btn-sm"><i class="fas fa-arrow-left"></i></a>
    </div>

    <div class="card-body">
        <div class="form-group">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            Id
                        </th>
                        <td>
                            {{ $obj->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                           Nombre del Taller
                        </th>
                        <td>
                            {{ $obj->description }}
                        </td>
                    </tr>
                  
                    <tr>
                        <th>
                           Status
                        </th>
                        <td>
                            {{ $obj->status }}
                        </td>
                    </tr>
                    
                </tbody>
            </table>
            
        </div>
    </div>
</div>



@endsection