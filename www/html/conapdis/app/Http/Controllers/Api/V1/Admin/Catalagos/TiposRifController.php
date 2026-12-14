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
use App\Models\TiposRif;
use Illuminate\Database\QueryException;

class TiposRifController extends Controller
{
    public function index()
    {
        $paises = TiposRif::all()->map(function ($pais) {
            return [
                'id'    => $pais->id,
                'valor' => $pais->nombre
            ];
        });

        return response()->json($paises);
    }

    public function store(Request $request)
    {
        $data = new TiposRif();
        $data->nombre = $request->descripcion;
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    {

        $data = TiposRif::find($request->id);
        $data->nombre = $request->descripcion;
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function destroy($id)
    {
        $data = TiposRif::find($id);

        if (! $data) {
            return response()->json(['msg' => 'Registro no encontrado'], Response::HTTP_NOT_FOUND);
        }

        if ($data->empresas()->exists()) {
            return response()->json([
                'msg' => 'No puede eliminar un registro que esta relacionado o esta siendo usado'
            ], Response::HTTP_CONFLICT);
        }

        try {
            $data->delete();
        } catch (QueryException $exception) {
            return response()->json([
                'msg' => 'No puede eliminar un registro que esta relacionado o esta siendo usado'
            ], Response::HTTP_CONFLICT);
        }

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
