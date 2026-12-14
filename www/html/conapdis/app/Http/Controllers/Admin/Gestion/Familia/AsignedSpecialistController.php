<?php

namespace App\Http\Controllers\Admin\Gestion\Familia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gestion\GfamPcdAdvices;

class AsignedSpecialistController extends Controller

   
{

    protected $_table  = "gfam_attendances";
    protected $_module = "admin/asignarespecialista";
    protected $_model  = GfamAttendance::class;
    protected $_model2 = GfamPcdAdvices::class;
    protected $_model3 = GfamScheduleApoinment::class;
    protected $_title  = "Asignar Especialista";

    public function __construct()
    {
        parent::__construct();
    }

    public function getAsignedSpecialist($id)
    {
        $gfampcdadvices = GfamPcdAdvices::with('resultcase')->where('gfam_attendance_id', $id)->first();

        $tiposEspecialistas = [
            'psicopedagogia'         => 'Psicopedagogía',
            'docente_regular'        => 'Docente Regular',
            'terapista_de_lenguaje'  => 'Terapista de Lenguaje',
            'terapista_ocupacional'  => 'Terapista Ocupacional',
            'psicologia'             => 'Psicología',
            'medico'                 => 'Médico',
            'terapia_de_lenguaje'    => 'Terapia de Lenguaje',
        ];
        return view('admin.asignarespecialista.index', [
            'tiposEspecialistas' => $tiposEspecialistas,
            'attendance_id' => $id,
            'gfampcdadvices' => $gfampcdadvices,
        ]);
    }

    // Endpoint para retornar eventos de asignaciones de especialistas
    public function getSpecialistEvents(Request $request)
    {
        $gf_result_case_id = $request->input('gf_result_case_id');
        $query = \App\Models\Gestion\GfSpecialistCases::query();
        if ($gf_result_case_id) {
            $query->where('gf_result_case_id', $gf_result_case_id);
        }
        $cases = $query->get();
        $events = [];
        foreach ($cases as $case) {
            // Obtener nombre del especialista si existe relación
            $especialista_nombre = '';
            if (method_exists($case, 'assigned_to_user') && $case->assigned_to_user) {
                $especialista_nombre = trim(($case->assigned_to_user->first_name ?? '') . ' ' . ($case->assigned_to_user->last_name ?? ''));
            }
            $events[] = [
                'id' => $case->id,
                'title' => 'Especialista asignado',
                'start' => $case->date . 'T' . $case->hour_specialist,
                'especialista' => $case->assigned_to_user_id,
                'especialista_nombre' => $especialista_nombre,
                'is_attention' => $case->is_attention,
                'user_id' => $case->user_id,
                'specialist' => $case->specialist,
                'gf_result_case_id' => $case->gf_result_case_id,
            ];
        }
        return response()->json($events);
    }

    public function saveAsignedSpecialist(Request $request)
    {
        try {
            // Si viene id, actualizar; si no, crear nuevo
            $specialistCase = null;
            if ($request->filled('id')) {
                $specialistCase = \App\Models\Gestion\GfSpecialistCases::find($request->id);
                if (!$specialistCase) {
                    return response()->json(['success' => false, 'message' => 'Registro no encontrado para actualizar.'], 404);
                }
            } else {
                // Validar que no existan dos registros para un mismo especialista a la misma hora y día
                $existsSpecialist = \App\Models\Gestion\GfSpecialistCases::where('assigned_to_user_id', $request->assigned_to_user_id)
                    ->where('date', $request->date)
                    ->where('hour_specialist', $request->hour_specialist)
                    ->exists();
                 
                if ($existsSpecialist) {  
                    return response()->json(['success' => false, 'message' => 'El especialista ya tiene una cita asignada en esa fecha y hora.'], 422);
                }

                // Validar que no atiendan al mismo pcd el mismo día y hora
                $existsPcd = \App\Models\Gestion\GfSpecialistCases::where('gfam_pcd_advice_id', $request->gfam_pcd_advice_id)
                    ->where('date', $request->date)
                    ->where('hour_specialist', $request->hour_specialist)
                    ->exists();
                  
                if ($existsPcd) { 
                    return response()->json(['success' => false, 'message' => 'El PCD ya tiene una cita asignada en esa fecha y hora.'], 422);
                }
                $specialistCase = new \App\Models\Gestion\GfSpecialistCases();
            }

            // Guardar o actualizar la asignación en GfSpecialistCases
            $specialistCase->gf_result_case_id = $request->gf_result_case_id;
            $specialistCase->gfam_pcd_advice_id = $request->gfam_pcd_advice_id;
            $specialistCase->is_attention = $request->is_attention;
            $specialistCase->date = $request->date;
            $specialistCase->hour_specialist = $request->hour_specialist;
            $specialistCase->assigned_to_user_id = $request->assigned_to_user_id;
            $specialistCase->user_id = $request->user_id;
            $specialistCase->specialist = $request->specialist;
            $specialistCase->save();

            $msg = $request->filled('id') ? '¡Registro actualizado!' : '¡Registro satisfactorio!';
            return response()->json(['success' => true, 'message' => $msg]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al registrar: ' . $e->getMessage()], 500);
        }
    }
}
