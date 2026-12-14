<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePcdCvRequest;
use App\Http\Requests\UpdatePcdCvRequest;
use App\Models\PcdAcademicRecord;
use App\Models\PcdCourse;
use App\Models\PcdCv;
use App\Models\PcdReference;
use App\Models\PcdSkill;
use App\Models\PcdWorkExperience;
use App\Models\PersonasCertificada;
use App\Models\PersonasDiscapacidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PcdCvController extends Controller
{
    // Helper: get or create a CV for the logged-in person
    protected function getPersonaForUser()
    {
        $user = Auth::user();
        if (!$user) {
            abort(403, 'No autenticado');
        }

        // Try to find PersonasDiscapacidade by created_by username or cedula
        $persona = PersonasDiscapacidade::query()
            ->where('created_by', $user->username)
            ->orWhere('cedula', $user->cedula)
            ->orderByDesc('id')
            ->first();

        if (!$persona) {
            abort(404, 'No se encontró su registro de Persona con Discapacidad.');
        }

        return $persona;
    }

    public function index()
    {
        $persona = $this->getPersonaForUser();
        $cv = PcdCv::with(['academicRecords', 'workExperiences', 'courses', 'references', 'skills'])
            ->where('personas_discapacidad_id', $persona->id)
            ->first();

        return view('pcd_cv.index', compact('cv', 'persona'));
    }

    public function create()
    {
        $persona = $this->getPersonaForUser();
        $cv = PcdCv::firstOrCreate(['personas_discapacidad_id' => $persona->id]);
        return view('pcd_cv.create', compact('cv', 'persona'));
    }

    public function store(StorePcdCvRequest $request)
    {
        $persona = $this->getPersonaForUser();
        DB::transaction(function () use ($request, $persona) {
            $data = $request->only(['headline', 'about', 'skills_summary']);
            $cv = PcdCv::updateOrCreate(
                ['personas_discapacidad_id' => $persona->id],
                $data
            );

            // Photo upload
            if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('uploads/pcd_photos', 'public');
                $cv->photo_path = $path;
                $cv->save();
            }

            // sync collections
            $this->syncCollections($cv, $request);
        });

        return redirect()->route('pcd_cv.index')->with('success', 'CV guardado correctamente.');
    }

    public function edit()
    {
        $persona = $this->getPersonaForUser();
        $cv = PcdCv::with(['academicRecords', 'workExperiences', 'courses', 'references', 'skills'])
            ->firstOrCreate(['personas_discapacidad_id' => $persona->id]);

        return view('pcd_cv.edit', compact('cv', 'persona'));
    }

    public function update(UpdatePcdCvRequest $request)
    {
        $persona = $this->getPersonaForUser();
        DB::transaction(function () use ($request, $persona) {
            $cv = PcdCv::firstOrCreate(['personas_discapacidad_id' => $persona->id]);
            $cv->update($request->only(['headline', 'about', 'skills_summary']));

            if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('uploads/pcd_photos', 'public');
                $cv->photo_path = $path;
                $cv->save();
            }

            $this->syncCollections($cv, $request);
        });

        return redirect()->route('pcd_cv.index')->with('success', 'CV actualizado.');
    }

    public function destroy()
    {
        $persona = $this->getPersonaForUser();
        $cv = PcdCv::where('personas_discapacidad_id', $persona->id)->first();
        if ($cv) {
            $cv->delete();
        }
        return redirect()->route('pcd_cv.index')->with('success', 'CV eliminado.');
    }

    protected function syncCollections(PcdCv $cv, Request $request): void
    {
        // Clear and recreate to keep it simple
        $cv->academicRecords()->delete();
        foreach ((array)$request->input('academic_records', []) as $row) {
            $cv->academicRecords()->create($row);
        }

        $cv->workExperiences()->delete();
        foreach ((array)$request->input('work_experiences', []) as $row) {
            $cv->workExperiences()->create($row);
        }

        $cv->courses()->delete();
        foreach ((array)$request->input('courses', []) as $row) {
            $cv->courses()->create($row);
        }

        $cv->references()->delete();
        foreach ((array)$request->input('references', []) as $row) {
            $cv->references()->create($row);
        }

        $cv->skills()->delete();
        foreach ((array)$request->input('skills', []) as $row) {
            $cv->skills()->create($row);
        }
    }
}
