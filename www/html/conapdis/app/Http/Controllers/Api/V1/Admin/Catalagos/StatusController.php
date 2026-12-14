<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use Gate;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\Admin\CatalogosResource;
use Symfony\Component\HttpFoundation\Response;
use App\Models\AdStatus;

class StatusController extends Controller
{
    public function index()
    {
        $paises = AdStatus::all()->map(function ($pais) {
            return [
                'id'    => $pais->id,
                'valor' => $pais->es_descripcion
            ];
        });

        return response()->json($paises);
    }


    public function store(Request $request)
    {

        $status = new AdStatus();
        $status->es_descripcion = $request->descripcion;
        $status->save();

        return response()->json(['data' => $status, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    {

        $status = AdStatus::find($request->id);
        $status->es_descripcion = $request->descripcion;
        $status->update();

        return response()->json(['data' => $status, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function destroy($id)
    {
        $status = AdStatus::find($id);
        $status->delete();

        return response()->json(['data' => $status, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
