<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use Illuminate\Http\Request;
use App\Models\TiposAfectacion;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;


class TiposAfectacionController extends Controller
{

    public function tiposAfectacionAll()
    {
        $results = DB::table('tipos_afectacion as p')
            ->select('p.id as id', 'p.nombre as valor', 'x.nombre as DiscapacidadGeneral', 'x.id as codigodiscapacidageneral', 'f.nombre as DiscapacidadGlobal', 'f.id as codigodiscapacidaglobal')
            ->leftJoin('tipos_discapacidad_general as x', 'p.tipo_discapacidad_general_id', '=', 'x.id')
            ->leftJoin('tipos_discapacidades as f', 'x.tipo_discapacidad_id', '=', 'f.id')
            ->distinct()
            ->get();

        return response()->json($results);
    }

    public function tipoAfectacionById($id)
    {
        $results = DB::table('tipos_afectacion as p')
            ->select('p.id as id', 'p.nombre as valor', 'x.nombre as DiscapacidadGeneral', 'x.id as codigodiscapacidageneral', 'f.nombre as DiscapacidadGlobal', 'f.id as codigodiscapacidaglobal')
            ->leftJoin('tipos_discapacidad_general as x', 'p.tipo_discapacidad_general_id', '=', 'x.id')
            ->leftJoin('tipos_discapacidades as f', 'x.tipo_discapacidad_id', '=', 'f.id')
            ->distinct()
            ->where('x.id', $id)
            ->get();

        return response()->json($results);
    }

    public function storeAfectacion(Request $request)
    {
        $data = new TiposAfectacion();
        $data->nombre = $request->descripcion;
        $data->tipo_discapacidad_general_id = $request->selecteDiscapacidadGeneral['id'];
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }
    public function updateAfectacion(Request $request)
    {
        $data = TiposAfectacion::find($request->id);
        $data->nombre = $request->descripcion;
        $data->tipo_discapacidad_general_id = $request->selecteDiscapacidadGeneral['id'];
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }
    public function deleteAfectacion($id)
    {
        $data = TiposAfectacion::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
