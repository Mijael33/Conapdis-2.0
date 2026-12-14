<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Pais;
use App\Models\Municipio;

class MunicipioController extends Controller
{

    public function getMunicipiosAll(Request $request)
    {
        $results = DB::table('municipios as p')
            ->select('p.id as id', 'p.nombre as valor', 'x.id as codigoEstado', 'x.nombre as Estado', 's.id as codigoPais', 's.nombre as Pais')
            ->join('estados as x', 'p.estado_id', '=', 'x.id')
            ->join('pais as s', 'x.pais_id', '=', 's.id')
            ->distinct()
            ->get();

        return response()->json($results);
    }

    public function getMunicipiosByStateId($id)
    {
        $results = DB::table('municipios as p')
            ->select('p.id as id', 'p.nombre as valor', 'x.id as codigoEstado', 'x.nombre as Estado', 's.id as codigoPais', 's.nombre as Pais')
            ->join('estados as x', 'p.estado_id', '=', 'x.id')
            ->join('pais as s', 'x.pais_id', '=', 's.id')
            ->distinct()
            ->where('x.id', $id)
            ->get();

        return response()->json($results);
    }

    public function storeMunicipality(Request $request)
    {
        $nombre = $request->input('descripcion') ?? $request->input('nombre');
        $estadoId = $request->input('selecteEstado.id')
            ?? $request->input('estado_id')
            ?? $request->input('tabla.id');

        if (!$nombre || !$estadoId) {
            return response()->json([
                'msg' => 'Debe indicar el municipio y el estado.',
            ], 422);
        }

        $usuario = optional($request->user())->name
            ?? optional($request->user())->email
            ?? optional($request->user())->id
            ?? 'legacy';

        $data = new Municipio();
        $data->nombre = $nombre;
        $data->estado_id = $estadoId;
        $data->created_by = $usuario;
        $data->updated_by = $usuario;
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function updateMunicipality(Request $request)
    {
        $data = Municipio::find($request->id);
        if (!$data) {
            return response()->json([
                'msg' => 'Municipio no encontrado.',
            ], 404);
        }

        $nombre = $request->input('descripcion') ?? $request->input('nombre');
        $estadoId = $request->input('selecteEstado.id')
            ?? $request->input('estado_id')
            ?? $request->input('tabla.id')
            ?? $data->estado_id;

        if (!$nombre || !$estadoId) {
            return response()->json([
                'msg' => 'Debe indicar el municipio y el estado.',
            ], 422);
        }

        $usuario = optional($request->user())->name
            ?? optional($request->user())->email
            ?? optional($request->user())->id
            ?? 'legacy';

        $data->nombre = $nombre;
        $data->estado_id = $estadoId;
        $data->updated_by = $usuario;
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function deleteMunicipality($id)
    {
        $data = Municipio::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
