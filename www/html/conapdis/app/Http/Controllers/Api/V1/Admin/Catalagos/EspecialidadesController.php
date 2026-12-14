<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Especialidade;

class EspecialidadesController extends Controller
{
    public function index()
    {
        $especialidades = Especialidade::all()->map(function ($especialidade) {
            return [
                'id'    => $especialidade->id,
                'valor' => $especialidade->nombre
            ];
        });

        return response()->json($especialidades);
    }

    public function show() {}

    public function store(Request $request)
    {

        $data = new Especialidade();
        $data->nombre = $request->descripcion;
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    {

        $data = Especialidade::find($request->id);
        $data->nombre = $request->descripcion;
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function destroy($id)
    {
        $data = Especialidade::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }

    public function getSpecialtiesAll(Request $request)
    {
        $results = DB::table('especialidades as p')
            ->select('p.id as id', 'p.nombre as valor', 'a.nombre as Grado', 'a.id as codigoGradoInstruccion')
            ->join('grados_instrucciones as a', 'p.grados_instruccion_id', '=', 'a.id')
            ->orderBy('p.nombre')
            ->get();
        return response()->json($results);
    }

    public function getDegreesInstruction(Request $request)
    {
        $results = DB::table('grados_instrucciones as p')
            ->select('p.id as id', 'p.nombre as valor')
            ->orderBy('p.id')
            ->get();
        return response()->json($results);
    }

    public function getSpecialtiesByGradeId($id)
    {
        $results = DB::table('especialidades as p')
            ->select('p.id as id', 'p.nombre as valor', 'a.id as codigoGradoInstruccion')
            ->join('grados_instrucciones as a', 'p.grados_instruccion_id', '=', 'a.id')
            ->where('a.id', $id)
            ->orderBy('p.nombre')
            ->get();
        return response()->json($results);
    }

    public function storeMencion(Request $request)
    {

        $data = new Especialidade();
        $data->nombre = $request->descripcion;
        $data->grados_instruccion_id = $request->tabla['id'];
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function updateMencion(Request $request)
    {

        $data = Especialidade::find($request->id);
        $data->nombre = $request->descripcion;
        $data->grados_instruccion_id = $request->tabla['id'];
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function deleteMencion($id)
    {
        $data = Especialidade::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
