<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use App\Models\Sectore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class SectorController extends Controller
{

    public function getSectorAll(Request $request)
    {
        $results = DB::table('sectores as p')
            ->select('p.id as id', 'p.nombre as valor', 'x.id as codigoParroquia', 'x.nombre as Parroquia', 's.id as codigoMunicipio', 's.nombre as Municipio', 'e.id as codigoEstado', 'e.nombre as Estado', 'f.id as codigoPais', 'f.nombre as Pais')
            ->leftJoin('parroquias as x', 'p.parroquia_id', '=', 'x.id') // Assuming foreign key is 'parroquia_id'
            ->leftJoin('municipios as s', 'x.municipio_id', '=', 's.id')
            ->leftJoin('estados as e', 's.estado_id', '=', 'e.id')
            ->leftJoin('pais as f', 'e.pais_id', '=', 'f.id')
            ->distinct()
            ->get();

        return response()->json($results);
    }

    public function getSectorByParisheId($id)
    {
        $results = DB::table('sectores as p')
            ->select('p.id as id', 'p.nombre as valor', 'x.id as codigoParroquia', 'x.nombre as Parroquia', 's.id as codigoMunicipio', 's.nombre as Municipio', 'e.id as codigoEstado', 'e.nombre as Estado', 'f.id as codigoPais', 'f.nombre as Pais')
            ->leftJoin('parroquias as x', 'p.parroquia_id', '=', 'x.id') // Assuming foreign key is 'parroquia_id'
            ->leftJoin('municipios as s', 'x.municipio_id', '=', 's.id')
            ->leftJoin('estados as e', 's.estado_id', '=', 'e.id')
            ->leftJoin('pais as f', 'e.pais_id', '=', 'f.id')
            ->distinct()
            ->where('x.id', $id)
            ->get();

        return response()->json($results);
    }

    public function storeSector(Request $request)
    {

        $data = new Sectore();
        $data->nombre = $request->descripcion;
        $data->estado_id = $request->selecteEstado['id'];
        $data->municipio_id = $request->selecteMunicipio['id'];
        $data->parroquia_id = $request->selecteParroquia['id'];
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function updateSector(Request $request)
    {
        $data = Sectore::find($request->id);
        $data->nombre = $request->descripcion;
        $data->estado_id = $request->selecteEstado['id'];
        $data->municipio_id = $request->selecteMunicipio['id'];
        $data->parroquia_id = $request->selecteParroquia['id'];
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function deleteSector($id)
    {
        $data = Sectore::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
