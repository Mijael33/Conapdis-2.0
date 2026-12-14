<?php

namespace App\Http\Requests;

use App\Models\DocumentRequirement;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyDocumentRequirementRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('document_requirement_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:document_requirements,id',
        ];
    }
}
