<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\TiposJornada;

class TiposJornadasController extends Controller
{
    public function index()
    {
        $paises = TiposJornada::all()->map(function ($pais) {
            return [
                'id'    => $pais->id,
                'valor' => $pais->nombre
            ];
        });

        return response()->json($paises);
    }

    public function show() {}
    public function store(Request $request)
    {
        $data = new TiposJornada();
        $data->nombre = $request->descripcion;
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    {

        $data = TiposJornada::find($request->id);
        $data->nombre = $request->descripcion;
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function destroy($id)
    {
        $data = TiposJornada::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }

    public function getTiposJornadas()
    {
        $results = DB::table('tipos_jornadas as p')
            ->select('p.id as id', 'p.nombre as valor')
            ->get();

        return response()->json($results);
    }
}
