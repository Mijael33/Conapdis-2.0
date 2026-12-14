<?php

namespace App\Http\Requests;

use App\Models\ActOfCompliance;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateActOfComplianceRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('act_of_compliance_edit');
    }

    public function rules()
    {
        return [
            'num_acta' => [
                'string',
                'nullable',
            ],
            'date' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
            'hour' => [
                'date_format:' . config('panel.time_format'),
                'nullable',
            ],
        ];
    }
}
