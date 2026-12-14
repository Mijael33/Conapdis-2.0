<?php

namespace App\Http\Requests;

use App\Models\DocumentRequirement;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreDocumentRequirementRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('document_requirement_create');
    }

    public function rules()
    {
        return [
            'title' => [
                'string',
                'nullable',
            ],
            'description' => [
                'string',
                'nullable',
            ],
        ];
    }
}
