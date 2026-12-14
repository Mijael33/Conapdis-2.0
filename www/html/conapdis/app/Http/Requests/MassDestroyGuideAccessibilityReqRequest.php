<?php

namespace App\Http\Requests;

use App\Models\GuideAccessibilityReq;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyGuideAccessibilityReqRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('guide_accessibility_req_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:guide_accessibility_reqs,id',
        ];
    }
}
