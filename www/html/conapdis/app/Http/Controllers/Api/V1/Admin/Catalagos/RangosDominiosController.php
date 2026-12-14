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
use App\Models\RangosDominio;

class RangosDominiosController extends Controller
{
    public function index()
    {
        $paises = RangosDominio::all()->map(function ($pais) {
            return [
                'id'    => $pais->id,
                'valor' => $pais->nombre
            ];
        });

        return response()->json($paises);
    }

    public function show($id)
    {
        $data = RangosDominio::find($id);
        
        if (!$data) {
            return response()->json(['error' => 'Registro no encontrado'], 404);
        }

        return response()->json([
            'id'    => $data->id,
            'valor' => $data->nombre
        ]);
    }

    public function store(Request $request)
    {
        $data = new RangosDominio();
        $data->nombre = $request->descripcion;
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    {

        $data = RangosDominio::find($request->id);
        $data->nombre = $request->descripcion;
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function destroy($id)
    {
        $data = RangosDominio::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
