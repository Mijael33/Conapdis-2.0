<?php

namespace App\Http\Requests;

use App\Models\GuideWorkerRegistration;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyGuideWorkerRegistrationRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('guide_worker_registration_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:guide_worker_registrations,id',
        ];
    }
}
