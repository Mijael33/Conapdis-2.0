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
use App\Models\Motivoreimpresion;

class MotivoReimpresionController extends Controller
{
    public function index()
    {
        $motivoreimpresiones = Motivoreimpresion::all()->map(function ($motivoreimpresion) {
            return [
                'id'    => $motivoreimpresion->id,
                'valor' => $motivoreimpresion->nombre
            ];
        });

        return response()->json($motivoreimpresiones);
    }

    public function store(Request $request)
    {
        $data = new Motivoreimpresion();
        $data->nombre = $request->descripcion;
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }


    public function update(Request $request)
    {
        $data = Motivoreimpresion::find($request->id);
        $data->nombre = $request->descripcion;
        $data->update();
        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function show($id)
    {
        $motivoreimpresion = Motivoreimpresion::find($id);
        if (!$motivoreimpresion) {
            return response()->json(['msg' => 'No encontrado'], 404);
        }
        return response()->json([
            'id' => $motivoreimpresion->id,
            'valor' => $motivoreimpresion->nombre
        ]);
    }

    public function destroy($id)
    {
        $data = Motivoreimpresion::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
