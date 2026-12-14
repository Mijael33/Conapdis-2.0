<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Gate;
use Carbon\Carbon;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PersonasDiscapacidade;
use App\Http\Requests\StoreCountryRequest;
use App\Http\Requests\UpdateCountryRequest;
use App\Http\Resources\Admin\CountryResource;
use Symfony\Component\HttpFoundation\Response;

class EstadisticasApiController extends Controller
{
    public function getPersonasDiscapacitadas(Request $request)
    {
        $results = DB::table('personas_discapacidades as p')
            ->join('sexos as a', 'p.sexo_id', '=', 'a.id')
            ->selectRaw('count(case when a.id = 1 then 1 else 0 end) as masculinos,
                         count(case when a.id = 2 then 1 else 0 end) as femeninos')
            ->get();

        $masculinos = $results[0]->masculinos;
        $femeninos = $results[0]->femeninos;

        return response()->json(['masculino' => $masculinos, 'femenino' => $femeninos]);

        //return $results;
    }

    public function getPersonRegister(Request $request)
    {
        $periodo = $request->get('periodo');

        $query = DB::table('personas_discapacidades as p')
            ->leftJoin('sexos as s', 'p.sexo_id', '=', 's.id');

        if ($periodo) {
            // Aplica filtro por año si viene "periodo"
            $query->whereYear('p.created_at', '=', $periodo);
        }

        $results = $query->selectRaw('
                COUNT(p.id) AS totalregistradas,
                COUNT(CASE WHEN p.sexo_id = 1 THEN 1 END) AS masculinos,
                COUNT(CASE WHEN p.sexo_id = 3 THEN 1 END) AS femeninos,
                COUNT(CASE WHEN p.sexo_id NOT IN (1,3) OR p.sexo_id IS NULL THEN 1 END) AS no_especificado,
                COUNT(CASE WHEN p.embarazada = "si" THEN 1 END) AS embarazadas,
                COUNT(CASE WHEN p.encamado = "si" THEN 1 END) AS encamados,
                COUNT(CASE WHEN p.calificada = "si" THEN 1 END) AS calificadas,
                COUNT(CASE WHEN p.calificada = "no" THEN 1 END) AS nocalificadas
            ')
            ->get();

        $totalcertificadas = DB::table('personas_certificadas as p')
            ->selectRaw('count(p.id) as total')
            ->get();

        // Acceder a los resultados
        $masculinos     = $results[0]->masculinos;
        $femeninos      = $results[0]->femeninos;
        $embarazadas    = $results[0]->embarazadas;
        $encamados      = $results[0]->encamados;
        $calificadas    = $results[0]->calificadas;
        $nocalificadas  = $results[0]->nocalificadas;
        $total          = $results[0]->totalregistradas;
        $no_especificado= $results[0]->no_especificado;

        return response()->json([
            'totalregistradas' => $total,
            'masculinos'    => $masculinos,
            'femeninos'     => $femeninos,
            'embarazadas'   => $embarazadas,
            'encamados'     => $encamados,
            'calificadas'   => $calificadas,
            'nocalificadas' => $nocalificadas,
            'no_especificado' => $no_especificado,
            'certificadas'  => $totalcertificadas[0]->total
        ]);
    }

    public function getPersonByState(Request $request)
    {
        $results = DB::table('personas_discapacidades')
            ->join('fos_user', 'personas_discapacidades.created_by', '=', 'fos_user.username')
            ->join('estados', 'fos_user.id_estado', '=', 'estados.id')
            ->selectRaw('count(*) as total, estados.nombre')
            ->groupBy('fos_user.id_estado')
            ->orderBy('total', 'desc')
            ->get();
        return response()->json($results);
    }

    public function getPersonCertificateByState(Request $request)
    {
        $results = DB::table('personas_certificadas')
            ->join('fos_user', 'personas_certificadas.created_by', '=', 'fos_user.username')
            ->join('estados', 'fos_user.id_estado', '=', 'estados.id')
            ->selectRaw('count(*) as total, estados.nombre')
            ->groupBy('fos_user.id_estado')
            ->orderBy('total', 'desc')
            ->get();
        return response()->json($results);
    }
    public function getBonus(Request $request)
    {
        $results = DB::table('personas_discapacidades as p')
            ->selectRaw('count(*) as total, COALESCE(p.bonoJose, "Sin Registrar") as bonoJose')
            ->groupBy('p.bonoJose')
            ->get();
        return response()->json($results);
    }
    public function getRangeAge(Request $request)
    {
        $ageExpr = 'TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE())';

        $totales = DB::table('personas_discapacidades')
            ->whereNotNull('fecha_nacimiento')
            ->where('fecha_nacimiento', '<=', DB::raw('CURDATE()'))
            ->selectRaw("SUM(CASE WHEN $ageExpr < 18 THEN 1 ELSE 0 END) AS menores_18")
            ->selectRaw("SUM(CASE WHEN $ageExpr BETWEEN 18 AND 35 THEN 1 ELSE 0 END) AS adultos_18_35")
            ->selectRaw("SUM(CASE WHEN $ageExpr BETWEEN 36 AND 59 THEN 1 ELSE 0 END) AS adultos_36_59")
            ->selectRaw("SUM(CASE WHEN $ageExpr >= 60 THEN 1 ELSE 0 END) AS mayores_60")
            ->first();

        return [
            ["tipo" => "Menores de 18 años", "Total" => (int) $totales->menores_18],
            ["tipo" => "Adulto 18 a 35 años", "Total" => (int) $totales->adultos_18_35],
            ["tipo" => "Adulto 36 a 59 años", "Total" => (int) $totales->adultos_36_59],
            ["tipo" => "Adulto mayor 60+ años", "Total" => (int) $totales->mayores_60],
        ];
    }
    public function getSpecificDisability(Request $request)
    {
        $results = DB::table('personas_discapacidades_tipos_discapacidades as p')
            ->selectRaw('count(e.id) as total, e.nombre as valorDiscapacidadEspecifica')
            ->join('tipos_discapacidad_general as e', 'p.tipos_discapacidad_general_id', '=', 'e.id')
            ->groupBy('e.nombre')
            ->orderBy('total', 'desc')
            ->get();

        return response()->json($results);
    }
    public function getGeneralDisability(Request $request)
    {
        $results = DB::table('personas_discapacidades_tipos_discapacidades as p')
            ->selectRaw('count(f.id) as total, f.nombre as valorDiscapacidadGeneral')
            ->join('tipos_discapacidad_especifica as f', 'p.tipos_discapacidad_especifica_id', '=', 'f.id')
            ->groupBy('f.nombre')
            ->orderBy('total', 'desc')
            ->get();

        return response()->json($results);
    }

    public function getPersonasDiscapacitadasbySex(Request $request) {}
}
