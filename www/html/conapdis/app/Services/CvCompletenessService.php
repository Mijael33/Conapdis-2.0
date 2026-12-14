<?php

namespace App\Services;

use App\Models\PcdCv;
use Illuminate\Support\Arr;

class CvCompletenessService
{
    public function compute(?PcdCv $cv): array
    {
        $requirements = config('cv.requirements');
        $weights = config('cv.weights');
        $threshold = (int) config('cv.threshold', 100);

        $score = 0;
        $missing = [];

        if (!$cv) {
            // No CV at all
            $missing[] = 'Crear tu CV';
            return [
                'percent' => 0,
                'missing' => $missing,
                'is_complete' => false,
                'threshold' => $threshold,
            ];
        }

        // Profile (headline + about)
        $profileOk = (bool) ($cv->headline) && (bool) ($cv->about);
        if ($profileOk) { $score += Arr::get($weights, 'profile', 20); }
        else { $missing[] = 'Completar titular y perfil'; }

        // Skills
        $skillsMin = (int) Arr::get($requirements, 'skills_min', 3);
        $skillsCount = $cv->relationLoaded('skills') ? $cv->skills->count() : $cv->skills()->count();
        if ($skillsCount >= $skillsMin) { $score += Arr::get($weights, 'skills', 15); }
        else { $missing[] = "Agregar al menos {$skillsMin} habilidades"; }

        // Languages
        $langMin = (int) Arr::get($requirements, 'languages_min', 1);
        $langCount = $cv->relationLoaded('languages') ? $cv->languages->count() : $cv->languages()->count();
        if ($langCount >= $langMin) { $score += Arr::get($weights, 'languages', 10); }
        else { $missing[] = 'Agregar al menos 1 idioma'; }

        // Academic
        $acadMin = (int) Arr::get($requirements, 'academic_min', 1);
        $acadCount = $cv->relationLoaded('academicRecords') ? $cv->academicRecords->count() : $cv->academicRecords()->count();
        if ($acadCount >= $acadMin) { $score += Arr::get($weights, 'academic', 15); }
        else { $missing[] = 'Registrar al menos 1 formación académica'; }

        // Experience
        $expMin = (int) Arr::get($requirements, 'experience_min', 1);
        $expCount = $cv->relationLoaded('workExperiences') ? $cv->workExperiences->count() : $cv->workExperiences()->count();
        if ($expCount >= $expMin) { $score += Arr::get($weights, 'experience', 25); }
        else { $missing[] = 'Agregar al menos 1 experiencia laboral'; }

        // References
        $refMin = (int) Arr::get($requirements, 'references_min', 1);
        $refCount = $cv->relationLoaded('references') ? $cv->references->count() : $cv->references()->count();
        if ($refCount >= $refMin) { $score += Arr::get($weights, 'references', 10); }
        else { $missing[] = 'Agregar al menos 1 referencia'; }

        // Courses (optional weight)
        $coursesMin = (int) Arr::get($requirements, 'courses_min', 0);
        $coursesCount = $cv->relationLoaded('courses') ? $cv->courses->count() : $cv->courses()->count();
        if ($coursesMin <= 0) {
            // award if has any courses
            if ($coursesCount > 0) { $score += Arr::get($weights, 'courses', 5); }
        } else {
            if ($coursesCount >= $coursesMin) { $score += Arr::get($weights, 'courses', 5); }
            else { $missing[] = "Registrar al menos {$coursesMin} curso(s)"; }
        }

        // Photo (optional)
        $photoRequired = (bool) Arr::get($requirements, 'photo_required', false);
        if ($cv->photo_path) { $score += Arr::get($weights, 'photo', 0); }
        else if ($photoRequired) { $missing[] = 'Subir una foto de perfil'; }

        // Clamp score
        $score = max(0, min(100, (int) round($score)));
        $isComplete = $score >= $threshold && empty($missing);

        return [
            'percent' => $score,
            'missing' => $missing,
            'is_complete' => $isComplete,
            'threshold' => $threshold,
        ];
    }
}
