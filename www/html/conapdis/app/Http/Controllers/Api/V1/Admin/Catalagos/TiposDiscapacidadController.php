<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use Gate;
use App\Models\User;
use App\Models\AdRole;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use Illuminate\Http\Request;
use App\Models\TiposAfectacion;
use App\Models\TiposDiscapacidad;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\TiposDiscapacidadGeneral;
use App\Http\Resources\Admin\UserResource;
use App\Models\TiposDiscapacidadEspecifica;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreUserBussinesRequest;

class TiposDiscapacidadController extends Controller
{
    public function index()
    {
        $paises = TiposDiscapacidad::all()->map(function ($pais) {
            return [
                'id'    => $pais->id,
                'valor' => $pais->nombre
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
        $data = new TiposDiscapacidad();
        $data->nombre = $request->descripcion;
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    {

        $data = TiposDiscapacidad::find($request->id);
        if (!$data) {
            return response()->json(['msg' => 'Registro no encontrado'], 404);
        }
        $data->nombre = $request->descripcion;
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function destroy($id)
    {
        $data = TiposDiscapacidad::find($id);
        if (!$data) {
            return response()->json(['msg' => 'Registro no encontrado'], 404);
        }
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }

    public function tipoDiscapacidadAll()
    {
        $resultados = DB::table('tipos_discapacidad_general as p')
            ->join('tipos_discapacidades as x', 'p.tipo_discapacidad_id', '=', 'x.id') // Ajusta el nombre de la foreign key si es diferente
            ->select('p.id as id', 'p.nombre as valor', 'x.nombre as TipoDiscapacidadGlobal', 'x.id as codigodiscapacidadglobal')
            ->distinct()
            ->orderBy('x.nombre')
            ->get();

        return response()->json($resultados);
    }

    public function tipoDiscapacidadById($id)
    {

        $resultados = DB::table('tipos_discapacidad_general as p')
            ->join('tipos_discapacidades as x', 'p.tipo_discapacidad_id', '=', 'x.id') // Ajusta el nombre de la foreign key si es diferente
            ->select('p.id as id', 'p.nombre as valor', 'x.nombre as TipoDiscapacidadGlobal', 'x.id as codigodiscapacidadglobal')
            ->distinct()
            ->orderBy('x.nombre')
            ->where('x.id', $id)
            ->get();

        return response()->json($resultados);
    }

    public function storeDiscGeneral(Request $request)
    {

        $data = new TiposDiscapacidadGeneral();
        $data->nombre = $request->descripcion;
        $data->tipo_discapacidad_id = $request->tabla['id'];
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function updateDiscGeneral(Request $request)
    {

    //return  response()->json($request->all());

        $data = TiposDiscapacidadGeneral::find($request->id);
        if (!$data) {
            return response()->json(['msg' => 'Registro no encontrado'], 404);
        }
        $data->nombre = $request->descripcion;
        $data->tipo_discapacidad_id = $request->tabla['id'];
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function deleteGeneral($id)
    {
        $data = TiposDiscapacidadGeneral::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }

    public function tipoDiscapacidadEspecificAll()
    {
        $results = DB::table('tipos_discapacidad_especifica as p')
            ->select('p.id as id', 'p.nombre as valor', 'x.nombre as DiscapacidadGeneral', 'x.id as codigodiscapacidageneral', 'f.nombre as DiscapacidadGlobal', 'f.id as codigodiscapacidaglobal')
            ->leftJoin('tipos_discapacidad_general as x', 'p.tipo_discapacidad_general_id', '=', 'x.id')
            ->leftJoin('tipos_discapacidades as f', 'x.tipo_discapacidad_id', '=', 'f.id')
            ->distinct()
            ->get();

        return response()->json($results);
    }

    public function tipoDiscapacidadEspecificById($id)
    {
        $results = DB::table('tipos_discapacidad_especifica as p')
            ->select('p.id as id', 'p.nombre as valor', 'x.nombre as DiscapacidadGeneral', 'x.id as codigodiscapacidageneral', 'f.nombre as DiscapacidadGlobal', 'f.id as codigodiscapacidaglobal')
            ->leftJoin('tipos_discapacidad_general as x', 'p.tipo_discapacidad_general_id', '=', 'x.id')
            ->leftJoin('tipos_discapacidades as f', 'x.tipo_discapacidad_id', '=', 'f.id')
            ->distinct()
            ->where('x.id', $id)
            ->get();

        return response()->json($results);
    }

    public function storeDiscSpecific(Request $request)
    {
        $data = new TiposDiscapacidadEspecifica();
        $data->nombre = $request->descripcion;
        
        if (isset($request->selecteDiscapacidadGeneral['id']) && !empty($request->selecteDiscapacidadGeneral['id'])) {
            $data->tipo_discapacidad_general_id = $request->selecteDiscapacidadGeneral['id'];
        } elseif (isset($request->tabla['id']) && !empty($request->tabla['id'])) {
            $data->tipo_discapacidad_general_id = $request->tabla['id'];
        } else {
            return response()->json(['msg' => 'ID de discapacidad general no proporcionado'], 400);
        }
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }
    public function updateDiscSpecific(Request $request)
    {
        $data = TiposDiscapacidadEspecifica::find($request->id);
        $data->nombre = $request->descripcion;
        $data->tipo_discapacidad_general_id = $request->tabla['id'];
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }
    public function deleteSpecific($id)
    {
        $data = TiposDiscapacidadEspecifica::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }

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
