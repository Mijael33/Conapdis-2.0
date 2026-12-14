<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use Gate;
use App\Models\User;
use App\Models\AdRole;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use Illuminate\Http\Request;
use App\Models\AssistanceAnimal;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\Admin\UserResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreUserBussinesRequest;
use App\Models\ActividadEconomica;
use App\Models\ActividadesLimitadasDiscapacidade;

class ActividadesLimitadasController extends Controller
{
    public function index()
    {
        $paises = ActividadesLimitadasDiscapacidade::all()->map(function ($data) {
            return [
                'id'    => $data->id,
                'valor' => $data->nombre
            ];
        });

        return response()->json($paises);
    }

    public function show() {}

    public function store(Request $request)
    {

        $data = new ActividadesLimitadasDiscapacidade();
        $data->nombre = $request->descripcion;
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    { 

        $data = ActividadesLimitadasDiscapacidade::find($request->id);
        $data->nombre = $request->descripcion;
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function destroy($id)
    {
        $data = ActividadesLimitadasDiscapacidade::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }

    public function getAsistenciaAnimal()
    {
        //$data = AssistanceAnimal::all();
        $animales = AssistanceAnimal::all()->map(function ($data) {
            return [
                'id'    => $data->id,
                'valor' => $data->nombre
            ];
        });

        return response()->json($animales);
    }
}
