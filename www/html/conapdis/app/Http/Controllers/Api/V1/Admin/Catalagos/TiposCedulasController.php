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
use App\Models\TiposCedula;
use Illuminate\Database\QueryException;

class TiposCedulasController extends Controller
{
    public function index()
    {
        $paises = TiposCedula::all()->map(function ($data) {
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
        $data = new TiposCedula();
        $data->nombre = $request->descripcion;
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    {

        $data = TiposCedula::find($request->id);
        $data->nombre = $request->descripcion;
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function destroy($id)
    {
        $data = TiposCedula::find($id);

        if (! $data) {
            return response()->json(['msg' => 'Registro no encontrado'], Response::HTTP_NOT_FOUND);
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
