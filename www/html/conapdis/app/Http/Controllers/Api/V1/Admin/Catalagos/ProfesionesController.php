<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use App\Http\Controllers\Controller;
use App\Models\OfertsProfession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfesionesController extends Controller
{
    public function index()
    {
        $items = OfertsProfession::orderBy('description')->get()->map(function ($item) {
            return [
                'id'    => $item->id,
                'valor' => $item->description,
                'status'=> $item->status,
            ];
        });
        return response()->json($items);
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'estatus'     => 'nullable',
        ]);

        $status = null;
        $estatus = $request->input('estatus');
        if (is_array($estatus)) {
            $status = $estatus['id'] ?? $estatus['value'] ?? $estatus['valor'] ?? null;
        } else {
            $status = $estatus ?? $request->input('status');
        }
        $status = is_null($status) ? 1 : (int) $status;

        $item = OfertsProfession::create([
            'description' => $request->input('descripcion'),
            'status'      => $status,
            //'created_by'  => Auth::id() ?? $request->input('created_by') ?? $request->input('user_id'),
        ]);

        return response()->json(['data' => $item, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id'          => 'required|integer',
            'descripcion' => 'nullable|string|max:255',
            'estatus'     => 'nullable',
        ]);

        $item = OfertsProfession::find($request->input('id'));
        if (!$item) {
            return response()->json(['msg' => 'Registro no encontrado'], 404);
        }

        if ($request->filled('descripcion')) {
            $item->description = $request->input('descripcion');
        }

        $status = null;
        $estatus = $request->input('estatus');
        if (is_array($estatus)) {
            $status = $estatus['id'] ?? $estatus['value'] ?? $estatus['valor'] ?? null;
        } else {
            $status = $estatus ?? $request->input('status');
        }
        if (!is_null($status)) {
            $item->status = (int) $status;
        }

        //$item->updated_by = Auth::id() ?? $request->input('updated_by') ?? $request->input('user_id');
        $item->save();

        return response()->json(['data' => $item, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function destroy($id)
    {
        $item = OfertsProfession::find($id);
        if (!$item) {
            return response()->json(['msg' => 'Registro no encontrado'], 404);
        }
        $item->delete();
        return response()->json(['data' => $item, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
