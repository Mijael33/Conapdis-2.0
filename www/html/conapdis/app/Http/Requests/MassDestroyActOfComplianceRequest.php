<?php

namespace App\Http\Requests;

use App\Models\ActOfCompliance;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyActOfComplianceRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('act_of_compliance_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:act_of_compliances,id',
        ];
    }
}
