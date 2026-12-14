<?php

namespace App\Http\Requests;

use App\Models\GuideAccessibilityReq;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreGuideAccessibilityReqRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('guide_accessibility_req_create');
    }

    public function rules()
    {
        return [];
    }
}
