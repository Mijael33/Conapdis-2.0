<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use Gate;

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

class AnimalesController extends Controller
{
    public function index()
    {
        $animales = AssistanceAnimal::all()->map(function ($AssistanceAnimal) {
            return [
                'id'    => $AssistanceAnimal->id,
                'valor' => $AssistanceAnimal->nombre
            ];
        });

        return response()->json($animales);
    }

    public function show() {}

    public function store(Request $request)
    {
        $data = new AssistanceAnimal();
        $data->nombre = $request->descripcion;
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    {

        $data = AssistanceAnimal::find($request->id);
        $data->nombre = $request->descripcion;
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function destroy($id)
    {
        $data = AssistanceAnimal::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
