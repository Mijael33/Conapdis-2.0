<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Presidente;

class PresidenteController extends Controller
{
    public function index()
    {
        $paises = Presidente::all()->map(function ($pais) {
            return [
                'id'    => $pais->id,
                'valor' => $pais->nombre
            ];
        });

        return response()->json($paises);
    }

    public function show() {}

    public function store(Request $request)
    {
        $data = new Presidente();
        $data->nombre = $request->descripcion;
        $data->save();

        return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    {

        $data = Presidente::find($request->id);
        $data->nombre = $request->descripcion;
        $data->update();

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function destroy($id)
    {
        $data = Presidente::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }

    public function getPresidenteActual()
    {
        $presidente = DB::table('presidente')
            ->orderBy('created_at', 'desc')
            ->limit(1)
            ->value('nombre');

        return response()->json(['presidente' => $presidente], 200);
    }
}
