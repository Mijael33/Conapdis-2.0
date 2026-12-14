<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\Localizacion;

class LocalizacionController extends Controller
{
    public function index()
    {
        $paises = Localizacion::all()->map(function ($localizacion) {
            return [
                'id'    => $localizacion->id,
                'valor' => $localizacion->nombre
            ];
        });

        return response()->json($paises);
    }

    public function show(Request $request)
    {
        /* $tiposDiscapacidad = TiposDiscapacidad::find($request->id);
        if (!$tiposDiscapacidad) { */
    }

    public function store(Request $request)
    {
        $data = new Localizacion();
        $data->nombre = $request->descripcion;
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    {

        $data = Localizacion::find($request->id);
        $data->nombre = $request->descripcion;
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function destroy($id)
    {
        $data = Localizacion::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }

    public function getLocationAll()
    {

        $results = DB::table('localizacion as p')
            ->select('p.id as id', 'p.nombre as valor', 'x.nombre as DiscapacidadGeneral', 'x.id as codigodiscapacidageneral', 'f.nombre as DiscapacidadGlobal', 'f.id as codigodiscapacidaglobal')
            ->leftJoin('tipos_discapacidad_general as x', 'p.discapacidad_general_id', '=', 'x.id')
            ->leftJoin('tipos_discapacidades as f', 'x.tipo_discapacidad_id', '=', 'f.id')
            ->distinct()
            ->get();

        return response()->json($results);
    }

    public function getLocationById($id)
    {
        $results = DB::table('localizacion as p')
            ->select('p.id as id', 'p.nombre as valor', 'x.nombre as DiscapacidadGeneral', 'x.id as codigodiscapacidageneral', 'f.nombre as DiscapacidadGlobal', 'f.id as codigodiscapacidaglobal')
            ->leftJoin('tipos_discapacidad_general as x', 'p.discapacidad_general_id', '=', 'x.id')
            ->leftJoin('tipos_discapacidades as f', 'x.tipo_discapacidad_id', '=', 'f.id')
            ->distinct()
            ->where('x.id', $id)
            ->get();

        return response()->json($results);
    }

    public function storeLocation(Request $request)
    {

        $data = new Localizacion();
        $data->nombre = $request->descripcion;
        $data->discapacidad_general_id = $request->selecteDiscapacidadGeneral['id'];
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }
    public function updateLocation(Request $request)
    {
        $data = Localizacion::find($request->id);
        $data->nombre = $request->descripcion;
        $data->discapacidad_general_id = $request->selecteDiscapacidadGeneral['id'];
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }
    public function deleteLocation($id)
    {
        $data = Localizacion::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
