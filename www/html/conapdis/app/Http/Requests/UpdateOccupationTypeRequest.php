<?php

namespace App\Http\Requests;

use App\Models\OccupationType;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateOccupationTypeRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('occupation_type_edit');
    }

    public function rules()
    {
        return [
            'name' => [
                'string',
                'nullable',
            ],
        ];
    }
}
