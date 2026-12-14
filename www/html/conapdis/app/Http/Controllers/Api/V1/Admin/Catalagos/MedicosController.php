<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use App\Models\Medico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class MedicosController extends Controller
{

    public function getMedicosAll(Request $request)
    {
        $results = DB::table('medicos as p')
            ->select('p.id as id', 'p.nombres as Nombres', 'p.apellidos as Apellidos', 'p.numero_registro_medico as registroMedico')
            ->where('p.estatus', '!=', '3')
            ->distinct()
            ->get();

        return response()->json($results);
    }

    public function getMedicos(Request $request)
    {
        // Usar id para md-select con trackBy: '$value.id', y text para mostrar el nombre
        $sql = "SELECT DISTINCT 
                    p.id as id,
                    CONCAT(p.nombres,' ',p.apellidos) as text
                FROM medicos p 
                WHERE p.estatus != '3'
                ORDER BY p.nombres, p.apellidos";
                
        $medicos = DB::select($sql);
        return response()->json($medicos);
    }

    public function getMedicoById($id)
    {
        $results = DB::table('medicos as p')
            ->select([
                'a.id as tiposCedulaId',
                'p.cedula',
                'p.nombres',
                'p.apellidos',
                'p.numero_registro_medico as numeroRegistroMedico',
                'b.id as nacionalidadId',
                'c.id as especialidadesMedicaId',
                'd.id as hospitalId',
                'f.id as estadoId',
            ])
            ->leftJoin('tipos_cedulas as a', 'a.id', '=', 'p.tipos_cedula_id')
            ->leftJoin('nacionalidades as b', 'b.id', '=', 'p.nacionalidad_id')
            ->leftJoin('especialidades_medicas as c', 'c.id', '=', 'p.especialidades_medica_id')
            ->leftJoin('hospitales as d', 'd.id', '=', 'p.hospital_id')
            ->leftJoin('estados as f', 'f.id', '=', 'p.estado_id')
            ->where('p.id', '=', $id)
            ->first();

        return response()->json($results);
    }
    public function getBusineByIdentityCard()
    {
        $results = DB::table('tipos_cedulas as p')
            ->select('p.id as id', 'p.nombre as valor')
            ->where('p.nombre', '<>', 'Menor de Edad')
            ->orderBy('p.nombre')
            ->distinct()
            ->get();
        return response()->json($results);
    }
    public function getNacionalidades()
    {
        $results = DB::table('nacionalidades as p')
            ->select('p.id as id', 'p.nombre as valor')
            ->distinct()
            ->get();
        return response()->json($results);
    }
    public function getSpecialistMedical()
    {
        $results = DB::table('especialidades_medicas as em')
            ->select('em.id as id', 'em.nombre as valor')
            ->distinct()
            ->get();
        return response()->json($results);
    }
    public function getHospital()
    {
        $results = DB::table('hospitales as p')
            ->select('p.id as id', 'p.nombre as valor', 'a.nombre as Estado', 'a.id as idEstado')
            ->leftJoin('estados as a', 'p.estado_id', '=', 'a.id')
            ->distinct()
            ->get();
        return response()->json($results);
    }

    public function getMedicalByCedula($cedula)
    {

        $results = DB::table('medicos as p')
            ->select('p.id as id', 'p.nombres as Nombres', 'p.numero_registro_medico as registromedico')
            ->distinct()
            ->where('p.cedula', $cedula)
            ->get();

        return response()->json($results);
    }

    public function getMedicoBySearch($search)
    {

        $results = DB::table('medicos as p')
            ->select('p.id as id', 'p.cedula as Cedula', 'p.nombres as Nombres', 'p.apellidos as Apellidos', 'p.numero_registro_medico as registroMedico')
            ->where('p.nombres', 'like', '%' . $search . '%')
            ->orWhere('p.cedula', 'like', '%' . $search . '%')
            ->orWhere('p.apellidos', 'like', '%' . $search . '%')
            ->where('p.estatus', '!=', '3')
            ->get();
        return response()->json($results);
    }

    public function registroMedico()
    {
        $medicos = DB::table('medicos as p')
            ->select('p.numero_registro_medico as value', DB::raw('CONCAT(p.nombres, " ", p.apellidos) as text'))
            ->orderBy('p.numero_registro_medico')
            ->distinct()
            ->get();

        return response()->json($medicos);
    }

    public function storeMedico(Request $request)
    {

        $data                           = new Medico();
        $data->nombres                  = $request->nombres;
        $data->apellidos                = $request->apellidos;
        $data->cedula                   = $request->cedula;
        $data->numero_registro_medico   = $request->registromedico;
        $data->nacionalidad_id          = $request->nacionalidad['id'];
        $data->especialidades_medica_id = $request->especialidad['id'];
        $data->hospital_id              = $request->hospital['id'];
        $data->estado_id                = $request->estado['id'];
        $data->estatus                  = '1';
        $data->tipos_cedula_id          = $request->tipocedula['id'];
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function updateMedico(Request $request)
    {

        $data                           = Medico::find($request->id);
        $data->nombres                  = $request->nombres;
        $data->apellidos                = $request->apellidos;
        $data->cedula                   = $request->cedula;
        $data->numero_registro_medico   = $request->registromedico;
        $data->nacionalidad_id          = $request->nacionalidad['id'];
        $data->especialidades_medica_id = $request->especialidad['id'];
        $data->hospital_id              = $request->hospital['id'];
        $data->estado_id                = $request->estado['id'];
        $data->estatus                  = $request->estatus;
        $data->tipos_cedula_id          = $request->tipocedula['id'];
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function deleteMedico($id)
    {
        $data = Medico::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
