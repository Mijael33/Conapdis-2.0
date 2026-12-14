<?php

namespace App\Http\Requests;

use App\Models\GuideAccessibilityReq;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateGuideAccessibilityReqRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('guide_accessibility_req_edit');
    }

    public function rules()
    {
        return [];
    }
}
