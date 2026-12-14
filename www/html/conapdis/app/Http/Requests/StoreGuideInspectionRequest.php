<?php

namespace App\Http\Requests;

use App\Models\GuideInspection;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreGuideInspectionRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('guide_inspection_create');
    }

    public function rules()
    {
        return [
            'num_guia' => [
                'nullable',
                'integer',
                'min:-2147483648',
                'max:2147483647',
            ],
            'date_inspection' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
            'name_admin_designe' => [
                'string',
                'nullable',
            ],
            'last_name_admin_designe' => [
                'string',
                'nullable',
            ],
            'identity_card_admin' => [
                'string',
                'nullable',
            ],
            'phone_admin' => [
                'string',
                'nullable',
            ],
        ];
    }
}
