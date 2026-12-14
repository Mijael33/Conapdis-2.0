<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Gate;
use App\Models\Ofert;
use App\Models\Period;
use App\Models\Position;
use App\Models\Workshop;
use App\Models\Statement;
use App\Exports\UsersExport;
use Illuminate\Http\Request;
use App\Models\TrainingContent;
use App\Models\TrainingRequest;
use App\Models\GformWorkshop;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ActividadEconomica;
use App\Models\EvaluationTraining;
use Illuminate\Support\Facades\DB;
use App\Models\RequirementTraining;
use App\Models\TrainingAttendances;
use App\Http\Controllers\Controller;
use App\Models\FormationRequirement;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\StorePositionRequest;
use App\Http\Requests\UpdatePositionRequest;
use App\Http\Resources\Admin\PositionResource;
use Symfony\Component\HttpFoundation\Response;






class TrainingRequestApiController extends Controller
{
 

    public function getWorkshops()
    {
        $workshops = GformWorkshop::with('coordinationWorkshop')->get();
        return response()->json($workshops);
    }

    public function saveRequest(Request $request)
    {

        /* $data = $request->except('arrayRequirement');
        $trainingrequest = TrainingRequest::create($data);
        return response()->json($trainingrequest); */
        // Guardar los datos principales de la solicitud
        $data = $request->except('arrayRequirement');
        $trainingRequest = TrainingRequest::create($data);

        // Obtener los IDs de los requerimientos
        $requirementIds = $request->arrayRequirement;
        foreach ($requirementIds as $idtraining) {
            $requirement = new FormationRequirement();
            $requirement->gform_training_request_id = $trainingRequest->id;
            $requirement->gform_requirement_id = $idtraining;
            $requirement->save();
        }

        // Asociar los requerimientos a la solicitud utilizando la tabla pivote
        //$trainingRequest->requirements()->sync($requirementIds);

        return response()->json($trainingRequest);
    }

       /**
     * Actualiza una solicitud de formación existente.
     */
    public function updateRequest(Request $request)
    {
        // Buscar la solicitud existente
        $id = $request->input('id');
        $data = $request->except(['requirements']);
        $trainingRequest = TrainingRequest::find($id);
        if (!$trainingRequest) {
            return response()->json(['message' => 'Solicitud no encontrada'], 404);
        }

        // Actualizar los datos principales
        $trainingRequest->update($data);

        // Actualizar requerimientos asociados (tabla pivote)
        if ($request->has('requirements')) {
            // Eliminar requerimientos anteriores
            FormationRequirement::where('gform_training_request_id', $id)->delete();
            // Agregar los nuevos requerimientos
            foreach ($request->requirements as $reqId) {
                $requirement = new FormationRequirement();
                $requirement->gform_training_request_id = $id;
                $requirement->gform_requirement_id = $reqId;
                $requirement->save();
            }
        }

        return response()->json(['message' => 'Solicitud actualizada correctamente', 'data' => $trainingRequest]);
    }

    public function getRequestAll($id)
    {
        $trainig = TrainingRequest::with('workshop.coordinationWorkshop', 'attendances')->where('empresa_id', $id)->get();
        return response()->json($trainig);
    }

    public function getRequestById($id)
    {
        $trainingrequest = TrainingRequest::with('state', 'municipality', 'parishe', 'workshop.coordinationWorkshop')->where('id', $id)->first();
        $requirement = FormationRequirement::where('gform_training_request_id', $id)->get();

        return response()->json(['data' => $trainingrequest, 'requirements' => $requirement]);
    }

    public function getTypeRif()
    {

        $typeRif = DB::table('tipos_rif')
        ->select('id', 'nombre')
        ->whereNull('deleted_at')
        ->get();

        return response()->json($typeRif);
    }

    public function getTypeDocument()
    {

        $typeDocument = DB::table('tipos_cedulas')
        ->select('id', 'nombre')
        ->whereNull('deleted_at')
        ->get();

        return response()->json($typeDocument);
    }

    public function getSearchFilter(Request $request)
    {
        $filter = DB::table('personas_discapacidades as pd')
            ->where('estado_id', $request->state_id)
            ->where('municipio_id', $request->municipality_id)
            ->where('sexo_id', $request->sexo_id)
            ->whereBetween('fecha_registro', [$request->fecha_desde, $request->fecha_hasta])
            ->select('pd.id', 'pd.cedula', 'pd.nombres', 'pd.apellidos')
            ->get();
        return response()->json($filter);
    }

    public function getSearchBussines(Request $request)
    {
        $filter = DB::table('empresas as em')
            ->where('estado_id', $request->state_id)
            ->where('municipio_id', $request->municipality_id)
            ->whereBetween('fecha_registro', [$request->fecha_desde, $request->fecha_hasta])
            ->select('em.id', 'em.nombre', 'em.rif')
            ->get();
        return response()->json($filter);
    }


    public function getPostulantesByOfert($id)
    {

        $sql = "SELECT
                    tbl_postula_pcd.cedula_postula_pcd,
                    tbl_postula_pcd.nombres_postula_pcd,
                    tbl_postula_pcd.apellidos_postula_pcd,
                    tbl_postula_profesion.desc_profesion_postula,
                    tbl_postula_grado_instruccion.desc_grado_instruccion_postula,
                    sexos.nombre as sexo, 
                    tbl_postula_oferta_pcd.id_pcd_postula_pcd,
                    tbl_postula_oferta_pcd.fecha_postula_oferta_pcd,
                    tbl_postula_oferta_pcd.status_postula_oferta_pcd,
                    tbl_postula_oferta_pcd.fecha_cita_oferta_pcd,
                    tbl_postula_oferta_pcd.hora_cita_oferta_pcd,
                    tbl_postula_oferta_pcd.contacto_cita_oferta_pcd,
                    tbl_postula_oferta_pcd.telefono_cita_oferta_pcd,
                    tbl_postula_oferta_pcd.gestion_cita_oferta_pcd,
                    tbl_postula_oferta_pcd.acuerdos_cita_oferta_pcd,
                    tbl_postula_oferta_pcd.status_fecha_cita_oferta_pcd,
                    tbl_postula_cargo.desc_cargo_postula,
                    status_postula_oferta_pcd,
                    CASE WHEN  tbl_postula_oferta_pcd.fecha_cita_oferta_pcd IS NULL then 1 ELSE 0 END as citado
                    FROM
                    tbl_postula_pcd
                    INNER JOIN tbl_postula_oferta_pcd ON tbl_postula_pcd.id_pcd_postula_pcd = tbl_postula_oferta_pcd.id_pcd_postula_pcd
                    INNER JOIN tbl_postula_oferta  ON tbl_postula_oferta.id_postula_oferta = tbl_postula_oferta_pcd.id_postula_oferta
                    left JOIN tbl_postula_profesion ON tbl_postula_pcd.id_profesion_postula_pcd = tbl_postula_profesion.id_profesion_postula
                    left JOIN tbl_postula_grado_instruccion ON tbl_postula_pcd.id_grado_instruccion_postula_pcd = tbl_postula_grado_instruccion.id_grado_instruccion_postula
                    left JOIN sexos ON tbl_postula_pcd.sexo_postula_pcd = sexos.id
                    INNER JOIN tbl_postula_cargo ON tbl_postula_oferta.id_cargo_postula_oferta = tbl_postula_cargo.id_cargo_postula
                    where 
                    tbl_postula_oferta.id_postula_oferta= ? order by 1";


        $postulantes = DB::select($sql, [$id]);


        return response()->json($postulantes);
    }

    public function getSexAll()
    {
        $sexos = DB::table('sexos')->whereNull('deleted_at')->get();
        return response()->json($sexos);
    }

    public function saveAttendance(Request $request)
    {
        $saveAttendances = TrainingAttendances::create($request->all());
        return response()->json($saveAttendances);
    }

    public function getAttendancesByRequetId($id)
    {
        $attendances = TrainingAttendances::with('sex', 'tipodiscapacidad')->where('gform_training_request_id', $id)->get();
        return response()->json($attendances);
    }

    public function deleteAttendances($id)
    {
        $deleteattendance =  DB::table('gform_attendances')->where('id', $id)->delete();
        return response()->json($deleteattendance);
    }

    public function getCitas($id)
    {
        $citas = DB::table('tbl_postula_pcd as pcd')
            ->join('tbl_postula_oferta_pcd as po', 'pcd.id_pcd_postula_pcd', '=', 'po.id_pcd_postula_pcd')
            ->join('tbl_postula_oferta as tpo', 'tpo.id_postula_oferta', '=', 'po.id_postula_oferta')
            ->join('tbl_postula_empresa as tpe', 'tpo.id_postula_empresa', '=', 'tpe.id_postula_empresa')
            ->join('tbl_postula_profesion as pp', 'pcd.id_profesion_postula_pcd', '=', 'pp.id_profesion_postula')
            ->join('tbl_postula_cargo as tpc', 'tpo.id_cargo_postula_oferta', '=', 'tpc.id_cargo_postula')
            ->select(
                DB::raw('CONCAT(pcd.nombres_postula_pcd, " ", pcd.apellidos_postula_pcd) as fullname'),
                'tpc.desc_cargo_postula as cargo',
                'pp.desc_profesion_postula as profesion',
                'po.fecha_cita_oferta_pcd as fecha_cita',
                'po.status_postula_oferta_pcd as status'
            )
            ->where('po.status_postula_oferta_pcd', '!=', 'NO ELEGIBLE')
            ->where('po.status_postula_oferta_pcd', '!=', 'ACTIVO')
            ->where('tpe.id_postula_empresa', $id)
            ->get();

        return response()->json($citas);
    }

    public function getRequirementTraining()
    {
        $requirement = RequirementTraining::whereNull('deleted_at')->get();
        return response()->json($requirement);
    }

    public function getEconomicActivies()
    {
        $activies = ActividadEconomica::whereNull('deleted_at')->get();
        return response()->json($activies);
    }

    public function saveTraining(Request $request)
    {

        $trainig = EvaluationTraining::updateOrCreate(
            ['id' => $request->id],
            $request->all()
        );

        return response()->json($trainig);
    }
    public function getEvaluationTrainingById($id)
    {
        $trainig = EvaluationTraining::where('gform_training_request_id', $id)->first();
        return response()->json($trainig);
    }
    public function getDiscapacidades()
    {
        $discapacidades = DB::table('tipos_discapacidades')->select('id', 'nombre')->get();
        return response()->json($discapacidades);
    }
    public function getGradosDiscapacidades()
    {
        $discapacidades = DB::table('grados_discapacidades')->select('id', 'nombre')->get();
        return response()->json($discapacidades);
    }
    public function downloadCertificates($id)
    {
        $data = TrainingAttendances::with('workshop.coordinationWorkshop', 'attendancertificate')
            ->where('gform_training_request_id', $id)
            ->where('download', 1)
            ->get();

        if ($data->isEmpty()) {
            return response()->json(['message' => 'No se encontraron registros de asistencia para el taller.'], 404);
        }

        $contentCertificate = TrainingContent::with('workshop')->where('workshop_id', $data[0]->workshop_id)->get();

        if ($contentCertificate->isEmpty()) {
            $contentCertificate = [];
        }

        $workshop = Workshop::find($data[0]->workshop_id);


        if (!$workshop) {
            $workshop = [];
        }

        /* $contentCertificate = [];
         $workshop = [];

        if ($data->count() > 0) {
            $contentCertificate = TrainingContent::with('workshop')->where('workshop_id', $data[0]->workshop_id)->get();

            $workshop = Workshop::find($data[0]->workshop_id);
        } */



        return Pdf::loadView('admin.gestion.formacion.trainingrequest.certificado', compact('data', 'contentCertificate', 'workshop'))
            ->setPaper('a4', 'landscape')
            ->stream('certificado.pdf');
    }
}
