<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Gate;
use App\Models\Ofert;
use App\Models\Period;
use App\Models\Position;
use App\Models\Statement;
use App\Exports\UsersExport;
use Illuminate\Http\Request;
use App\Models\TrainingRequest;
use App\Models\OfertPostulation;
use App\Models\ActividadEconomica;
use App\Models\EvaluationTraining;
use Illuminate\Support\Facades\DB;
use App\Models\RequirementTraining;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\StorePositionRequest;
use App\Models\PositionRepresentativeLegal;
use App\Http\Requests\UpdatePositionRequest;
use App\Http\Resources\Admin\PositionResource;
use Symfony\Component\HttpFoundation\Response;






class PositionsApiController extends Controller
{
    public function index(Request $request)
    {
        //abort_if(Gate::denies('position_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return PositionResource::collection(Position::orderBy('nombre', 'asc')->get());
    }

    public function store(StorePositionRequest $request)
    {
        $position = Position::create($request->all());

        return (new PositionResource($position))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Position $position)
    {
        abort_if(Gate::denies('position_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new PositionResource($position);
    }

    public function update(UpdatePositionRequest $request, Position $position)
    {
        $position->update($request->all());

        return (new PositionResource($position))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(Position $position)
    {
        abort_if(Gate::denies('position_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $position->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }


    public function getPeopleLinked($id)
    {
        // Join para traer cedula, nombres y apellidos de personas_discapacidades
        $data = DB::table('personas_discapacidades_empresas as pde')
            ->join('personas_discapacidades as pd', 'pde.personas_discapacidad_id', '=', 'pd.id')
            ->join('personas_certificadas as pc','pc.personas_discapacidad_id', '=', 'pde.personas_discapacidad_id')
            ->where('pde.trabaja_actualmente', 'Si')
            ->where('pde.empresa_id', $id)
            ->whereNotNull('pc.numero_certificado')
            ->select('pde.*', 'pd.cedula', 'pd.nombres', 'pd.apellidos','pc.numero_certificado')
            ->get();
        return response()->json($data);
    }

    public function saveStatement(Request $request)
    {
        $statement = Statement::create($request->all());
        return response()->json($statement);
    }

    public function validateStatement(Request $request)
    {
        $validatestatement = Statement::where('empresa_id', $request->empresa_id)
            ->where('periodo', $request->periodo_id)
            ->orderBy('periodo', 'desc')
            ->get();
        return  $validatestatement;
    }

    public function getStatementByBussines($id)
    {
        $statementbybussine = Statement::where('empresa_id', $id)->join('periodos as p', 'p.id', '=', 'declaraciones.periodo')->get();
        return response()->json($statementbybussine);
    }
    //ESTE METODO FUE COMENTADO Y PASADO AL CONTROLLER NUEVO CERTIFICATIONCONTROLLER YA QUE DABA PROBLEMAS POR NO ESTAR COMO UN END POINT SEGURO
    /* Public function getCertificadosBySearch($cedula)
    {   
        $busine_id = (auth()->user()->busine->count() > 0) ? auth()->user()->busine->id : null; 
       
        /* $searchByPersonCertificate = DB::table('personas_certificadas as pc')
                                        ->join('personas_discapacidades as pd','pc.personas_discapacidad_id','=','pd.id')
                                        ->select('pd.id','pd.nombres','pd.apellidos','pd.cedula')
                                        ->where('pd.nombres','like','%'.$search.'%')
                                        ->orWhere('pd.apellidos','like','%'.$search.'%')
                                        ->orWhere('pd.cedula','like','%'.$search.'%')
                                        ->get();

        return response()->json($searchByPersonCertificate); */

    /*  if($busine_id){
            $sql1=" SELECT A.*,(SELECT id FROM personas_certificadas WHERE personas_discapacidad_id=A.ID) as certificado,(SELECT DATE_FORMAT(fecha_vencimiento,'%d/%m/%Y') FROM personas_certificadas WHERE personas_discapacidad_id=A.ID) as fechavencimiento, (SELECT  DISTINCT(trabaja_actualmente) FROM `personas_discapacidades_empresas` WHERE personas_discapacidad_id=A.ID and empresa_id != ? and trabaja_actualmente='Si') as trabajaactualmente, (SELECT  DISTINCT(trabaja_actualmente) FROM `personas_discapacidades_empresas` WHERE personas_discapacidad_id=A.ID and empresa_id = ? and trabaja_actualmente='Si') as trabajaparentlyenlaempresa FROM personas_discapacidades A WHERE cedula = ?";
            $statement = DB::select($sql1, [$busine_id, $busine_id, $cedula]);
        }else{
            $sql2=" SELECT A.*,(SELECT id FROM personas_certificadas WHERE personas_discapacidad_id=A.ID) as certificado,(SELECT DATE_FORMAT(fecha_vencimiento,'%d/%m/%Y') FROM personas_certificadas WHERE personas_discapacidad_id=A.ID) as fechavencimiento, 'No' as trabajaactualmente, 'No' as trabajaparentlyenlaempresa FROM personas_discapacidades A WHERE cedula=?";
            $statement = DB::select($sql2, [$cedula]);
        }   

         return response()->json($statement);
    } */
    public function getAll()
    {
        $cargos = Position::all();
        return response()->json($cargos);
    }

    public function getPositionRepresentativeLegal()
    {
        $cargos = PositionRepresentativeLegal::all();
        return response()->json($cargos);
    }

    public function getPeriodAll()
    {
        $periods = Period::where('status', 1)->get();
        return response()->json($periods);
    }

    public function linked(Request $request)
    {
        // Validación opcional: si viene ofert_id, bloquear vinculación cuando la postulación
        // asociada esté en estado rejected o hired para esa oferta/persona.
        if ($request->filled('ofert_id') && $request->filled('personas_discapacidad_id')) {
            $ofertId = (int) $request->input('ofert_id');
            $personaId = (int) $request->input('personas_discapacidad_id');
            $status = DB::table('oferts_postulations as op')
                ->join('users as u', 'u.id', '=', 'op.user_id')
                ->where('op.ofert_id', $ofertId)
                ->where('u.persona_discapacidad_id', $personaId)
                ->orderBy('op.id', 'desc')
                ->value('op.status');
            $st = strtolower((string) $status);
            if (in_array($st, ['rejected', 'hired'], true)) {
                return response()->json([
                    'success' => false,
                    'message' => $st === 'rejected'
                        ? 'No es posible vincular: el postulante fue rechazado para esta oferta.'
                        : 'No es posible vincular: el postulante ya fue contratado para esta oferta.'
                ], 422);
            }
        }

        $linked = DB::table('personas_discapacidades_empresas')
            ->insert([
                'personas_discapacidad_id'  => $request->personas_discapacidad_id,
                'empresa_id'                => $request->empresa_id,
                'trabaja_desde'             => $request->trabaja_desde,
                'sueldo'                    => $request->sueldo,
                'trabaja_actualmente'       => 'Si'//$request->trabaja_actualmente
            ]);

        return response()->json($linked);
    }

    public function unlinked(Request $request)
    {
        $unlinked = DB::table('personas_discapacidades_empresas')
            ->where('id', '=', $request->id)
            ->update([
                'trabajo_hasta' => $request->trabajo_hasta,
                'motivo'        => $request->motivo,
                'trabaja_actualmente'       => 'No'
            ]);

        return response()->json($unlinked);
    }

    public function getLinkedByBussines($id)
    {
        $linkedcertificate = DB::table('personas_discapacidades_empresas as pde')
            ->join('personas_discapacidades as pd', 'pde.personas_discapacidad_id', '=', 'pd.id')
            ->select('pde.id', 'pd.nombres', 'pd.apellidos', 'pd.cedula', 'pde.trabaja_desde', 'pde.trabajo_hasta', 'pde.trabaja_actualmente')
            ->where('pde.empresa_id', $id)
            ->get();

        return response()->json($linkedcertificate);
    }

    public function getOfertAll()
    {
        try {
            $user = auth('api')->user();
            if (!$user) {
                return response()->json([
                    'error' => 'Usuario no autenticado',
                ], 401);
            }

            $empresa = $user->busine;
            if (!$empresa) {
                \Log::error('Usuario sin empresa asociada:', ['user_id' => $user->id]);
                return response()->json([
                    'error' => 'Usuario no tiene empresa asociada',
                    'user_id' => $user->id
                ], 404);
            }

            // Usar Eloquent para incluir la relación 'postulantes'
            $oferts = \App\Models\Ofert::with('postulantes')
                ->join('cargos as pc', 'oferts.ofert_position_id', '=', 'pc.id')
                ->join('oferts_profession as pp', 'oferts.ofert_profession_id', '=', 'pp.id')
                ->join('empresas as e', 'oferts.empresa_id', '=', 'e.id')
                ->where('oferts.empresa_id', $empresa->id)
                ->select(
                    'oferts.*',
                    'pc.nombre as cargo',
                    'pp.description as profesion',
                    'e.nombre as razon_social',
                    'e.rif as rif'
                )
                ->get();

            // Eloquent no incluye relaciones en select personalizados, así que hay que mapear manualmente
            // y además calcular las vacantes restantes (quantity_vacante_tem)
            $oferts->transform(function($ofert) {
                // Asegurar relación
                $ofert->postulantes = $ofert->postulantes;
                // Calcular aceptados
                $accepted = 0;
                if (isset($ofert->postulantes) && is_iterable($ofert->postulantes)) {
                    foreach ($ofert->postulantes as $p) {
                        if (isset($p->pivot) && isset($p->pivot->status) && $p->pivot->status === 'accepted') {
                            $accepted++;
                        } elseif (isset($p->pivot) && isset($p->pivot->estado) && $p->pivot->estado === 'accepted') {
                            // soporte de campo 'estado' si existía
                            $accepted++;
                        }
                    }
                }
                $total = (int)($ofert->quantity ?? 0);
                $remaining = max($total - $accepted, 0);
                // Exponer SIEMPRE el valor calculado para evitar desincronizaciones
                $ofert->quantity_vacante_tem = $remaining;
                return $ofert;
            });

            return response()->json($oferts);
        } catch (\Exception $e) {
            \Log::error('Error en getOfertAll:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Error al obtener las ofertas: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getcharges()
    {
        // Debe devolver los cargos desde la tabla oferts_positions para que
        // el ofert_position_id coincida con la FK en oferts
        //$charges = DB::table('oferts_positions')
        $charges = DB::table('cargos')
            ->select('id', DB::raw('nombre as nombre'))
            ->get();
        return response()->json($charges);
    }
    public function getProfession()
    {
        $profession = DB::table('oferts_profession')->get();
        return response()->json($profession);
    }
    public function getDiscapacidades()
    {
        $discapacidades = DB::table('tipos_discapacidades')->select('id', 'nombre')->get();
        return response()->json($discapacidades);
    }
    public function saveOfert(Request $request)
    {
       
        // Si llega un id, actualiza; si no, crea
        $isUpdate = $request->filled('id');

        if ($isUpdate) {
            // Validación para actualización: campos opcionales con sometimes
            $validated = $request->validate([
                'id'                   => 'required|exists:oferts,id',
                'empresa_id'           => 'sometimes|exists:empresas,id',
                'fecha'                => 'sometimes|date',
                'ofert_position_id'    => 'sometimes|integer|min:1|exists:cargos,id',
                'ofert_profession_id'  => 'sometimes|integer|min:1|exists:oferts_profession,id',
                'description'          => 'nullable|string',
                'requirements'         => 'nullable|string',
                'benefits'             => 'nullable|string',
                'quantity'             => 'sometimes|integer|min:0',
                'quantity_vacante_tem' => 'nullable|integer|min:0',
                'experience'           => 'nullable|integer|min:0',
                'status'               => 'nullable|string',
                'arraydisc'            => 'nullable|array',
            ]);
        } else {
            // Validación para creación
            $validated = $request->validate([
                'empresa_id'           => 'required|exists:empresas,id',
                'fecha'                => 'required|date',
                'ofert_position_id'    => 'required|integer|min:1|exists:cargos,id',
                'ofert_profession_id'  => 'required|integer|min:1|exists:oferts_profession,id',
                'description'          => 'nullable|string',
                'requirements'         => 'nullable|string',
                'benefits'             => 'nullable|string',
                'quantity'             => 'required|integer|min:0',
                'quantity_vacante_tem' => 'nullable|integer|min:0',
                'experience'           => 'nullable|integer|min:0',
                'status'               => 'nullable|string',
                'arraydisc'            => 'nullable|array',
            ]);
        }

        // Normalizar estatus a los valores esperados por el modelo
        if (!empty($validated['status'])) {
            $status = strtolower($validated['status']);
            if (in_array($status, [Ofert::STATUS_ACTIVA, Ofert::STATUS_INACTIVA], true)) {
                $validated['status'] = $status;
            }
        }

        // Campos persistentes (evitar pasar arraydisc al modelo)
        $persistable = [
            'empresa_id',
            'fecha',
            'ofert_position_id',
            'ofert_profession_id',
            'description',
            'requirements',
            'benefits',
            'quantity',
            'quantity_vacante_tem',
            'experience',
            'status',
        ];
        $data = collect($validated)->only($persistable)->toArray();

        DB::beginTransaction();
        try {
            if ($isUpdate) {
                $ofert = Ofert::findOrFail($validated['id']);
                // Actualizar solo campos presentes
                foreach ($data as $key => $value) {
                    if (!is_null($value)) {
                        $ofert->{$key} = $value;
                    }
                }
                $ofert->save();

                // Actualizar discapacidades si vienen en el request
                if (array_key_exists('arraydisc', $validated)) {
                    DB::table('disability_ofert')->where('ofert_id', $ofert->id)->delete();
                    if (!empty($validated['arraydisc'])) {
                        foreach ($validated['arraydisc'] as $discapacidad) {
                            DB::table('disability_ofert')->insert([
                                'ofert_id'                     => $ofert->id,
                                'tipo_discapacidad_general_id' => is_array($discapacidad) ? ($discapacidad['id'] ?? null) : $discapacidad,
                            ]);
                        }
                    }
                }
            } else {
                $ofert = Ofert::create($data);

                if ($ofert && !empty($validated['arraydisc'])) {
                    foreach ($validated['arraydisc'] as $discapacidad) {
                        DB::table('disability_ofert')->insert([
                            'ofert_id'                     => $ofert->id,
                            'tipo_discapacidad_general_id' => is_array($discapacidad) ? ($discapacidad['id'] ?? null) : $discapacidad,
                        ]);
                    }
                }
            }

            DB::commit();
            return response()->json($ofert);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'message' => $isUpdate ? 'Error al actualizar la oferta' : 'Error al crear la oferta',
                'error'   => $e->getMessage(),
            ], 422);
        }
    }

    public function getOfertById($id)
    {
        $ofert = Ofert::where('id', $id)->first();
        $discapacidades = DB::table('disability_ofert as pod')
            ->join('tipos_discapacidades as td', 'pod.tipo_discapacidad_general_id', '=', 'td.id')
            ->where('pod.ofert_id', $id)
            ->select('td.id', 'td.nombre')
            ->get();
        return response()->json(['oferts' => $ofert, 'discapacidades' => $discapacidades]);
    }

    public function deleteOfert($id)
    {
        $ofert = Ofert::where('id', $id)->delete();
        return response()->json($ofert);
    }

    public function cerrarOfert($id)
    {
        $sql = "UPDATE `oferts` SET `status`='inactiva' WHERE id = ? ";
        $ofertclose = DB::update($sql, [$id]);

        return response()->json($ofertclose);
    }

    public function getTypeRif()
    {

        $typeRif = DB::table('tipos_rif')->select('id', 'nombre')->get();

        return response()->json($typeRif);
    }

    public function getTypeDocument()
    {

        $typeDocument = DB::table('tipos_cedulas')->select('id', 'nombre')->get();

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
        try {
            // Subconsulta para quedarnos con la última postulación por PERSONA para esta oferta
            // Esto evita filas duplicadas cuando existen múltiples usuarios apuntando a la misma persona
            $latestPostulations = DB::raw('(
                SELECT op2.*
                FROM oferts_postulations op2
                INNER JOIN users u2 ON u2.id = op2.user_id
                WHERE op2.ofert_id = '.(int)$id.'
                  AND op2.id IN (
                      SELECT MAX(op3.id)
                      FROM oferts_postulations op3
                      INNER JOIN users u3 ON u3.id = op3.user_id
                      WHERE op3.ofert_id = '.(int)$id.'
                      GROUP BY u3.persona_discapacidad_id
                  )
            ) as op');

            $postulantes = DB::table($latestPostulations)
                ->join('users as u', 'op.user_id', '=', 'u.id')
                // LEFT JOIN para no perder postulaciones cuando el usuario no tiene persona vinculada
                ->leftJoin('personas_discapacidades as pd', 'u.persona_discapacidad_id', '=', 'pd.id')
                ->leftJoin('sexos as s', 'pd.sexo_id', '=', 's.id')
                // LEFT JOIN para traer la cita si existe para esta oferta específica (última por persona)
                ->leftJoin(DB::raw('(
                    SELECT c1.*
                    FROM citas c1
                    WHERE c1.ofert_id = '.(int)$id.'
                      AND c1.id IN (
                        SELECT MAX(c2.id)
                        FROM citas c2
                        WHERE c2.ofert_id = '.(int)$id.'
                        GROUP BY c2.personas_discapacidad_id
                      )
                ) as c'), function($join){
                    $join->on('pd.id', '=', 'c.personas_discapacidad_id');
                })
                ->select(
                    'op.id as ofert_postulation_id',
                    'u.id as user_id',
                    'u.cedula',
                    'u.username',
                    DB::raw("COALESCE(CONCAT(pd.nombres, ' ', pd.apellidos), u.username) as full_name"),
                    's.nombre as sexo',
                    'op.status',
                    'op.rejection_reason',
                    'pd.id as personas_discapacidad_id',
                    DB::raw('COALESCE(c.telefono, pd.telefono1, pd.telefono2, pd.telefono3) as telefono_pcd'),
                    'c.id as cita_id',
                    'c.contacto',
                    'c.telefono',
                    'c.modalidad',
                    'c.fecha As fecha_cita',
                    'c.hora',
                    'c.asistio',
                    'c.citado'
                )
                ->get();

            return response()->json([
                'success' => true,
                'data' => $postulantes
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los postulantes: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Aprueba (acepta) un postulante para una oferta y actualiza vacantes disponibles
     */
    public function aprobarPostulante(Request $request)
    {
        $request->validate([
            'ofert_postulation_id' => 'required|integer|exists:oferts_postulations,id',
        ]);

        DB::beginTransaction();
        try {
            // Obtener la postulación y la oferta asociada con bloqueo para concurrencia
            $post = DB::table('oferts_postulations')->where('id', $request->ofert_postulation_id)->lockForUpdate()->first();
            if (!$post) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Postulación no encontrada'], 404);
            }

            // Si ya está aceptado, no hacer nada
            if (isset($post->status) && $post->status === 'accepted') {
                DB::commit();
                return response()->json(['success' => true, 'message' => 'El postulante ya estaba aceptado']);
            }

            // Marcar como aceptado
            DB::table('oferts_postulations')->where('id', $post->id)->update(['status' => 'accepted', 'updated_at' => now()]);

            // Cargar la oferta y actualizar vacantes restantes
            $ofert = DB::table('oferts')->where('id', $post->ofert_id)->lockForUpdate()->first();
            if (!$ofert) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Oferta asociada no encontrada'], 404);
            }

            $total = (int) ($ofert->quantity ?? 0);
            // Contar aceptados actuales para la oferta
            $acceptedCount = DB::table('oferts_postulations')->where('ofert_id', $ofert->id)->where('status', 'accepted')->count();
            $remaining = max($total - $acceptedCount, 0);

            // Actualizar quantity_vacante_tem y status si quedó en 0
            $updateData = [
                'quantity_vacante_tem' => $remaining,
                'updated_at' => now(),
            ];
            if ($remaining <= 0 && $ofert->status !== 'inactiva') {
                $updateData['status'] = 'inactiva';
            }
            DB::table('oferts')->where('id', $ofert->id)->update($updateData);

            // Enviar email al PCD notificando la aprobación para entrevista
            try {
                $user = DB::table('users')->where('id', $post->user_id)->first();
                $email = $user->email ?? null;
                if ($email) {
                    \Mail::raw('Has sido seleccionado para una entrevista en la oferta: ' . ($ofert->position ?? 'Oferta laboral'), function ($message) use ($email) {
                        $message->to($email)->subject('Has sido seleccionado para entrevista');
                    });
                }
            } catch (\Throwable $ex) {
                // Loggear pero no romper el flujo principal
                \Log::warning('No se pudo enviar email de aprobación', ['error' => $ex->getMessage()]);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Postulante aprobado y vacantes actualizadas',
                'remaining' => $remaining,
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('Error al aprobar postulante', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Error al aprobar postulante: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getSexAll()
    {
        $sexos = DB::table('sexos')->get();
        return response()->json($sexos);
    }

    public function saveAttendance(Request $request)
    {
        $attendance = DB::table('tbl_formacion_solicitud_asistencia')
            ->insert([
                'id_formacion_solicitud'                            => $request->id_formacion_solicitud,
                'cedula_formacion_solicitud_asistencia'             => $request->cedula_formacion_solicitud_asistencia,
                'nombre_formacion_solicitud_asistencia'             => $request->nombre_formacion_solicitud_asistencia,
                'apellido_formacion_solicitud_asistencia'           => $request->apellido_formacion_solicitud_asistencia,
                'sexo_formacion_solicitud_asistencia'               => $request->sexo_formacion_solicitud_asistencia,
                'fecha_nacimiento_formacion_solicitud_asistencia'   => $request->fecha_nacimiento_formacion_solicitud_asistencia,
                'id_discapacidad_formacion_solicitud_asistencia'    => $request->id_discapacidad_formacion_solicitud_asistencia
            ]);
        return response()->json($attendance);
    }

    public function getAttendancesByRequetId($id)
    {
        $attendances = DB::table('tbl_formacion_solicitud_asistencia')
            ->join('sexos as s', 'tbl_formacion_solicitud_asistencia.sexo_formacion_solicitud_asistencia', '=', 's.id')
            ->join('tipos_discapacidades as td', 'tbl_formacion_solicitud_asistencia.id_discapacidad_formacion_solicitud_asistencia', '=', 'td.id')
            ->select('tbl_formacion_solicitud_asistencia.*', 's.nombre as sexo', 'td.nombre as disc')
            ->where('id_formacion_solicitud', $id)
            ->get();
        return response()->json($attendances);
    }

    public function deleteAttendances($id)
    {
        $deleteattendance =  DB::table('tbl_formacion_solicitud_asistencia')->where('id_formacion_solicitud_asistencia', $id)->delete();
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
        $requirement = RequirementTraining::all();
        return response()->json($requirement);
    }

    public function getEconomicActivies()
    {
        $activies = ActividadEconomica::all();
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
        $trainig = EvaluationTraining::find($id);
        return response()->json($trainig);
    }

    /**
     * Permite a un usuario postularse a una oferta de trabajo
     */
    public function postularseAOferta($id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no autenticado'
                ], 401);
            }

            $ofert = Ofert::findOrFail($id);

            // Verificar si el usuario ya está postulado
            if ($ofert->isPostulado($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya te has postulado a esta oferta'
                ], 400);
            }

            // Verificar si la oferta está activa
            if ($ofert->status !== Ofert::STATUS_ACTIVA) {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta oferta no está disponible'
                ], 400);
            }

            // Crear la postulación
            $ofert->postulantes()->attach($user->id, [
                'estado' => 'pendiente'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Te has postulado exitosamente a la oferta'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al postularse: ' . $e->getMessage()
            ], 500);
        }
    }
}

