<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use App\Models\Pais;
use App\Models\Municipio;
use App\Models\Parroquia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ParroquiaController extends Controller
{

    public function getParishesAll(Request $request)
    {
        $results = DB::table('parroquias as p')
            ->select('p.id as id', 'p.nombre as valor', 'x.id as codigoMunicipio', 'x.nombre as Municipio', 'e.id as codigoEstado', 'e.nombre as Estado', 'f.id as codigoPais', 'f.nombre as Pais')
            ->leftJoin('municipios as x', 'p.municipio_id', '=', 'x.id') // Assuming foreign key is 'municipio_id'
            ->leftJoin('estados as e', 'x.estado_id', '=', 'e.id')
            ->leftJoin('pais as f', 'e.pais_id', '=', 'f.id')
            ->distinct()
            ->get();

        return response()->json($results);
    }

    public function getParishesByMunicipalityId($id)
    {
        $results = DB::table('parroquias as p')
            ->select('p.id as id', 'p.nombre as valor', 'x.id as codigoMunicipio', 'x.nombre as Municipio', 'e.id as codigoEstado', 'e.nombre as Estado', 'f.id as codigoPais', 'f.nombre as Pais')
            ->leftJoin('municipios as x', 'p.municipio_id', '=', 'x.id') // Assuming foreign key is 'municipio_id'
            ->leftJoin('estados as e', 'x.estado_id', '=', 'e.id')
            ->leftJoin('pais as f', 'e.pais_id', '=', 'f.id')
            ->distinct()
            ->where('x.id', $id)
            ->get();

        return response()->json($results);
    }

    public function storeParishes(Request $request)
    {

        $data = new Parroquia();
        $data->nombre = $request->descripcion;
        $data->estado_id = $request->selecteEstado['id'];
        $data->municipio_id = $request->selecteMunicipio['id'];
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function updateParishes(Request $request)
    {

        $data = Parroquia::find($request->id);
        $data->nombre = $request->descripcion;
        $data->estado_id = $request->selecteEstado['id'];
        $data->municipio_id = $request->selecteMunicipio['id'];
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function deleteParishes($id)
    {
        $data = Parroquia::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
