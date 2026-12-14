<?php

namespace App\Http\Requests;

use App\Models\InspeccionUnit;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateInspeccionUnitRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('inspeccion_unit_edit');
    }

    public function rules()
    {
        return [
            'name' => [
                'string',
                'nullable',
            ],
            'providence_administrative' => [
                'string',
                'nullable',
            ],
            'providence_date' => [
                'string',
                'nullable',
            ],
            'coordinator_name' => [
                'string',
                'nullable',
            ],
        ];
    }
}
