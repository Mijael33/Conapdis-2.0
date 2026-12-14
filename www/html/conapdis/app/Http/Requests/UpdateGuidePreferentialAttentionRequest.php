<?php

namespace App\Http\Requests;

use App\Models\GuidePreferentialAttention;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateGuidePreferentialAttentionRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('guide_preferential_attention_edit');
    }

    public function rules()
    {
        return [];
    }
}
