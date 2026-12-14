<?php

namespace App\Http\Requests;

use App\Models\InspectionRequest;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyInspectionRequestRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('inspection_request_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:inspection_requests,id',
        ];
    }
}
