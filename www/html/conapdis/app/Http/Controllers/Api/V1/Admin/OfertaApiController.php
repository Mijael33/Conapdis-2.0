<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Gate;
use App\Models\Cita;
use App\Models\Ofert;
use App\Models\PcdCv;
use App\Models\Period;
use App\Models\Position;
use App\Models\Statement;
use App\Exports\UsersExport;
use Illuminate\Http\Request;
use App\Models\TrainingRequest;
use App\Models\OfertPostulation;
use App\Models\ActividadEconomica;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\PersonasDiscapacidade;
use App\Http\Requests\StorePositionRequest;
use App\Http\Requests\UpdatePositionRequest;
use App\Http\Resources\Admin\PositionResource;
use Symfony\Component\HttpFoundation\Response;

class OfertaApiController extends Controller
{
    public function updateOfertaCitaPcd(Request $request)
    {
         $data = $request->all();
         // Asegurar que ofert_id se guarde cuando venga en la petición
         if ($request->has('ofert_id')) {
             $data['ofert_id'] = $request->input('ofert_id');
         }
         // Si no viene ofert_id pero sí viene el id de la cita, intentar inferirlo desde BD
         if (empty($data['ofert_id']) && !empty($data['id'])) {
             $existing = Cita::find($data['id']);
             if ($existing) {
                 $data['ofert_id'] = $existing->ofert_id ?? $data['ofert_id'] ?? null;
                 // También inferir persona si falta
                 if (empty($data['personas_discapacidad_id'])) {
                     $data['personas_discapacidad_id'] = $existing->personas_discapacidad_id ?? null;
                 }
             }
         }
         // Si no hay contacto/telefono en request, intentar tomar de la persona
         if ((!$request->filled('contacto') || !$request->filled('telefono')) && $request->filled('personas_discapacidad_id')) {
             $pd = PersonasDiscapacidade::find($request->input('personas_discapacidad_id'));
             if ($pd) {
                $data['contacto'] = $data['contacto'] ?? trim(($pd->nombres ?? '').' '.($pd->apellidos ?? ''));
                // Elegir primer teléfono válido: distinto de null, '', '0'
                $t1 = isset($pd->telefono1) ? trim((string)$pd->telefono1) : null;
                $t2 = isset($pd->telefono2) ? trim((string)$pd->telefono2) : null;
                $t3 = isset($pd->telefono3) ? trim((string)$pd->telefono3) : null;
                $pick = function($v){ return ($v !== null && $v !== '' && $v !== '0') ? $v : null; };
                $telefono = $pick($t1) ?? $pick($t2) ?? $pick($t3);
                $data['telefono'] = $data['telefono'] ?? $telefono;
             }
         }
         // Flag de notificación solicitado por el frontend (solo en creación)
         $shouldNotify = (bool) $request->input('notify', false);

         // Validación: si la postulación para esta oferta/persona está REJECTED o HIRED, bloquear edición/creación de cita
         if (!empty($data['ofert_id']) && !empty($data['personas_discapacidad_id'])) {
             $status = \DB::table('oferts_postulations as op')
                 ->join('users as u', 'u.id', '=', 'op.user_id')
                 ->where('op.ofert_id', $data['ofert_id'])
                 ->where('u.persona_discapacidad_id', $data['personas_discapacidad_id'])
                 ->orderBy('op.id', 'desc')
                 ->value('op.status');
             $st = strtolower((string)$status);
             if (in_array($st, ['rejected','hired'], true)) {
                 return response()->json([
                     'success' => false,
                     'message' => 'No es posible modificar la cita: el postulante está '.($st === 'rejected' ? 'rechazado' : 'contratado').'.'
                 ], 422);
             }
         }

         // Upsert por (ofert_id, personas_discapacidad_id) para garantizar 1 cita por oferta y persona
         if (empty($data['ofert_id']) || empty($data['personas_discapacidad_id'])) {
             return response()->json(['success' => false, 'message' => 'ofert_id y personas_discapacidad_id son requeridos'], 422);
         }
         // Consultar cita existente para decidir si enviar correo y marcar como notificado
         $existingCita = Cita::where('ofert_id', $data['ofert_id'])
             ->where('personas_discapacidad_id', $data['personas_discapacidad_id'])
             ->first();

         // Enviar correo solo si es creación (no existe) y notify=true y aún no fue notificado
         $sendEmail = (!$existingCita && $shouldNotify);

         // Si vamos a notificar, marcar citado=1; en caso contrario, no tocar citado en updates
         if ($sendEmail) {
             $data['citado'] = 1;
         } elseif (!$existingCita && !$shouldNotify) {
             // creación sin notificar: asegurar citado en 0/null
             $data['citado'] = $data['citado'] ?? 0;
         } else {
             // En actualización, evitar sobreescribir 'citado' si no viene explícito
             unset($data['citado']);
         }

         // Upsert de la cita
         $cita = Cita::updateOrCreate(
             [
                 'ofert_id' => $data['ofert_id'],
                 'personas_discapacidad_id' => $data['personas_discapacidad_id']
             ],
             $data
         );

         // Enviar correo si corresponde, fuera del upsert por si requiere datos persistidos
         if ($sendEmail) {
             try {
                 $personaId = (int) $cita->personas_discapacidad_id;
                 // Email prioritario desde users vinculados a la persona
                 $email = DB::table('users')
                     ->where('persona_discapacidad_id', $personaId)
                     ->orderBy('id', 'desc')
                     ->value('email');
                 if (!$email) {
                     // Fallback: intentar desde tabla personas_discapacidades
                     $email = DB::table('personas_discapacidades')->where('id', $personaId)->value('correo');
                 }

                 if ($email) {
                     // Cargar datos para el correo
                     $oferta = DB::table('oferts as o')
                         ->leftJoin('cargos as c', 'o.ofert_position_id', '=', 'c.id')
                         ->leftJoin('empresas as e', 'o.empresa_id', '=', 'e.id')
                         ->where('o.id', $cita->ofert_id)
                         ->select('o.id', 'o.fecha', 'c.nombre as cargo', 'e.nombre as empresa')
                         ->first();

                     $data = [
                         'fecha'       => $cita->fecha ? (new \DateTime($cita->fecha))->format('d/m/Y') : '',
                         'hora'        => $cita->hora ?? '',
                         'modalidad'   => $cita->modalidad ?? '',
                         'contacto'    => $cita->contacto ?? '',
                         'telefono'    => $cita->telefono ?? '',
                         'cargo'       => optional($oferta)->cargo ?? 'Cargo',
                         'empresa'     => optional($oferta)->empresa ?? 'Empresa',
                         'observaciones' => ''
                     ];

                     Mail::send('admin.mail.cita_aprobada', compact('data'), function ($message) use ($email) {
                         $message->to($email)->subject('Aprobación y cita de entrevista');
                     });
                 }
             } catch (\Throwable $ex) {
                 \Log::warning('No se pudo enviar email de cita', ['error' => $ex->getMessage()]);
             }
         }

         return response()->json($cita);
    }

    public function rechazarPostulante(Request $request)
    {
        $request->validate([
            'id_postula_oferta' => 'required|integer|exists:oferts_postulations,id',
            'rejection_reason' => 'nullable|string|max:1000',
        ]);

        $updated = DB::table('oferts_postulations')
            ->where('id', $request->id_postula_oferta)
            ->update([
                'status' => 'rejected',
                'rejection_reason' => $request->input('rejection_reason'),
                'updated_at' => now(),
            ]);

        return response()->json(['success' => (bool)$updated]);
    }

    public function contratarPostulante(Request $request)
    {
        $id = (int) $request->input('ofert_postulation_id');
        if (!$id) {
            return response()->json(['message' => 'Parámetro ofert_postulation_id requerido.'], 422);
        }
        $row = DB::table('oferts_postulations')->where('id', $id)->first();
        if (!$row) {
            return response()->json(['message' => 'Postulación no encontrada.'], 404);
        }
        $st = strtolower((string)($row->status ?? ''));
        if ($st === 'rejected') {
            return response()->json(['message' => 'No es posible contratar una postulación rechazada.'], 409);
        }
        DB::table('oferts_postulations')->where('id', $id)->update([
            'status' => 'hired',
            'updated_at' => now(),
        ]);
        return response()->json(['ok' => true, 'status' => 'hired']);
    }

    public function getDataCurriculo($id)
    {
        
        $sqlPostulaPcd="SELECT
                    op.*,
                    u.cedula AS cedula_postula_pcd,
                    s.nombre,
                    gi.nombre AS desc_grado_instruccion_postula,
                    pf.description AS desc_profesion_postula
                FROM oferts_postulations op
                INNER JOIN fos_user u ON u.id = op.user_id
                LEFT JOIN oferts o ON o.id = op.ofert_id
                LEFT JOIN oferts_profession pf ON pf.id = o.ofert_profession_id
                LEFT JOIN personas_discapacidades p ON p.cedula = u.cedula
                LEFT JOIN datos_laborales dl ON dl.personas_discapacidad_id = p.id
                LEFT JOIN grados_instrucciones gi ON gi.id = dl.grados_instruccion_id
                LEFT JOIN sexos s ON s.id = p.sexo_id
                WHERE op.user_id = ? ";
                    
        $postulaPcd = DB::select($sqlPostulaPcd, [$id]);
        $postulaPcd = (count($postulaPcd) > 0) ? $postulaPcd[0] : null;

        if (!$postulaPcd) {
            return response()->json([
                'message' => 'No se encontraron datos para el usuario especificado'
            ], 404);
        }


        $baseUrl = rtrim(url(''), '/');

    $sqlPCD= "SELECT
            pd.*,
            pc.numero_certificado,
            /* URL de foto preferida si existe en personas_certificadas, sino arma ruta por defecto */
            CASE 
        WHEN pc.url_foto IS NOT NULL AND pc.url_foto <> '' AND LEFT(CONVERT(pc.url_foto USING utf8mb4), 4) = 'http' THEN CONVERT(pc.url_foto USING utf8mb4)
        WHEN pc.url_foto IS NOT NULL AND pc.url_foto <> '' THEN CONCAT(?, '/storage/uploads/pcd/', CONVERT(pc.url_foto USING utf8mb4))
                WHEN pd.id IS NOT NULL THEN CONCAT(?, '/api/storage/uploads/pcd/', pd.id, '.png')
                ELSE NULL
            END AS url_foto,
            tdg.nombre AS tipo_discapacidad_nombre,
            sx.nombre AS sexo_nombre,
            tc.nombre AS tipo_cedula_nombre,
            es.nombre AS estado_nombre,
            mu.nombre AS municipio_nombre,
            pa.nombre AS parroquia_nombre,
            se.nombre AS sector_nombre,
            ec.nombre AS estado_civil_nombre
            FROM
            personas_discapacidades_tipos_discapacidades AS pdtd
            LEFT JOIN tipos_discapacidad_general AS tdg ON pdtd.tipos_discapacidad_id = tdg.tipo_discapacidad_id
            LEFT JOIN personas_discapacidades AS pd ON pdtd.personas_discapacidad_id = pd.id
            LEFT JOIN personas_certificadas AS pc ON pd.id = pc.personas_discapacidad_id
            LEFT JOIN sexos AS sx ON sx.id = pd.sexo_id
            LEFT JOIN tipos_cedulas AS tc ON tc.id = pd.tipos_cedula_id
            LEFT JOIN estados AS es ON es.id = pd.estado_id
            LEFT JOIN municipios AS mu ON mu.id = pd.municipio_id
            LEFT JOIN parroquias AS pa ON pa.id = pd.parroquia_id
            LEFT JOIN sectores AS se ON se.id = pd.sector_id
            LEFT JOIN estados_civiles AS ec ON ec.id = pd.estados_civil_id
            WHERE pd.cedula = ?
            ORDER BY pdtd.personas_discapacidad_id ASC";

                        
           // Usar el alias correcto de cédula retornado por la primera consulta
           $personaDiscapacidad = DB::select($sqlPCD, [$baseUrl, $baseUrl, $postulaPcd->cedula_postula_pcd]);
           $personaDiscapacidad = (count($personaDiscapacidad) > 0) ? $personaDiscapacidad[0] : NULL;

            //FORMACION ACADEMICA
              $formacionAcad = "
                                SELECT
                                    fa.id_formacion_academica,
                                    fa.nivel,
                                    fa.carrera,
                                    fa.instituto,
                                    fa.culminacion,
                                    fa.condicion
                                FROM
                                    formacion_academica fa
                                WHERE
                                    fa.personas_discapacidad_id = ?
                                ORDER BY
                                    fa.culminacion DESC";

                                $formacionAcad = property_exists($postulaPcd, 'id_pcd_postula_pcd')
                                    ? DB::select($formacionAcad, [$postulaPcd->id_pcd_postula_pcd])
                                    : [];

                                $formacionAcad = (count($formacionAcad) > 0) ? $formacionAcad[0] : null;

            //Datos Laborales

            $laborales = "
                SELECT
                    dl.id_datos_laborales,
                    dl.empresa_laboral,
                    dl.cargo_laboral,
                    dl.fecha_ingreso,
                    dl.fecha_egreso,
                    dl.telefono_empresa,
                    dl.correo_empresa,
                    gi.nombre AS desc_grado_instruccion_laboral
                FROM
                    datos_laborales dl
                LEFT JOIN grados_instrucciones gi ON gi.id = dl.grados_instruccion_id
                WHERE
                    dl.personas_discapacidad_id = ?
                ORDER BY
                    dl.fecha_ingreso DESC";

            $laborales = property_exists($postulaPcd, 'id_pcd_postula_pcd')
                ? DB::select($laborales, [$postulaPcd->id_pcd_postula_pcd])
                : [];

            $laborales = (count($laborales) > 0) ? $laborales[0] : null;

            return response()->json([
                'postulaPcd' => $postulaPcd,
                'pdc'        => $personaDiscapacidad,
                'formacion_academica'   => $formacionAcad,
                'laborales'             => $laborales,
                //'idiomas'               => $idiomas
            ]);

        /* 

        
        

        

            //Habilidades y Destrezas


            //Discapacidad


        return $request->all(); */
        
        
    }
    public function downloadCV(Request $request, $id)
    { 
        $personaId = (int) $id;
        $persona = PersonasDiscapacidade::find($personaId);
        
        abort_if(!$persona, 404);

        $pcd_cv  = PcdCv::with(['skills', 'languages', 'academic', 'experiences', 'courses', 'references'])
            ->where('personas_discapacidad_id', $personaId)
            ->first();
       
        // Si no hay CV creado, devolver 404
        abort_if(!$pcd_cv, 404);

        $pdf = Pdf::loadView('admin.pcd_cv.pdf', [ 'persona' => $persona, 'pcd_cv' => $pcd_cv ]);
        $pdf->setPaper('a4');
        $content = $pdf->output();
        $filename = 'cv_'.($persona->cedula ?? 'pcd').'.pdf';
        return response($content, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"'
        ]);
    }
    
    
}
