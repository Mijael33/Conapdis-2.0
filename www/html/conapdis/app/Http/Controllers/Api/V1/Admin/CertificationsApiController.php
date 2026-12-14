<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePositionRequest;
use App\Http\Requests\UpdatePositionRequest;
use App\Http\Resources\Admin\PositionResource;
use App\Models\ActividadEconomica;
use App\Models\TrainingRequest;
use App\Models\Statement;
use App\Models\Position;
use App\Models\Period;
use App\Models\Ofert;
use Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;


class CertificationsApiController extends Controller
{
   
    public function getCertificadosBySearch($cedula)
    {
        $busine_id = (auth()->user()->busine->count() > 0) ? auth()->user()->busine->id : null;

        if ($busine_id) {
            $sql1 = " SELECT 
                            A.*,
                            (
                                SELECT MAX(id) 
                                FROM personas_certificadas 
                                WHERE personas_discapacidad_id = A.ID
                            ) as certificado,
                            (
                                SELECT DATE_FORMAT(MAX(fecha_vencimiento),'%d-%m-%Y')
                                FROM personas_certificadas 
                                WHERE personas_discapacidad_id = A.ID
                            ) as fechavencimiento, 
                            (
                                SELECT CASE WHEN EXISTS (
                                    SELECT 1 FROM personas_discapacidades_empresas 
                                    WHERE personas_discapacidad_id = A.ID 
                                      AND empresa_id != ? 
                                      AND trabaja_actualmente = 'Si'
                                ) THEN 'Si' ELSE 'No' END
                            ) as trabajaactualmente, 
                            (
                                SELECT CASE WHEN EXISTS (
                                    SELECT 1 FROM personas_discapacidades_empresas 
                                    WHERE personas_discapacidad_id = A.ID 
                                      AND empresa_id = ? 
                                      AND trabaja_actualmente = 'Si'
                                ) THEN 'Si' ELSE 'No' END
                            ) as trabajaactualmenteenlaempresa 
                        FROM personas_discapacidades A
                        WHERE cedula = ?";

            $statement = DB::select($sql1, [$busine_id, $busine_id, $cedula]);

            // Si no hay resultados, devolver array vacío con status 200
            if (empty($statement)) {
                return response()->json([], Response::HTTP_OK);
            }

            // Calcular si el certificado está vencido de forma segura
            $fechaActual = new \DateTime();
            $fechavencimientoStr = $statement[0]->fechavencimiento ?? null;
            $fechavencimiento = null;
            if ($fechavencimientoStr) {
                $fechavencimiento = \DateTime::createFromFormat('d-m-Y', $fechavencimientoStr)
                    ?: \DateTime::createFromFormat('d/m/Y', $fechavencimientoStr);
            }

            if ($fechavencimiento instanceof \DateTime) {
                $statement[0]->vencido = ($fechaActual > $fechavencimiento) ? "Si" : "No";
            } else {
                $statement[0]->vencido = "No";
            }

            return response()->json($statement, Response::HTTP_OK);
        } else {
            $sql2 = " SELECT A.*,
                           (
                               SELECT MAX(id) FROM personas_certificadas WHERE personas_discapacidad_id = A.ID
                           ) as certificado,
                           (
                               SELECT DATE_FORMAT(MAX(fecha_vencimiento),'%d/%m/%Y') 
                               FROM personas_certificadas 
                               WHERE personas_discapacidad_id = A.ID
                           ) as fechavencimiento,
                            'No' as trabajaactualmente, 
                            'No' as trabajaactualmenteenlaempresa 
                        FROM personas_discapacidades A 
                        WHERE cedula = ?";

            $statement = DB::select($sql2, [$cedula]);

            // Si no hay resultados, devolver array vacío con status 200
            if (empty($statement)) {
                return response()->json([], Response::HTTP_OK);
            }
        }

        return response()->json($statement, Response::HTTP_OK);
    }
    

    
}
