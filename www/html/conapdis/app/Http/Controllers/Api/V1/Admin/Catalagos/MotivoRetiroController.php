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
use App\Models\MotivoRetiro;

class MotivoRetiroController extends Controller
{
    public function index()
    {
        $MotivoRetiros = MotivoRetiro::all()->map(function ($MotivoRetiro) {
            return [
                'id'    => $MotivoRetiro->id,
                'valor' => $MotivoRetiro->nombre
            ];
        });

        return response()->json($MotivoRetiros);
    }

    public function store(Request $request)
    {
        $data = new MotivoRetiro();
        $data->nombre = $request->descripcion;
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    {

        $data = MotivoRetiro::find($request->id);
        $data->nombre = $request->descripcion;
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function show($id)
    {
        $data = MotivoRetiro::find($id);
        if (!$data) {
            return response()->json(['error' => 'Registro no encontrado'], 404);
        }
        return response()->json([
            'id' => $data->id,
            'valor' => $data->nombre
        ]);
    }

    public function destroy($id)
    {
        $data = MotivoRetiro::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
