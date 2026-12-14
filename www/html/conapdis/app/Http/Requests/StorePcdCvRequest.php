<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePcdCvRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'photo' => ['nullable', 'image', 'max:2048'],
            'headline' => ['nullable', 'string', 'max:255'],
            'about' => ['nullable', 'string', 'max:5000'],
            'skills_summary' => ['nullable', 'string', 'max:2000'],

            // Nested collections (arrays) validation
            'academic_records' => ['nullable', 'array'],
            'academic_records.*.level' => ['required_with:academic_records', 'string', 'max:255'],
            'academic_records.*.institution' => ['nullable', 'string', 'max:255'],
            'academic_records.*.degree_title' => ['nullable', 'string', 'max:255'],
            'academic_records.*.start_date' => ['nullable', 'date'],
            'academic_records.*.end_date' => ['nullable', 'date', 'after_or_equal:academic_records.*.start_date'],
            'academic_records.*.in_progress' => ['nullable', 'boolean'],

            'work_experiences' => ['nullable', 'array'],
            'work_experiences.*.company' => ['required_with:work_experiences', 'string', 'max:255'],
            'work_experiences.*.position' => ['required_with:work_experiences', 'string', 'max:255'],
            'work_experiences.*.description' => ['nullable', 'string'],
            'work_experiences.*.start_date' => ['nullable', 'date'],
            'work_experiences.*.end_date' => ['nullable', 'date', 'after_or_equal:work_experiences.*.start_date'],
            'work_experiences.*.current' => ['nullable', 'boolean'],

            'courses' => ['nullable', 'array'],
            'courses.*.name' => ['required_with:courses', 'string', 'max:255'],
            'courses.*.institution' => ['nullable', 'string', 'max:255'],
            'courses.*.duration' => ['nullable', 'string', 'max:255'],
            'courses.*.has_certificate' => ['nullable', 'boolean'],
            'courses.*.certificate_url' => ['nullable', 'url'],

            'references' => ['nullable', 'array'],
            'references.*.name' => ['required_with:references', 'string', 'max:255'],
            'references.*.phone' => ['nullable', 'string', 'max:50'],
            'references.*.relationship' => ['nullable', 'string', 'max:100'],
            'references.*.email' => ['nullable', 'email', 'max:255'],

            'skills' => ['nullable', 'array'],
            'skills.*.name' => ['required_with:skills', 'string', 'max:100'],
            'skills.*.proficiency' => ['nullable', 'integer', 'min:1', 'max:5'],
        ];
    }

    public function attributes(): array
    {
        return [
            'headline' => 'titular profesional',
            'about' => 'perfil profesional',
        ];
    }

    public function messages(): array
    {
        return [
            'academic_records.*.level.required_with' => 'Indique el nivel educativo.',
            'work_experiences.*.company.required_with' => 'Indique la empresa.',
            'work_experiences.*.position.required_with' => 'Indique el cargo desempeñado.',
            'courses.*.name.required_with' => 'Indique el nombre del curso.',
            'references.*.name.required_with' => 'Indique el nombre de la referencia.',
            'skills.*.name.required_with' => 'Indique la habilidad o competencia.',
        ];
    }
}
