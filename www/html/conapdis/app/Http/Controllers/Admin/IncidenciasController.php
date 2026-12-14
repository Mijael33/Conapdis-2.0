<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Busine;
use App\Models\Incidencia;
use Illuminate\Http\Request;
use App\Models\IncidenciaEstatus;
use App\Models\IncidenciaCategoria;

class IncidenciasController extends Controller
{
    public function index(Request $request)
    {
        $query = Incidencia::query()
            ->with([
                'reporter',
                'categoria',
                'estatus',
                'empresa',
                'assignedUser',
                'comentarios' => fn($q) => $q->latest()->limit(1),
            ]);

        if ($request->filled('estatus')) {
            $query->whereHas('estatus', fn($q) => $q->where('slug', $request->input('estatus')));
        } else {
            $query->whereHas('estatus', fn($q) => $q->where('es_final', false));
        }

        if ($request->filled('categoria')) {
            $query->whereHas('categoria', fn($q) => $q->where('slug', $request->input('categoria')));
        }

        if ($request->filled('prioridad')) {
            $query->where('prioridad', (int) $request->input('prioridad'));
        }

        $incidencias = $query->orderBy('prioridad')->latest()->paginate(50)->withQueryString();
        $estatuses = IncidenciaEstatus::orderBy('id')->get();
        $categorias = IncidenciaCategoria::orderBy('es_error', 'desc')->orderBy('prioridad_por_defecto')->get();

        return view('admin.incidencias.index', compact('incidencias', 'estatuses', 'categorias'));
    }

    public function show(Incidencia $incidencia)
    {
        $incidencia->load(['reporter', 'categoria', 'estatus', 'comentarios.user', 'empresa', 'assignedUser']);
        $estatuses = IncidenciaEstatus::orderBy('id')->get();
        $categorias = IncidenciaCategoria::orderBy('es_error', 'desc')->orderBy('prioridad_por_defecto')->get();
        $empresas = Busine::query()->orderBy('nombre')->limit(500)->get();
        $modulos = \App\Models\Modulo::query()->orderBy('name')->get();

        return view('admin.incidencias.show', compact('incidencia', 'estatuses', 'categorias', 'empresas', 'modulos'));
    }

    public function update(Request $request, Incidencia $incidencia)
    {
        $validated = $request->validate([
            'categoria_id' => ['required', 'exists:incidencia_categorias,id'],
            'estatus_id' => ['required', 'exists:incidencia_estatus,id'],
            'prioridad' => ['required', 'integer', 'min:1', 'max:4'],
            'empresa_id' => ['nullable', 'exists:empresas,id'],
            'afectado_modulo_id' => ['nullable', 'exists:modulos,id'],
        ]);

        $incidencia->fill($validated);

        // timestamps de negocio
        $estatus = IncidenciaEstatus::find($validated['estatus_id']);
        if ($estatus && $estatus->slug === 'en-revision' && !$incidencia->atendido_at) {
            $incidencia->atendido_at = now();
        }
        if ($estatus && $estatus->es_final && !$incidencia->cerrado_at) {
            $incidencia->cerrado_at = now();
        }

        // Guardar referencia de módulo/gerencia afectada en meta para evitar cambios de esquema
        $meta = (array) ($incidencia->meta ?? []);
        if ($request->filled('afectado_modulo_id')) {
            $m = \App\Models\Modulo::find($request->input('afectado_modulo_id'));
            $meta['afectado_modulo_id'] = $m?->id;
            $meta['afectado_gerencia'] = $m?->gerencia;
            $incidencia->afectado_modulo_id = $m?->id;
        } else {
            unset($meta['afectado_modulo_id'], $meta['afectado_gerencia']);
            $incidencia->afectado_modulo_id = null;
        }
        $incidencia->meta = $meta;

        $incidencia->save();

        return back()->with('message', 'Incidencia actualizada.');
    }

    public function storeComentario(Request $request, Incidencia $incidencia)
    {
        $validated = $request->validate([
            'mensaje' => ['required', 'string', 'min:2'],
            'es_interno' => ['nullable', 'boolean'],
        ]);

        $incidencia->comentarios()->create([
            'user_id' => $request->user()->id,
            'mensaje' => $validated['mensaje'],
            'es_interno' => (bool) ($validated['es_interno'] ?? true),
        ]);

        return back()->with('message', 'Comentario agregado.');
    }
}
