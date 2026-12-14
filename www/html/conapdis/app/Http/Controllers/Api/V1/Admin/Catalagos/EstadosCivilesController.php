<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use Gate;
use App\Models\User;
use App\Models\AdRole;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\Admin\UserResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreUserBussinesRequest;
use App\Models\EstadosCivile;

class EstadosCivilesController extends Controller
{
    public function index()
    {
        $estadosCiviles = EstadosCivile::all()->map(function ($estadosCivil) {
            return [
                'id'    => $estadosCivil->id,
                'valor' => $estadosCivil->nombre
            ];
        });

        return response()->json($estadosCiviles);
    }

    public function show() {}

    public function store(Request $request)
    {

        $data = new EstadosCivile();
        $data->nombre = $request->descripcion;
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    {

        $data = EstadosCivile::find($request->id);
        $data->nombre = $request->descripcion;
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function destroy($id)
    {
        $data = EstadosCivile::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
