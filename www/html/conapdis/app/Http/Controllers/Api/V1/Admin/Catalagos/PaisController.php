<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Pais;
use App\Models\Estado;

class PaisController extends Controller
{
    public function index()
    {
        $paises = Pais::all()->map(function ($pais) {
            return [
                'id'    => $pais->id,
                'valor' => $pais->nombre
            ];
        });

        return response()->json($paises);
    }


    public function store(Request $request)
    {

        $data = new Pais();
        $data->nombre = $request->descripcion;
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    {

        $data = Pais::find($request->id);
        $data->nombre = $request->descripcion;
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function destroy($id)
    {
        $data = Pais::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }

    public function getStatesAll(Request $request)
    {
        $results = DB::table('estados as p')
            ->select('p.id as id', 'p.nombre as valor', 'x.nombre as Pais', 'x.id as codigoPais')
            ->join('pais as x', 'p.pais_id', '=', 'x.id')
            ->whereNull('p.deleted_at')
            ->distinct()
            ->get();
        return response()->json($results);
    }

    public function storeState(Request $request)
    {

        $data = new Estado();
        $data->nombre = $request->descripcion;
        $data->pais_id = $request->tabla['id'];
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function updateState(Request $request)
    {

        $data = Estado::find($request->id);
        $data->nombre = $request->descripcion;
        $data->pais_id = $request->tabla['id'];
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function deleteState($id)
    {
        $data = Estado::find($id);
        if (!$data) {
            return response()->json(['data' => null, 'msg' => 'Registro no encontrado'], 404);
        }

        $tieneMunicipios = DB::table('municipios')->where('estado_id', $id)->exists();
        if ($tieneMunicipios) {
            return response()->json([
                'data' => $data,
                'msg' => 'No se puede eliminar el estado porque tiene municipios asociados.'
            ], 409);
        }

        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro marcado como eliminado.'], 202);
    }
}
