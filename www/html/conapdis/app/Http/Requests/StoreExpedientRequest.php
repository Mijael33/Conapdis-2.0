<?php

namespace App\Http\Requests;

use App\Models\Expedient;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreExpedientRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('expedient_create');
    }

    public function rules()
    {
        return [
            'num_expedient' => [
                'string',
                'nullable',
            ],
        ];
    }
}
