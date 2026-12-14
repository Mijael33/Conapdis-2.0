<?php

namespace App\Http\Controllers\Api\V1\Admin\Catalagos;

use Gate;
use App\Models\User;
use App\Models\AdRole;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\Admin\UserResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreUserBussinesRequest;
use App\Models\Period;
use Illuminate\Support\Facades\Auth;

class PeriodoController extends Controller
{
    /**
     * Normalize incoming estatus/status payload to an integer status id.
     * Accepts:
     * - estatus: { id: 1, valor: "Activo" }
     * - estatus: 1
     * - status: 1 (backward compatibility)
     */
    private function normalizeStatus(Request $request): ?int
    {
        $estatus = $request->input('estatus');
        $statusId = null;

        if (is_array($estatus)) {
            // Try common keys for the id inside the object
            $statusId = $estatus['id'] ?? $estatus['value'] ?? $estatus['valor'] ?? null;
        } elseif (!is_null($estatus)) {
            $statusId = $estatus;
        }

        // Fallback to plain 'status' if provided
        if (is_null($statusId)) {
            $statusId = $request->input('status');
        }

        return is_null($statusId) ? null : (int) $statusId;
    }

    public function index()
    {
        $paises = Period::all()->map(function ($pais) {
            return [
                'id'    => $pais->id,
                'valor' => $pais->nombre,
                'estatus' => $pais->status,
                'fecha_inicio' => $pais->fecha_inicio,
                'fecha_fin' => $pais->fecha_fin,
            ];
        });

        return response()->json($paises);
    }

    public function store(Request $request)
    {
        // Basic validation according to provided payload shape
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'estatus'     => 'nullable',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin'    => 'nullable|date',
        ]);

    $data = new Period();
    $data->nombre = $request->input('descripcion');
    $data->fecha_inicio = $request->input('fecha_inicio');
    $data->fecha_fin = $request->input('fecha_fin');
    // Forzar que el nuevo periodo creado quede como activo (status = 1)
    $data->status = 1;
    // Audit fields
    $data->created_by = Auth::id() ?? $request->input('created_by') ?? $request->input('user_id');
    $data->save();

    // Poner el resto de periodos como inactivos (status = 2), excepto el creado
    Period::where('id', '<>', $data->id)->update(['status' => 2]);

    return response()->json(['data' => $data, 'msg' => 'Registro Creado con Éxito']);
    }

    public function update(Request $request)
    {
        // Validate input; descripcion and estatus are optional on update
        $request->validate([
            'id'          => 'required|integer',
            'descripcion' => 'nullable|string|max:255',
            'estatus'     => 'nullable',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin'    => 'nullable|date',
        ]);

        $data = Period::find($request->input('id'));
        if (!$data) {
            return response()->json(['msg' => 'Registro no encontrado'], 404);
        }

        if ($request->filled('descripcion')) {
            $data->nombre = $request->input('descripcion');
        }

        // Si vienen fechas en la petición, actualizarlas
        if ($request->filled('fecha_inicio')) {
            $data->fecha_inicio = $request->input('fecha_inicio');
        }
        if ($request->filled('fecha_fin')) {
            $data->fecha_fin = $request->input('fecha_fin');
        }

        $data->updated_by = Auth::id() ?? $request->input('updated_by') ?? $request->input('user_id');

        // Forzar que el periodo actualizado quede como activo (status = 1)
        $data->status = 1;

        $data->save();

        // Poner el resto de periodos como inactivos (status = 2), excepto el actualizado
        Period::where('id', '<>', $data->id)->update(['status' => 2]);

        return response()->json(['data' => $data, 'msg' => 'Registro Actualizado con Éxito']);
    }

    public function destroy($id)
    {
        $data = Period::find($id);
        $data->delete();

        return response()->json(['data' => $data, 'msg' => 'Registro Eliminado con Éxito']);
    }
}
