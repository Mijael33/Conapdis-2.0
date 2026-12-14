<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use App\Models\UnidadRegistro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class UnidadRegistroController extends Controller
{
    public function getUnidadRegistroAll(Request $request)
    {
        $results = DB::table('unidad_registros as ur')
            ->select(
                'ur.id as id',
                'ur.nombre as valor',
                'p.id as codigoParroquia',
                'p.nombre as Parroquia',
                'm.id as codigoMunicipio',
                'm.nombre as Municipio',
                'e.id as codigoEstado',
                'e.nombre as Estado',
                'pa.id as codigoPais',
                'pa.nombre as Pais'
            )
            ->leftJoin('parroquias as p', 'ur.parroquia_id', '=', 'p.id')
            ->leftJoin('municipios as m', 'p.municipio_id', '=', 'm.id')
            ->leftJoin('estados as e', 'm.estado_id', '=', 'e.id')
            ->leftJoin('pais as pa', 'e.pais_id', '=', 'pa.id')
            ->distinct()
            ->get();

        return response()->json($results);
    }

    public function getUnidadRegistroByParisheId($id)
    {
        $results = DB::table('unidad_registros as ur')
            ->select(
                'ur.id as id',
                'ur.nombre as valor',
                'p.id as codigoParroquia',
                'p.nombre as Parroquia',
                'm.id as codigoMunicipio',
                'm.nombre as Municipio',
                'e.id as codigoEstado',
                'e.nombre as Estado',
                'pa.id as codigoPais',
                'pa.nombre as Pais'
            )
            ->leftJoin('parroquias as p', 'ur.parroquia_id', '=', 'p.id')
            ->leftJoin('municipios as m', 'p.municipio_id', '=', 'm.id')
            ->leftJoin('estados as e', 'm.estado_id', '=', 'e.id')
            ->leftJoin('pais as pa', 'e.pais_id', '=', 'pa.id')
            ->where('p.id', $id)
            ->distinct()
            ->get();

        return response()->json($results);
    }

    public function storeUnidadRegistro(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'selecteEstado.id' => 'required|integer',
            'selecteMunicipio.id' => 'required|integer',
            'selecteParroquia.id' => 'required|integer',
        ]);

        $data = new UnidadRegistro();
        $data->nombre = $request->descripcion;
        $data->estado_id = $request->selecteEstado['id'];
        $data->municipio_id = $request->selecteMunicipio['id'];
        $data->parroquia_id = $request->selecteParroquia['id'];
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function updateUnidadRegistro(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'descripcion' => 'required|string|max:255',
            'selecteEstado.id' => 'required|integer',
            'selecteMunicipio.id' => 'required|integer',
            'selecteParroquia.id' => 'required|integer',
        ]);

        $data = UnidadRegistro::findOrFail($request->id);
        $data->nombre = $request->descripcion;
        $data->estado_id = $request->selecteEstado['id'];
        $data->municipio_id = $request->selecteMunicipio['id'];
        $data->parroquia_id = $request->selecteParroquia['id'];
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function deleteUnidadRegistro($id)
    {
        $data = UnidadRegistro::findOrFail($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }
}


