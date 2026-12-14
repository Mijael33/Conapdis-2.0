<?php

namespace App\Http\Requests;

use App\Models\InspectionRequest;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreInspectionRequestRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('inspection_request_create');
    }

    public function rules()
    {
        return [
            'payroll_number' => [
                'string',
                'nullable',
            ],
            'file_number' => [
                'string',
                'nullable',
            ],
            'date' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
        ];
    }
}
