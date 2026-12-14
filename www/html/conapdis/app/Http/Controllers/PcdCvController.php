<?php

namespace App\Http\Controllers;

use App\Models\PcdCv;
use App\Models\PcdSkill;
use App\Models\PcdCourse;
use App\Models\PcdReference;
use App\Models\PcdAcademicRecord;
use App\Models\PcdWorkExperience;
use App\Models\PcdLanguage;
use App\Models\PersonasDiscapacidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class PcdCvController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Store an uploaded file safely on the 'public' disk ensuring the directory exists.
     * Returns the stored relative path (e.g., pcd_cv/photos/abc.jpg).
     * Throws a validation exception on failure so the UI can show a clear message.
     */
    protected function storePublicOrFail($uploadedFile, string $dir): string
    {
        if (!$uploadedFile || !$uploadedFile->isValid()) {
            abort(422, 'Archivo inválido.');
        }

        $dir = trim($dir ?? '');
        if ($dir === '') { $dir = 'uploads'; }

        $disk = Storage::disk('public');
        if (!$disk->exists($dir)) {
            // Ensure target directory exists
            $disk->makeDirectory($dir);
        }

        // Build a safe filename explicitly to avoid empty path issues
        $ext = $uploadedFile->getClientOriginalExtension();
        if (!$ext) { $ext = $uploadedFile->extension() ?: 'bin'; }
        $filename = date('Ymd_His') . '_' . Str::random(16) . '.' . $ext;

        $relative = trim($dir, "\\/") . '/' . $filename;
        $tmpPath = method_exists($uploadedFile, 'getPathname') ? $uploadedFile->getPathname() : null;
        if (!$tmpPath || !is_file($tmpPath)) {
            abort(422, 'Archivo temporal no disponible.');
        }
        $content = @file_get_contents($tmpPath);
        if ($content === false) {
            abort(500, 'No se pudo leer el archivo subido.');
        }
        $ok = $disk->put($relative, $content);
        if (!$ok) {
            abort(500, 'No se pudo guardar el archivo.');
        }
        return $relative;
    }

    protected function getPersonaIdFromUser(): ?int
    {
        $user = Auth::user();
        // Intento 1: relación directa si existiera
        if (isset($user->persona_discapacidad_id) && $user->persona_discapacidad_id) {
            return (int) $user->persona_discapacidad_id;
        }

        // Intento 2: buscar por cédula si la tiene
        if (!empty($user->cedula)) {
            $persona = PersonasDiscapacidade::where('cedula', $user->cedula)->first();
            if ($persona) return (int) $persona->id;
        }

        return null;
    }

    public function index()
    {
        $personaId = $this->getPersonaIdFromUser();
        $persona = $personaId ? PersonasDiscapacidade::find($personaId) : null;

        $cv = $personaId ? PcdCv::with(['skills', 'languages', 'academicRecords', 'workExperiences', 'courses', 'references'])
            ->where('personas_discapacidad_id', $personaId)
            ->first() : null;

        return view('admin.pcd_cv.index', [
            'persona' => $persona,
            'cv' => $cv,
        ]);
    }

    public function edit()
    {
        $personaId = $this->getPersonaIdFromUser();
        abort_if(!$personaId, 404);
        $persona = PersonasDiscapacidade::find($personaId);
        $cv = PcdCv::with(['skills', 'languages', 'academicRecords', 'workExperiences', 'courses', 'references'])
            ->firstOrCreate(['personas_discapacidad_id' => $personaId]);

        return view('admin.pcd_cv.edit', compact('cv', 'persona'));
    }

    public function update(Request $request)
    {
        $personaId = $this->getPersonaIdFromUser();
        abort_if(!$personaId, 404);

        $validated = $request->validate([
            'headline' => ['nullable', 'string', 'max:255'],
            'about' => ['nullable', 'string'],
            'skills_summary' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'attached_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:4096'],

            'skills' => ['array'],
            'skills.*.name' => ['nullable', 'string', 'max:255'],
            'skills.*.proficiency' => ['nullable', 'integer', 'min:1', 'max:5'],

            'academic_records' => ['array'],
            'work_experiences' => ['array'],
            'courses' => ['array'],
            'references' => ['array'],
        ]);

        DB::transaction(function () use ($personaId, $request, $validated) {
            $cv = PcdCv::firstOrCreate(['personas_discapacidad_id' => $personaId]);
            $cv->fill($request->only(['headline', 'about', 'skills_summary']));

            if ($request->hasFile('photo')) {
                $cv->photo_path = $this->storePublicOrFail($request->file('photo'), 'pcd_cv/photos');
            }
            if ($request->hasFile('attached_pdf')) {
                $cv->attached_pdf_path = $this->storePublicOrFail($request->file('attached_pdf'), 'pcd_cv/attachments');
            }
            $cv->save();

            // Sincronizar colecciones simples borrando y recreando (rápido y seguro)
            $cv->skills()->delete();
            foreach ((array) $request->input('skills', []) as $row) {
                if (!empty($row['name'])) {
                    $cv->skills()->create([
                        'name' => $row['name'],
                        'proficiency' => $row['proficiency'] ?? null,
                    ]);
                }
            }

            $cv->academicRecords()->delete();
            foreach ((array) $request->input('academic_records', []) as $row) {
                if (!empty($row['level'])) {
                    $cv->academicRecords()->create([
                        'level' => $row['level'] ?? null,
                        'institution' => $row['institution'] ?? null,
                        'degree_title' => $row['degree_title'] ?? null,
                        'start_date' => $row['start_date'] ?? null,
                        'end_date' => $row['end_date'] ?? null,
                        'in_progress' => !empty($row['in_progress']),
                    ]);
                }
            }

            $cv->workExperiences()->delete();
            foreach ((array) $request->input('work_experiences', []) as $row) {
                if (!empty($row['company']) || !empty($row['position'])) {
                    $cv->workExperiences()->create([
                        'company' => $row['company'] ?? '',
                        'position' => $row['position'] ?? '',
                        'description' => $row['description'] ?? null,
                        'start_date' => $row['start_date'] ?? null,
                        'end_date' => $row['end_date'] ?? null,
                        'current' => !empty($row['current']),
                    ]);
                }
            }

            $cv->courses()->delete();
            foreach ((array) $request->input('courses', []) as $row) {
                if (!empty($row['name'])) {
                    $cv->courses()->create([
                        'name' => $row['name'] ?? '',
                        'institution' => $row['institution'] ?? null,
                        'duration' => $row['duration'] ?? null,
                        'has_certificate' => !empty($row['has_certificate']),
                        'certificate_url' => $row['certificate_url'] ?? null,
                    ]);
                }
            }

            $cv->references()->delete();
            foreach ((array) $request->input('references', []) as $row) {
                if (!empty($row['name'])) {
                    $cv->references()->create([
                        'name' => $row['name'] ?? '',
                        'phone' => $row['phone'] ?? null,
                        'relationship' => $row['relationship'] ?? null,
                        'email' => $row['email'] ?? null,
                    ]);
                }
            }
        });

        return redirect()->route('admin.pcd_cv.index')->with('success', 'CV actualizado correctamente.');
    }

    public function download()
    {
        $personaId = $this->getPersonaIdFromUser();
        abort_if(!$personaId, 404);
        $cv = PcdCv::where('personas_discapacidad_id', $personaId)->first();
        abort_if(!$cv || empty($cv->attached_pdf_path), 404);
        return Storage::disk('public')->download($cv->attached_pdf_path, 'mi_cv.pdf');
    }

    // Preview view (print-friendly CV layout)
    public function preview()
    {
        $personaId = $this->getPersonaIdFromUser();
        abort_if(!$personaId, 404);
        $persona = PersonasDiscapacidade::find($personaId);
        $cv = PcdCv::with(['skills', 'languages', 'academicRecords', 'workExperiences', 'courses', 'references'])
            ->where('personas_discapacidad_id', $personaId)
            ->first();
        return view('admin.pcd_cv.preview', [
            'persona' => $persona,
            'cv' => $cv,
        ]);
    }

    // Web: descargar PDF usando DomPDF
    public function pdf()
    {
        $personaId = $this->getPersonaIdFromUser();
        abort_if(!$personaId, 404);
        $persona = PersonasDiscapacidade::find($personaId);
        $pcd_cv = PcdCv::with(['skills', 'languages', 'academicRecords', 'workExperiences', 'courses', 'references'])
            ->where('personas_discapacidad_id', $personaId)
            ->first();

        $pdf = Pdf::loadView('admin.pcd_cv.pdf', [ 'persona' => $persona, 'pcd_cv' => $pcd_cv ]);
        $pdf->setPaper('a4');
        $filename = 'cv_'.($persona?->cedula ?? 'pcd').'.pdf';
        return $pdf->download($filename);
    }

    // Nuevo: PDF moderno y estable con layout de tabla
    public function pdfModern()
    {
        $personaId = $this->getPersonaIdFromUser();
        abort_if(!$personaId, 404);
        $persona = PersonasDiscapacidade::find($personaId);
        $pcd_cv = PcdCv::with(['skills', 'languages', 'academicRecords', 'workExperiences', 'courses', 'references'])
            ->where('personas_discapacidad_id', $personaId)
            ->first();

        $pdf = Pdf::loadView('admin.pcd_cv.pdf', [ 'persona' => $persona, 'pcd_cv' => $pcd_cv ]);
        $pdf->setPaper('a4');
        $filename = 'cv_moderno_'.($persona?->cedula ?? 'pcd').'.pdf';
        return $pdf->download($filename);
    }

    // API: devolver el PDF para clientes (e.g., Vue) autenticados con Sanctum
    // Ahora acepta el id de la persona (personas_discapacidad.id) como parámetro de ruta
    public function apiPdf(Request $request, $id)
    {
        /* $user = $request->user();
        abort_if(!$user, 401); */

        // Validar que la persona exista
        $personaId = (int) $id;
        $persona = PersonasDiscapacidade::find($personaId);
        abort_if(!$persona, 404);

        // Política simple: permitir sólo si el usuario autenticado está asociado a la persona
        // o (opcional) tiene un permiso especial. Aquí comprobamos la relación directa.
      /*   if (isset($user->persona_discapacidad_id) && (int)$user->persona_discapacidad_id === $personaId) {
            // ok
        } else {
            // No es el propietario; denegar acceso
            abort(403, 'No autorizado para descargar este CV.');
        } */

        $cv = PcdCv::with(['skills', 'languages', 'academicRecords', 'workExperiences', 'courses', 'references'])
            ->where('personas_discapacidad_id', $personaId)
            ->first();

        // Si no hay CV creado, devolver 404
        abort_if(!$cv, 404);

        $pdf = Pdf::loadView('admin.pcd_cv.pdf', [ 'persona' => $persona, 'cv' => $cv ]);
        $pdf->setPaper('a4');
        $content = $pdf->output();
        $filename = 'cv_'.($persona->cedula ?? 'pcd').'.pdf';
        return response($content, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"'
        ]);
    }

    // Inline profile update (headline, about, photo/pdf)
    public function profileUpdate(Request $request)
    {
        $personaId = $this->getPersonaIdFromUser();
        abort_if(!$personaId, 404);

        $validated = $request->validate([
            'headline' => ['nullable','string','max:255'],
            'about' => ['nullable','string'],
            'skills_summary' => ['nullable','string','max:1000'],
            'photo' => ['nullable','image','max:2048'],
            'attached_pdf' => ['nullable','file','mimes:pdf','max:4096'],
        ]);

        $cv = PcdCv::firstOrCreate(['personas_discapacidad_id' => $personaId]);
        $cv->fill($request->only(['headline','about','skills_summary']));
        if ($request->hasFile('photo')) {
            $cv->photo_path = $this->storePublicOrFail($request->file('photo'), 'pcd_cv/photos');
        }
        if ($request->hasFile('attached_pdf')) {
            $cv->attached_pdf_path = $this->storePublicOrFail($request->file('attached_pdf'), 'pcd_cv/attachments');
        }
        $cv->save();

        return redirect()->route('admin.pcd_cv.index')->with('success','Perfil actualizado.');
    }

    // Experiences CRUD
    public function experienceIndex()
    {
        $personaId = $this->getPersonaIdFromUser();
        abort_if(!$personaId, 404);
        $cv = PcdCv::firstOrCreate(['personas_discapacidad_id' => $personaId]);
        $items = $cv->workExperiences()->latest('start_date')->paginate(10);
        return view('admin.pcd_cv.experiences.index', compact('cv','items'));
    }
    public function experienceCreate()
    {
        $personaId = $this->getPersonaIdFromUser();
        abort_if(!$personaId, 404);
        $cv = PcdCv::firstOrCreate(['personas_discapacidad_id' => $personaId]);
        return view('admin.pcd_cv.experiences.form', ['cv'=>$cv, 'model'=>new \App\Models\PcdWorkExperience()]);
    }
    public function experienceStore(Request $request)
    {
        $personaId = $this->getPersonaIdFromUser();
        abort_if(!$personaId, 404);
        $cv = PcdCv::firstOrCreate(['personas_discapacidad_id' => $personaId]);
        $data = $request->validate([
            'company' => ['required','string','max:255'],
            'position' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'start_date' => ['required','date'],
            'end_date' => ['nullable','date','after_or_equal:start_date'],
            'current' => ['nullable','boolean'],
        ]);
        $data['current'] = (bool)($data['current'] ?? false);
        $we = $cv->workExperiences()->create($data);
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Experiencia creada.',
                'item' => [
                    'id' => $we->id,
                    'company' => $we->company,
                    'position' => $we->position,
                    'description' => $we->description,
                    'period' => optional($we->start_date)->format('m/Y') . ' - ' . ($we->current ? 'Actual' : optional($we->end_date)->format('m/Y')),
                    'delete_url' => route('admin.pcd_cv.experiences.destroy', $we->id),
                ],
            ], 201);
        }
    return redirect()->to(route('admin.pcd_cv.index').'#work-title')->with('success','Experiencia creada.');
    }
    public function experienceEdit($id)
    {
        $personaId = $this->getPersonaIdFromUser();
        abort_if(!$personaId, 404);
        $cv = PcdCv::firstOrCreate(['personas_discapacidad_id' => $personaId]);
        $model = $cv->workExperiences()->where('id',$id)->firstOrFail();
        return view('admin.pcd_cv.experiences.form', compact('cv','model'));
    }
    public function experienceUpdate(Request $request, $id)
    {
        $personaId = $this->getPersonaIdFromUser();
        abort_if(!$personaId, 404);
        $cv = PcdCv::firstOrCreate(['personas_discapacidad_id' => $personaId]);
        $model = $cv->workExperiences()->where('id',$id)->firstOrFail();
        $data = $request->validate([
            'company' => ['required','string','max:255'],
            'position' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'start_date' => ['required','date'],
            'end_date' => ['nullable','date','after_or_equal:start_date'],
            'current' => ['nullable','boolean'],
        ]);
        $data['current'] = (bool)($data['current'] ?? false);
        $model->update($data);
        return redirect()->route('admin.pcd_cv.experiences.index')->with('success','Experiencia actualizada.');
    }
    public function experienceDestroy($id)
    {
        $personaId = $this->getPersonaIdFromUser();
        abort_if(!$personaId, 404);
        $cv = PcdCv::firstOrCreate(['personas_discapacidad_id' => $personaId]);
        $cv->workExperiences()->where('id',$id)->firstOrFail()->delete();
        if (request()->expectsJson() || request()->wantsJson()) {
            return response()->json(['ok'=>true,'message'=>'Experiencia eliminada.','id'=>$id], 200);
        }
        return redirect()->to(route('admin.pcd_cv.index').'#work-title')->with('success','Experiencia eliminada.');
    }

    // Academic CRUD
    public function academicIndex() { $personaId = $this->getPersonaIdFromUser(); abort_if(!$personaId, 404); $cv = PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $items = $cv->academicRecords()->latest('start_date')->paginate(10); return view('admin.pcd_cv.academic.index', compact('cv','items')); }
    public function academicCreate() { $personaId = $this->getPersonaIdFromUser(); abort_if(!$personaId, 404); $cv = PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); return view('admin.pcd_cv.academic.form', ['cv'=>$cv, 'model'=>new \App\Models\PcdAcademicRecord()]); }
    public function academicStore(Request $request) { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $data=$request->validate(['level'=>['required','string','max:255'],'institution'=>['required','string','max:255'],'degree_title'=>['nullable','string','max:255'],'start_date'=>['required','date'],'end_date'=>['nullable','date','after_or_equal:start_date'],'in_progress'=>['nullable','boolean']]); $data['in_progress']=(bool)($data['in_progress']??false); $ar=$cv->academicRecords()->create($data); if($request->expectsJson()||$request->wantsJson()){ return response()->json(['ok'=>true,'message'=>'Formación creada.','item'=>['id'=>$ar->id,'level'=>$ar->level,'institution'=>$ar->institution,'degree_title'=>$ar->degree_title,'start_date_formatted'=>optional($ar->start_date)->format('d/m/Y'),'end_date_formatted'=>optional($ar->end_date)->format('d/m/Y'),'in_progress'=>$ar->in_progress,'delete_url'=>route('admin.pcd_cv.academic.destroy',$ar->id)]],201);} return redirect()->to(route('admin.pcd_cv.index').'#academic-title')->with('success','Formación creada.'); }
    public function academicEdit($id) { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $model=$cv->academicRecords()->where('id',$id)->firstOrFail(); return view('admin.pcd_cv.academic.form', compact('cv','model')); }
    public function academicUpdate(Request $request, $id) { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $model=$cv->academicRecords()->where('id',$id)->firstOrFail(); $data=$request->validate(['level'=>['required','string','max:255'],'institution'=>['required','string','max:255'],'degree_title'=>['nullable','string','max:255'],'start_date'=>['required','date'],'end_date'=>['nullable','date','after_or_equal:start_date'],'in_progress'=>['nullable','boolean']]); $data['in_progress']=(bool)($data['in_progress']??false); $model->update($data); return redirect()->route('admin.pcd_cv.academic.index')->with('success','Formación actualizada.'); }
    public function academicDestroy($id) { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $cv->academicRecords()->where('id',$id)->firstOrFail()->delete(); if(request()->expectsJson()||request()->wantsJson()){ return response()->json(['ok'=>true,'message'=>'Formación eliminada.','id'=>$id],200);} return redirect()->to(route('admin.pcd_cv.index').'#academic-title')->with('success','Formación eliminada.'); }

    // Courses CRUD
    public function courseIndex() { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $items=$cv->courses()->latest('id')->paginate(10); return view('admin.pcd_cv.courses.index', compact('cv','items')); }
    public function courseCreate() { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); return view('admin.pcd_cv.courses.form', ['cv'=>$cv, 'model'=>new \App\Models\PcdCourse()]); }
    public function courseStore(Request $request) { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $data=$request->validate(['name'=>['required','string','max:255'],'institution'=>['nullable','string','max:255'],'duration'=>['nullable','string','max:255'],'has_certificate'=>['nullable','boolean'],'certificate_url'=>['nullable','url','max:255']]); $data['has_certificate']=(bool)($data['has_certificate']??false); $co=$cv->courses()->create($data); if($request->expectsJson()||$request->wantsJson()){ return response()->json(['ok'=>true,'message'=>'Curso creado.','item'=>['id'=>$co->id,'name'=>$co->name,'institution'=>$co->institution,'duration'=>$co->duration,'has_certificate'=>$co->has_certificate,'certificate_url'=>$co->certificate_url,'delete_url'=>route('admin.pcd_cv.courses.destroy',$co->id)]],201);} return redirect()->to(route('admin.pcd_cv.index').'#courses-title')->with('success','Curso creado.'); }
    public function courseEdit($id) { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $model=$cv->courses()->where('id',$id)->firstOrFail(); return view('admin.pcd_cv.courses.form', compact('cv','model')); }
    public function courseUpdate(Request $request, $id) { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $model=$cv->courses()->where('id',$id)->firstOrFail(); $data=$request->validate(['name'=>['required','string','max:255'],'institution'=>['nullable','string','max:255'],'duration'=>['nullable','string','max:255'],'has_certificate'=>['nullable','boolean'],'certificate_url'=>['nullable','url','max:255']]); $data['has_certificate']=(bool)($data['has_certificate']??false); $model->update($data); return redirect()->route('admin.pcd_cv.courses.index')->with('success','Curso actualizado.'); }
    public function courseDestroy($id) { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $cv->courses()->where('id',$id)->firstOrFail()->delete(); if(request()->expectsJson()||request()->wantsJson()){ return response()->json(['ok'=>true,'message'=>'Curso eliminado.','id'=>$id],200);} return redirect()->to(route('admin.pcd_cv.index').'#courses-title')->with('success','Curso eliminado.'); }

    // References CRUD
    public function referenceIndex() { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $items=$cv->references()->latest('id')->paginate(10); return view('admin.pcd_cv.references.index', compact('cv','items')); }
    public function referenceCreate() { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); return view('admin.pcd_cv.references.form', ['cv'=>$cv, 'model'=>new \App\Models\PcdReference()]); }
    public function referenceStore(Request $request) { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $data=$request->validate(['name'=>['required','string','max:255'],'phone'=>['nullable','string','max:50'],'relationship'=>['nullable','string','max:100'],'email'=>['nullable','email','max:255']]); $ref=$cv->references()->create($data); if($request->expectsJson()||$request->wantsJson()){ return response()->json(['ok'=>true,'message'=>'Referencia creada.','item'=>['id'=>$ref->id,'name'=>$ref->name,'phone'=>$ref->phone,'relationship'=>$ref->relationship,'email'=>$ref->email,'delete_url'=>route('admin.pcd_cv.references.destroy',$ref->id)]],201);} return redirect()->to(route('admin.pcd_cv.index').'#references-title')->with('success','Referencia creada.'); }
    public function referenceEdit($id) { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $model=$cv->references()->where('id',$id)->firstOrFail(); return view('admin.pcd_cv.references.form', compact('cv','model')); }
    public function referenceUpdate(Request $request, $id) { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $model=$cv->references()->where('id',$id)->firstOrFail(); $data=$request->validate(['name'=>['required','string','max:255'],'phone'=>['nullable','string','max:50'],'relationship'=>['nullable','string','max:100'],'email'=>['nullable','email','max:255']]); $model->update($data); return redirect()->route('admin.pcd_cv.references.index')->with('success','Referencia actualizada.'); }
    public function referenceDestroy($id) { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $cv->references()->where('id',$id)->firstOrFail()->delete(); if(request()->expectsJson()||request()->wantsJson()){ return response()->json(['ok'=>true,'message'=>'Referencia eliminada.','id'=>$id],200);} return redirect()->to(route('admin.pcd_cv.index').'#references-title')->with('success','Referencia eliminada.'); }

    // Skills CRUD (simple list add/edit inline forms)
    public function skillIndex() { return redirect()->route('admin.pcd_cv.index'); }
    public function skillStore(Request $request) { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $data=$request->validate(['name'=>['required','string','max:255'],'proficiency'=>['nullable','integer','min:1','max:5']]); $skill=$cv->skills()->create($data); if ($request->expectsJson() || $request->wantsJson()) { return response()->json(['ok'=>true,'message'=>'Habilidad agregada.','skill'=>['id'=>$skill->id,'name'=>$skill->name,'proficiency'=>$skill->proficiency,'delete_url'=>route('admin.pcd_cv.skills.destroy',$skill->id)]],201); } return redirect()->to(route('admin.pcd_cv.index').'#skills')->with('success','Habilidad agregada.'); }
    public function skillUpdate(Request $request, $id) { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $model=$cv->skills()->where('id',$id)->firstOrFail(); $data=$request->validate(['name'=>['required','string','max:255'],'proficiency'=>['nullable','integer','min:1','max:5']]); $model->update($data); if ($request->expectsJson() || $request->wantsJson()) { return response()->json(['ok'=>true,'message'=>'Habilidad actualizada.','skill'=>['id'=>$model->id,'name'=>$model->name,'proficiency'=>$model->proficiency]],200); } return redirect()->to(route('admin.pcd_cv.index').'#skills')->with('success','Habilidad actualizada.'); }
    public function skillDestroy($id) { $personaId=$this->getPersonaIdFromUser(); abort_if(!$personaId,404); $cv=PcdCv::firstOrCreate(['personas_discapacidad_id'=>$personaId]); $model=$cv->skills()->where('id',$id)->firstOrFail(); $model->delete(); if (request()->expectsJson() || request()->wantsJson()) { return response()->json(['ok'=>true,'message'=>'Habilidad eliminada.','id'=>$id],200); } return redirect()->to(route('admin.pcd_cv.index').'#skills')->with('success','Habilidad eliminada.'); }

    // Languages CRUD (inline, same pattern as skills)
    public function languageStore(Request $request)
    {
        $personaId = $this->getPersonaIdFromUser();
        abort_if(!$personaId, 404);
        $cv = PcdCv::firstOrCreate(['personas_discapacidad_id' => $personaId]);
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'level' => ['required','string','max:100'],
        ]);
        $lang = $cv->languages()->create($data);
        if ($request->expectsJson() || $request->wantsJson()) {
            $deleteUrl = \Illuminate\Support\Facades\Route::has('admin.pcd_cv.languages.destroy')
                ? route('admin.pcd_cv.languages.destroy', $lang->id)
                : (\Illuminate\Support\Facades\Route::has('pcd_cv.languages.destroy') ? route('pcd_cv.languages.destroy', $lang->id) : null);
            return response()->json([
                'ok' => true,
                'message' => 'Idioma agregado.',
                'language' => [
                    'id' => $lang->id,
                    'name' => $lang->name,
                    'level' => $lang->level,
                    'delete_url' => $deleteUrl,
                ]
            ], 201);
        }
        return redirect()->to(route('admin.pcd_cv.index').'#languages')->with('success','Idioma agregado.');
    }

    public function languageDestroy($id)
    {
        $personaId = $this->getPersonaIdFromUser();
        abort_if(!$personaId, 404);
        $cv = PcdCv::firstOrCreate(['personas_discapacidad_id' => $personaId]);
        $model = $cv->languages()->where('id',$id)->firstOrFail();
        $model->delete();
        if (request()->expectsJson() || request()->wantsJson()) {
            return response()->json(['ok'=>true,'message'=>'Idioma eliminado.','id'=>$id],200);
        }
        return redirect()->to(route('admin.pcd_cv.index').'#languages')->with('success','Idioma eliminado.');
    }

    // Languages: update
    public function languageUpdate(Request $request, $id)
    {
        $personaId = $this->getPersonaIdFromUser();
        abort_if(!$personaId, 404);
        $cv = PcdCv::firstOrCreate(['personas_discapacidad_id' => $personaId]);
        $model = $cv->languages()->where('id', $id)->firstOrFail();
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'level' => ['required','string','max:100'],
        ]);
        $model->update($data);
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Idioma actualizado.',
                'language' => [
                    'id' => $model->id,
                    'name' => $model->name,
                    'level' => $model->level,
                ],
            ], 200);
        }
        return redirect()->to(route('admin.pcd_cv.index').'#languages')->with('success','Idioma actualizado.');
    }
}
