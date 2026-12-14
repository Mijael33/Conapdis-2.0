<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Gate;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCountryRequest;
use App\Http\Requests\UpdateCountryRequest;
use App\Http\Resources\Admin\CountryResource;
use App\Models\Declaracione;
use Symfony\Component\HttpFoundation\Response;

class DeclaracionesApiController extends Controller
{
    public function index()
    {
        //abort_if(Gate::denies('country_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return CountryResource::collection(Country::all());
    }

    public function store(StoreCountryRequest $request)
    {
        $country = Country::create($request->all());

        return (new CountryResource($country))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Country $country)
    {
        abort_if(Gate::denies('country_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new CountryResource($country);
    }

    public function update(UpdateCountryRequest $request, Country $country)
    {
        $country->update($request->all());

        return (new CountryResource($country))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(Country $country)
    {
        abort_if(Gate::denies('country_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $country->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function getDeclaracionesBusine($id=null)
    {
        $sql="SELECT 
                    p.id as Codigo,
                    DATE_FORMAT(p.fecha_registro,'%d/%m/%Y') as FechaRegistro,
                    p.numero_total_trabajadores as CantidadTrabajadores,
                    p.trabajadores_discapacidad as PersonasConDiscapacidad,
                    b.nombre as Periodo
            FROM declaraciones AS p
            INNER JOIN periodos as b ON p.periodo = b.id 
            INNER JOIN empresas as a ON p.empresa_id = a.id
            WHERE a.id = ? ";

        $declaraciones = DB::select($sql, [$id]);

        return response()->json($declaraciones);
    }

    public function getPersonasVinculadasBusine($id=null)
    {
        $sql="SELECT  
                p.id, 
                a.cedula as Cedula,
                a.nombres as Nombres,
                a.apellidos as Apellidos,
                p.trabaja_actualmente as trabajaActualmente,
                DATE_FORMAT(p.trabaja_desde,'%d/%m/%Y')  as Ingreso,
                DATE_FORMAT(p.trabajo_hasta,'%d/%m/%Y') as Egreso
            FROM personas_discapacidades_empresas p 
            INNER JOIN empresas as b ON p.empresa_id = b.id  
            LEFT JOIN personas_discapacidades as a ON  p.personas_discapacidad_id = a.id
            where b.id = ? ";
        
        $empresa = DB::select($sql, [$id]);

        return response()->json($empresa);;

        $declaraciones = DB::select($sql, [$id]);

        return response()->json($declaraciones);
    }

    public function deleteDeclaracion($id)
    {
        $declaracion = Declaracione::withTrashed()->find($id);

        if (!$declaracion) {
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-warning',
                    'mensaje' => [
                        'msg' => 'Registro no encontrado',
                        'id' => null,
                    ]
                ]
            ], Response::HTTP_NOT_FOUND);
        }

        if ($declaracion->trashed()) {
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-info',
                    'mensaje' => [
                        'msg' => 'El registro ya estaba eliminado',
                        'id' => $declaracion->id,
                        'deleted_at' => $declaracion->deleted_at,
                    ]
                ]
            ]);
        }

        $declaracion->delete();

        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Eliminado',
                    'id' => $declaracion->id,
                ]
            ]
        ]);
    }

    public function getDeclaracionPdfData($id)
    {
        $declaracion = Declaracione::withTrashed()->find($id);
        if (!$declaracion) {
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-warning',
                    'mensaje' => [
                        'msg' => 'Declaración no encontrada',
                        'id' => $id,
                    ]
                ]
            ], Response::HTTP_NOT_FOUND);
        }

        $sql = "SELECT 
                    d.id as Codigo,
                    DATE_FORMAT(d.fecha_registro,'%d/%m/%Y') as FechaRegistro,
                    d.numero_total_trabajadores as CantidadTrabajadores,
                    d.trabajadores_discapacidad as PersonasConDiscapacidad,
                    p.nombre as Periodo,
                    e.rif as rif,
                    e.nombre as NombreEmpresa,
                    se.nombre as sector,
                    te.nombre as TipoEmpresa,
                    e.numero_patronal_ivss as numeroPatronalIvss,
                    e.objeto_empresa as objetoEmpresa,
                    ae.nombre as actividad,
                    e.telefono1 as telefono1,
                    e.fax as fax,
                    e.correo_electronico as correoElectronico,
                    st.nombre as EstadoDireccion,
                    mu.nombre as MunicipioDireccion,
                    e.direccion as direccion,
                    d.personas_discapacidades as personas_discapacidades
                FROM declaraciones d
                INNER JOIN empresas e ON d.empresa_id = e.id
                LEFT JOIN periodos p ON d.periodo = p.id
                LEFT JOIN tipos_sector_empresa se ON e.sectores_empresa_id = se.id
                LEFT JOIN tipos_empresas te ON e.tipos_empresa_id = te.id
                LEFT JOIN actividades_economicas ae ON e.actividades_economica_id = ae.id
                LEFT JOIN estados st ON e.estado_id = st.id
                LEFT JOIN municipios mu ON e.municipio_id = mu.id
                WHERE d.id = ?";

        $rows = DB::select($sql, [$id]);
        if (empty($rows)) {
            return response()->json([]);
        }

        $row = (array) $rows[0];

        $personas = [];

        // Fuente principal: declaraciones_detalles (relación declaracion_id -> personas_discapacidad_id)
        $sqlPersonas = "SELECT 
                pd.id,
                pd.cedula,
                pd.nombres,
                pd.apellidos,
                (SELECT id FROM personas_certificadas pc WHERE pc.personas_discapacidad_id = pd.id LIMIT 1) as certificado,
                (SELECT DATE_FORMAT(pc.created_at, '%d/%m/%Y') FROM personas_certificadas pc WHERE pc.personas_discapacidad_id = pd.id ORDER BY pc.id DESC LIMIT 1) as FechaRegistro
            FROM declaraciones_detalles dd
            INNER JOIN personas_discapacidades pd ON pd.id = dd.personas_discapacidad_id
            WHERE dd.declaracion_id = ?";
        $personas = DB::select($sqlPersonas, [$id]);
        $personas = array_map(fn ($p) => (array) $p, $personas);

        // Fallback legacy: si no hay detalles, intentar inferir desde el campo declaraciones.personas_discapacidades
        if (empty($personas)) {
            $raw = $row['personas_discapacidades'] ?? null;
            $ids = [];
            if (is_string($raw) && trim($raw) !== '') {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    foreach ($decoded as $item) {
                        if (is_array($item) && isset($item['id'])) {
                            $ids[] = (int) $item['id'];
                        } elseif (is_numeric($item)) {
                            $ids[] = (int) $item;
                        }
                    }
                } else {
                    $parts = preg_split('/\s*,\s*/', $raw, -1, PREG_SPLIT_NO_EMPTY);
                    foreach ($parts as $p) {
                        if (is_numeric($p)) {
                            $ids[] = (int) $p;
                        }
                    }
                }
            }
            $ids = array_values(array_unique(array_filter($ids)));

            if (!empty($ids)) {
                $in = implode(',', array_fill(0, count($ids), '?'));
                $sqlPersonasFallback = "SELECT 
                        pd.id,
                        pd.cedula,
                        pd.nombres,
                        pd.apellidos,
                        (SELECT id FROM personas_certificadas pc WHERE pc.personas_discapacidad_id = pd.id LIMIT 1) as certificado,
                        (SELECT DATE_FORMAT(pc.created_at, '%d/%m/%Y') FROM personas_certificadas pc WHERE pc.personas_discapacidad_id = pd.id ORDER BY pc.id DESC LIMIT 1) as FechaRegistro
                    FROM personas_discapacidades pd
                    WHERE pd.id IN ($in)";
                $personas = DB::select($sqlPersonasFallback, $ids);
                $personas = array_map(fn ($p) => (array) $p, $personas);
            }
        }

        // El frontend legacy espera un array con el primer elemento conteniendo todas las propiedades + personas
        unset($row['personas_discapacidades']);
        $row['personas'] = $personas;

        return response()->json([$row]);
    }
}
