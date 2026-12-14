<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CausasDiscapacidadEspecifica;
use App\Models\CausasDiscapacidad;
use Illuminate\Support\Facades\DB;

class CausasDiscapacidadController extends Controller
{
    public function index()
    {
        $paises = CausasDiscapacidad::all()->map(function ($pais) {
            return [
                'id'    => $pais->id,
                'valor' => $pais->nombre
            ];
        });

        return response()->json($paises);
    }

    public function store(Request $request)
    {
        $data = new CausasDiscapacidad();
        $data->nombre = $request->descripcion;
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    {

        $data = CausasDiscapacidad::find($request->id);
        $data->nombre = $request->descripcion;
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function destroy($id)
    {
        $data = CausasDiscapacidad::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }

    public function getCausaspecificAll()
    {
        $results = DB::table('causas_discapacidad_especifica as p')
            ->select('p.id as id', 'p.nombre as valor', 'x.nombre as CausasDiscapacidad', 'x.id as codigocausa')
            ->leftJoin('causas_discapacidad as x', 'p.causa_discapacidad_id', '=', 'x.id')
            ->get();

        return response()->json($results);
    }

    public function getCausaspecificByCausaId($id)
    {
        $results = DB::table('causas_discapacidad_especifica as p')
            ->select('p.id as id', 'p.nombre as valor', 'x.nombre as CausasDiscapacidad', 'x.id as codigocausa')
            ->leftJoin('causas_discapacidad as x', 'p.causa_discapacidad_id', '=', 'x.id')
            ->where('x.id', $id)
            ->get();

        return response()->json($results);
    }

    // se copio este metodo por que fallo el nombre para evitar que se llame en otro contexo
    public function getCausaspecificById($id)
    {
        $results = DB::table('causas_discapacidad_especifica as p')
            ->select('p.id as id', 'p.nombre as valor', 'x.nombre as CausasDiscapacidad', 'x.id as codigocausa')
            ->leftJoin('causas_discapacidad as x', 'p.causa_discapacidad_id', '=', 'x.id')
            ->where('x.id', $id)
            ->get();

        return response()->json($results);
    }

    public function getCausasDiscGeneral()
    {
        $results = DB::table('causas_discapacidad as p')
            ->select('p.id as id', 'p.nombre as valor')
            ->orderBy('p.nombre')
            ->get();
        return response()->json($results);
    }

    public function storeSpecific(Request $request)
    {

        $data = new CausasDiscapacidadEspecifica();
        $data->nombre = $request->descripcion;
        $data->causa_discapacidad_id = $request->tabla['id'];
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function updateSpecific(Request $request)
    {

        $data = CausasDiscapacidadEspecifica::find($request->id);
        $data->nombre = $request->descripcion;
        $data->causa_discapacidad_id = $request->tabla['id'];
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function deleteSpecific($id)
    {
        $data = CausasDiscapacidadEspecifica::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
