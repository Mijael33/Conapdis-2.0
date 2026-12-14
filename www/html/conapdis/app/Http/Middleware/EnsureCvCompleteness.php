<?php

namespace App\Http\Middleware;

use App\Models\PcdCv;
use App\Models\PersonasDiscapacidade;
use App\Services\CvCompletenessService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class EnsureCvCompleteness
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        $personaId = null;
        if ($user) {
            if (!empty($user->persona_discapacidad_id)) {
                $personaId = (int) $user->persona_discapacidad_id;
            } elseif (!empty($user->cedula)) {
                $persona = PersonasDiscapacidade::where('cedula', $user->cedula)->first();
                $personaId = $persona?->id;
            }
        }

        $cv = $personaId ? PcdCv::with(['skills','languages','academicRecords','workExperiences','courses','references'])
            ->where('personas_discapacidad_id', $personaId)
            ->first() : null;

        $service = new CvCompletenessService();
        $result = $service->compute($cv);

        // Share with views for this request
        View::share('cvCompleteness', $result);

        // Enforce on postulation endpoint
        if ($request->routeIs('admin.ofertas.postular') || $request->routeIs('ofertas.postular')) {
            if (!$result['is_complete']) {
                $message = 'Debe completar su currículum para poder postularse a las ofertas laborales.';
                if ($request->expectsJson() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $message, 'cv' => $result], 422);
                }
                return redirect()->route('admin.pcd_cv.index')->with('warning', $message);
            }
        }

        // Optional: Enforce on oferta detail view to prevent access when CV incompleto
        if ($request->routeIs('admin.ofertas.show') || $request->routeIs('ofertas.show')) {
            if (!$result['is_complete']) {
                $message = 'Debe completar su currículum (100%) para ver los detalles de una oferta.';
                if ($request->expectsJson() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $message, 'cv' => $result], 403);
                }
                return redirect()->route('admin.ofertas.index')->with('warning', $message);
            }
        }

        return $next($request);
    }
}
