<?php

namespace App\Http\Requests;

use App\Models\GuideWorkerRegistration;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreGuideWorkerRegistrationRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('guide_worker_registration_create');
    }

    public function rules()
    {
        return [
            'ultimo_periodo_inf' => [
                'string',
                'nullable',
            ],
            'date_primer_sem' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
            'constancia_segundo_sem' => [
                'string',
                'nullable',
            ],
            'date_segundo_sem' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
        ];
    }
}
