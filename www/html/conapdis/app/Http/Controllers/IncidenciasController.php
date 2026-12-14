<?php

namespace App\Http\Controllers;

use App\Models\Modulo;
use App\Models\Incidencia;
use Illuminate\Http\Request;
use App\Models\IncidenciaEstatus;
use App\Models\IncidenciaCategoria;
use Illuminate\Support\Facades\Notification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File as FileFacade;
use Illuminate\Support\Facades\Storage;
use App\Notifications\IncidenciaErrorReportada;

class IncidenciasController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Incidencia::query()
            ->with(['categoria', 'estatus'])
            ->where('reporter_user_id', $user->id)
            ->orderBy('prioridad')
            ->latest();

        if ($request->filled('estatus')) {
            $query->whereHas('estatus', fn($q) => $q->where('slug', $request->input('estatus')));
        } else {
            $query->whereHas('estatus', fn($q) => $q->where('es_final', false));
        }

        $incidencias = $query->paginate(20)->withQueryString();
        $estatuses = IncidenciaEstatus::orderBy('id')->get();

        return view('incidencias.index', compact('incidencias', 'estatuses'));
    }

    public function create(Request $request)
    {
        $categorias = IncidenciaCategoria::orderBy('es_error', 'desc')->orderBy('prioridad_por_defecto')->get();

        return view('incidencias.create', [
            'categorias' => $categorias,
            'prefill' => [
                'seccion_nombre' => $request->query('seccion', ''),
                'url' => $request->query('url', ''),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $maxKb = (int) config('incidencias.max_image_kb', 4096);

        $validated = $request->validate([
            'seccion_nombre' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'string', 'max:2048'],
            'categoria_id' => ['required', 'exists:incidencia_categorias,id'],
            'descripcion' => ['required', 'string', 'min:10'],
            'foto' => ['nullable', 'image', 'max:' . $maxKb],
            // Compatibilidad con pantallas que envían el archivo como "photo" (ej. PCD-CV)
            'photo' => ['nullable', 'image', 'max:' . $maxKb],
        ]);

        $categoria = IncidenciaCategoria::findOrFail($validated['categoria_id']);
        $estatusAbierta = IncidenciaEstatus::where('slug', 'abierta')->firstOrFail();

        $modulo = null;
        $gerencia = null;
        if (!empty($user->modulo_id)) {
            $modulo = Modulo::find($user->modulo_id);
            $gerencia = $modulo?->gerencia;
        }

        $fotoPath = null;
        $fotoOriginal = null;
        $fotoMime = null;
        if ($request->hasFile('foto') || $request->hasFile('photo')) {
            $file = $request->file('foto') ?: $request->file('photo');

            if (!$file instanceof UploadedFile) {
                return back()
                    ->withErrors(['foto' => 'El archivo adjunto no es válido. Intenta nuevamente.'])
                    ->withInput();
            }

            if (!$file->isValid()) {
                Log::warning('Incidencias: upload inválido', [
                    'userId' => $user->id ?? null,
                    'error' => $file->getError(),
                    'clientName' => $file->getClientOriginalName(),
                    'clientMime' => $file->getClientMimeType(),
                ]);
                return back()
                    ->withErrors(['foto' => 'La foto no pudo cargarse. Intenta nuevamente o adjunta otra imagen.'])
                    ->withInput();
            }

            $fotoOriginal = $file->getClientOriginalName();
            $fotoMime = $file->getClientMimeType();

            try {
                // Mantener consistencia con PCD-CV (uploads/*)
                $fotoPath = $file->store('uploads/incidencias', 'public');
            } catch (\Throwable $e) {
                Log::error('Incidencias: error al guardar foto (store)', [
                    'userId' => $user->id ?? null,
                    'message' => $e->getMessage(),
                    'realPath' => $file->getRealPath(),
                    'pathName' => $file->getPathname(),
                    'clientName' => $fotoOriginal,
                    'clientMime' => $fotoMime,
                ]);

                // Fallback: intentar mover manualmente al disco público
                try {
                    $dir = storage_path('app/public/uploads/incidencias');
                    if (!FileFacade::isDirectory($dir)) {
                        FileFacade::makeDirectory($dir, 0755, true);
                    }
                    $ext = $file->getClientOriginalExtension() ?: 'jpg';
                    $name = uniqid('', true) . '.' . $ext;
                    $file->move($dir, $name);
                    // Confirmar existencia
                    if (FileFacade::exists($dir . DIRECTORY_SEPARATOR . $name)) {
                        $fotoPath = 'uploads/incidencias/' . $name;
                    } else {
                        throw new \RuntimeException('No se encontró el archivo movido en destino');
                    }
                } catch (\Throwable $e2) {
                    Log::error('Incidencias: error al guardar foto (fallback move)', [
                        'userId' => $user->id ?? null,
                        'message' => $e2->getMessage(),
                        'clientName' => $fotoOriginal,
                        'clientMime' => $fotoMime,
                    ]);
                    report($e2);

                    return back()
                        ->withErrors(['foto' => 'Ocurrió un error al guardar la foto. Intenta nuevamente o adjunta otra imagen.'])
                        ->withInput();
                }
            }
        }

        $prioridad = $categoria->es_error ? 1 : (int) ($categoria->prioridad_por_defecto ?: 3);

        $incidencia = Incidencia::create([
            'reporter_user_id' => $user->id,
            'reporter_empresa_id' => $user->empresa_id,
            'reporter_modulo_id' => $modulo?->id,
            'reporter_gerencia' => $gerencia,
            'categoria_id' => $categoria->id,
            'estatus_id' => $estatusAbierta->id,
            'prioridad' => $prioridad,
            'seccion_nombre' => $validated['seccion_nombre'],
            'url' => $validated['url'] ?? null,
            'descripcion' => $validated['descripcion'],
            'foto_path' => $fotoPath,
            'foto_original' => $fotoOriginal,
            'foto_mime' => $fotoMime,
            'meta' => [
                'user_agent' => (string) $request->userAgent(),
                'ip' => (string) $request->ip(),
            ],
        ]);

        // Notificación inmediata para errores (prioridad 1)
        if ($categoria->es_error) {
            $emails = config('incidencias.error_emails', []);
            if (!empty($emails)) {
                Notification::route('mail', $emails)->notify(new IncidenciaErrorReportada($incidencia));
            }
        }

        return redirect()->route('incidencias.show', $incidencia)->with('message', 'Incidencia creada correctamente.');
    }

    public function show(Request $request, Incidencia $incidencia)
    {
        $user = $request->user();

        // Dueño o admin
        if ($incidencia->reporter_user_id !== $user->id && !$user->is_admin) {
            abort(403);
        }

        $incidencia->load(['categoria', 'estatus', 'comentarios.user']);

        return view('incidencias.show', compact('incidencia'));
    }

    public function storeComentario(Request $request, Incidencia $incidencia)
    {
        $user = $request->user();

        if ($incidencia->reporter_user_id !== $user->id && !$user->is_admin) {
            abort(403);
        }

        $validated = $request->validate([
            'mensaje' => ['required', 'string', 'min:2'],
        ]);

        $incidencia->comentarios()->create([
            'user_id' => $user->id,
            'mensaje' => $validated['mensaje'],
            'es_interno' => false,
        ]);

        return back()->with('message', 'Comentario enviado.');
    }
}
