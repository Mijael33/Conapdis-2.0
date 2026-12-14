<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use App\Models\Jornada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class JornadasController extends Controller
{
    public function getJornadas()
    {
        $results = DB::table('jornadas as p')
            ->select('p.id as id', 'p.nombre as valor')
            ->where('p.status', '=', 1)
            ->distinct()
            ->get();

        return response()->json($results);
    }

    public function getJornadaById($id)
    {
        $results = DB::table('jornadas AS p') // Alias for table name
            ->select([
                'a.id AS tipoJornada',
                'p.id',
                'p.nombre',
                DB::raw('DATE_FORMAT(p.fecha_inicio, "%m/%d/%Y") AS fechaInicio'),
                DB::raw('DATE_FORMAT(p.fecha_fin, "%m/%d/%Y") AS fechaFin'),
                'j.id AS EstadoDireccion',
                'l.id AS MunicipioDireccion',
                'k.id AS SectorDireccion',
                'm.id AS ParroquiaDireccion',
                'p.av_calle as avCalle',
                'p.sitio',
                'p.descripcion',
                'p.status',
            ])
            ->leftJoin('tipos_jornadas AS a', 'a.id', '=', 'p.tipos_jornada_id') // Assuming foreign key column
            ->leftJoin('estados AS j', 'j.id', '=', 'p.estado_id') // Assuming table and column names
            ->leftJoin('municipios AS l', 'l.id', '=', 'p.municipio_id')
            ->leftJoin('parroquias AS m', 'm.id', '=', 'p.parroquia_id')
            ->leftJoin('sectores AS k', 'k.id', '=', 'p.sector_id')
            ->where('p.id', '=', $id)
            ->get();
        return response()->json($results);
    }

    public function getJornadaBySearch($search)
    {

        $results = DB::table('jornadas as p')
            ->select('p.id as id', 'p.nombre as valor')
            ->where('p.nombre', 'like', '%' . $search . '%')
            ->orWhere('p.sitio', 'like', '%' . $search . '%')
            ->orWhere('p.id', 'like', '%' . $search . '%')
            ->distinct()
            ->get();
        return response()->json($results);
    }

    public function store(Request $request)
    {

        $data                           = new Jornada();
        $data->tipos_jornada_id         = $request->tipojornada['id'];
        $data->nombre                   = $request->nombre;
        $data->fecha_inicio             = $request->fechainicio;
        $data->fecha_fin                = $request->fechafin;
        $data->estado_id                = $request->estadodireccion['id'];
        $data->municipio_id             = $request->municipiodireccion['id'];
        $data->parroquia_id             = $request->parroquiadireccion['id'];
        $data->sector_id                = $request->sectordireccion['id'];
        $data->av_calle                 = $request->avcalle;
        $data->sitio                    = $request->sitio;
        $data->descripcion              = '';
        $data->status                   = $request->status;    
        $data->save();


        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    {

        $data                           = Jornada::find($request->id);
        $data->tipos_jornada_id         = $request->tipojornada['id'];
        $data->nombre                   = $request->nombre;
        $data->fecha_inicio             = $request->fechainicio;
        $data->fecha_fin                = $request->fechafin;
        $data->estado_id                = $request->estadodireccion['id'];
        $data->municipio_id             = $request->municipiodireccion['id'];
        $data->parroquia_id             = $request->parroquiadireccion['id'];
        $data->sector_id                = $request->sectordireccion['id'];
        $data->av_calle                 = $request->avcalle;
        $data->sitio                    = $request->sitio;
        $data->descripcion              = '';
        $data->status                   = $request->status;
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function delete($id)
    {
        $data = Jornada::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
