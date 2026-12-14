<?php

namespace App\Http\Requests;

use App\Models\GuidePreferentialAttention;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreGuidePreferentialAttentionRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('guide_preferential_attention_create');
    }

    public function rules()
    {
        return [];
    }
}
